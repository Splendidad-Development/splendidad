@extends('layouts.app')
@push('style')
    <style>
        .policy .table {
            color: inherit;
            background-color: transparent;
            --bs-table-color: inherit;
            --bs-table-bg: transparent;
        }
        .policy .table th,
        .policy .table td {
            color: inherit;
            background-color: transparent;
            border-color: rgba(255, 255, 255, 0.3);
            vertical-align: top;
        }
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
                    <h2 class="text-orange">{{__('DATA PRIVACY POLICY')}}</h2>
                    <hr class="white w-75 mx-auto">
                </div>
                <div class="col-12">
                    <h4 class="circled-title">{{__('Effective Date: 1 December 2026')}}</h4>
                    <p>{{__('This policy explains how SPLENDID handles personal data when you visit our public corporate websites, send an enquiry, sign up for communications or use a public website form. If you apply for a position, register for an event or take part in a client program, we provide a notice specific to that activity where needed.')}}</p>
                </div>
                <div class="col-12">
                    <h5>{{__('Who is responsible for your data')}}</h5>
                    <p><strong>SPLENDID A D S MARKETING CONSULTANCIES LLC</strong> {{__('operates')}} <a href="https://www.splendidad.com/">splendidad.com</a> {{__('and is responsible for the personal data it collects through that website. If a regional affiliate decides how to use data on its own website or for a specific activity, the applicable notice identifies that affiliate and gives its contact details.')}}</p>
                    <p>
                        <strong>{{__('UAE office')}}</strong><br>
                        {{__('Office 2103, Level 21, Al Habtoor Business Tower')}}<br>
                        {{__('The Walk, Marsa Dubai – JBR, P.O. Box 10344')}}<br>
                        {{__('Dubai, United Arab Emirates')}}
                    </p>
                    <p>
                        <strong>{{__('Privacy and data protection enquiries')}}</strong><br>
                        <a href="mailto:privacy@splendidad.com">privacy@splendidad.com</a> · <a href="tel:+97144096899" dir="ltr">+971 4 409 6899</a>
                    </p>
                </div>
                <div class="col-12">
                    <h5>{{__('What we collect and why')}}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>{{__('When you interact with us')}}</th>
                                    <th>{{__('Information used')}}</th>
                                    <th>{{__('Purpose and legal basis')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{__('You visit a website')}}</td>
                                    <td>{{__('Technical information needed to deliver and secure the site, which may include your IP address, browser type, timestamps and page requests.')}}</td>
                                    <td>{{__('We deliver pages and detect errors or abuse. Where local law permits and the required assessment supports it, we rely on our legitimate interest in operating and securing the website. Where that ground is unavailable, we rely on the applicable statutory ground or obtain consent as required.')}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('You contact us or request a proposal')}}</td>
                                    <td>{{__('Your name, email address, company, message and any other details you choose to provide.')}}</td>
                                    <td>{{__('We reply, route your enquiry and follow up on the services you requested. We use data needed for a contract with you or for steps you request before it where local law recognizes that ground. Other enquiries are handled on the basis of a documented legitimate interest where permitted or consent where required.')}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('You register for an event or apply for a position, where offered')}}</td>
                                    <td>{{__('Contact and registration details or application information described in the relevant notice.')}}</td>
                                    <td>{{__('We manage your registration or consider your application on the basis described at collection, such as necessary contractual steps, consent or a legal obligation, as applicable.')}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('You opt in to direct marketing, where offered')}}</td>
                                    <td>{{__('Your contact details, topics of interest, preferences and the record of your choice.')}}</td>
                                    <td>{{__('We use your consent to send the communications you choose. We retain records as needed to respect your preferences and meet applicable legal obligations.')}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('We must respond to a legal request or protect a legal right')}}</td>
                                    <td>{{__('The records necessary for the matter.')}}</td>
                                    <td>{{__('We process relevant information to meet a legal obligation or establish, exercise or defend a claim where permitted by law.')}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p>{{__('We collect the information you provide through forms, emails or calls and technical data generated by your browser or device. We may also receive business contact or registration details from an event organizer or business partner when that party has a lawful basis to share them for the relevant activity. Where a form identifies a required field, we need it to complete the request. Optional fields are your choice.')}}</p>
                    <p>{{__('Keep patient records, medical details, identity documents and payment information out of general website forms. Use the contact channel in the notice for the relevant activity if you need to share sensitive information.')}}</p>
                </div>
                <div class="col-12">
                    <h5>{{__('Cookies and marketing choices')}}</h5>
                    <p>{{__('Our websites may use strictly necessary cookies or similar technologies to deliver pages, keep forms working, protect the site and remember choices. If we use optional analytics or advertising tools, we explain their purpose, provider and duration at the point of choice. Where consent is required, we ask for it before using those tools and provide a way to withdraw it. You can control or delete cookies in your browser. Blocking essential cookies may affect some website features.')}}</p>
                    <p>{{__('You can unsubscribe from marketing using the link or instructions in the message, or by emailing')}} <a href="mailto:privacy@splendidad.com">privacy@splendidad.com</a>. {{__('We may still reply to enquiries and send information needed to administer registrations you request.')}}</p>
                </div>
                <div class="col-12">
                    <h5>{{__('Who receives information')}}</h5>
                    <p>{{__('We provide the relevant information to people who need it to handle the activity. Recipients may include:')}}</p>
                    <ul>
                        <li>{{__('SPLENDID staff and regional affiliates responsible for the enquiry, relationship or registration.')}}</li>
                        <li>{{__('Service providers that host and maintain our websites, deliver email, help manage enquiries or registrations, or provide website security. If optional tools are enabled, the applicable notice explains any additional recipients.')}}</li>
                        <li>{{__('Event organizers, venues or registration providers where they need information to run an event you choose to attend. The event notice explains any sharing specific to that event.')}}</li>
                        <li>{{__('Professional advisers, courts and competent authorities when necessary for a legal obligation, claim or lawful request.')}}</li>
                    </ul>
                </div>
                <div class="col-12">
                    <h5>{{__('International transfers')}}</h5>
                    <p>{{__('Depending on the market your enquiry or registration concerns, it may be handled in the')}} <strong>{{__('United Arab Emirates, Saudi Arabia, Türkiye or Egypt')}}</strong>. {{__('The UAE office may coordinate regional enquiries where needed. We transfer data across borders only when applicable law permits the transfer and any required safeguard or authorization is in place. Where a website feature involves processing in another country, we identify the destination and the applicable transfer basis in the relevant notice where required. Email our privacy team for information about the transfers and safeguards relevant to your data.')}}</p>
                </div>
                <div class="col-12">
                    <h5>{{__('How long we keep information')}}</h5>
                    <p>{{__('These are our standard periods for website records. A specific notice may set a different period for a particular activity. Where a law requires longer retention or a record is needed for a dispute, investigation or legal claim, we retain the necessary information for that purpose.')}}</p>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>{{__('Record')}}</th>
                                    <th>{{__('Standard retention')}}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{__('Routine website operational and security logs')}}</td>
                                    <td>{{__('Up to 90 days from collection. We may keep relevant entries longer to investigate a specific incident.')}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('General enquiries and proposal requests that do not become client engagements')}}</td>
                                    <td>{{__('Up to 12 months after the last relevant communication.')}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('Routine website event registrations')}}</td>
                                    <td>{{__('Up to 12 months after the event, unless the event notice or a legal requirement specifies a different period.')}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('Recruitment and client engagement records')}}</td>
                                    <td>{{__('The retention period or criteria in the applicable recruitment or client notice.')}}</td>
                                </tr>
                                <tr>
                                    <td>{{__('Marketing preferences and consent records')}}</td>
                                    <td>{{__('We keep subscription details while you are subscribed and retain the minimum preference record needed to honor an opt-out. We keep consent evidence for the applicable statutory or claims period. In Egypt, we retain direct marketing consent records for three years from the last marketing communication as required by law.')}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p>{{__('When retention ends, we delete, destroy or anonymize the information. We use safeguards appropriate to the information and its risks.')}}</p>
                </div>
                <div class="col-12">
                    <h5>{{__('Your rights')}}</h5>
                    <p>{{__('Email')}} <a href="mailto:privacy@splendidad.com">privacy@splendidad.com</a> {{__('or call')}} <a href="tel:+97144096899" dir="ltr">+971 4 409 6899</a>. {{__('Tell us which website or activity your request concerns. We may ask for information needed to verify your identity. The rights available to you depend on applicable law and can include information about processing, access or a copy, correction, deletion, restriction, objection, portability, withdrawal of consent and a complaint to the appropriate authority.')}}</p>
                    <ul>
                        <li><strong>{{__('United Arab Emirates.')}}</strong> {{__('Where the federal Personal Data Protection Law applies, you may ask about processing purposes, recipient categories, cross-border safeguards, storage criteria and relevant automated decisions. You may complain to the competent UAE data protection authority.')}}</li>
                        <li><strong>{{__('Saudi Arabia.')}}</strong> {{__('You may ask to be informed of the purpose and legal basis, access your data, obtain a readable copy, request correction, completion, updating or destruction as allowed by law, and withdraw consent. You may lodge a complaint with the Saudi Data and Artificial Intelligence Authority through its')}} <a href="https://dgp.sdaia.gov.sa/wps/portal/pdp/services/ReportsComplaints/" target="_blank" rel="noopener">{{__('reports and complaints service')}}</a>.</li>
                        <li><strong>{{__('Türkiye.')}}</strong> {{__('See the Turkish notice below for Article 11 rights and the formal application procedure.')}}</li>
                        <li><strong>{{__('Egypt.')}}</strong> {{__('See the Arabic notice below for your rights and the complaint route to the Personal Data Protection Center.')}}</li>
                    </ul>
                    <p>{{__('We post the current version at the')}} <a href="https://www.splendidad.com/Data-Privacy-Policy">{{__('Privacy Policy page')}}</a> {{__('and provide additional notice about material changes where required.')}}</p>
                </div>
                <div class="col-12" lang="tr">
                    <h5>{{__('Türkiye Kişisel Verilerin İşlenmesine İlişkin Aydınlatma Metni')}}</h5>
                    <p><strong>{{__('Yürürlük tarihi')}}</strong> {{__('1 Aralık 2026')}}</p>
                    <p>{{__('Bu metin, SPLENDID’in kamuya açık kurumsal internet sitesini ziyaret ettiğinizde veya bizimle iletişime geçtiğinizde kişisel verilerinizin nasıl işlendiğini açıklar.')}}</p>
                    <p>
                        <strong>{{__('Veri sorumlusu')}}</strong><br>
                        SPLENDID A D S MARKETING CONSULTANCIES LLC<br>
                        {{__('Office 2103, Level 21, Al Habtoor Business Tower, The Walk, Marsa Dubai – JBR, P.O. Box 10344, Dubai, Birleşik Arap Emirlikleri')}}<br>
                        <a href="mailto:privacy@splendidad.com">privacy@splendidad.com</a> · <a href="tel:+97144096899" dir="ltr">+971 4 409 6899</a>
                    </p>
                    <p>{{__('Yerel bir SPLENDID kuruluşu belirli bir internet sitesi veya faaliyet kapsamında veri sorumlusu ise kuruluşun kimliği ve iletişim bilgileri ilgili aydınlatma metninde belirtilir.')}}</p>

                    <h6>{{__('Toplama yöntemi, amaçlar ve hukuki sebepler')}}</h6>
                    <ul>
                        <li>{{__('Tarayıcınızdan veya cihazınızdan otomatik olarak alınan IP adresi, tarayıcı türü, istek zamanı ve sayfa istekleri gibi teknik veriler sitenin çalışması ve güvenliği için kullanılır. İşlemenin zorunlu olduğu ve temel hak ve özgürlüklerinize zarar vermediği durumlarda hukuki sebep, 6698 sayılı Kanun’un 5/2-f maddesindeki veri sorumlusunun meşru menfaatidir.')}}</li>
                        <li>{{__('Form, e-posta veya telefon yoluyla ilettiğiniz ad, iletişim, iş yeri ve mesaj bilgileri talebinizi yanıtlamak için işlenir. Talebiniz bir sözleşmenin kurulması veya ifasıyla doğrudan ilgili ve işleme zorunlu ise 5/2-c maddesi uygulanır. Diğer taleplerde, gerekli olduğu ve haklarınıza zarar vermediği durumlarda 5/2-f maddesi uygulanır.')}}</li>
                        <li>{{__('Etkinlik veya iş başvurularında işleme şartı ilgili formdaki aydınlatma metninde belirtilir. İsteğe bağlı pazarlama veya çerez işlemleri açık rıza gerektiriyorsa bu rıza, aydınlatma metninden ayrı olarak alınır ve geri çekilebilir.')}}</li>
                    </ul>

                    <h6>{{__('Alıcılar, aktarım ve saklama')}}</h6>
                    <p>{{__('İlgili veriler, talebin karşılanması için yetkili SPLENDID ekipleriyle, internet sitesi barındırma, e-posta veya güvenlik hizmeti sağlayıcılarıyla, gerektiğinde etkinlik organizatörleriyle ve yasal dayanak bulunduğunda yetkili makamlarla paylaşılabilir. Bölgesel talepler, konusuna göre Birleşik Arap Emirlikleri, Suudi Arabistan, Türkiye veya Mısır’da ele alınabilir. Yurt dışı aktarımları için 6698 sayılı Kanun’un 9. maddesindeki şartlar uygulanır. İlgili bildirimde gerektiğinde ülke, aktarım amacı ve hukuki mekanizma açıklanır. Teknik kayıtlar olağan durumlarda en fazla 90 gün, sözleşmeye dönüşmeyen talepler ve olağan etkinlik kayıtları ise sırasıyla son ilgili iletişimden veya etkinlikten sonra en fazla 12 ay saklanır. Yasal yükümlülükler ve belirli uyuşmazlıklar için gereken kayıtlar daha uzun süre tutulabilir.')}}</p>

                    <h6>{{__('Haklarınız ve başvuru')}}</h6>
                    <p>{{__('6698 sayılı Kanun’un 11. maddesindeki haklarınız için Türkçe başvurunuzu yukarıdaki adrese yazılı olarak veya mevzuatta kabul edilen elektronik başvuru yöntemlerinden biriyle gönderebilirsiniz. Örneğin, daha önce bize bildirdiğiniz ve sistemimizde kayıtlı olan e-posta adresinizi kullanabilirsiniz. Genel gizlilik soruları için')}} <a href="mailto:privacy@splendidad.com">privacy@splendidad.com</a> {{__('adresine yazabilirsiniz. Başvurunuz en geç 30 gün içinde sonuçlandırılır. Kanun’un 14. maddesindeki koşullara göre Kişisel Verileri Koruma Kuruluna şikâyette bulunabilirsiniz.')}}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')

@endpush