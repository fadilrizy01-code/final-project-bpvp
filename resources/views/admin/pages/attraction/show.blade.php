@extends('admin.master')

@section('content')
<div class="card card-lg">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="card-title mb-0">{{ $attraction->name }}</h3>

        </div>
        <a href="{{ route('admin.attractions.index') }}" class="btn btn-secondary">Back to Attractions</a>
    </div>

    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="ratio ratio-4x3 rounded overflow-hidden border">
                    <img src="{{ asset('storage/images/' . $attraction->image) }}" alt="{{ $attraction->name }}" class="object-fit-cover w-100 h-100">
                </div>
            </div>
            <div class="col-md-7">
                <dl class="row mb-4">
                    <dt class="col-sm-4 text-muted">Name:</dt>
                    <dd class="col-sm-8">{{ $attraction->name }}</dd>

                    <dt class="col-sm-4 text-muted">Price Range:</dt>
                    <dd class="col-sm-8">{{ $attraction->price_range }}</dd>

                    <dt class="col-sm-4 text-muted">Created At:</dt>
                    <dd class="col-sm-8">{{ $attraction->created_at->format('d M Y') }}</dd>

                    <dt class="col-sm-4 text-muted">Description:</dt>
                    <dd class="col-sm-8">{{ $attraction->description }}</dd>
                </dl>

            </div>
        </div>
    </div>
</div>
@endsection