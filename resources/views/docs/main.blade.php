<!doctype html>
<html lang="en">
@include('docs.partials.header')

<body data-spy="scroll" data-target=".navbar" data-offset="51">

    <div class="container-fluid">

        <div class="row">

            <!-- Sidebar Start -->
            @include('docs.partials.sidebar')
            <!-- Sidebar End -->

            <!-- Hero Start -->
            {{-- <div class="container-fluid bg-primary py-5 mb-5">
        <div class="row py-5">
            <div class="col-12 text-center">
                <h1 class="display-1 fw-bold text-white mb-4">
                    <i class="fa fa-code me-2"></i>Tally
                </h1>
                <h3 class="fw-bold text-white mb-3">
                    Bootstrap 5 Documentation Template
                </h3>
                <h5 class="fw-bold text-white mb-3">
                    Designed by
                    <a class="text-white" href="https://htmlcodex.com">HTML Codex</a>
                </h5>
            </div>
        </div>
    </div> --}}
            <!-- Hero End -->

            <!-- Section Start -->
            @yield('content')
            <!-- Section End -->

            <!-- Back to Top -->
        </div>
    </div>
    <a href="#" class="btn btn-lg btn-primary rounded back-to-top"><i class="fa fa-arrow-up"></i></a>
    <!-- JavaScript Libraries -->
    @include('docs.partials.script')
</body>

</html>
