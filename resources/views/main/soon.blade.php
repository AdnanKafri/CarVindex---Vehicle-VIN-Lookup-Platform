@extends('layouts.cars')

@section('content')
    <div class="container py-4">
        <div class="text-center mb-4">
            <h1 class="display-5" style="color: #aabe2f;">
                <i class="fas fa-hourglass-half me-2" style="color: #aabe2f;"></i>
                Coming Soon
            </h1>
            <p class="text-muted">Exciting new services are under development</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                @foreach($services as $service)
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <i class="fas fa-hourglass fa-lg" style="color: #aabe2f;"></i>
                            </div>
                            <div>
                                <h3 class="h5 mb-1" style="color: #aabe2f;">{{ $service['title'] }}</h3>
                                <p class="mb-0 text-muted">{{ $service['description'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
