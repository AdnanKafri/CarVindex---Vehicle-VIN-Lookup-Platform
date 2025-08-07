<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Car;
use Illuminate\Http\Request;

class DashboardController extends Controller {
    public function index(Request $request)
    {


        // إذا كان مسجلاً، استكمال العملية
        $query = Car::query();

        if ($request->has('vin') && $request->vin) {
            $query->where('vin', 'like', '%' . $request->vin . '%');
        }

        // التأكد من أن pagination يعمل
        $cars = $query->paginate(20);

        return view('admin.dashboard', compact('cars'));
    }
}
