<!DOCTYPE html>
<html lang="en">
<head>
     <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','G-L6WQH4QCFJ');</script>
    <!-- End Google Tag Manager -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="og:title" content="SPLENDID ADS Group">
    <meta name="og:description" content="PASSION - DESIRE - PERSISTENCE - COMMITMENT">
    <meta property="og:image" content="{{asset('web/img/new-logo.png')}}">
    <meta property="og:url" content="https://splendidad.com/">
    <link rel="shortcut icon" href="{{ asset('web/img/fav.ico') }}" type="image/x-icon">
    <title>{{__('SPLENDID ADS GROUP')}}</title>
    <script src="https://kit.fontawesome.com/83b211ed4a.js" crossorigin="anonymous"></script>
    <!-- STYLE -->

    {{-- @if(session()->get('locale') == 'en') @else @endif --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="{{asset('web/bootstrap-5.3.0-dist/css/bootstrap.min.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('web/css/general.css') }}">
    <link rel="stylesheet" href="{{ asset('web/css/style.css') }}">
    <link rel="stylesheet" href="{{asset('web/css/alert.css')}}">
    @stack('style')
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
        crossorigin="anonymous"></script>
        <script src="{{asset('web/bootstrap-5.3.0-dist/js/bootstrap.min.js')}}"></script>
    <script src="https://kit.fontawesome.com/83b211ed4a.js" crossorigin="anonymous"></script>
    @stack('scripts')
    <script>
        
        $(document).ready(() => {
            if ($(window).scrollTop() < 50) {
                $('.navbar').removeClass('scrolled');
            }else{
                $('.navbar').addClass('scrolled');
            }
            $(window).scroll(function () {
                if ($(this).scrollTop() > 50) {
                    $('.navbar').addClass('scrolled')
                } else {
                    $('.navbar').removeClass('scrolled')
                }
            })
        })
    </script>
</head>
<body>
    @include('layouts.navbar')
    @yield('content')
    @include('layouts.footer')
    <script src="{{asset('web/js/alert.js')}}"></script>
    @if(session()->has('message'))
        <script>
            Alert.success('One of our team will get back to you soon!','Success',{displayDuration: 3000, pos: 'bottom'})
        </script>
    @endif
</body>
</html>