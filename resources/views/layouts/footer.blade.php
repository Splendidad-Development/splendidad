<footer>
    <div class="main-footer">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-6 centered flex-column">
                    <img src="{{asset('web/img/Splendid-logo-white.png')}}" class="footer-logo" alt="Splendid">
                    <ul class="nav social-links w-100 d-none">
                        <li class="nav-item">
                            <a href="https://www.facebook.com" class="nav-link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20.667" height="37.286" viewBox="0 0 20.667 37.286">
                                    <path id="Icon_awesome-facebook-f" data-name="Icon awesome-facebook-f" d="M19.52,20.13l.994-6.476H14.3V9.45c0-1.772.868-3.5,3.651-3.5h2.825V.438A34.452,34.452,0,0,0,15.761,0C10.643,0,7.3,3.1,7.3,8.717v4.936H1.609V20.13H7.3V35.786h7V20.13Z" transform="translate(-0.859 0.75)" fill="none" stroke="#fff" stroke-width="1.5"/>
                                </svg>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="https://twitter.com" class="nav-link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="34.5" height="28.695" viewBox="0 0 34.5 28.695">
                                    <path id="Icon_feather-twitter" data-name="Icon feather-twitter" d="M34.5,4.5a16.35,16.35,0,0,1-4.71,2.3A6.72,6.72,0,0,0,18,11.295v1.5A15.99,15.99,0,0,1,4.5,6s-6,13.5,7.5,19.5a17.46,17.46,0,0,1-10.5,3c13.5,7.5,30,0,30-17.25a6.75,6.75,0,0,0-.12-1.245A11.58,11.58,0,0,0,34.5,4.5Z" transform="translate(-0.75 -3.629)" fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"/>
                                </svg>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="https://www.linkedin.com" class="nav-link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="33" height="33" viewBox="0 0 33 33">
                                    <path id="Icon_awesome-linkedin-in" data-name="Icon awesome-linkedin-in" d="M7.051,31.5H.52V10.469H7.051ZM3.782,7.6A3.8,3.8,0,1,1,7.564,3.783,3.814,3.814,0,0,1,3.782,7.6ZM31.493,31.5H24.976V21.262c0-2.44-.049-5.569-3.4-5.569-3.4,0-3.916,2.651-3.916,5.393V31.5H11.142V10.469h6.263v2.869H17.5a6.862,6.862,0,0,1,6.179-3.4c6.609,0,7.824,4.352,7.824,10.005V31.5Z" transform="translate(0.75 0.75)" fill="none" stroke="#fff" stroke-width="1.5"/>
                                </svg>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="https://www.linkedin.com" class="nav-link">
                                <svg xmlns="http://www.w3.org/2000/svg" width="29.966" height="28.252" viewBox="0 0 29.966 28.252">
                                    <path id="Icon_awesome-snapchat-ghost" data-name="Icon awesome-snapchat-ghost" d="M28.394,22.051c-.29.676-1.514,1.172-3.744,1.518a10.425,10.425,0,0,0-.362,1.332.644.644,0,0,1-.674.493H23.6c-.522,0-1.067-.24-2.159-.24A4.4,4.4,0,0,0,18.311,26.3,6.26,6.26,0,0,1,14.2,27.821a6.384,6.384,0,0,1-4.05-1.523A4.394,4.394,0,0,0,7.02,25.154a20.994,20.994,0,0,0-2.159.262.66.66,0,0,1-.69-.5,10.3,10.3,0,0,0-.363-1.341C2.659,23.394.067,22.942,0,21.785a.591.591,0,0,1,.493-.615c3.868-.637,5.61-4.608,5.682-4.776l.013-.029a1.263,1.263,0,0,0,.137-1.042c-.281-.661-1.494-.9-2-1.1C3,13.7,2.821,13.1,2.9,12.694a1.431,1.431,0,0,1,1.834-.859,3.181,3.181,0,0,0,1.309.35,1.134,1.134,0,0,0,.554-.121c-.114-2-.395-4.852.316-6.446a7.573,7.573,0,0,1,7.03-4.536l.562,0a7.52,7.52,0,0,1,7.044,4.538c.71,1.592.431,4.435.317,6.448a1.089,1.089,0,0,0,.478.119,3.32,3.32,0,0,0,1.227-.348,1.5,1.5,0,0,1,1.138,0h0a1.154,1.154,0,0,1,.866.993c.01.542-.474,1.01-1.438,1.391-.118.046-.261.092-.413.14-.545.173-1.367.434-1.591.96a1.262,1.262,0,0,0,.137,1.042c0,.009.009.019.013.029.072.168,1.813,4.139,5.682,4.776A.607.607,0,0,1,28.394,22.051Z" transform="translate(0.752 -0.328)" fill="none" stroke="#fff" stroke-width="1.5"/>
                                </svg>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-12 col-lg-6">
                    <h6 class="footer-title">
                        {{__('Important links')}}
                    </h6>
                    <ul class="nav d-block two-columns">
                        <li class="nav-item">
                            <a  {{Route::currentRouteName() == 'home' ?  'href=#about' : 'href='.route('home').'#about'}} class="nav-link">
                                {{__('About us')}}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a {{Route::currentRouteName() == 'home' ?  'href=#services' : 'href='.route('home').'#services'}} class="nav-link">
                                {{__('Services')}}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a {{Route::currentRouteName() == 'home' ?  'href=#clients' : 'href='.route('home').'#clients'}} class="nav-link">
                                {{__('Clients')}}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="https://hr.forms.splendidvault.site/" target="_blank" rel="noopener">
                                {{__('Join us')}}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link"  href="{{route('contact')}}">
                                {{__('Contact us')}}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('abc_policy')}}" class="nav-link">
                                {{__('ABC Policy')}}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('terms_and_conditions')}}" class="nav-link">
                                {{__('Terms & Conditions')}}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('safty_policy')}}" class="nav-link">
                                {{__('Work Health & Safety')}}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('data_privacy')}}" class="nav-link">
                                {{__('Data Privacy Policy')}}
                            </a>
                        </li> 
                        <li class="nav-item">
                            <a href="{{route('Sustainability')}}" class="nav-link">
                                {{__('Sustainability')}}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{route('blueprint')}}" class="nav-link">
                                {{__('Corporate Blueprint')}}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="copyrights">
        <div class="container">
            <div class="centered">
                <p class="mb-0">
                    ©2026 <a href="{{route('home')}}" style="text-transform: uppercase;">SPLENDID ADS</a>.
                    , {{__('All Rights Reserved')}}
                </p>
            </div>
        </div>
    </div>
    
</footer>