<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Demo: Dashboard - Analytics | Sneat - Bootstrap Dashboard FREE</title>
    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{asset('backend/img/favicon/favicon.ico')}}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet" />

    <link rel="stylesheet" href="{{asset('backend/vendor/fonts/iconify-icons.css')}}" />

    <!-- Core CSS -->
    <!-- build:css vendor/css/theme.css  -->

    <link rel="stylesheet" href="{{asset('backend/vendor/css/core.css')}}" rel="stylesheet" />
    <link rel="stylesheet" href="{{asset('backend/css/demo.css')}}" rel="stylesheet" />

    <!-- Vendors CSS -->

    <link rel="stylesheet" href="{{asset('backend/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" rel="stylesheet" />

    <!-- endbuild -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css" integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{asset('backend/vendor/libs/apex-charts/apex-charts.css')}}" rel="stylesheet" />

    <!-- Page CSS -->
    @if (in_array(Route::currentRouteName(), ['login', 'register']))
        <link rel="stylesheet" href="{{asset('backend/vendor/css/pages/page-auth.css')}}">
    @endif

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
    axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    if (token) axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
    </script>


    <!-- Helpers -->
    <script src="{{asset('backend/vendor/js/helpers.js')}}"></script>
    <script src="{{asset('backend/js/config.js')}}"></script>
    <script src="{{asset('backend/js/admin.js')}}"></script>

    {{-- @vite(['resources/js/admin.js']) --}}
  </head>
