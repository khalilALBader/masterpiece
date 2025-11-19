@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #fdfbf7 0%, #fff8e7 100%); min-height: 100vh; padding: 20px;">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0" style="color: #b8860b; font-weight: 600;">Edit Category: {{ $category->name }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right" style="background: rgba(184, 134, 11, 0.1); border-radius: 20px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #b8860b; text-decoration: none;">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}" style="color: #b8860b; text-decoration: none;">Categories</a></li>
                        <li class="breadcrumb-item active" style="color: #8b6914;">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 8px 25px rgba(184, 134, 11, 0.2);">
                <div class="card-body" style="padding: 2rem;">
                    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group mb-4">
                            <label for="name" style="color: #b8860b; font-weight: 600;">Category Name<span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   style="border: 1px solid #f0e68c; border-radius: 10px; padding: 12px;"
                                   value="{{ old('name', $category->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback" style="color: #dc3545;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="description" style="color: #b8860b; font-weight: 600;">Description</label>
                            <textarea id="description" name="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      style="border: 1px solid #f0e68c; border-radius: 10px; padding: 12px;"
                                      rows="4">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback" style="color: #dc3545;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group text-right">
                            <a href="{{ route('admin.categories.index') }}" 
                               class="btn mr-2"
                               style="background: white; 
                                      color: #b8860b; 
                                      border: 2px solid #ffd700; 
                                      padding: 10px 20px; 
                                      border-radius: 25px; 
                                      font-weight: 600;">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="btn"
                                    style="background: linear-gradient(135deg, #ffd700, #ffed4e); 
                                           color: #8b6914; 
                                           border: none; 
                                           padding: 10px 20px; 
                                           border-radius: 25px; 
                                           font-weight: 600;">
                                Update Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(184, 134, 11, 0.3) !important;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(184, 134, 11, 0.4) !important;
    }

    .breadcrumb a:hover {
        color: #8b6914 !important;
        text-decoration: underline;
    }

    .form-control:focus {
        border-color: #ffd700 !important;
        box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25) !important;
    }
</style>
@endsection