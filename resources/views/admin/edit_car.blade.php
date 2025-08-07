@extends('layouts.app')

@section('title', 'Edit Car')

@section('content')
    <h1>Edit Car</h1>
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('admin.cars.update', $car->id) }}">
        @csrf
        <div class="mb-3">
            <label for="vin" class="form-label">VIN</label>
            <input type="text" name="vin" class="form-control" value="{{ old('vin', $car->vin) }}" required>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $car->name) }}" required>
        </div>
        <div class="mb-3">
            <label for="year" class="form-label">Year</label>
            <input type="number" name="year" class="form-control" value="{{ old('year', $car->year) }}" required>
        </div>
        <div class="mb-3">
            <label for="make" class="form-label">Make</label>
            <input type="text" name="make" class="form-control" value="{{ old('make', $car->make) }}" required>
        </div>
        <div class="mb-3">
            <label for="model" class="form-label">Model</label>
            <input type="text" name="model" class="form-control" value="{{ old('model', $car->model) }}" required>
        </div>
        <div class="mb-3">
            <label for="odometer" class="form-label">Odometer</label>
            <input type="text" name="odometer" class="form-control" value="{{ old('odometer', $car->odometer) }}" required>
        </div>
        <div class="mb-3">
            <label for="engine" class="form-label">Engine</label>
            <input type="text" name="engine" class="form-control" value="{{ old('engine', $car->engine) }}" required>
        </div>
        <div class="mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" name="location" class="form-control" value="{{ old('location', $car->location) }}" required>
        </div>
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $car->title) }}" required>
        </div>
        <div class="mb-3">
            <label for="damage" class="form-label">Damage</label>
            <input type="text" name="damage" class="form-control" value="{{ old('damage', $car->damage) }}" required>
        </div>
        <div class="mb-3">
            <label for="lot" class="form-label">Lot</label>
            <input type="text" name="lot" class="form-control" value="{{ old('lot', $car->lot) }}" required>
        </div>
        <div class="mb-3">
            <label for="about" class="form-label">About</label>
            <textarea name="about" class="form-control" required>{{ old('about', $car->about) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="vehicle_location" class="form-label">Vehicle Location</label>
            <input type="text" name="vehicle_location" class="form-control" value="{{ old('vehicle_location', $car->vehicle_location) }}" required>
        </div>
        <div class="mb-3">
            <label for="primary_damage" class="form-label">Primary Damage</label>
            <input type="text" name="primary_damage" class="form-control" value="{{ old('primary_damage', $car->primary_damage) }}" required>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="text" name="price" class="form-control" value="{{ old('price', $car->price) }}">
        </div>
        <div class="mb-3">
            <label for="image_urls" class="form-label">Image URLs</label>
            <input type="text" name="image_urls" class="form-control"
                value="{{ old('image_urls', is_array($car->image_urls) ? implode(',', $car->image_urls) : implode(',', json_decode($car->image_urls ?? '[]'))) }}">
        </div>
        <div class="mb-3">
            <label for="link" class="form-label">Link</label>
            <input type="url" name="link" class="form-control" value="{{ old('link', $car->link) }}">
        </div>
        <div class="mb-3">
            <label for="link2" class="form-label">Link 2</label>
            <input type="url" name="link2" class="form-control" value="{{ old('link2', $car->link2) }}">
        </div>
        <div class="mb-3">
            <label for="block_href" class="form-label">Block Href</label>
            <input type="url" name="block_href" class="form-control" value="{{ old('block_href', $car->block_href) }}">
        </div>
        <div class="mb-3">
            <label for="video_link" class="form-label">Video Link</label>
            <input type="url" name="video_link" class="form-control" value="{{ old('video_link', $car->video_link) }}">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
    </form>
@endsection
