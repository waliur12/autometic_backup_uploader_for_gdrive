<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Encrypted Backup to Google Drive</h2>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <div class="mb-4">
        <label class="block text-sm font-medium mb-2">Google Drive Folder ID (optional)</label>
        <input type="text" wire:model="googleDriveFolderId"
               class="border rounded px-3 py-2 w-full"
               placeholder="Leave empty for root folder">
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium mb-2">Select Sticker Packs to Backup</label>
        <div class="space-y-2">
            @foreach($packs as $pack)
                <label class="flex items-center">
                    <input type="checkbox" wire:model="selectedPacks" value="{{ $pack->id }}"
                           class="mr-2" @if($isRunning) disabled @endif>
                    <span>{{ $pack->name }} (ID: {{ $pack->id }})</span>
                </label>
            @endforeach
        </div>
    </div>

    <button wire:click="startBackup"
            @if($isRunning) disabled @endif
            class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 disabled:bg-gray-400">
        {{ $isRunning ? 'Backup Running...' : 'Start Backup' }}
    </button>

    @if($isRunning)
        <button wire:click="checkProgress"
                class="ml-2 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Refresh Progress
        </button>
    @endif

    @if(!empty($progress))
        <div class="mt-6">
            <h3 class="text-xl font-semibold mb-3">Backup Progress</h3>
            @foreach($progress as $packId => $status)
                <div class="mb-4 p-4 border rounded">
                    <div class="flex justify-between mb-2">
                        <span class="font-medium">Pack ID: {{ $packId }}</span>
                        <span class="text-sm">
                            Status:
                            <span class="font-semibold
                                @if($status['status'] === 'completed') text-green-600
                                @elseif($status['status'] === 'failed') text-red-600
                                @else text-blue-600
                                @endif">
                                {{ ucfirst($status['status']) }}
                            </span>
                        </span>
                    </div>

                    @if(isset($status['total']))
                        <div class="mb-2">
                            <div class="bg-gray-200 rounded-full h-4">
                                <div class="bg-blue-500 h-4 rounded-full"
                                     style="width: {{ $this->getProgressPercentage($packId) }}%"></div>
                            </div>
                            <div class="text-sm mt-1">
                                {{ $status['processed'] ?? 0 }} / {{ $status['total'] }} files
                                ({{ $this->getProgressPercentage($packId) }}%)
                            </div>
                        </div>
                    @endif

                    @if(isset($status['current_file']))
                        <div class="text-sm text-gray-600">
                            Current: {{ $status['current_file'] }}
                        </div>
                    @endif

                    @if(isset($status['error']))
                        <div class="text-sm text-red-600 mt-2">
                            Error: {{ $status['error'] }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <script>
        @if($isRunning)
            setInterval(() => {
                @this.call('checkProgress');
            }, 5000);
        @endif
    </script>
</div>
