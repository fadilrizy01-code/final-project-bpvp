@extends('admin.master')

@section('content')
<div class="card card-lg">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h3 class="card-title mb-0">Zone Detail</h3>
           
        </div>
        <a href="{{ route('admin.zones.index') }}" class="btn btn-secondary">Back to Zones</a>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="ratio ratio-4x3 rounded overflow-hidden border">
                    <img src="{{ asset('storage/images/' . $zone->image) }}" alt="{{ $zone->name }}" class="object-fit-cover w-100 h-100">
                </div>
            </div>
            <div class="col-md-8">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">ID:</dt>
                    <dd class="col-sm-8">{{ $zone->id }}</dd>

                    <dt class="col-sm-4 text-muted">Name:</dt>
                    <dd class="col-sm-8">{{ $zone->name }}</dd>

                    <dt class="col-sm-4 text-muted">Description:</dt>
                    <dd class="col-sm-8">{{ $zone->description }}</dd>

                    <dt class="col-sm-4 text-muted">Price Range:</dt>
                    <dd class="col-sm-8">{{ $zone->price_range }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection