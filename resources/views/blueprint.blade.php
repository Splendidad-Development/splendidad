@extends('layouts.app')
@push('style')
    <style>

    </style>
@endpush
@section('content')
    <section class="policy">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="text-white">
                        {{__('SPLENDID MARKETING AGENCY')}}
                    </h1>
                    <h2 class="text-orange">{{__('CORPORATE BLUEPRINT')}}</h2>
                    <hr class="white w-75 mx-auto">
                </div>
                <div class="col-12">
                    <p>{{__('SPLENDID A D S MARKETING CONSULTANCIES LLC is a Dubai-based marketing and communications consultancy. Our regional network serves clients across the United Arab Emirates, Saudi Arabia, Türkiye and Egypt. We work across marketing strategy, creative and advertising, digital communications and events, including healthcare communications.')}}</p>
                </div>
                <div class="col-12">
                    <h4 class="circled-title">{{__('United Arab Emirates')}}</h4>
                    <p>
                        <strong>{{__('Dubai office · SPLENDID A D S MARKETING CONSULTANCIES LLC')}}</strong><br>
                        {{__('Office 2103, Level 21, Al Habtoor Business Tower')}}<br>
                        {{__('The Walk, Marsa Dubai – JBR')}}<br>
                        {{__('P.O. Box 29805, Dubai, United Arab Emirates')}}
                    </p>
                    <p><a href="tel:+97144096899" dir="ltr">+971 4 409 6899</a> · {{__('Fax')}} <span dir="ltr">+971 4 431 7027</span> · <a href="mailto:splendid.uae@splendidad.com">splendid.uae@splendidad.com</a></p>
                </div>
                <div class="col-12">
                    <h4 class="circled-title">{{__('Saudi Arabia')}}</h4>
                    <p>
                        <strong>{{__('Jeddah')}}</strong><br>
                        {{__('Level 7, Al Murjanah Tower, Prince Sultan Road')}}<br>
                        {{__('P.O. Box 10113, Jeddah 21433, Saudi Arabia')}}
                    </p>
                    <p><a href="tel:+966126017642" dir="ltr">+966 12 601 7642</a> · {{__('Fax')}} <span dir="ltr">+966 12 6984 947</span></p>
                    <p>
                        <strong>{{__('Riyadh')}}</strong><br>
                        {{__('Building S4, Business Front, Airport Road')}}<br>
                        {{__('P.O. Box 22080, Riyadh 13413, Saudi Arabia')}}
                    </p>
                    <p><a href="tel:+966118274147" dir="ltr">+966 11 827 4147</a></p>
                </div>
                <div class="col-12">
                    <h4 class="circled-title">{{__('Türkiye')}}</h4>
                    <p lang="tr">
                        <strong>{{__('İstanbul')}}</strong><br>
                        {{__('Nişantaşı Orjin Binası, 5., 6. ve 8. katlar')}}<br>
                        {{__('Abdi İpekçi Caddesi, Nişantaşı')}}<br>
                        {{__('34367 İstanbul, Türkiye')}}
                    </p>
                    <p><a href="tel:+902123739600" dir="ltr">+90 212 373 9600</a></p>
                </div>
                <div class="col-12">
                    <h4 class="circled-title">{{__('Egypt')}}</h4>
                    <p>
                        <strong>{{__('Cairo')}}</strong><br>
                        {{__('Offices B14–B15, Level 3, Trivium Business Complex')}}<br>
                        {{__('North 90 Street, Fifth Settlement, New Cairo, Egypt')}}
                    </p>
                </div>
                <div class="col-12">
                    <h4 class="circled-title">{{__('General enquiries')}}</h4>
                    <p>{{__('For business enquiries or help reaching a regional office, email')}} <a href="mailto:info@splendidad.com">info@splendidad.com</a>.</p>
                    <p>{{__('For questions about your personal data, see our')}} <a href="{{route('data_privacy')}}">{{__('Privacy Policy')}}</a>.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')

@endpush
