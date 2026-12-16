<?php

namespace App\Support;

use App\Yantrana\Components\Configuration\Models\ConfigurationModel;

final class JetWebsite
{
    public static function policies(): array
    {
        static $policies;
        return $policies ??= require __DIR__ . '/../../resources/jet/policies.php';
    }

    // Fields use the existing central configuration writer and its validation.
    public static function fields(): array
    {
        static $schema;
        if (isset($schema)) {
            return $schema;
        }
        $groups = require __DIR__ . '/../../resources/jet/home.php';
        foreach (self::policies() as $slug => $page) {
            $groups[$page['title']] = [
                $slug . '_title' => ['Page and footer title', $page['title'], 75],
                $slug . '_summary' => ['Summary', $page['summary'], 320],
                $slug . '_body' => ['Policy text', $page['body'], 15000],
                $slug . '_subject' => ['Contact form subject', $page['subject'], 95],
            ];
        }
        $schema = [];
        foreach ($groups as $group => $items) {
            foreach ($items as $name => $field) {
                [$label, $sample, $limit] = $field;
                $type = $field[3] ?? 'text';
                $key = 'jet_web_' . $name;
                $rules = ['nullable', 'string', 'max:' . $limit];
                if ($type === 'email') {
                    $rules[] = 'email:rfc';
                }
                if ($type === 'date') {
                    $rules[] = 'date_format:Y-m-d';
                }
                $schema[$key] = [
                    'key' => $key, 'default' => '', 'data_type' => 1,
                    'validation_rules' => $rules, 'label' => $label,
                    'group' => $group, 'sample' => $sample, 'limit' => $limit,
                    'control' => $type, 'hint' => $field[4] ?? '',
                ];
            }
        }
        return $schema;
    }

    public static function fieldsForPage(?string $page): array
    {
        // Only the nine registered documents have page-specific policy text.
        // Campaign messages also end in "_body" and belong on the homepage.
        $policyBodies = [];
        foreach (self::policies() as $slug => $document) {
            $policyBodies[$slug . '_body'] = $slug;
        }
        $selected = [];
        foreach (self::fields() as $key => $item) {
            $name = substr($key, 8);
            if (str_starts_with($name, 'home_') && $page !== 'home') {
                continue;
            }
            if (isset($policyBodies[$name]) && $policyBodies[$name] !== $page) {
                continue;
            }
            $selected[$key] = $item;
        }
        return $selected;
    }

    // Load public text in a single query, off the main application settings path.
    public static function content(?string $page = null): array
    {
        $selected = self::fieldsForPage($page);
        $values = ConfigurationModel::whereIn('name', array_keys($selected))->pluck('value', 'name');
        $result = [];
        foreach ($selected as $key => $field) {
            $value = trim((string) ($values[$key] ?? ''));
            $result[substr($key, 8)] = $value !== '' ? $value : $field['sample'];
        }
        return $result;
    }
}
