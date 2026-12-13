<nav class="navbar navbar-expand-md fixed-top container" id="navigation">
    <div class="container">
        <a class="navbar-brand" href="{{route('home')}}">
            {{-- <img src="{{asset('web/img/splendid-logo-white.png')}}" alt="" /> --}}
            <div class="logo-container"></div>
        </a>
        <button class="btn navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav-menu">
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="nav-menu">
            <ul class="navbar-nav ms-lg-auto">
                <li class="nav-item">
                    <a class="nav-link" {{Route::currentRouteName() == 'home' ?  'href=#about' : 'href='.route('home').'#about'}} >
                        {{__('About us')}}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" {{Route::currentRouteName() == 'home' ?  'href=#services' : 'href='.route('home').'#services'}}>
                        {{__('Services')}}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" {{Route::currentRouteName() == 'home' ?  'href=#clients' : 'href='.route('home').'#clients'}}>
                        {{__('Clients')}}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="https://hr.forms.splendidvault.site/" target="_blank" rel="noopener">
                        {{__('Join us')}}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{route('contact')}}">
                        {{__('Contact us')}}
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<!-- The Modal -->
<div class="modal" id="join-modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
    
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title text-white">
                    <span class="text-orange">{{__('Join')}}</span> {{__('us')}}
                </h4>
                <h5 class="text-white mb-0">{{__('APPLY THE FORM OR SEND YOUR C.V. ON THIS MAIL')}}</h5>
                <a href="mailto:career@splendidad.com" class="text-white">career@splendidad.com</a>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
    
            <!-- Modal body -->
            <div class="modal-body mt-5">
                <form action="{{route('career-form')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="name">
                                    {{__('Your name')}}
                                </label>
                                <input required name="name" type="text" class="form-control" placeholder="{{__('Your name')}}">
                                @error('name')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="email">
                                    {{__('Email')}}
                                </label>
                                <input required name="email" type="text" class="form-control" placeholder="{{__('Please write your email')}}">
                                @error('email')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="phone">
                                    {{__('Phone Number')}}
                                </label>
                                <input required name="phone" type="text" class="form-control" placeholder="{{__('Please write your phone number')}}">
                                @error('phone')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="position">
                                    {{__('Applying for')}}
                                </label>
                                <input required name="position" type="text" class="form-control" placeholder="{{__('The position you are applying for')}}">
                                @error('position')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="country">
                                    {{__('Country')}}
                                </label>
                                <input required name="country" type="text" class="form-control" placeholder="{{__('Your country')}}">
                                @error('country')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="city">
                                    {{__('City')}}
                                </label>
                                <input required name="city" type="text" class="form-control" placeholder="{{__('Your city')}}">
                                @error('city')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-filled w-50 mx-auto" type="submit">
                                {{__('Apply')}}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
    
        </div>
    </div>
</div>


<div class="modal" id="contact-modal">
    <div class="modal-dialog modal-xl d-flex">
        <div class="modal-content me-5">
            <div class="modal-header">
                <h4 class="modal-title text-white mb-5">
                    <span class="text-orange">{{__('Say')}}</span> {{__('Hello')}}
                </h4>
            </div>
            <div class="modal-body">
                <div class="phones-container">
                    
                    <p>
                        <strong>{{__('UAE')}}</strong>: <a href="tel:+97144096899">+971 4 409 6899</a>
                    </p>
                    <p>
                        <strong>{{__('KSA')}}</strong>: <a href="tel:+966126017642">+966 12 601 7642</a>
                    </p>
                    <p>
                        <strong>{{__('Egypt')}}</strong>: <a href="tel:+20223067380">+20 2 230 67380</a> / <a href="tel:+202230 67379">+20 2 230 67379</a> 
                    </p>
                    <p>
                        <strong>{{__('Email')}}</strong>: <a href="mailto:info@splendidad.com">info@splendidad.com</a>
                    </p>
                </div>
                <div class="branches">
                    <div class="branche">
                        <h5 class="title">
                            {{__('United Kingdom')}}
                        </h5>
                        <p class="address">
                            {{__('116 Maidstone Road Chatham ME4 6DQ Registration number 11129823')}}
                        </p>
                    </div>
                    <div class="branche">
                        <h5 class="title">
                            {{__('United Arab Emirates')}}
                        </h5>
                        <p class="address">
                            {{__('Office 2317, Level 23, Boulevard Plaza Tower 2, Sheikh Mohamed Bin Rashed Boulevard, Downtown, Dubai, United Arab Emirates')}}
                        </p>
                    </div>
                    <div class="branche">
                        <h5 class="title">
                            {{__('EGYPT')}}
                        </h5>
                        <p class="address">
                            {{__('level 3, Trivium Business Complex, 5th Settlement, North 90 St. New Cairo I Office B14-B15, Cairo, Egypt')}}
                        </p>
                    </div>
                    <div class="branche">
                        <h5 class="title">
                            {{__('Saudi Arabia - Jeddah')}}
                        </h5>
                        <p class="address">
                            {{__('Level 7 Al Murjanah Tower Prince Sultan St, Ar Rawdah Corner of Prince Sultan St. and Alkayyal St. PO Box 10113 Jeddah 21433, KSA')}}
                        </p>
                    </div>
                    <div class="branche">
                        <h5 class="title">
                            {{__('Saudi Arabia - Riyadh Branch')}}
                        </h5>
                        <p class="address">
                            {{__('Ground Floor, Levels 1 & 2, Building S4, Roshn Business Front, Airport Road, P.O Box 22080, Riyadh 13413, Saudi Arabia')}}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-content" style="min-width: 60%">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title text-white">
                    <span class="text-orange">{{__('Contact')}}</span> {{__('us')}}
                </h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
    
            <!-- Modal body -->
            <div class="modal-body mt-5">
                <form action="{{route('contact-form')}}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="name">
                                    {{__('Your name')}}
                                </label>
                                <input required name="name" type="text" class="form-control" placeholder="{{__('Your name')}}">
                                @error('name')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="email">
                                    {{__('Email')}}
                                </label>
                                <input required name="email" type="text" class="form-control" placeholder="{{__('Please write your email')}}">
                                @error('email')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="phone">
                                    {{__('Phone Number')}}
                                </label>
                                <input required name="phone" type="tel" class="form-control" placeholder="{{__('Please write your phone number')}}">
                                @error('phone')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="company">
                                    {{__('Your company')}}
                                </label>
                                <input required name="company" type="text" class="form-control" placeholder="{{__('Please write your company name')}}">
                                @error('company')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="country">
                                    {{__('Country')}}
                                </label>
                                <input required name="country" type="text" class="form-control" placeholder="{{__('Your country')}}">
                                @error('country')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label for="city">
                                    {{__('City')}}
                                </label>
                                <input required name="city" type="text" class="form-control" placeholder="{{__('Your city')}}">
                                @error('city')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="message">
                                    {{__('Message')}}
                                </label>
                                <textarea name="message" name="message" rows="5" type="text" class="form-control" placeholder="{{__('Write your message here')}}..."></textarea>
                                @error('message')
                                    <span>{{$message}}</span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <p class="small text-white-50 mb-3">
                                {{__('SPLENDID uses the details you submit to respond and direct your enquiry to the right team. Keep patient information, payment details and confidential files out of this form.')}}
                                {{__('Read our')}} <a href="{{route('data_privacy')}}" class="text-orange">{{__('Privacy Policy')}}</a>.
                            </p>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-filled w-50 mx-auto" type="submit">
                                {{__('Send')}}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
    
        </div>
    </div>
</div>