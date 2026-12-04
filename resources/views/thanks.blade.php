@extends('layouts.app')
@push('style')
    <style>
        
    </style>
@endpush
@push('scripts')
    
@endpush
@section('content')
    <section class="login-section d-flex align-items-center justify-content-center">
        <div class="container h-100">
            
            <div class="row h-100 d-flex justify-content-center align-items-center">
                <div class="col-12 col-lg-10 h-100">
                    <div class="box-shadow pt-5 text-center">
                        <div class="p-5">
                            <img src="{{asset('web/img/check.png')}}" class="" alt="">
                            <h1 class="text-center my-4">
                                {{__('Successfully registered')}}
                            </h1>
                        </div>
                        <a href="{{route('index')}}" class="btn login-btn d-flex align-items-center justify-content-center">
                            <i class="fas fa-check mr-2"></i>
                            {{__('Restart')}}
                        </a>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

    
@endsection
@push('scripts')
    
@endpush
