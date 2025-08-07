<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use Illuminate\Support\Facades\Response;
use App\Jobs\ProcessCarImportJob;



class CarController extends Controller
{

    public function showUploadForm()
    {
        return view('admin.upload');
    }

    public function uploadFile(Request $request)
    {
        if (!$request->hasFile('files')) {
            return redirect()->route('admin.upload')->withErrors(['files' => 'No files were uploaded.']);
        }

        $files = $request->file('files');
        $allData = [];

        foreach ($files as $file) {
            if (!$file->isValid()) {
                continue;
            }

            $content = file_get_contents($file->getRealPath());
            $data = json_decode($content, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return redirect()->route('admin.upload')->withErrors(['files' => 'Invalid JSON content in one of the files: ' . json_last_error_msg()]);
            }

            if (isset($data['hits']['hits'])) {
                foreach ($data['hits']['hits'] as $record) {
                    $allData[] = $record['_source'];
                }
            } else {
                foreach ($data as $carData) {
                    $allData[] = $carData;
                }
            }
        }

        // إرسال البيانات إلى الـ Queue
        ProcessCarImportJob::dispatch($allData);

        return redirect()->route('admin.dashboard')->with('success', 'Cars uploaded successfully!');
    }




    public function edit($id)
    {
        $car = Car::findOrFail($id); // جلب السيارة حسب ID
        return view('admin.edit_car', compact('car'));
    }


    public function update(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        // التحقق من المدخلات
        $request->validate([
            'vin' => 'required',
            'name' => 'required',
            'year' => 'required|integer',
            'make' => 'required',
            'model' => 'required',
            'odometer' => 'required',
            'engine' => 'required',
            'location' => 'required',
            'title' => 'required',
            'damage' => 'required',
            'lot' => 'required',
            'about' => 'required',
            'vehicle_location' => 'required',
            'primary_damage' => 'required',
            'price' => 'nullable|numeric',
            'image_urls' => 'nullable',
            'link' => 'nullable|url',
            'link2' => 'nullable|url',
            'block_href' => 'nullable|url',
            'video_link' => 'nullable|url',
        ]);

        // تحديث جميع الحقول
        $car->update([
            'vin' => $request->vin,
            'name' => $request->name,
            'year' => $request->year,
            'make' => $request->make,
            'model' => $request->model,
            'odometer' => $request->odometer,
            'engine' => $request->engine,
            'location' => $request->location,
            'title' => $request->title,
            'damage' => $request->damage,
            'lot' => $request->lot,
            'about' => $request->about,
            'vehicle_location' => $request->vehicle_location,
            'primary_damage' => $request->primary_damage,
            'price' => $request->price ?: null,  // التحقق من السعر
            'image_urls' => json_encode($request->image_urls ? explode(',', $request->image_urls) : []),
            'link' => $request->link,
            'link2' => $request->link2,
            'block_href' => $request->block_href,
            'video_link' => $request->video_link,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Car updated successfully!');
    }


    public function destroy($id)
    {
        try {
            $car = Car::findOrFail($id);
            $car->delete();

            return response()->json(['success' => true, 'message' => 'Car deleted successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Failed to delete the car.'], 500);
        }
    }


    public function bulkDelete(Request $request)
    {
        // التحقق من أن المستخدم قد اختار سيارات للحذف
        if ($request->has('cars') && count($request->cars) > 0) {
            // حذف السيارات المحددة
            Car::destroy($request->cars); // حذف السيارات عن طريق معرفاتها
            return redirect()->route('admin.dashboard')->with('success', 'Selected cars deleted successfully!');
        }

        // إذا لم يتم اختيار أي سيارة، عرض رسالة تنبيه
        return redirect()->route('admin.dashboard')->withErrors(['cars' => 'No cars selected for deletion.']);
    }


    public function exportSelected(Request $request)
    {
        $selectedCars = $request->input('selected_cars');

        if (!$selectedCars || count($selectedCars) === 0) {
            return response()->json(['error' => 'No cars selected for export.'], 400);
        }

        $cars = Car::whereIn('id', $selectedCars)->get()->map(function ($car) {
            return $this->formatCarForExport($car);
        });

        $jsonContent = json_encode($cars, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

        return response($jsonContent)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', 'attachment; filename="selected_cars.json"');
    }

    public function exportAll()
    {
        $batchSize = 5000;
        $totalCars = Car::count();
        $batches = ceil($totalCars / $batchSize);
        $zipFileName = "exported_cars.zip";
        $zipFilePath = storage_path("app/public/exports/" . $zipFileName);
        $zip = new \ZipArchive();

        if (!file_exists(storage_path("app/public/exports/"))) {
            mkdir(storage_path("app/public/exports/"), 0777, true);
        }

        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
            for ($i = 0; $i < $batches; $i++) {
                $cars = Car::skip($i * $batchSize)->take($batchSize)->get()->map(function ($car) {
                    return $this->formatCarForExport($car);
                });

                $jsonContent = json_encode($cars, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
                $fileName = "cars_batch_" . ($i + 1) . ".json";
                $filePath = storage_path("app/public/exports/" . $fileName);

                file_put_contents($filePath, $jsonContent);
                $zip->addFile($filePath, $fileName);
            }
            $zip->close();
        }

        return response()->download($zipFilePath, $zipFileName)->deleteFileAfterSend(true);
    }

    private function formatCarForExport($car)
    {
        return [
            "VIN" => $car->vin,
            "NAME" => $car->name,
            "YEAR" => $car->year,
            "MAKE" => $car->make,
            "MODEL" => $car->model,
            "ODOMETER" => $car->odometer,
            "ENGINE" => $car->engine,
            "LOCATION" => $car->location,
            "TITLE" => $car->title,
            "DAMAGE" => $car->damage,
            "LOT" => $car->lot,
            "ABOUT" => $car->about,
            "VEHICLE LOCATION" => $car->vehicle_location,
            "PRIMARY DAMAGE" => $car->primary_damage,
            "PRICE" => $car->price,
            "LINK" => $car->link,
            "LINK2" => $car->link2,
            "block href" => $car->block_href,
            "video_link" => $car->video_link,
            "owl-item src" => $this->getImageUrl($car, 0),
            "owl-item src (2)" => $this->getImageUrl($car, 1),
            "owl-item src (3)" => $this->getImageUrl($car, 2),
            "owl-item src (4)" => $this->getImageUrl($car, 3),
            "owl-item src (5)" => $this->getImageUrl($car, 4),
            "owl-item src (6)" => $this->getImageUrl($car, 5),
            "owl-item src (7)" => $this->getImageUrl($car, 6),
            "owl-item src (8)" => $this->getImageUrl($car, 7),
            "owl-item src (9)" => $this->getImageUrl($car, 8),
            "owl-item src (10)" => $this->getImageUrl($car, 9),
        ];
    }

    // دالة لجلب الصور وضمان عدم وجود null
    private function getImageUrl($car, $index)
    {
        // إذا كان image_urls عبارة عن مصفوفة بالفعل، استخدمها مباشرة
        $images = is_string($car->image_urls) ? json_decode($car->image_urls, true) : $car->image_urls;

        // التحقق من أن الصور مصفوفة وليست null
        if (!is_array($images)) {
            return null;
        }

        return isset($images[$index]) ? $images[$index] : null;
    }



    public function deleteAll()
    {
        try {
            Car::truncate(); // حذف جميع السيارات

            return response()->json(['message' => 'All cars have been deleted successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete cars: ' . $e->getMessage()], 500);
        }
    }
}
