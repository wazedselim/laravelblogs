<!doctype html>

<html
  lang="en"
  class="layout-menu-fixed layout-compact"
  data-assets-path="../"
  data-template="vertical-menu-template-free">

  {{-- load header --}}
  @include('dashboard.components.header')

  <body>

    {{-- load content --}}

    @yield('content')

    {{-- load content --}}


    {{-- load footer --}}
    @include('dashboard.components.footer')


  </body>
</html>
