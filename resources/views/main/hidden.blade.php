@extends('layouts.cars')

@section('content')
    <div class="wrapper">
        <div class="container">
            <h1>Hidden Cars</h1>
            <p>This page displays hidden cars with their VIN numbers.</p>

            <div class="row">
                @foreach ($cars as $car)
                    @php
                        if (!function_exists('createSlug')) {
                            function createSlug($string)
                            {
                                // تحويل النص إلى أحرف صغيرة وإزالة الأحرف الخاصة
                                $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $string)));

                                // إزالة الشرطات المتكررة
                                $slug = preg_replace('/-+/', '-', $slug);

                                return $slug;
                            }
                        }
                        // إنشاء الرابط باستخدام الدالة createSlug
                        $slug = createSlug($car->name) . '-' . $car->vin;
                        $carUrl = url("/{$slug}"); // يمكن تعديل المسار حسب هيكل الروابط في مشروعك
                    @endphp

                    <div class="col-md-4 mb-4">
                        <a href="{{ $carUrl }}" class="text-decoration-none"> <!-- إضافة الرابط هنا -->
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $car->name }}</h5>
                                    <p class="card-text">VIN: {{ $car->vin }}</p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if ($cars && $cars->count() > 0)
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <li class="page-item {{ $cars->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $cars->url(1) }}" aria-label="First">
                                <span aria-hidden="true">&laquo;&laquo;</span>
                            </a>
                        </li>
                        <li class="page-item {{ $cars->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $cars->previousPageUrl() }}" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        <li class="page-item disabled">
                            <span class="page-link">Page {{ $cars->currentPage() }} of {{ $cars->lastPage() }} (Total:
                                {{ $cars->total() }} cars)</span>
                        </li>
                        <li class="page-item {{ $cars->hasMorePages() ? '' : 'disabled' }}">
                            <a class="page-link" href="{{ $cars->nextPageUrl() }}" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                        <li class="page-item {{ $cars->hasMorePages() ? '' : 'disabled' }}">
                            <a class="page-link" href="{{ $cars->url($cars->lastPage()) }}" aria-label="Last">
                                <span aria-hidden="true">&raquo;&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            @else
                <p class="text-center">No cars available.</p>
            @endif
        </div>
    </div>
@endsection
