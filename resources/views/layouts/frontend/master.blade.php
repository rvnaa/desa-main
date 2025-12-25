<!DOCTYPE html>
<html lang="id">

@include('includes.frontend.head')

<body>
    <!--====== Preloader Start ======-->
    <div id="preloader">
        <div class="loader-cubes">
            <div class="loader-cube1 loader-cube"></div>
            <div class="loader-cube2 loader-cube"></div>
            <div class="loader-cube4 loader-cube"></div>
            <div class="loader-cube3 loader-cube"></div>
        </div>
    </div>
    <!--====== Preloader End ======-->

    <!--====== Header Part Start ======-->
    @include('includes.frontend.navbar')
    <!--====== Header Part End ======-->

    @yield('content')

    <!--====== Footer PART START ======-->
    @include('includes.frontend.footer')
    <!--====== Footer PART ENDS ======-->

    @include('includes.frontend.scripts')
</body>

</html>