<?php

namespace App\Support;

use App\Yantrana\Components\Configuration\Models\ConfigurationModel;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

/** Shared installation settings and public menu only. Never cache user or tenant responses. */
final class PreviewCache
{
    private const KEYS = ['configurations' => 'preview.settings.v1', 'pages' => 'preview.menu.v1'];

    public static function listen(): void
    {
        // Some repositories use bulk writes which do not dispatch model events.
        DB::listen(static function (QueryExecuted $event) {
            if (!preg_match('/^\s*(?:insert\s+into|update|delete\s+from|truncate(?:\s+table)?)\s+(?:"?whatsjet"?\.)?"?(configurations|pages)\b/i', $event->sql, $match)) {
                return;
            }
            $table = strtolower($match[1]);
            $forget = static function () use ($table) {
                Cache::store('file')->forget(self::KEYS[$table]);
                if ($table === 'configurations' && function_exists('emptyFlashCache')) {
                    emptyFlashCache('app_setting_all');
                }
            };
            $forget();
            if ($event->connection->transactionLevel() > 0) {
                $event->connection->afterCommit($forget);
            }
        });
    }

    public static function settings(): array
    {
        return self::remember('configurations', static function () {
            $items = [];
            foreach (ConfigurationModel::select('name', 'value', 'data_type')->whereNotIn('name', Branding::binaryKeys())->get() as $item) {
                $items[$item->name] = $item->value;
            }
            return $items;
        });
    }

    public static function remember(string $table, callable $read): mixed
    {
        if (DB::connection()->transactionLevel() > 0) {
            return $read();
        }
        $store = Cache::store('file');
        $key = self::KEYS[$table];
        if (is_string($value = $store->get($key))) {
            try {
                return Crypt::decrypt($value);
            } catch (DecryptException) {
                $store->forget($key);
            }
        }

        $result = $read();
        $store->put($key, Crypt::encrypt($result), 300);
        return $result;
    }
}
