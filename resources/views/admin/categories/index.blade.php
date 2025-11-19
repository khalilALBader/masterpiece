@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #fdfbf7 0%, #fff8e7 100%); min-height: 100vh; padding: 20px;">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0" style="color: #b8860b; font-weight: 600;">Categories Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right" style="background: rgba(184, 134, 11, 0.1); border-radius: 20px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #b8860b; text-decoration: none;">Home</a></li>
                        <li class="breadcrumb-item active" style="color: #8b6914;">Categories</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Success/Error Messages -->
            @if(session('success'))
            <div class="alert alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border: 1px solid #b8860b; color: #8b6914; border-radius: 10px;">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: #8b6914;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, #ff6b6b, #f83a3a); border: 1px solid #dc3545; color: white; border-radius: 10px;">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: white;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <div class="row mb-4">
                <div class="col-md-12 text-right">
                    <a href="{{ route('admin.categories.create') }}"
                        class="btn"
                        style="background: linear-gradient(135deg, #ffd700, #ffed4e); 
                                  color: #8b6914; 
                                  border: none; 
                                  padding: 10px 20px; 
                                  border-radius: 25px; 
                                  font-weight: 600;
                                  box-shadow: 0 4px 15px rgba(184, 134, 11, 0.3);">
                        <i class="fas fa-plus mr-2"></i>Add New Category
                    </a>
                </div>
            </div>

            <div class="card" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 8px 25px rgba(184, 134, 11, 0.2);">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: white;">
                            <tr>
                                <th style="font-weight: 600; padding: 1rem;">ID</th>
                                <th style="font-weight: 600; padding: 1rem;">Name</th>
                                <th style="font-weight: 600; padding: 1rem;">Description</th>
                                <th style="font-weight: 600; padding: 1rem;">Products Count</th>
                                <th style="font-weight: 600; padding: 1rem;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr style="border-bottom: 1px solid #f0e68c;">
                                <td style="color: #8b6914; padding: 1rem;">{{ $category->id }}</td>
                                <td style="color: #b8860b; font-weight: 500; padding: 1rem;">{{ $category->name }}</td>
                                <td style="color: #8b6914; padding: 1rem;">{{ Str::limit($category->description, 50) }}</td>
                                <td style="color: #8b6914; padding: 1rem;">{{ $category->products->count() }}</td>
                                <td style="padding: 1rem;">
                                    <div class="btn-group">
                                        {{-- View Button --}}
                                        <a href="{{ route('admin.categories.show', $category) }}"
                                            class="btn btn-sm d-flex align-items-center"
                                            style="background: linear-gradient(135deg, #ffd700, #ffed4e); 
              color: white; 
              border: none; 
              margin-right: 5px; 
              border-radius: 15px; 
              padding: 6px 12px;">
                                            <i class="fas fa-eye me-1"></i> Show
                                        </a>

                                        {{-- Edit Button --}}
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                            class="btn btn-sm d-flex align-items-center"
                                            style="background: linear-gradient(135deg, #4e7cff, #6a8eff); 
              color: white; 
              border: none; 
              margin-right: 5px; 
              border-radius: 15px; 
              padding: 6px 12px;">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>

                                        {{-- Delete Button --}}
                                        <form action="{{ route('admin.categories.destroy', $category) }}"
                                            method="POST"
                                            onsubmit="return confirm('هل أنت متأكد أنك تريد حذف هذا القسم؟');"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-sm d-flex align-items-center"
                                                style="background: linear-gradient(135deg, #dc3545, #c82333); 
                       color: white; 
                       border: none; 
                       border-radius: 15px; 
                       padding: 6px 12px;">
                                                <i class="fas fa-trash me-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center" style="color: #8b6914; padding: 2rem;">No categories found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    /* Hover effects */
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(184, 134, 11, 0.3) !important;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(184, 134, 11, 0.4) !important;
    }

    /* Table row hover */
    .table-hover tbody tr:hover {
        background-color: rgba(255, 215, 0, 0.1) !important;
    }

    /* Breadcrumb hover */
    .breadcrumb a:hover {
        color: #8b6914 !important;
        text-decoration: underline;
    }
</style>
@endsection