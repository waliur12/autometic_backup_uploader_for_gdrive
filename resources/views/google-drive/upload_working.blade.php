<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Drive Backup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Google Drive Backup</h3>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                        @endif

                        <div class="mb-3">
                            <a href="{{ route('google-drive.test') }}" class="btn btn-info" target="_blank">
                                Test Google Drive Connection
                            </a>
                        </div>

                        <form id="backupForm">
                            <div class="mb-3">
                                <label for="file_path" class="form-label">File Path or URL</label>
                                <input type="text" class="form-control" id="file_path" name="file_path" required>
                                <div class="form-text">Enter the local path to the file (e.g., public/images/photo.jpg)
                                    or a URL (e.g., https://example.com/image.jpg)</div>
                            </div>

                            <div class="mb-3">
                                <label for="file_name" class="form-label">File Name</label>
                                <input type="text" class="form-control" id="file_name" name="file_name" required>
                                <div class="form-text">Enter the name for the file in Google Drive (e.g., photo.jpg)
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success">Backup File</button>
                        </form>

                        <div id="result" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('backupForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = {};
            
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }

            fetch('/api/google-drive/backup', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                const resultDiv = document.getElementById('result');

                if (result.error) {
                    resultDiv.innerHTML = `<div class="alert alert-danger">${result.error}</div>`;
                } else {
                    resultDiv.innerHTML = `
                        <div class="alert alert-success">
                            <p>File backed up successfully!</p>
                            <p>File ID: ${result.file_id}</p>
                            <p>IV: ${result.iv}</p>
                            <button class="btn btn-primary btn-sm" onclick="downloadFile('${result.file_id}', '${result.iv}')">
                                Download and Decrypt
                            </button>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('result').innerHTML = `<div class="alert alert-danger">An error occurred</div>`;
            });
        });

        function downloadFile(fileId, iv) {
            fetch('/api/google-drive/download', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ file_id: fileId, iv: iv })
            })
            .then(response => response.blob())
            .then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'decrypted_file';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while downloading the file');
            });
        }
    </script>
</body>

</html>
