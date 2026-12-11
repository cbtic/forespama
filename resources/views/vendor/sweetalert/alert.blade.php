@if (Session::has('alert.config') || Session::has('alert.delete'))
    @if (config('sweetalert.animation.enabled', config('sweetalert.animation.enable')))
        <link rel="stylesheet" href="{{ config('sweetalert.animation.animatecss', config('sweetalert.animatecss')) }}">
    @endif

    @if (! in_array(config('sweetalert.theme'), ['default', 'light', '', null], true))
        <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-{{ config('sweetalert.theme') }}" rel="stylesheet">
    @endif

    @if (config('sweetalert.always_load_js', config('sweetalert.alwaysLoadJS')) !== true && config('sweetalert.never_load_js', config('sweetalert.neverLoadJS')) !== true)
        <script src="{{ $cdn ?? asset('vendor/sweetalert/sweetalert.all.js') }}"></script>
    @endif
    <script>
        @if (Session::has('alert.delete'))
            @php
                // sweet-alert v8 wraps the payload as {"config": {...}}; older versions stored it bare.
                $swalDelete = json_decode(Session::pull('alert.delete'), true) ?? [];
                $swalDelete = $swalDelete['config'] ?? $swalDelete;
                unset($swalDelete['theme'], $swalDelete['submitTo']);
            @endphp
            document.addEventListener('click', function(event) {
                if (event.target.matches('[data-confirm-delete]')) {
                    event.preventDefault();
                    Swal.fire({!! json_encode($swalDelete) !!}).then(function(result) {
                        if (result.isConfirmed) {
                            var form = document.createElement('form');
                            form.action = event.target.href;
                            form.method = 'POST';
                            form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                }
            });
        @endif

        @if (Session::has('alert.config'))
            @php
                $swalConfig = json_decode(Session::pull('alert.config'), true) ?? [];
                $swalConfig = $swalConfig['config'] ?? $swalConfig;
                unset($swalConfig['theme'], $swalConfig['submitTo']);
            @endphp
            Swal.fire({!! json_encode($swalConfig) !!});
        @endif
    </script>
@endif
