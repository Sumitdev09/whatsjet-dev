<?php

namespace App\Support;

use Illuminate\Foundation\Application;
use Illuminate\Session\DatabaseSessionHandler;
use Illuminate\Session\FileSessionHandler;

/**
 * A single preview instance can keep encrypted guest sessions locally. Once
 * signed in, the normal database handler keeps the session across restarts.
 */
final class PreviewSessionHandler extends DatabaseSessionHandler
{
    private FileSessionHandler $guest;

    public function __construct(Application $app)
    {
        $config = $app['config']['session'];
        parent::__construct($app['db']->connection($config['connection']), $config['table'], $config['lifetime'], $app);
        $this->guest = new FileSessionHandler($app['files'], $config['files'], $config['lifetime']);
    }

    public function read($sessionId): string|false
    {
        if (!$this->container['request']->cookies->has($this->container['config']['session.cookie'])) {
            return '';
        }

        $local = $this->guest->read($sessionId);
        return $local !== '' && $local !== false ? $local : parent::read($sessionId);
    }

    public function write($sessionId, $data): bool
    {
        if (!$this->exists && $this->userId() === null) {
            return $this->guest->write($sessionId, $data);
        }

        $this->guest->destroy($sessionId);
        return parent::write($sessionId, $data);
    }

    public function destroy($sessionId): bool
    {
        $this->guest->destroy($sessionId);
        return parent::destroy($sessionId);
    }

    public function gc($lifetime): int
    {
        return $this->guest->gc($lifetime) + ($this->exists ? parent::gc($lifetime) : 0);
    }
}
