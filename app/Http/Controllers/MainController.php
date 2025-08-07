<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use Illuminate\Support\Facades\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;


class MainController extends Controller
{

    // عرض صفحة About
    public function about()
    {
        return view('main.about', [
            'metaTitle' => 'About Us - CarVindex',
            'metaDescription' => 'Learn more about CarVindex and our mission to provide vehicle details using VIN numbers.',
            'metaKeywords' => 'about CarVindex, vehicle history, VIN search',
            'metaImage' => asset('images/WEB TOP LOGO-01.png')
        ]);
    }

    // عرض صفحة Contact
    public function contact()
    {
        return view('main.contact', [
            'metaTitle' => 'Contact Us - CarVindex',
            'metaDescription' => 'Get in touch with CarVindex for any inquiries or support related to vehicle VIN searches.',
            'metaKeywords' => 'contact CarVindex, support, VIN search help',
            'metaImage' => asset('images/WEB TOP LOGO-01.png')
        ]);
    }



    // عرض صفحة Terms
    public function terms()
    {
        return view('main.terms', [
            'metaTitle' => 'Terms and Privacy - CarVindex',
            'metaDescription' => 'Read the terms and Privacy of using CarVindex for vehicle VIN searches.',
            'metaKeywords' => 'terms and conditions, CarVindex terms, CarVindex Privacy, VIN search terms',
            'metaImage' => asset('images/WEB TOP LOGO-01.png')
        ]);
    }

    public function soon()
    {
        return view('main.soon', [
            'metaTitle' => 'Coming Soon - CarVindex',
            'metaDescription' => 'Discover the upcoming services from CarVindex including car reports and API subscriptions.',
            'metaKeywords' => 'coming soon, CarVindex services, car reports, API subscription',
            'metaImage' => asset('images/WEB TOP LOGO-01.png'),
            'services' => [
                [
                    'title' => 'Car Reports',
                    'description' => 'Get detailed vehicle history reports including accident history, full car details, and more.'
                ],
                [
                    'title' => 'API Subscription',
                    'description' => 'Access our powerful VIN decoding API for integration with your own applications.'
                ]
            ]
        ]);
    }

    public function showCars(Request $request)
    {
        $metaTitle = "Find Car Details by VIN | CarVindex";
        $metaDescription = "Search for car details using a VIN number and get comprehensive vehicle history and specifications.";
        $metaKeywords = "VIN search, car history, vehicle specifications, check VIN, car lookup";
        $metaImage = asset('images/WEB TOP LOGO-01.png');

        return view('main.index', compact('metaTitle', 'metaDescription', 'metaKeywords', 'metaImage'));
    }


