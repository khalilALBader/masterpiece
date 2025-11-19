@extends('layouts.admin.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2>Edit Subscription Type</h2>
                        <a href="{{ route('admin.subscription-types.index') }}" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.subscription-types.update', $subscriptionType) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group mb-3">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $subscriptionType->name) }}" required>
                            <small class="form-text text-muted">Enter the name of the subscription type (e.g., Basic, Premium, etc.)</small>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="price">Price</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">$</span>
                                </div>
                                <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" value="{{ old('price', $subscriptionType->price) }}" required>
                            </div>
                            <small class="form-text text-muted">Enter the price for this subscription type</small>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="duration_days">Duration (Days)</label>
                            <input type="number" min="1" class="form-control" id="duration_days" name="duration_days" value="{{ old('duration_days', $subscriptionType->duration_days) }}" required>
                            <small class="form-text text-muted">Enter the duration in days (e.g., 30 for monthly, 365 for yearly)</small>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Update Subscription Type</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection