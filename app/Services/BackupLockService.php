<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class BackupLockService
{
    private const LOCK_TIMEOUT = 900; // 15 minutes

    public function acquire(string $lockName): bool
    {
        try {
            // Clean up stale locks first
            $this->releaseStale($lockName);

            // Try to acquire lock
            $inserted = DB::table('backup_locks')->insert([
                'lock_name' => $lockName,
                'locked_at' => now(),
                'locked_by' => $this->getProcessIdentifier(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $inserted;
        } catch (\Exception $e) {
            // Lock already exists
            return false;
        }
    }

    public function release(string $lockName): bool
    {
        return DB::table('backup_locks')
            ->where('lock_name', $lockName)
            ->delete() > 0;
    }

    public function isLocked(string $lockName): bool
    {
        $lock = DB::table('backup_locks')
            ->where('lock_name', $lockName)
            ->first();

        if (!$lock) {
            return false;
        }

        // Check if lock is stale
        $lockedAt = \Carbon\Carbon::parse($lock->locked_at);
        if ($lockedAt->addSeconds(self::LOCK_TIMEOUT)->isPast()) {
            // Lock is stale, release it
            $this->release($lockName);
            return false;
        }

        return true;
    }

    private function releaseStale(string $lockName): void
    {
        $cutoff = now()->subSeconds(self::LOCK_TIMEOUT);

        DB::table('backup_locks')
            ->where('lock_name', $lockName)
            ->where('locked_at', '<', $cutoff)
            ->delete();
    }

    private function getProcessIdentifier(): string
    {
        return gethostname() . ':' . getmypid();
    }
}