    public function searchVin(Request $request)
    {
        $vin = $request->input('vin');

        // تحقق من وجود المدخل
        if (!$vin) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please provide a VIN number.'
            ], 400);
        }

        // البحث عن السيارة بناءً على رقم VIN
        $car = Car::where('vin', $vin)->first();

        if ($car) {
            // إنشاء slug باستخدام اسم السيارة ورقم VIN
            $slug = $this->createSlug($car->name) . '-' . $car->vin;

            // إعادة توجيه إلى الرابط الجديد
            return response()->json([
                'status' => 'success',
                'redirect_url' => url('/' . $slug) // الرابط الجديد بدون /cars
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Car not found.'
            ], 404);
        }
    }




    public function showVins()
    {
        // جلب أرقام VIN مع Pagination
        $vins = Car::select('vin')->paginate(200); // 200 رقم لكل صفحة (4 أعمدة × 50 رقم)

        return view('admin.vins', compact('vins'));
    }

    public function hiddenCars()
    {
        // جلب 12 سيارة مع Pagination
        $cars = Car::select('name', 'vin')->paginate(12);

        // SEO Meta Tags
        $metaTitle = 'All Cars - CarVindex';
        $metaDescription = 'Explore All cars with their VIN numbers on CarVindex.';
        $metaKeywords = 'All cars, VIN numbers, CarVindex';
        $metaImage = asset('images/WEB TOP LOGO-01.png');

        return view('main.hidden', compact('cars', 'metaTitle', 'metaDescription', 'metaKeywords', 'metaImage'));
    }





    public function show($slug)
    {
        // تقسيم slug إلى اسم السيارة ورقم VIN
        $parts = explode('-', $slug);
        $vin = end($parts); // استخراج رقم VIN من النهاية

        // البحث عن السيارة باستخدام رقم VIN
        $car = Car::where('vin', $vin)->firstOrFail();

        // التحقق من أن slug يتطابق مع اسم السيارة
        $expectedSlug = $this->createSlug($car->name) . '-' . $car->vin;
        if ($slug !== $expectedSlug) {
            abort(404); // إذا لم يتطابق، عرض خطأ 404
        }

        // إعداد Meta Tags ديناميكية
        // إعداد Meta Tags ديناميكية
        $metaTitle = $car->name . ' - ' . $car->year; // عنوان الصفحة


        // وصف الصفحة: إذا لم يكن هناك about، استخدم اسم السيارة ورقم VIN
        if (!empty($car->about)) {
            $metaDescription = $car->about;
        } else {
            $metaDescription = "Details of {$car->name} with VIN {$car->vin}. Search for vehicle details using VIN number.";
        }
        $metaKeywords = $car->vin . ', ' . $car->name . ', ' . ($car->title ?? ''); // كلمات مفتاحية
        $metaImage = !empty($car->image_urls) ? $car->image_urls[0] : asset('images/WEB TOP LOGO-01.png'); // الصورة الأولى
        $schemaJson = [
            "@context" => "https://schema.org",
            "@type" => "Car",
            "name" => $car->name,
            "brand" => $car->make,
            "model" => $car->model,
            "vehicleIdentificationNumber" => $car->vin,
            "image" => $metaImage,
            "offers" => [
                "@type" => "Offer",
                "price" => $car->price,
                "priceCurrency" => "USD"
            ]
        ];
        $schemaJson = json_encode($schemaJson, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

        return view('cars.show', compact('car', 'metaTitle', 'metaDescription', 'metaKeywords', 'metaImage', 'schemaJson'));
    }

    // دالة لإنشاء Slug
    private function createSlug($string)
    {
        // تحويل النص إلى أحرف صغيرة وإزالة الأحرف الخاصة
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));

        // إزالة الشرطات المتكررة
        $slug = preg_replace('/-+/', '-', $slug);

        return $slug;
    }

    public function generateSitemapIndex()
    {
        $totalCars = Car::count();
        $carsPerSitemap = 50000; // الحد الأقصى لكل ملف
        $totalSitemaps = ceil($totalCars / $carsPerSitemap);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        for ($i = 1; $i <= $totalSitemaps; $i++) {
            $xml .= '<sitemap>';
            $xml .= '<loc>' . url("/sitemap-$i.xml") . '</loc>';
            $xml .= '<lastmod>' . now()->toAtomString() . '</lastmod>';
            $xml .= '</sitemap>';
        }

        $xml .= '</sitemapindex>';

        return response($xml)->header('Content-Type', 'application/xml');
    }

    public function generateSitemap($number)
    {
        $carsPerSitemap = 50000;
        $offset = ($number - 1) * $carsPerSitemap;
        $cars = Car::select('name', 'vin', 'updated_at')->skip($offset)->take($carsPerSitemap)->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($cars as $car) {
            $slug = $this->createSlug($car->name) . '-' . $car->vin;
            $encodedSlug = rawurlencode($slug);
            $url = url('/') . '/' . $encodedSlug;
            $safeUrl = htmlspecialchars($url, ENT_QUOTES | ENT_XML1, 'UTF-8');
            $xml .= '<url>';
            $xml .= '<loc>' . $safeUrl . '</loc>';
            $xml .= '<lastmod>' . $car->updated_at->toAtomString() . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.8</priority>';
            $xml .= '</url>';
        }

        $xml .= '</urlset>';

        return response($xml)->header('Content-Type', 'application/xml');
    }

}
