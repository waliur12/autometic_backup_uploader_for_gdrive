
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Backup Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .stat-card {
            border-left: 4px solid;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .border-left-primary { border-left-color: #4e73df !important; }
        .border-left-success { border-left-color: #1cc88a !important; }
        .border-left-warning { border-left-color: #f6c23e !important; }
        .border-left-danger { border-left-color: #e74a3b !important; }
        .text-primary { color: #4e73df !important; }
        .text-success { color: #1cc88a !important; }
        .text-warning { color: #f6c23e !important; }
        .text-danger { color: #e74a3b !important; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="fas fa-database"></i> Sticker Backup System
            </span>
            <a href="{{ route('backup.search') }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-search"></i> Advanced Search
            </a>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stat-card border-left-primary shadow h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Backups</div>
                                <div class="h4 mb-0 fw-bold">{{ number_format($stats['total']) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-database fa-2x text-primary opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card stat-card border-left-success shadow h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs fw-bold text-success text-uppercase mb-1">Uploaded</div>
                                <div class="h4 mb-0 fw-bold">{{ number_format($stats['uploaded']) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-success opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card stat-card border-left-warning shadow h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs fw-bold text-warning text-uppercase mb-1">Pending</div>
                                <div class="h4 mb-0 fw-bold">{{ number_format($stats['pending']) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x text-warning opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card stat-card border-left-danger shadow h-100">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col">
                                <div class="text-xs fw-bold text-danger text-uppercase mb-1">Failed</div>
                                <div class="h4 mb-0 fw-bold">{{ number_format($stats['failed']) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-exclamation-circle fa-2x text-danger opacity-25"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Bar -->
        @if($stats['total'] > 0)
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="fas fa-chart-line"></i> Backup Progress</h6>
                        @php
                            $completed = $stats['uploaded'] + $stats['verified'];
                            $percentage = round(($completed / $stats['total']) * 100, 2);
                        @endphp
                        <div class="progress" style="height: 30px;">
                            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated"
                                 role="progressbar"
                                 style="width: {{ $percentage }}%"
                                 aria-valuenow="{{ $percentage }}"
                                 aria-valuemin="0"
                                 aria-valuemax="100">
                                {{ $percentage }}% Complete ({{ number_format($completed) }} / {{ number_format($stats['total']) }})
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Storage & Actions -->
        <div class="row mb-4">
            @if($storageStats)
            <div class="col-md-6 mb-3">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="fas fa-hdd"></i> Storage Usage</h6>
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td>Total Original Size:</td>
                                <td class="text-end"><strong>{{ formatBytes($storageStats->total_original_size) }}</strong></td>
                            </tr>
                            <tr>
                                <td>Total Encrypted Size:</td>
                                <td class="text-end"><strong>{{ formatBytes($storageStats->total_encrypted_size) }}</strong></td>
                            </tr>
                            <tr>
                                <td>Encryption Overhead:</td>
                                <td class="text-end">
                                    @php
                                        $overhead = $storageStats->total_encrypted_size - $storageStats->total_original_size;
                                        $overheadPercent = $storageStats->total_original_size > 0
                                            ? round(($overhead / $storageStats->total_original_size) * 100, 2)
                                            : 0;
                                    @endphp
                                    <strong>{{ formatBytes($overhead) }} ({{ $overheadPercent }}%)</strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <div class="col-md-6 mb-3">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="fas fa-bolt"></i> Quick Actions</h6>
                        <button class="btn btn-primary w-100 mb-2" onclick="triggerQueue()">
                            <i class="fas fa-list"></i> Populate Backup Queue
                        </button>
                        <button class="btn btn-success w-100 mb-2" onclick="triggerProcess()">
                            <i class="fas fa-play"></i> Process Pending Backups
                        </button>
                        @if($retryableCount > 0)
                        <button class="btn btn-warning w-100" onclick="retryFailed()">
                            <i class="fas fa-redo"></i> Retry Failed ({{ number_format($retryableCount) }})
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Backups -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 fw-bold text-primary"><i class="fas fa-history"></i> Recent Backups</h6>
                        <a href="{{ route('backup.search') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-search"></i> Advanced Search
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Type</th>
                                        <th>Filename</th>
                                        <th>Size</th>
                                        <th>Status</th>
                                        <th>Updated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentBackups as $backup)
                                    <tr>
                                        <td>{{ $backup->id }}</td>
                                        <td><span class="badge bg-secondary">{{ $backup->source_type }}</span></td>
                                        <td><small>{{ Str::limit($backup->filename, 40) }}</small></td>
                                        <td>{{ formatBytes($backup->file_size) }}</td>
                                        <td>{!! statusBadge($backup->status) !!}</td>
                                        <td>{{ $backup->updated_at->diffForHumans() }}</td>
                                        <td>
                                            <a href="{{ route('backup.show', $backup->id) }}" class="btn btn-sm btn-info" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if(in_array($backup->status, ['uploaded', 'verified']))
                                            <button class="btn btn-sm btn-success" onclick="restoreBackup({{ $backup->id }})" title="Restore">
                                                <i class="fas fa-download"></i>
                                            </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                            No backups found. Click "Populate Backup Queue" to start.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function triggerQueue() {
        if (!confirm('Populate backup queue from collection and stickers tables?')) return;

        const btn = event.target;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

        fetch('{{ route('backup.trigger-queue') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Queue populated successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Request failed: ' + error);
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-list"></i> Populate Backup Queue';
        });
    }

    function triggerProcess() {
        if (!confirm('Process pending backups? This may take several minutes.')) return;

        const batchSize = prompt('Enter batch size:', '100');
        if (!batchSize) return;

        const btn = event.target;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';

        fetch('{{ route('backup.trigger-process') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ batch_size: parseInt(batchSize) })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Backup process completed!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            alert('Request failed: ' + error);
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-play"></i> Process Pending Backups';
        });
    }

    function retryFailed() {
        if (!confirm('Reset all retryable failed backups to pending?')) return;

        fetch('{{ route('backup.retry-failed') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => alert('Request failed: ' + error));
    }

    function restoreBackup(id) {
        if (!confirm('Restore this backup to its original location?')) return;

        fetch(`/backup/${id}/restore`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Backup restored successfully!');
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => alert('Request failed: ' + error));
    }

    // Auto-refresh stats every 30 seconds
    setInterval(() => {
        fetch('{{ route('backup.api-stats') }}')
            .then(response => response.json())
            .then(data => {
                console.log('Stats updated:', data);
            });
    }, 30000);
    </script>
</body>
</html>

@php
function formatBytes($bytes) {
    if ($bytes === null || $bytes === 0) return 'N/A';
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    $bytes /= (1 << (10 * $pow));
    return round($bytes, 2) . ' ' . $units[$pow];
}

function statusBadge($status) {
    $badges = [
        'pending' => 'secondary',
        'downloading' => 'info',
        'downloaded' => 'info',
        'encrypting' => 'info',
        'encrypted' => 'info',
        'uploading' => 'warning',
        'uploaded' => 'success',
        'verified' => 'success',
        'restored' => 'primary',
        'failed' => 'danger',
    ];
    $color = $badges[$status] ?? 'secondary';
    return "<span class='badge bg-{$color}'>{$status}</span>";
}
@endphp
