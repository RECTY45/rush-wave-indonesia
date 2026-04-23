@push('styles')
    <style>
        .spin-animation {
            display: inline-block;
            animation: spin 1s linear infinite;
            font-size: 2.5rem;
            font-weight: bold;
        }

        @keyframes spin {
            100% {
                transform: rotate(360deg);
            }
        }
    </style>
@endpush

<div class="d-print-none">
    <div style="z-index: 9999; position: fixed; bottom: 20px; right: 20px;"
        class="d-flex flex-column align-items-end gap-2">

        <div class="btn btn-blue" id="loading-indicator" wire:loading.delay>
            <i class="las la-sync-alt spin-animation"></i>
        </div>

        <span class="btn btn-red" id="loading-indicator" wire:offline>
            <i class="fs-1 las la-plane p-2"></i> Anda sedang offline.
        </span>
    </div>

    @if (session('alert'))
        @php
            $alert = session('alert');
            $_type = isset($type) ? $type : ($alert['type'] ?? 'info');
            $_message = isset($message) ? $message : ($alert['message'] ?? '');
            $_detail = isset($detail) ? $detail : ($alert['detail'] ?? '');
            $_icon = isset($icon) ? $icon : ($alert['icon'] ?? ($_type == 'success' ? 'check' : ($_type == 'danger' ? 'exclamation-circle' : 'info-circle')));
        @endphp
        <div class="alert alert-{{ $_type }} alert-dismissible bg-white" role="alert">
            <div class="d-flex">
                <div class="me-3">
                    <h1 class="text-{{ $_type }} las la-{{ $_icon }}"></h1>
                </div>

                <div>
                    <h4 class="alert-title">{{ $_message }}</h4>
                    <div class="text-muted">{{ $_detail }}</div>
                </div>
            </div>

            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
    @endif
</div>
