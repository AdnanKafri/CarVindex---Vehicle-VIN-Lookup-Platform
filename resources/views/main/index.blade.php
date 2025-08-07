@extends('layouts.cars')

@section('title', 'CarVindex')

@section('content')
    <!-- START: slider -->
    <section class="slider">
        <div class="slider-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <img src="{{ asset('images/MIDDLE LOGO-01.png') }}" alt="CarVindex Logo - Vehicle History Report"
                            loading="eager" class="middle-logo" width="300" height="auto">

                        <div class="slides-text">
                            <h2><b>Unlock a Car's History with Just a VIN!</b></h2>

                            <div class="search-container">
                                <div class="search-bar">
                                    <input type="text" id="search_vin" class="form-control"
                                        placeholder="Enter VIN Number">
                                    <button class="btn btn-search" id="search_button">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                </div>
                                <div class="search-results-container" id="search_results"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END: slider -->

    <!-- Scripts -->
    <script>
        document.getElementById('search_button').addEventListener('click', function() {
            let vin = document.getElementById('search_vin').value.trim();
            let resultsDiv = document.getElementById('search_results');

            if (!vin) {
                resultsDiv.innerHTML = `
                    <div class="custom-alert error">
                        <span class="icon">⚠️</span>
                        <strong>Please enter a VIN number.</strong>
                    </div>
                `;
                return;
            }

            // إظهار Loader جديد متحرك
            resultsDiv.innerHTML = `
                <div class="loader-container">
                    <div class="loader"></div>
                    <p class="loading-text">Searching for VIN...</p>
                </div>
            `;

            // إرسال طلب البحث
            fetch('/search-vin', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    },
                    body: JSON.stringify({
                        vin: vin
                    })
                })
                .then(response => response.json().then(data => ({
                    status: response.status,
                    body: data
                })))
                .then(({
                    status,
                    body
                }) => {
                    resultsDiv.innerHTML = '';

                    if (status === 200 && body.status === 'success' && body.redirect_url) {
                        // عرض رسالة النجاح
                        resultsDiv.innerHTML = `
                        <div class="custom-alert success">
                            <span class="icon">✅</span>
                            <strong>Car found! Redirecting...</strong>
                        </div>
                    `;

                        // تأخير التوجيه لمدة 1 ثوانٍ
                        setTimeout(() => {
                            window.location.href = body.redirect_url;
                        }, 1000);
                    } else {
                        // عرض رسالة الخطأ المحسّنة
                        resultsDiv.innerHTML = `
                        <div class="custom-alert error">
                            <span class="icon">❌</span>
                            <strong>${body.message || "No results found for this VIN."}</strong>
                        </div>
                    `;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    resultsDiv.innerHTML = `
                    <div class="custom-alert error">
                        <span class="icon">⚠️</span>
                        <strong>An error occurred while searching. Please try again.</strong>
                    </div>
                `;
                });
        });
    </script>

    <!-- التنسيقات المخصصة -->
    <style>
        /* تصميم السلايدر */
        .slider {
            background-image: url('images/slider-large2.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .slider::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 0;
        }

        .slider-content {
            background: rgba(0, 0, 0, 0.3);
            padding: 40px;
            border-radius: 15px;
            width: 90%;
            max-width: 800px;
            backdrop-filter: blur(2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            transition: all 0.5s ease;
            position: relative;
            z-index: 1;
        }

        .slider-content:hover {
            background: rgba(0, 0, 0, 0.4);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.3);
        }

        /* تحسين الشعار الأوسط */
        .middle-logo {
            width: min(55vw, 400px);
            /* زيادة الحجم الأساسي */
            min-width: 150px;
            /* زيادة الحد الأدنى */
            height: auto;
            display: block;
            margin: 0 auto;
            margin-top: min(8vh, 80px);
            /* تعديل المسافة العلوية */
            transition: all 0.3s ease;
            filter:
                drop-shadow(0 4px 8px rgba(0, 0, 0, 0.4))
                /* شادو أساسي */
                drop-shadow(0 0 10px rgba(201, 226, 87, 0.3));
            /* توهج متناسق مع اللون */
            transform-origin: center;
            /* نقطة التحويل من المركز */
        }

        .middle-logo:hover {
            filter:
                drop-shadow(0 6px 12px rgba(0, 0, 0, 0.6)) drop-shadow(0 0 15px rgba(201, 226, 87, 0.5));
            transform: scale(1.08);
            /* زيادة طفيفة في التكبير */
        }

        /* تحسين العنوان */


        .slider h2 {
            font-size: clamp(1.5rem, 4vw, 2.5rem);
            margin: 20px auto;
            color: #c9e257;
            text-shadow:
                1px 1px 3px rgba(0, 0, 0, 0.8),
                /* شادو خارجي داكن */
                0 0 0.5em rgba(201, 226, 87, 0.6),
                /* توهج بنفس لون النص */
                0 0 0.1em rgba(255, 255, 255, 0.7);
            /* توهج أبيض خفيف */
            transition: all 0.3s ease;
            padding: 0 15px;
            animation: fadeInUp 0.8s ease-out 0.2s forwards;
            opacity: 0;
            position: relative;
        }

        .slider h2:hover {
            text-shadow:
                2px 2px 4px rgba(0, 0, 0, 0.9),
                0 0 0.8em rgba(201, 226, 87, 0.8),
                0 0 0.2em rgba(255, 255, 255, 0.9);
        }

        .highlight {
            text-shadow: 0 2px 4px rgba(255, 204, 0, 0.3);
            position: relative;
            display: inline-block;
        }



        .slider h2:hover .highlight::after {
            transform: scaleX(1);
            /* خط تحتي يظهر عند التحويم */
        }

        /* تصميم مربع البحث */
        .search-container {
            display: flex;
            justify-content: center;
            margin: 20px auto 150px;
            width: 100%;
            max-width: 600px;
            position: relative;
            animation: fadeInUp 0.8s ease-out 0.4s forwards;
            opacity: 0;
            padding: 0 15px;
        }


        .search-bar {
            display: flex;
            width: 100%;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 30px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid transparent;
            /* حدود شفافة ثابتة */
        }

        .search-input-container {
            flex: 1;
            display: flex;
            align-items: center;
            position: relative;
        }

        /* تأثيرات الهوفر والنشاط */
        .search-bar:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .search-bar input {
            width: 100%;
            background: transparent;
            border: none;
            color: #ffffff;
            padding: 12px 20px;
            font-size: 1rem;
            outline: none;
            text-shadow: 0 1px 1px rgba(0, 0, 0, 0.3);
            border-radius: 30px 0 0 30px;
            /* زوايا مدورة للجانب الأيسر */
        }

        .search-bar input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        .search-bar input:focus {
            background: rgba(255, 255, 255, 0.2) !important;
            box-shadow: none !important;
            border-color: transparent !important;
            color: #fff !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .search-bar button {
            white-space: nowrap;
            background: #c9e257;
            border: none;
            padding: 0 25px;
            color: #000;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease-out;
            /* تغيير لسلاسة الحركة */
            font-weight: bold;
            box-shadow: none;
            /* إزالة الظل الأساسي */
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0 30px 30px 0;
            /* زوايا مدورة للجانب الأيمن */
            transform: translateZ(0);
            /* تحسين الأداء للأنيميشن */
        }

        .search-bar button:hover {
            background: #d8f05a;
            transform: scale(1.02) translateZ(0);
            /* تأثير تكبير بدل الحركة */
        }

        .search-bar button:active {
            transform: scale(0.98) translateZ(0);
        }

        /* تصميم الرسائل والـ Loader */
        .search-results-container {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            padding-top: 20px;
        }

        .loader-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .loader {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #c9e257;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .loading-text {
            font-size: 1rem;
            color: #fff;
        }

        .custom-alert {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 25px;
            font-size: 1rem;
            margin-top: 0;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(5px);
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .custom-alert.error {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid #dc3545;
            color: #dc3545;
        }

        .custom-alert.success {
            background: rgba(40, 167, 69, 0.1);
            border: 1px solid #28a745;
            color: #28a745;
        }

        .custom-alert .icon {
            font-size: 1.2rem;
        }

        /* التنسيقات للهواتف */
        @media (max-width: 992px) {
            .middle-logo {
                width: min(55vw, 300px);
                filter:
                    drop-shadow(0 3px 6px rgba(0, 0, 0, 0.4)) drop-shadow(0 0 8px rgba(201, 226, 87, 0.3));
            }

            .slider h2 {
                font-size: clamp(1.3rem, 3.5vw, 2rem);
            }

            .search-bar {
                padding: 2px;
            }

            .search-bar input {
                padding: 10px 15px;
                font-size: 0.95rem;
            }

            .search-bar button {
                padding: 0 20px;
                font-size: 0.95rem;
            }
        }

        @media (max-width: 768px) {
            .slider {
                background-image: url('images/slider-small.jpg');
                min-height: 80vh;
            }

            .middle-logo {
                width: min(65vw, 280px);
                margin-top: min(6vh, 60px);
            }

            .slider h2 {
                font-size: clamp(1.2rem, 3vw, 1.8rem);
            }

            .slider-content {
                padding: 30px 20px;
            }

            .search-bar {
                flex-direction: row;
                /* نبقيه في سطر واحد */
            }

            .search-bar input {
                padding: 10px 12px;
            }

            .search-bar button {
                padding: 0 15px;
            }

            .search-container {
                margin-bottom: 120px;
                padding: 0 10px;
            }
        }

        @media (max-width: 576px) {
            .middle-logo {
                width: min(75vw, 250px);
                min-width: 120px;
                filter:
                    drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3)) drop-shadow(0 0 6px rgba(201, 226, 87, 0.2));
            }

            .search-bar {
                border-radius: 25px;
            }

            .slider h2 {
                font-size: clamp(1.1rem, 2.8vw, 1.6rem);
                margin: 15px auto;
            }

            .slider-content {
                padding: 25px 15px;
            }

            .search-bar input {
                padding: 8px 12px;
                font-size: 0.9rem;
                border-radius: 25px 0 0 25px;
            }

            .search-bar button {
                padding: 0 12px;
                font-size: 0.9rem;
                border-radius: 0 25px 25px 0;
            }

            .custom-alert {
                font-size: 0.9rem;
                padding: 10px 15px;
            }
        }

        @media (max-width: 400px) {
            .slider h2 {
                font-size: 1.2rem;
            }

            .search-container {
                margin-bottom: 120px;
            }

            .middle-logo {
                width: min(85vw, 220px);
            }

            .search-bar {
                flex-direction: column;
                background: transparent;
                border: none;
                gap: 8px;
            }

            .search-input-container {
                width: 100%;
                background: rgba(255, 255, 255, 0.15);
                border-radius: 25px;
            }

            .search-bar input {
                border-radius: 25px !important;
                padding: 10px 15px;
            }

            .search-bar button {
                width: 100%;
                padding: 10px;
                border-radius: 25px !important;
                margin-top: 0;
            }

            /* تعديل تأثيرات الهوفر للشاشات الصغيرة */
            .search-bar button:hover {
                transform: scale(1.01) translateZ(0);
            }
        }
    </style>
@endsection
