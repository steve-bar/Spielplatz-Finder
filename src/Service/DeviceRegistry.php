<?php

namespace App\Service;

use Symfony\Component\Cache\Adapter\AdapterInterface;

class DeviceRegistry
{
    public function __construct(
        private readonly AdapterInterface $cache
    ) {}

    public function registerDevice(string $deviceId, array $metadata = []): void
    {
        $item = $this->cache->getItem('device_' . $deviceId);
        $item->set(array_merge($metadata, [
            'last_seen' => new \DateTime(),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null
        ]));
        $item->expiresAfter(86400 * 30); // 30 days
        $this->cache->save($item);
    }

    public function isDeviceBlocked(string $deviceId): bool
    {
        $item = $this->cache->getItem('blocked_device_' . $deviceId);
        return $item->isHit();
    }
}
