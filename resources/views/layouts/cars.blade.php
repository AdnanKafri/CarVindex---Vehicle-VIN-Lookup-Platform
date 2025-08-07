<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" type="image/x-icon" href="/images/WEB TOP LOGO-01.png">


    <!-- SEO Meta Tags -->
    <title>{{ $metaTitle ?? 'CarVindex' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Search for vehicle details using VIN number.' }}">
    <meta name="keywords"
        content="{{ trim(($metaKeywords ?? '') . ', VIN search, vehicle history, damaged cars, salvage cars, accident report, VIN decoder, VIN check, VIN lookup, car history report, wrecked vehicles, totaled cars, stolen car check, odometer fraud, lemon cars, auction vehicles, title status, car inspection, vehicle condition, free VIN check, Carfax alternative, AutoCheck alternative', ', ') }}">
    <meta name="author" content="Your Company Name">
    <meta name="author" content="Your Company Name">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="{{ $metaTitle ?? 'CarVindex' }}">
    <meta property="og:description" content="{{ $metaDescription ?? 'Search for vehicle details using VIN number.' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $metaImage ?? asset('images/WEB TOP LOGO-01.png') }}">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Preload Critical Resources -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
        as="style">
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        as="style">
    <link rel="preload" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap"
        as="font" crossorigin>

    <!-- External Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet">
    <link href="css/cars.css" rel="stylesheet">

    <!-- Swiper CSS -->
    <link href="https://unpkg.com/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- External Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.0/mdb.min.js"></script>
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    @if (!empty($schemaJson))
        <script type="application/ld+json">
        {!! $schemaJson !!}
    </script>
    @endif
</head>

<body>

    <!-- الترويسة -->
    <header class="header fade-in">
        <div class="container">
            <div class="nav">
                <a href="{{ url('/') }}" class="logo">
                    <img src="{{ asset('images/TOP LIFT LOGO-01.png') }}" alt="CarVindex Logo" class="logo-img">
                </a>
                <div class="hamburger" onclick="toggleMenu()">
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
                <ul id="navMenu">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('about') }}">About</a></li>
                    <li><a href="{{ url('contact') }}">Contact</a></li>
                    <li><a href="{{ url('soon') }}">Coming Soon</a></li>
                    <li><a href="{{ url('terms') }}">Terms</a></li>
                    <!-- روابط الوصول السريع -->
                    <li>
                        <a href="https://wa.me/رقم_الهاتف" target="_blank" class="social-icon">
                            <i class="fab fa-whatsapp"></i> <!-- أيقونة واتساب -->
                        </a>
                    </li>
                    <li>
                        <a href="https://t.me/اسم_المستخدم" target="_blank" class="social-icon">
                            <i class="fab fa-telegram-plane"></i> <!-- أيقونة تليجرام -->
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- المحتوى الرئيسي -->
    <main class="main fade-in">
        @yield('content')
    </main>

    <!-- التذييل -->
    <footer class="footer fade-in">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h4>About CarVindex</h4>
                    <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there
                        live the blind texts.</p>
                </div>
                <div class="footer-column">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('about') }}">About</a></li>
                        <li><a href="{{ url('contact') }}">Contact</a></li>
                        <li><a href="{{ url('soon') }}">Coming Soon</a></li>
                        <li><a href="{{ url('Terms') }}">Terms</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Future Services</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="{{ route('soon') }}" class="text-reset text-decoration-none"
                                style="transition: color 0.3s ease;">
                                <i class="fas fa-car me-2"></i> Cars Reports
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="{{ route('soon') }}" class="text-reset text-decoration-none"
                                style="transition: color 0.3s ease;">
                                <i class="fas fa-code me-2"></i> API Subscriptions
                            </a>
                        </li>
                    </ul>

                    <style>
                        .list-unstyled li a:hover {
                            color: #c6de56 !important;
                        }
                    </style>
                </div>
                <div class="footer-column">
                    <h4>Contact Us</h4>
                    <p><a href="https://wa.me/رقم_الهاتف" target="_blank"><i
                                class="fab fa-whatsapp"></i>&nbsp;+123456789</a></p>
                    <p><a href="https://t.me/اسم_المستخدم" target="_blank"><i
                                class="fab fa-telegram"></i>&nbsp;+123456789</a></p>
                    <p><a href="mailto:carvindex.com@gmail.com" target="_blank"><i
                                class="fas fa-envelope"></i>&nbsp;carvindex.com@gmail.com</a></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- زر الانتقال للأعلى -->
    {{-- <div class="gototop fade-in" onclick="scrollToTop()">
        <i class="fa-solid fa-circle-up"></i>
    </div> --}}

    <script>
        // وظيفة للانتقال إلى الأعلى
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // دالة Debounce
        function debounce(func, wait) {
            let timeout;
            return function(...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        // دالة التعامل مع التمرير
        const handleScroll = debounce(() => {
            const gototop = document.querySelector('.gototop');
            if (window.scrollY > 200) {
                gototop.style.display = 'block'; // إظهار الزر
                setTimeout(() => {
                    gototop.classList.add('visible'); // إضافة الكلاس visible بعد تأخير بسيط
                }, 10); // تأخير 10ms لضمان تطبيق الانتقال
            } else {
                gototop.classList.remove('visible'); // إزالة الكلاس visible
                setTimeout(() => {
                    gototop.style.display = 'none'; // إخفاء الزر بعد انتهاء الانتقال
                }, 500); // تأخير 500ms (مطابق لمدة الانتقال في CSS)
            }
        }, 100); // تأخير 100ms قبل تنفيذ الكود

        // إضافة حدث التمرير
        window.addEventListener('scroll', handleScroll);

        // وظيفة لعرض أو إخفاء القائمة على الهواتف
        function toggleMenu() {
            const navMenu = document.getElementById('navMenu');
            const hamburger = document.querySelector('.hamburger');
            const body = document.body;

            // تبديل حالة القائمة
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
            body.classList.toggle('no-scroll'); // إضافة أو إزالة no-scroll

            // إضافة تأثيرات حركية للعناصر
            if (navMenu.classList.contains('active')) {
                const navItems = navMenu.querySelectorAll('li');
                navItems.forEach((item, index) => {
                    item.style.transitionDelay = `${index * 0.1}s`;
                });
            } else {
                const navItems = navMenu.querySelectorAll('li');
                navItems.forEach((item) => {
                    item.style.transitionDelay = '0s';
                });
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.body.oncontextmenu = function() {
                return false;
            };
            document.body.onselectstart = function() {
                return false;
            };
            document.body.oncopy = function() {
                return false;
            };
            document.body.oncut = function() {
                return false;
            };
            document.body.ondragstart = function() {
                return false;
            };

            // تعطيل Ctrl + A / Ctrl + C / Ctrl + U / F12
            document.addEventListener('keydown', function(event) {
                if (event.ctrlKey && (event.key === 'a' || event.key === 'c' || event.key === 'u')) {
                    event.preventDefault();
                }
                if (event.key === 'F12' || (event.ctrlKey && event.shiftKey && event.key === 'I')) {
                    event.preventDefault();
                }
            });
        });
        setInterval(function() {
            let before = new Date().getTime();
            debugger;
            let after = new Date().getTime();
            if (after - before > 200) {
                window.location.href = 'about:blank';
            }
        }, 1000);

        document.addEventListener('DOMContentLoaded', function() {
            const fadeElements = document.querySelectorAll('.fade-in');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1, // نسبة الظهور المطلوبة لتطبيق التأثير
            });

            fadeElements.forEach((element) => {
                observer.observe(element);
            });
        });
    </script>
</body>

</html>
