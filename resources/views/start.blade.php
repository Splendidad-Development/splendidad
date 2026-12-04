@extends('layouts.app')
@push('style')
    <style>
        body{
            overflow-x: hidden; 
        }
        .login-section{
            background-image: url('{{ asset("web/img/intro-img.png") }}');
            background-position: center;
            background-size: cover;
            height: 100vh;
            width: 100vw;
        }
        .login-btn{
            position: absolute;
            bottom: 2%;
            left: 50%;
            transform: translateX(-50%);
            background-color: #0096D8;
            color: white;
            padding: 10px 40px;
            border-radius: 25px;
            min-width: 150px;
        }
        .logo{
            position: absolute;
            bottom: 2%;
            right: 5%;
        }
        video{
            height: 100%;
        }
        #video-container{
            background-color: #000000d9;
        }
        #video-container video{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
        }
        @media(max-width: 800px){
            .login-section{
                min-height: 100vh;
            }
            .login-btn{
                bottom: 7%;
            }
            video{
                height: unset;
                width: 100%;
            }
        }
    </style>
@endpush
@section('content')
    <section class="login-section">
        <button type="button" class="btn login-btn">
            Start the event
        </button>
        <img class="logo" src="{{ asset('web/img/astrazeneca-logo.png') }}" alt="">
        <div class="w-100 h-100" id="video-container">
            <video>
                <source src="{{ asset('web/img/v.mp4') }}" type="video/mp4">
                <source src="{{ asset('web/img/v.mp4') }}" type="video/ogg">
                Your browser does not support the video tag.
            </video>
        </div>
    </section>
    
    
@endsection
@push('scripts')
    <script>
        $( document ).ready(function() {
            $('#video-container').hide();

            $('.login-btn').on('click', function(){
                $('.login-btn').fadeOut();
                $('.logo').fadeOut();
                $('#video-container').fadeIn('slow');
                $('#video-container video').get(0).play();
                $('#video-container video').on("ended", function(){
                    //window.location.href="https://www.google.com";
                });
            });
        });
    </script>
@endpush
