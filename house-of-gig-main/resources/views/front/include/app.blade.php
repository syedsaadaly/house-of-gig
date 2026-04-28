<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- ALL CSS LIBRARY -->
    <link rel="stylesheet" href="{{ asset('front/css/all.min.css') }}" />

    <!-- CUSTOM STYLESHEET -->
    <link rel="stylesheet" href="{{ asset('front/css/custom.min.css') }}" />

    <!-- RESPONSIVE STYLESHEET -->
    <link rel="stylesheet" href="{{ asset('front/css/responsive.css') }}" />
    <link rel="icon" href="{{ asset('front/images/logo.webp') }}" />
</head>

<!-- MOUSE CURSOR -->
<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>

@include('front.include.header')

@yield('content')


@include('front.include.footer')

<!-- !FOOTER -->

<!-- ALL JS LIBRARIES -->
<script src="{{ asset('front/js/all.min.js') }}"></script>

<!-- CUSTOM JS -->
<script src="{{ asset('front/js/custom.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '{{ session('error') }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true
        });
    @endif

    @if ($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            html: `<ul style="text-align:left;">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>`,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true
        });
    @endif

});
</script>

@stack('scripts')

</body>

</html>
