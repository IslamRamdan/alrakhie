<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الرخي العالمية - تواصل معنا</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/Screenshot 2025-11-20 002318.png') }}">

    <!-- تنسيقات خاصة بالصفحة -->
    <style>
        /* لضمان عرض الجزء الرئيسي أسفل الهيدر مباشرة */
        #gallery-page-content {
            padding-top: 100px;
        }

        /* تنسيق الشبكة لصفحة المعرض (مطابق لتنسيق Gallery في CSS الأصلي) */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            display: block;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.5s ease-in-out;
        }

        .gallery-item:hover img {
            transform: scale(1.08);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 51, 78, 0.7);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.3rem;
            font-weight: 700;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
            text-align: center;
            padding: 20px;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
    </style>
</head>

<body>

    <header id="main-header">
        <div class="container header-content">
            <div class="logo">
                <img src="images/Screenshot 2025-11-20 002318.png" alt="" style="width: 60%" />
            </div>
            <nav id="main-nav">
                <a href="/" class="active">
                    <span class="lang-ar">الرئيسية</span>
                    <span class="lang-en">home</span>
                    <span class="lang-de">Startseite</span>
                </a>
                <a href="{{ route('about') }}" style="white-space: nowrap;">
                    <span class="lang-ar">عن الشركة</span>
                    <span class="lang-en">About</span>
                    <span class="lang-de">Über uns</span>
                </a>
                <a href="{{ route('achievements') }}">
                    <span class="lang-ar">الانجازات</span>
                    <span class="lang-en">achievements</span>
                    <span class="lang-de">Erfolge</span>
                </a>
                <a href="{{ route('gallery') }}">
                    <span class="lang-ar">المعرض</span>
                    <span class="lang-en">Gallery</span>
                    <span class="lang-de">Galerie</span>
                </a>
                <a href="{{ route('certificates') }}">
                    <span class="lang-ar">الشهادات</span>
                    <span class="lang-en">Certificates</span>
                    <span class="lang-de">Zertifikate</span>
                </a>
                <a href="/#services">
                    <span class="lang-ar">خدماتنا</span>
                    <span class="lang-en">services</span>
                    <span class="lang-de">Dienstleistungen</span>
                </a>
                <a href="{{ route('contact-form') }}" class="cta-button">
                    <span class="lang-ar">تواصل معنا</span>
                    <span class="lang-en">contact Us</span>
                    <span class="lang-de">Kontakt</span>
                </a>
                <div class="language-switcher">
                    <button id="lang-toggle" data-lang="en">English</button>
                </div>
            </nav>
            <button class="menu-toggle" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <section id="contact-form" class="section-padding">
        <div class="container">
            <h2 class="section-title">
                <span class="lang-ar">تواصل معنا</span>
                <span class="lang-en inline-display">Contact Us</span>
                <span class="lang-de inline-display">Kontaktieren Sie uns</span>
            </h2>

            <div class="contact-layout-grid">

                <div class="contact-form-box">
                    <h3>
                        <span class="lang-ar">أرسل لنا رسالة</span>
                        <span class="lang-en inline-display">Send Us a Message</span>
                        <span class="lang-de inline-display">Senden Sie uns eine Nachricht</span>
                    </h3>
                    <form action="https://formspree.io/f/xvgzloww" method="POST" id="main-contact-form">
                        <div class="form-group">
                            <!-- أضفنا name="اسم العميل" لكي يظهر لك في الإيميل هكذا -->
                            <input type="text" id="name" name="اسم العميل" required placeholder=" " />
                            <label for="name">
                                <span class="lang-ar">الاسم الكامل</span>
                                <span class="lang-en inline-display">Full Name</span>
                                <span class="lang-de inline-display">Vollständiger Name</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <input type="email" id="email" name="بريد العميل" required placeholder=" " />
                            <label for="email">
                                <span class="lang-ar">البريد الإلكتروني</span>
                                <span class="lang-en inline-display">Email Address</span>
                                <span class="lang-de inline-display">E-Mail-Adresse</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <input type="tel" id="phone" name="رقم الهاتف" placeholder=" " />
                            <label for="phone">
                                <span class="lang-ar">رقم الهاتف (اختياري)</span>
                                <span class="lang-en inline-display">Phone Number (Optional)</span>
                                <span class="lang-de inline-display">Telefonnummer (Optional)</span>
                            </label>
                        </div>
                        <div class="form-group">
                            <textarea id="message" name="محتوى الرسالة" rows="5" required placeholder=" "></textarea>
                            <label for="message">
                                <span class="lang-ar">رسالتك</span>
                                <span class="lang-en inline-display">Your Message</span>
                                <span class="lang-de inline-display">Ihre Nachricht</span>
                            </label>
                        </div>
                        <button type="submit" class="primary-button form-submit-btn">
                            <span class="lang-ar">إرسال الرسالة</span>
                            <span class="lang-en inline-display">Send Message</span>
                            <span class="lang-de inline-display">Nachricht senden</span>
                        </button>
                    </form>
                </div>

                <div class="contact-details-box">

                    <h3>
                        <span class="lang-ar">تفاصيل الاتصال والموقع</span>
                        <span class="lang-en inline-display">Contact Details & Location</span>
                        <span class="lang-de inline-display">Kontaktdaten & Standort</span>
                    </h3>

                    <div class="detail-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div class="detail-text">
                            <strong>
                                <span class="lang-ar">العنوان:</span>
                                <span class="lang-en inline-display">Address:</span>
                                <span class="lang-de inline-display">Adresse:</span>
                            </strong>
                            <p>
                                @if (!empty($video->title_ar))
                                    <span class="lang-ar">{{ $video->title_ar }}</span>
                                @endif

                                @if (!empty($video->title_en))
                                    <span class="lang-en inline-display">{{ $video->title_en }}</span>
                                @endif

                                @if (!empty($video->title_de))
                                    <span class="lang-de inline-display">{{ $video->title_de }}</span>
                                @endif
                            </p>

                        </div>
                    </div>

                    <div class="detail-item">
                        <i class="fas fa-phone-alt"></i>
                        <div class="detail-text">
                            <strong>
                                <span class="lang-ar">الهواتف:</span>
                                <span class="lang-en inline-display">Mobile Phone:</span>
                                <span class="lang-de inline-display">Mobiltelefon:</span>
                            </strong>
                            @if (!empty($video->phone1))
                                <p><a href="tel:{{ preg_replace('/\D/', '', $video->phone1) }}"
                                        dir="ltr">{{ $video->phone1 }}</a></p>
                            @endif

                            @if (!empty($video->phone2))
                                <p><a href="tel:{{ preg_replace('/\D/', '', $video->phone2) }}"
                                        dir="ltr">{{ $video->phone2 }}</a></p>
                            @endif

                            @if (!empty($video->phone3))
                                <p><a href="tel:{{ preg_replace('/\D/', '', $video->phone3) }}"
                                        dir="ltr">{{ $video->phone3 }}</a></p>
                            @endif

                            @if (!empty($video->phone4))
                                <p><a href="tel:{{ preg_replace('/\D/', '', $video->phone4) }}"
                                        dir="ltr">{{ $video->phone4 }}</a></p>
                            @endif

                        </div>
                    </div>

                    <div class="detail-item">
                        <i class="fas fa-envelope"></i>
                        <div class="detail-text">
                            <strong>
                                <span class="lang-ar">البريد الإلكتروني:</span>
                                <span class="lang-en inline-display">Email:</span>
                                <span class="lang-de inline-display">E-Mail:</span>
                            </strong>
                            @if (!empty($video->email1))
                                <p>
                                    <a href="mailto:{{ $video->email1 }}">{{ $video->email1 }}</a>
                                </p>
                            @endif

                            @if (!empty($video->email2))
                                <p>
                                    <a href="mailto:{{ $video->email2 }}">{{ $video->email2 }}</a>
                                </p>
                            @endif

                        </div>
                    </div>

                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3822.459950119293!2d32.5487739!3d15.4215714!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x16893699b6f8497d%3A0xc49d0150970a0429!2sSafola%20Company%20Sudan!5e0!3m2!1sen!2seg!4v1684999999999!5m2!1sen!2seg"
                            width="100%" height="250" style="border:0;" allowfullscreen=""
                            loading="lazy"></iframe>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-- 5. قسم عملائنا (Our Clients) -->
    <section id="clients" class="section-padding">
        <div class="container">
            <h2 class="section-title">
                <span class="lang-ar">شركاء النجاح</span>
                <span class="lang-en inline-display">Our Clients</span>
                <span class="lang-de inline-display">Unsere Kunden</span>
            </h2>
            <div class="clients-grid">
                @foreach ($partners as $partner)
                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="Client Logo" class="client-logo" />
                @endforeach
            </div>
        </div>
    </section>

    <footer id="contact-footer">
        <div class="container footer-grid">

            <div class="footer-col footer-contact">
                <h4>
                    <span class="lang-ar">معلومات الاتصال</span>
                    <span class="lang-en inline-display">Contact Info</span>
                    <span class="lang-de inline-display">Kontaktinfo</span>
                </h4>
                <div class="contact-block">
                    <strong>
                        <i class="fas fa-map-marker-alt"></i>
                        <span class="lang-ar">المقر الرئيسي:</span>
                        <span class="lang-en inline-display">Headquarters:</span>
                        <span class="lang-de inline-display">Hauptsitz:</span>
                    </strong>
                    <p>
                        @if (!empty($video->title_ar))
                            <span class="lang-ar">{{ $video->title_ar }}</span>
                        @endif

                        @if (!empty($video->title_en))
                            <span class="lang-en inline-display">{{ $video->title_en }}</span>
                        @endif

                        @if (!empty($video->title_de))
                            <span class="lang-de inline-display">{{ $video->title_de }}</span>
                        @endif
                    </p>
                    <p>
                        <a href="{{ route('contact-form') }}" class="view-details-link">
                            <span class="lang-ar">عرض التفاصيل الكاملة</span>
                            <span class="lang-en inline-display">View Full Details</span>
                            <span class="lang-de inline-display">Alle Details anzeigen</span>
                        </a>
                    </p>
                </div>

                @if (!empty($video->whatsapp_number))
                    <div class="contact-block">
                        <strong>
                            <i class="fab fa-whatsapp"></i>
                            <span class="lang-ar">واتساب:</span>
                            <span class="lang-en inline-display">WhatsApp (Egypt):</span>
                            <span class="lang-de inline-display">WhatsApp (Ägypten):</span>
                        </strong>
                        <p>
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $video->whatsapp_number) }}"
                                dir="ltr">
                                {{ $video->whatsapp_number }}
                            </a>
                        </p>
                    </div>
                @endif

                <div class="contact-block">
                    <strong>
                        <i class="fas fa-envelope"></i>
                        <span class="lang-ar">البريد الإلكتروني:</span>
                        <span class="lang-en inline-display">Email:</span>
                        <span class="lang-de inline-display">E-Mail:</span>
                    </strong>
                    @if (!empty($video->email1))
                        <p>
                            <a href="mailto:{{ $video->email1 }}">{{ $video->email1 }}</a>
                        </p>
                    @endif

                    @if (!empty($video->email2))
                        <p>
                            <a href="mailto:{{ $video->email2 }}">{{ $video->email2 }}</a>
                        </p>
                    @endif
                </div>
            </div>

            <div class="footer-col footer-links">
                <h4>
                    <span class="lang-ar">روابط سريعة</span>
                    <span class="lang-en inline-display">Quick Links</span>
                    <span class="lang-de inline-display">Schnelllinks</span>
                </h4>
                <ul>
                    <li>
                        <a href="/#about">
                            <span class="lang-ar">عن الشركة</span>
                            <span class="lang-en inline-display">About Us</span>
                            <span class="lang-de inline-display">Über uns</span>
                        </a>
                    </li>
                    <li>
                        <a href="/#services">
                            <span class="lang-ar">خدماتنا</span>
                            <span class="lang-en inline-display">Services</span>
                            <span class="lang-de inline-display">Dienstleistungen</span>
                        </a>
                    </li>
                    <li>
                        <a href="/#recent-news">
                            <span class="lang-ar">الأخبار</span>
                            <span class="lang-en inline-display">News</span>
                            <span class="lang-de inline-display">Nachrichten</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="footer-col footer-social">
                <h4>
                    <span class="lang-ar">تابعنا وتواصل معنا</span>
                    <span class="lang-en inline-display">Follow & Connect</span>
                    <span class="lang-de inline-display">Folgen & Verbinden</span>
                </h4>
                <p>
                    <span class="lang-ar">تابع جديدنا وعروضنا الخاصة على صفحاتنا الاجتماعية.</span>
                    <span class="lang-en inline-display">Stay updated with our latest offers and projects on social
                        media.</span>
                    <span class="lang-de inline-display">Bleiben Sie über unsere neuesten Angebote und Projekte auf den
                        sozialen Medien auf dem Laufenden.</span>
                </p>
                <div class="social-icons">
                    <a href="https://www.facebook.com/share/1CDMniWRSy/" target="_blank" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/alrakhie.international?igsh=ZGs0N3E0b2NvMWpw" target="_blank"
                        aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </div>

        </div>
        <div class="copyright">
            <div class="container">
                <p>
                    <span class="lang-ar">&copy; 2025 جميع الحقوق محفوظة لشركة الرخي العالمية المحدودة.</span>
                    <span class="lang-en inline-display">&copy; 2025 All Rights Reserved to Al Raki International
                        Ltd.</span>
                    <span class="lang-de inline-display">&copy; 2025 Alle Rechte vorbehalten für Al Raki International
                        Ltd.</span>
                </p>
                <p class="design-credit">
                    <span class="lang-ar">
                        تصميم وبرمجة بواسطة
                        <a href="https://www.facebook.com/profile.php?id=100090592885243&mibextid=ZbWKwL"
                            target="_blank">
                            <strong class="credit-link">GMTWEB</strong>
                        </a>
                    </span>
                    <span class="lang-en inline-display">
                        Design and programming by
                        <a href="https://www.facebook.com/profile.php?id=100090592885243&mibextid=ZbWKwL"
                            target="_blank">
                            <strong class="credit-link">GMTWEB</strong>
                        </a>
                    </span>
                    <span class="lang-de inline-display">
                        Design und Programmierung von
                        <a href="https://www.facebook.com/profile.php?id=100090592885243&mibextid=ZbWKwL"
                            target="_blank">
                            <strong class="credit-link">GMTWEB</strong>
                        </a>
                    </span>
                </p>
            </div>
        </div>
    </footer>
    <div id="quick-contact-mobile">
        <a href="tel:+249918201681" class="quick-btn phone-btn" aria-label="اتصل الآن: 00249918201681">
            <i class="fas fa-phone-alt"></i>
        </a>

        <a href="https://wa.me/201123494527" target="_blank" class="quick-btn whatsapp-btn" aria-label="واتساب">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
