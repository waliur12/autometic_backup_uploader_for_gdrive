<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\EncryptedBackupService;
use App\Models\StickerPack;
use Illuminate\Support\Facades\Cache;

class BackupManagerComponent extends Component
{
    public $selectedPacks = [];
    public $isRunning = false;
    public $progress = [];
    public $googleDriveFolderId = null;

    protected $backupService;

    public function mount()
    {
        $this->backupService = new EncryptedBackupService();
    }

    /**
     * Start backup process for selected packs
     */
    public function startBackup()
    {
        $this->validate([
            'selectedPacks' => 'required|array|min:1',
        ]);

        $this->isRunning = true;

        // Dispatch job for each pack
        foreach ($this->selectedPacks as $packId) {
            \App\Jobs\BackupStickerPackJob::dispatch($packId, $this->googleDriveFolderId);
        }

        session()->flash('message', 'Backup started for ' . count($this->selectedPacks) . ' pack(s)');
    }

    /**
     * Check progress for all selected packs
     */
    public function checkProgress()
    {
        $this->progress = [];

        foreach ($this->selectedPacks as $packId) {
            $this->progress[$packId] = $this->backupService->getProgress($packId);
        }

        // Check if all are completed
        $allCompleted = true;
        foreach ($this->progress as $status) {
            if ($status['status'] !== 'completed') {
                $allCompleted = false;
                break;
            }
        }

        if ($allCompleted && $this->isRunning) {
            $this->isRunning = false;
            session()->flash('message', 'All backups completed successfully!');
        }
    }

    /**
     * Get progress percentage for a pack
     */
    public function getProgressPercentage($packId)
    {
        $progress = $this->progress[$packId] ?? null;

        if (!$progress || !isset($progress['total']) || $progress['total'] == 0) {
            return 0;
        }

        return round(($progress['processed'] / $progress['total']) * 100);
    }

    public function render()
    {
        $packs = StickerPack::all();

        return view('livewire.backup-manager-component', [
            'packs' => $packs
        ]);
    }
}
