<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Car;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;


class ProcessCarImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function handle()
    {
        $carsToInsert = [];
        $processedVINs = [];

        foreach ($this->data as $carData) {
            $vin = $carData['VIN'] ?? $carData['vin_text'] ?? null;

            if (empty($vin) || in_array($vin, $processedVINs) || Car::where('vin', $vin)->exists()) {
                continue;
            }

            $carsToInsert[] = [
                'vin' => $vin,
                'name' => $carData['NAME'] ?? null,
                'year' => $carData['YEAR'] ?? null,
                'make' => $carData['MAKE'] ?? null,
                'model' => $carData['MODEL'] ?? null,
                'odometer' => $carData['ODOMETER'] ?? null,
                'engine' => $carData['ENGINE'] ?? null,
                'location' => $carData['LOCATION'] ?? null,
                'title' => $carData['TITLE'] ?? null,
                'damage' => $carData['DAMAGE'] ?? null,
                'lot' => $carData['LOT'] ?? null,
                'about' => $carData['ABOUT'] ?? null,
                'vehicle_location' => $carData['VEHICLE LOCATION'] ?? null,
                'primary_damage' => $carData['PRIMARY DAMAGE'] ?? null,
                'price' => isset($carData['PRICE']) && $carData['PRICE'] !== '' ? $carData['PRICE'] : null,
                'link' => $carData['LINK'] ?? null,
                'link2' => $carData['LINK2'] ?? null,
                'block_href' => $carData['block href'] ?? null,
                'video_link' => $carData['video_link'] ?? null,
                'image_urls' => json_encode(array_filter([
                    $carData['owl-item src'] ?? null,
                    $carData['owl-item src (2)'] ?? null,
                    $carData['owl-item src (3)'] ?? null,
                    $carData['owl-item src (4)'] ?? null,
                    $carData['owl-item src (5)'] ?? null,
                    $carData['owl-item src (6)'] ?? null,
                    $carData['owl-item src (7)'] ?? null,
                    $carData['owl-item src (8)'] ?? null,
                    $carData['owl-item src (9)'] ?? null,
                    $carData['owl-item src (10)'] ?? null
                ])), // تأكد من تخزين الصور كـ JSON
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $processedVINs[] = $vin;
        }

        foreach (array_chunk($carsToInsert, 500) as $chunk) {
            Car::insertOrIgnore($chunk);
        }

        Log::info('Car import job completed successfully.');
        // ✅ تحديث السايت ماب عند الانتهاء
        Cache::forget('sitemap');

        // ✅ إعلام Google أن هناك تحديث في السايت ماب
        $this->notifyGoogle();
    }

    private function notifyGoogle()
    {
        $sitemapUrl = url('/sitemap.xml');

        $googlePingUrl = "https://www.google.com/ping?sitemap=" . urlencode($sitemapUrl);
        $bingPingUrl = "https://www.bing.com/ping?sitemap=" . urlencode($sitemapUrl);

        try {
            $googleResponse = Http::get($googlePingUrl);
            Log::info('✅ Sitemap submitted to Google: ' . $googleResponse->body());

            $bingResponse = Http::get($bingPingUrl);
            Log::info('✅ Sitemap submitted to Bing: ' . $bingResponse->body());

        } catch (\Exception $e) {
            Log::error('❌ Failed to notify search engines: ' . $e->getMessage());
        }
    }

}
