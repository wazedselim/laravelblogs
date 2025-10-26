
    <!-- Core JS -->
    <script src="{{asset('backend/vendor/libs/jquery/jquery.js')}}"></script>
    <script src="{{asset('backend/vendor/libs/popper/popper.js')}}"></script>
    <script src="{{asset('backend/vendor/js/bootstrap.js')}}"></script>
    <script src="{{asset('backend/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
    <script src="{{asset('backend/vendor/js/menu.js')}}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{asset('backend/vendor/libs/apex-charts/apexcharts.js')}}"></script>

    <!-- Main JS -->
    <script src="{{asset('backend/js/main.js')}}"></script>

    <!-- Place this tag before closing body tag for github widget button. -->
    {{-- <script async defer src="https://buttons.github.io/buttons.js')}}"></script> --}}

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf/notyf.min.css">
    <script src="https://cdn.jsdelivr.net/npm/notyf/notyf.min.js"></script>
    <script>
        // Make Notyf global
        window.notyf = new Notyf({
            duration: 5000,
            position: { x: 'right', y: 'top' }
        });
    </script>

    @if(session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            notyf.success(@json(session('success')));
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            notyf.error(@json(session('error')));
        });
    </script>
    @endif
