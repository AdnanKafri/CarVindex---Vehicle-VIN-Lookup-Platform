@extends('layouts.cars')

@section('title', 'Car Details - ' . $car->name)

@section('content')

    <style>
        /* تنسيق عام للصفحة */
        body {
            background-color: #0f0f0f;
            color: #fff;
            font-family: 'Arial', sans-serif;
        }

        .container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* تحسين الشكل العام للسلايدر */
        .ecommerce-gallery {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            background-color: #1e1e1e;
            padding: 20px;
            display: flex;
            gap: 20px;
        }

        /* الصورة الرئيسية */
        .main-image-container {
            flex: 1;
            position: relative;
            width: 100%;
            height: 500px;
            overflow: hidden;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            border: 5px solid #c9e257;
        }

        .main-image-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .main-image-container img:hover {
            transform: scale(1.02);
        }

        .main-image-container iframe {
            width: 120%;
            height: 100%;
            border: none;
            border-radius: 15px;
            aspect-ratio: 16 / 9;
            max-width: 100%;
            /* التأكد من أن الـ iframe لا يتجاوز الحجم المخصص له */
            max-height: 100%;
            /* التأكد من أن الـ iframe لا يتجاوز الحجم المخصص له */
        }

        /* الصور الصغيرة */
        .thumbnails-container {
            flex: 0 0 200px;
            height: 500px;
            overflow-y: hidden;
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding-right: 10px;
        }

        .thumbnail-item {
            width: 100%;
            height: 80px;
            cursor: pointer;
            border: 2px solid transparent;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
            will-change: transform;
            box-sizing: border-box;
        }

        .thumbnail-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .thumbnail-item:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 15px rgba(112, 146, 52, 0.5);
        }

        .thumbnail-item.active {
            border-color: #c9e257;
            box-shadow: 0 6px 15px rgba(112, 146, 52, 0.7);
        }

        /* تحسين جدول البيانات */
        .car-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
            background-color: #1e1e1e;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            border: 2px solid #c9e257;
        }

        .car-details-grid .detail {
            background-color: #2e2e2e;
            padding: 15px;
            border-radius: 10px;
            color: #fff;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .car-details-grid .detail:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(180, 246, 88, 0.751);
        }

        .car-details-grid .detail h4 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            color: #c9e257;
        }

        .car-details-grid .detail p {
            margin: 5px 0 0;
            font-size: 14px;
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: normal;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* زر العودة للصفحة الرئيسية */
        .back-to-home {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: linear-gradient(45deg, #c9e257, #caed31);
            color: #fff;
            text-decoration: none;
            border-radius: 10px;
            font-size: 16px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .back-to-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 255, 0, 0.5);
        }

        /* أزرار التواصل */
        .contact-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }

        .contact-buttons a {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 10px;
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .contact-buttons a.whatsapp {
            background: linear-gradient(45deg, #25d366, #128c7e);
        }

        .contact-buttons a.telegram {
            background: linear-gradient(45deg, #0088cc, #004c7e);
        }

        .contact-buttons a:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 255, 0, 0.5);
        }

        /* Media Queries للتجاوب */
        @media (max-width: 1200px) {
            .container {
                padding: 15px;
            }

            .ecommerce-gallery {
                flex-direction: column;
            }

            .main-image-container iframe {
                width: 100%;
                height: 100%;
                aspect-ratio: 16 / 9;
                /* نسبة العرض إلى الارتفاع */
                max-width: 100%;
                /* التأكد من أن الـ iframe لا يتجاوز الحجم المخصص له */
                max-height: 100%;
                /* التأكد من أن الـ iframe لا يتجاوز الحجم المخصص له */
            }

            .main-image-container {
                height: 400px;
            }

            .thumbnails-container {
                flex: 0 0 auto;
                height: auto;
                flex-direction: row;
                overflow-x: auto;
                padding-bottom: 10px;
            }

            .thumbnail-item {
                width: 100px;
                height: 70px;
            }

            .car-details-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
        }

        @media (max-width: 769px) {
            .main-image-container {
                height: 300px;
            }

            .thumbnails-container {
                flex-direction: row;
                gap: 10px;
                padding-bottom: 10px;
            }

            .thumbnail-item {
                width: 90px;
                /* زيادة حجم الصور المصغرة */
                height: 90px;
                /* جعلها مربعات */
                flex: 0 0 90px;
                /* منع التمدد */
            }

            .main-image-container iframe {
                width: 100%;
                height: 100%;
                aspect-ratio: 16 / 9;
                /* نسبة العرض إلى الارتفاع */
                max-width: 100%;
                /* التأكد من أن الـ iframe لا يتجاوز الحجم المخصص له */
                max-height: 100%;
                /* التأكد من أن الـ iframe لا يتجاوز الحجم المخصص له */
            }

            .car-details-grid {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            }

            .contact-buttons {
                flex-direction: column;
                gap: 10px;
            }
        }

        @media (max-width: 480px) {
            .main-image-container {
                height: 250px;
            }

            .thumbnail-item {
                width: 50px;
                /* تقليل الحجم قليلاً في الشاشات الصغيرة جدًا */
                height: 50px;
                flex: 0 0 50px;
            }

            .main-image-container iframe {
                width: 100%;
                height: 100%;
                aspect-ratio: 16 / 9;
                /* نسبة العرض إلى الارتفاع */
                max-width: 100%;
                /* التأكد من أن الـ iframe لا يتجاوز الحجم المخصص له */
                max-height: 100%;
                /* التأكد من أن الـ iframe لا يتجاوز الحجم المخصص له */
            }

            .car-details-grid {
                grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            }

            .contact-buttons a {
                width: 100%;
                text-align: center;
            }
        }
    </style>

    <div class="container">
        <h1 class="text-center mb-5">{{ $car->name }} - {{ $car->year }}</h1>

        <!-- Ecommerce Gallery with Bootstrap and MDB -->
        <div class="ecommerce-gallery fade-in">
            <!-- Main Image or Video -->
            <div class="main-image-container">
                @if ($car->video_link && preg_match('/\/d\/(.*?)\/view/', $car->video_link, $matches))
                    @php
                        // إنشاء رابط الفيديو من Google Drive
                        $fileId = $matches[1];
                        $videoEmbedSrc = "https://drive.google.com/file/d/{$fileId}/preview";
                        // إنشاء نص alt للفيديو
                        $videoAlt = "Video for {$car->name} - VIN: {$car->vin}";
                    @endphp

                    <!-- عرض الفيديو عبر iframe -->
                    <iframe src="{{ $videoEmbedSrc }}" allow="autoplay; fullscreen"
                        style="width: 100%; height: 100%; border: none; border-radius: 15px;" title="{{ $videoAlt }}">
                    </iframe>
                @else
                    <!-- عرض الصور الكبيرة -->
                    @php
                        // إنشاء نص alt للصورة الرئيسية
                        $mainImageAlt = "Main image for {$car->name} - VIN: {$car->vin}";
                    @endphp
                    <img id="mainImage" src="{{ $imageUrls[0] ?? asset('images/MIDDLE LOGO-01.png') }}"
                        alt="{{ $mainImageAlt }}">
                @endif
            </div>

            <!-- Thumbnails -->
            @if (!$car->video_link)
                <div class="thumbnails-container">
                    @php
                        $imageUrls = is_array($car->image_urls)
                            ? $car->image_urls
                            : json_decode($car->image_urls, true);

                        if (empty($imageUrls)) {
                            $imageUrls = [asset('images/MIDDLE LOGO-01.png')]; // صورة افتراضية في حالة عدم وجود صور
                        }
                    @endphp

                    @foreach ($imageUrls as $index => $image)
                        @php
                            // إنشاء نص alt للصورة المصغرة
                            $thumbnailAlt = 'Thumbnail ' . ($index + 1) . " for {$car->name} - VIN: {$car->vin}";
                        @endphp
                        <div class="thumbnail-item" data-index="{{ $index }}"
                            onclick="changeMainImage('{{ $image }}', {{ $index }})">
                            <img src="{{ $image }}" alt="{{ $thumbnailAlt }}" loading="lazy">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Car Details Grid -->
        <div class="car-details-grid fade-in">
            @if ($car->vin)
                <div class="detail">
                    <h4>VIN</h4>
                    <p>{{ $car->vin }}</p>
                </div>
            @endif
            @if ($car->name)
                <div class="detail">
                    <h4>Name</h4>
                    <p>{{ $car->name }}</p>
                </div>
            @endif
            @if ($car->year)
                <div class="detail">
                    <h4>Year</h4>
                    <p>{{ $car->year }}</p>
                </div>
            @endif
            @if ($car->make)
                <div class="detail">
                    <h4>Make</h4>
                    <p>{{ $car->make }}</p>
                </div>
            @endif
            @if ($car->model)
                <div class="detail">
                    <h4>Model</h4>
                    <p>{{ $car->model }}</p>
                </div>
            @endif
            @if ($car->engine)
                <div class="detail">
                    <h4>Engine</h4>
                    <p>{{ $car->engine }}</p>
                </div>
            @endif
            @if ($car->odometer)
                <div class="detail">
                    <h4>Odometer</h4>
                    <p>{{ $car->odometer }}</p>
                </div>
            @endif
            @if ($car->location)
                <div class="detail">
                    <h4>Location</h4>
                    <p>{{ $car->location }}</p>
                </div>
            @endif
            @if ($car->primary_damage)
                <div class="detail">
                    <h4>Primary Damage</h4>
                    <p>{{ $car->primary_damage }}</p>
                </div>
            @endif
            @if ($car->title)
                <div class="detail">
                    <h4>Title</h4>
                    <p>{{ $car->title }}</p>
                </div>
            @endif
            @if ($car->lot)
                <div class="detail">
                    <h4>Lot</h4>
                    <p>{{ $car->lot }}</p>
                </div>
            @endif
            @if ($car->about)
                <div class="detail">
                    <h4>About</h4>
                    <p>{{ $car->about }}</p>
                </div>
            @endif
            @if ($car->vehicle_location)
                <div class="detail">
                    <h4>Vehicle Location</h4>
                    <p>{{ $car->vehicle_location }}</p>
                </div>
            @endif
            @if ($car->price)
                <div class="detail">
                    <h4>Price</h4>
                    <p>{{ $car->price }}</p>
                </div>
            @endif
        </div>

        <!-- أزرار التواصل -->
        <div class="contact-buttons fade-in">
            <a href="https://wa.me/1234567890" class="whatsapp" target="_blank">WhatsApp</a>
            <a href="https://t.me/username" class="telegram" target="_blank">Telegram</a>
        </div>

        {{-- <!-- زر العودة للصفحة الرئيسية -->
        <a href="{{ url('/') }}" class="back-to-home">Back to Home</a> --}}
    </div>

    <script>
        // دالة لتغيير الصورة الرئيسية عند النقر على الصور المصغرة
        function changeMainImage(imageUrl, index) {
            const mainImage = document.getElementById('mainImage');
            if (mainImage) {
                mainImage.src = imageUrl;
            }

            // إزالة الفئة active من جميع الصور الصغيرة
            const thumbnails = document.querySelectorAll('.thumbnail-item');
            thumbnails.forEach(thumbnail => thumbnail.classList.remove('active'));

            // إضافة الفئة active للصورة المختارة
            if (thumbnails[index]) {
                thumbnails[index].classList.add('active');
            }
        }

        // تفعيل الصورة الأولى كمختارة عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', () => {
            const firstThumbnail = document.querySelector('.thumbnail-item');
            const mainImage = document.getElementById('mainImage');

            if (firstThumbnail && mainImage) {
                const firstImage = firstThumbnail.querySelector('img').src;
                mainImage.src = firstImage; // تعيين الصورة الأولى كصورة رئيسية
                firstThumbnail.classList.add('active');
            }
        });
    </script>

@endsection
