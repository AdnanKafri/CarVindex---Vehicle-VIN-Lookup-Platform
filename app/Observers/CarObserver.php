<?php

namespace App\Observers;

use App\Models\Car;
use Illuminate\Support\Facades\Cache;

class CarObserver
{
    // يتم تنفيذها عند إضافة سيارة جديدة
    public function created(Car $car)
    {
        Cache::forget('sitemap');
    }

    // يتم تنفيذها عند تعديل بيانات سيارة
    public function updated(Car $car)
    {
        Cache::forget('sitemap');
    }

    // يتم تنفيذها عند حذف سيارة
    public function deleted(Car $car)
    {
        Cache::forget('sitemap');
    }
}
