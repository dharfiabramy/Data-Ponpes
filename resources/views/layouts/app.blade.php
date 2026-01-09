<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pondok Pesantren</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        :root{ --primary: #198754; --muted:#6c757d; }
        body { font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; background:#f8faf9; }
        .brand { color:var(--primary); font-weight:600 }
        .bg-primary-custom { background: var(--primary); color:#fff }
        .btn-primary, .btn-success { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover, .btn-success:hover { background:#157347; border-color:#146c43 }
        .breadcrumb .nav-link { color: var(--muted); }
        .card-header.bg-primary-custom { background: var(--primary) !important; color: #fff; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                @include('layouts.sidebar')
            </div>

            <!-- Konten Utama -->
            <div class="col-md-9 py-4">

                <!-- Toast container (top-right) -->
                <div aria-live="polite" aria-atomic="true" class="position-relative">
                    <div id="toast-container" class="position-fixed top-0 end-0 p-3" style="z-index:1080"></div>
                </div>

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Show session flash messages as toast
        (function() {
            function showToast(title, message, type = 'success') {
                const toastContainer = document.getElementById('toast-container');
                if (!toastContainer) return;
                const toastId = 'toast-' + Date.now();
                const bg = type === 'success' ? 'bg-success text-white' : 'bg-danger text-white';
                const toastHtml = `
                    <div id="${toastId}" class="toast ${bg}" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body text-white">
                                <strong>${title}</strong><div>${message}</div>
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>`;
                toastContainer.insertAdjacentHTML('beforeend', toastHtml);
                const t = new bootstrap.Toast(document.getElementById(toastId), { delay: 4000 });
                t.show();
            }

            @if(session('success'))
                showToast('Sukses', `{!! addslashes(session('success')) !!}`, 'success');
            @endif
            @if(session('error'))
                showToast('Error', `{!! addslashes(session('error')) !!}`, 'error');
            @endif
        })();

        // Listen for toast events dispatched from Livewire components
        window.addEventListener('toast', function(e){
            try {
                const d = e.detail || {};
                showToast(d.title || 'Info', d.message || '', d.type || 'success');
            } catch (err) {
                console.warn('toast event error', err);
            }
        });
    </script>

    {{-- Stack for page-specific scripts --}}
    @stack('scripts')
</body>
</html>
