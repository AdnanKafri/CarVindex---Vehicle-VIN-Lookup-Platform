@extends('layouts.app')

@section('title', 'All Vins')

@section('content')
    <div class="container">
        <div class="centered-section d-flex justify-content-center align-items-center" style="height: 100px; background-color: #f0f0f000;">
            <div class="text-center">
                <h1>VIN Numbers</h1>
            </div>
        </div>
        <p>This page displays all VIN numbers stored in the database.</p>
        <div class="row">
            @php
                $chunks = $vins->chunk(50); // تقسيم الأرقام إلى مجموعات كل مجموعة تحتوي على 50 رقم
            @endphp

            @foreach ($chunks as $chunk)
                <div class="col-md-3">
                    <ul class="list-unstyled">
                        @foreach ($chunk as $vin)
                            <li>{{ $vin->vin }}</li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if ($vins && $vins->count() > 0)
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item {{ $vins->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $vins->url(1) }}" aria-label="First">
                            <span aria-hidden="true">&laquo;&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item {{ $vins->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $vins->previousPageUrl() }}" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <li class="page-item disabled">
                        <span class="page-link">Page {{ $vins->currentPage() }} of {{ $vins->lastPage() }} (Total:
                            {{ $vins->total() }} VINs)</span>
                    </li>
                    <li class="page-item {{ $vins->hasMorePages() ? '' : 'disabled' }}">
                        <a class="page-link" href="{{ $vins->nextPageUrl() }}" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                    <li class="page-item {{ $vins->hasMorePages() ? '' : 'disabled' }}">
                        <a class="page-link" href="{{ $vins->url($vins->lastPage()) }}" aria-label="Last">
                            <span aria-hidden="true">&raquo;&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        @else
            <p class="text-center">No VINs available.</p>
        @endif
    </div>
@endsection
