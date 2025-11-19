@extends('layouts.admin.app')

@section('content')
<style>
    :root {
        --gold-primary: #D4AF37;
        --gold-light: #F4E6A1;
        --gold-dark: #B8860B;
        --gold-accent: #FFD700;
        --white-primary: #FFFFFF;
        --white-secondary: #F8F9FA;
        --text-dark: #2C3E50;
        --text-muted: #6C757D;
        --success-color: #28A745;
        --danger-color: #DC3545;
        --warning-color: #FFC107;
        --info-color: #17A2B8;
    }

    .content-wrapper {
        background: linear-gradient(135deg, var(--white-primary) 0%, var(--white-secondary) 100%);
        min-height: 100vh;
    }

    .gold-card {
        background: var(--white-primary);
        border: 2px solid var(--gold-light);
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.15);
        transition: all 0.3s ease;
        margin-bottom: 25px;
    }

    .gold-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(212, 175, 55, 0.25);
    }

    .gold-header {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-accent) 100%);
        color: var(--white-primary);
        border-radius: 13px 13px 0 0;
        padding: 20px 25px;
        position: relative;
        overflow: hidden;
    }

    .gold-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
    }

    .gold-header h3 {
        margin: 0;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
        z-index: 1;
    }

    .breadcrumb-gold {
        background: var(--white-primary);
        border: 1px solid var(--gold-light);
        border-radius: 25px;
        padding: 12px 20px;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.1);
    }

    .breadcrumb-gold .breadcrumb-item a {
        color: var(--gold-primary);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .breadcrumb-gold .breadcrumb-item a:hover {
        color: var(--gold-dark);
        text-decoration: underline;
    }

    .breadcrumb-gold .breadcrumb-item.active {
        color: var(--text-dark);
        font-weight: 600;
    }

    .gold-alert {
        background: linear-gradient(135deg, var(--success-color) 0%, #20C997 100%);
        color: var(--white-primary);
        border: none;
        border-radius: 10px;
        padding: 15px 20px;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        animation: slideInDown 0.5s ease-out;
    }

    @keyframes slideInDown {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .gold-form-control {
        border: 2px solid var(--gold-light);
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
        background: var(--white-primary);
    }

    .gold-form-control:focus {
        border-color: var(--gold-primary);
        box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        background: var(--white-primary);
    }

    .gold-form-label {
        color: var(--gold-primary);
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
    }

    .gold-btn-primary {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-accent) 100%);
        border: none;
        color: var(--white-primary);
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
    }

    .gold-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        color: var(--white-primary);
    }

    .gold-btn-success {
        background: linear-gradient(135deg, var(--success-color) 0%, #20C997 100%);
        border: none;
        color: var(--white-primary);
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        font-size: 0.85rem;
    }

    .gold-btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        color: var(--white-primary);
    }

    .gold-btn-danger {
        background: linear-gradient(135deg, var(--danger-color) 0%, #E74C3C 100%);
        border: none;
        color: var(--white-primary);
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        font-size: 0.85rem;
    }

    .gold-btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        color: var(--white-primary);
    }

    .gold-btn-info {
        background: linear-gradient(135deg, var(--info-color) 0%, #3498DB 100%);
        border: none;
        color: var(--white-primary);
        padding: 8px 12px;
        border-radius: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(23, 162, 184, 0.3);
    }

    .gold-btn-info:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 15px rgba(23, 162, 184, 0.4);
        color: var(--white-primary);
    }

    .gold-table {
        background: var(--white-primary);
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.1);
    }

    .gold-table thead {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-accent) 100%);
        color: var(--white-primary);
    }

    .gold-table thead th {
        padding: 20px 15px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.9rem;
        border: none;
        position: relative;
    }

    .gold-table thead th::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: rgba(255, 255, 255, 0.3);
    }

    .gold-table tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid var(--gold-light);
    }

    .gold-table tbody tr:hover {
        background: linear-gradient(135deg, var(--white-primary) 0%, var(--gold-light) 100%);
        transform: translateX(5px);
    }

    .gold-table tbody td {
        padding: 18px 15px;
        vertical-align: middle;
    }

    .gold-badge-success {
        background: linear-gradient(135deg, var(--success-color) 0%, #20C997 100%);
        color: var(--white-primary);
        padding: 6px 12px;
        border-radius: 15px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.75rem;
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
    }

    .gold-badge-warning {
        background: linear-gradient(135deg, var(--warning-color) 0%, #F39C12 100%);
        color: var(--white-primary);
        padding: 6px 12px;
        border-radius: 15px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.75rem;
        box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
    }

    .gold-badge-info {
        background: linear-gradient(135deg, var(--info-color) 0%, #3498DB 100%);
        color: var(--white-primary);
        padding: 6px 12px;
        border-radius: 15px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.75rem;
        box-shadow: 0 2px 8px rgba(23, 162, 184, 0.3);
    }

    .gold-checkbox {
        width: 20px;
        height: 20px;
        accent-color: var(--gold-primary);
        cursor: pointer;
    }

    .empty-state {
        background: var(--white-primary);
        border: 2px dashed var(--gold-light);
        border-radius: 15px;
        padding: 60px 40px;
        text-align: center;
        color: var(--text-muted);
    }

    .empty-state-icon {
        color: var(--gold-light);
        font-size: 4rem;
        margin-bottom: 20px;
    }

    .card-tools {
        position: relative;
        z-index: 2;
    }

    .btn-group .btn {
        margin-right: 5px;
    }

    .btn-group .btn:last-child {
        margin-right: 0;
    }

    .pagination {
        justify-content: center;
        margin-top: 20px;
    }

    .pagination .page-link {
        color: var(--gold-primary);
        border-color: var(--gold-light);
        background: var(--white-primary);
        margin: 0 2px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .pagination .page-link:hover {
        color: var(--white-primary);
        background: var(--gold-primary);
        border-color: var(--gold-primary);
        transform: translateY(-2px);
    }

    .pagination .page-item.active .page-link {
        background: var(--gold-primary);
        border-color: var(--gold-primary);
        color: var(--white-primary);
    }

    .custom-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 0.3s ease;
        color: #fff;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .gold-btn {
        background-color: #d4af37;
        color: #fff;
    }

    .gold-btn:hover {
        background-color: #bfa12f;
        color: #fff;
    }

    .approve-btn {
        background-color: #28a745;
    }

    .approve-btn:hover {
        background-color: #218838;
    }

    .reject-btn {
        background-color: #dc3545;
    }

    .reject-btn:hover {
        background-color: #c82333;
    }

    .edit-btn {
        background-color: #17a2b8;
    }

    .edit-btn:hover {
        background-color: #138496;
    }

    .delete-btn {
        background-color: #6c757d;
    }

    .delete-btn:hover {
        background-color: #5a6268;
    }

    .btn-group-custom {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .create-btn-container {
        position: relative;
        z-index: 2;
    }

    .gold-btn-create {
        background: linear-gradient(135deg, var(--gold-primary) 0%, var(--gold-accent) 100%);
        border: none;
        color: var(--white-primary);
        padding: 12px 24px;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .gold-btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(212, 175, 55, 0.4);
        color: var(--white-primary);
        text-decoration: none;
    }

    .actions-cell {
        min-width: 250px;
    }

    @media (max-width: 768px) {
        .btn-group-custom {
            flex-direction: column;
            gap: 5px;
        }
        
        .custom-btn {
            font-size: 14px;
            padding: 8px 12px;
        }
    }
</style>

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col-sm-6">
                    <h1 class="m-0" style="color: var(--gold-primary); font-weight: 700; font-size: 2.5rem;">
                        <i class="fas fa-users mr-3"></i>Sellers Management
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb breadcrumb-gold float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Sellers</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Success Message -->
            @if(session('success'))
            <div class="alert gold-alert alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: white;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <!-- Filter and Search Card -->
            <div class="gold-card">
                <div class="gold-header d-flex justify-content-between align-items-center">
                    <h3><i class="fas fa-search mr-2"></i>Filter & Search</h3>
                    <div class="create-btn-container">
                        <a href="{{ route('admin.sellers.create') }}" class="gold-btn-create">
                            <i class="fas fa-plus"></i>
                            Add New Seller
                        </a>
                    </div>
                </div>
                <div class="card-body" style="padding: 25px;">
                    <form method="GET" action="{{ route('admin.sellers.index') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status" class="gold-form-label">
                                        <i class="fas fa-filter mr-1"></i>Status
                                    </label>
                                    <select class="form-control gold-form-control" id="status" name="status">
                                        <option value="">All Sellers</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="search" class="gold-form-label">
                                        <i class="fas fa-search mr-1"></i>Search
                                    </label>
                                    <input type="text" class="form-control gold-form-control" id="search" name="search"
                                        placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="gold-form-label">&nbsp;</label>
                                    <div>
                                        <button type="submit" class="gold-btn-primary btn-block">
                                            <i class="fas fa-search mr-2"></i>Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sellers Table Card -->
            <div class="gold-card">
                <div class="gold-header d-flex justify-content-between align-items-center">
                    <h3><i class="fas fa-list mr-2"></i>Sellers List ({{ $sellers->total() }} Total)</h3>
                    <div class="card-tools">
                        <button type="button" class="gold-btn-success mr-2" onclick="bulkAction('approve')">
                            <i class="fas fa-check mr-1"></i> Approve Selected
                        </button>
                        <button type="button" class="gold-btn-danger" onclick="bulkAction('reject')">
                            <i class="fas fa-times mr-1"></i> Reject Selected
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <form id="bulkForm" method="POST" action="{{ route('admin.sellers.bulk-action') }}">
                        @csrf
                        <input type="hidden" name="action" id="bulkAction">

                        <div class="gold-table">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">
                                            <input type="checkbox" id="selectAll" class="gold-checkbox">
                                        </th>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Stores</th>
                                        <th>Status</th>
                                        <th>Registered</th>
                                        <th class="actions-cell">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sellers as $seller)
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="seller_ids[]" value="{{ $seller->id }}" class="seller-checkbox gold-checkbox">
                                        </td>
                                        <td>
                                            <span style="color: var(--gold-primary); font-weight: 600;">#{{ $seller->id }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="mr-3">
                                                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--gold-primary), var(--gold-accent)); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700;">
                                                        {{ strtoupper(substr($seller->name, 0, 1)) }}
                                                    </div>
                                                </div>
                                                <div>
                                                    <strong style="color: var(--text-dark);">{{ $seller->name }}</strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="color: var(--text-muted);">{{ $seller->email }}</td>
                                        <td style="color: var(--text-muted);">{{ $seller->phone ?? 'N/A' }}</td>
                                        <td>
                                            <span class="gold-badge-info">{{ $seller->stores->count() }}</span>
                                        </td>
                                        <td>
                                            @if($seller->is_approved)
                                            <span class="gold-badge-success">Approved</span>
                                            @else
                                            <span class="gold-badge-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td style="color: var(--text-muted);">
                                            {{ $seller->created_at ? $seller->created_at->format('M d, Y') : 'N/A' }}
                                        </td>
                                        <td class="actions-cell">
                                            <div class="btn-group-custom">
                                                <!-- View Button -->
                                                <a href="{{ route('admin.sellers.show', $seller) }}"
                                                    class="custom-btn gold-btn"
                                                    title="View Seller Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <!-- Edit Button -->
                                                <a href="{{ route('admin.sellers.edit', $seller) }}"
                                                    class="custom-btn edit-btn"
                                                    title="Edit Seller">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <!-- Approve / Reject Button -->
                                                <form method="POST" action="{{ route('admin.sellers.toggle-status', $seller) }}" style="display: inline;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="custom-btn {{ $seller->is_approved ? 'reject-btn' : 'approve-btn' }}"
                                                        title="{{ $seller->is_approved ? 'Reject Seller' : 'Approve Seller' }}"
                                                        onclick="return confirm('Are you sure you want to {{ $seller->is_approved ? 'reject' : 'approve' }} this seller?')">
                                                        <i class="fas {{ $seller->is_approved ? 'fa-times' : 'fa-check' }}"></i>
                                                    </button>
                                                </form>

                                                <!-- Delete Button -->
                                                <form method="POST" action="{{ route('admin.sellers.destroy', $seller) }}" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="custom-btn delete-btn"
                                                        title="Delete Seller"
                                                        onclick="return confirm('Are you sure you want to delete this seller? This action cannot be undone.')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9">
                                            <div class="empty-state">
                                                <i class="fas fa-users-slash empty-state-icon"></i>
                                                <h4 style="color: var(--gold-primary); font-weight: 600; margin-bottom: 10px;">No Sellers Found</h4>
                                                <p>No sellers match your current filters.</p>
                                                <a href="{{ route('admin.sellers.create') }}" class="gold-btn-primary mt-3">
                                                    <i class="fas fa-plus mr-2"></i>Add First Seller
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
                @if($sellers->hasPages())
                <div class="card-footer" style="background: var(--white-secondary); padding: 20px;">
                    {{ $sellers->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </section>
</div>

<script>
    // Select All Checkbox functionality
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const sellerCheckboxes = document.querySelectorAll('.seller-checkbox');

    // Handle select all checkbox
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            sellerCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }

    // Handle individual checkboxes
    sellerCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (!selectAllCheckbox) return;
            
            const checkedCount = document.querySelectorAll('.seller-checkbox:checked').length;
            const totalCount = sellerCheckboxes.length;
            
            selectAllCheckbox.checked = checkedCount === totalCount;
            selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < totalCount;
        });
    });

    // Auto-hide success messages
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 500);
        }, 4000);
    });

    // Add slide animation styles
    addSlideAnimationStyles();
});

// Bulk Action Function
function bulkAction(action) {
    const checkedBoxes = document.querySelectorAll('.seller-checkbox:checked');

    if (checkedBoxes.length === 0) {
        showAlert('Please select at least one seller.', 'error');
        return false;
    }

    const actionText = action === 'approve' ? 'approve' : 'reject';
    const confirmMessage = `Are you sure you want to ${actionText} ${checkedBoxes.length} selected seller(s)?`;

    if (confirm(confirmMessage)) {
        // Show loading state
        const approveBtn = document.querySelector('[onclick="bulkAction(\'approve\')"]');
        const rejectBtn = document.querySelector('[onclick="bulkAction(\'reject\')"]');
        
        if (approveBtn) approveBtn.disabled = true;
        if (rejectBtn) rejectBtn.disabled = true;
        
        const bulkActionInput = document.getElementById('bulkAction');
        const bulkForm = document.getElementById('bulkForm');
        
        if (bulkActionInput && bulkForm) {
            bulkActionInput.value = action;
            bulkForm.submit();
        }
    }
}

// Individual status toggle function
function toggleSellerStatus(sellerId, currentStatus) {
    const newStatus = currentStatus ? 'reject' : 'approve';
    const actionText = currentStatus ? 'reject' : 'approve';
    
    if (confirm(`Are you sure you want to ${actionText} this seller?`)) {
        // Create and submit form for individual status change
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/sellers/${sellerId}/toggle-status`;
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]') || 
                         document.querySelector('input[name="_token"]');
        
        if (csrfToken) {
            const tokenInput = document.createElement('input');
            tokenInput.type = 'hidden';
            tokenInput.name = '_token';
            tokenInput.value = csrfToken.content || csrfToken.value;
            form.appendChild(tokenInput);
        }
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
    
    return false;
}

// Custom Alert Function
function showAlert(message, type = 'error') {
    // Remove existing alerts
    const existingAlerts = document.querySelectorAll('.custom-alert');
    existingAlerts.forEach(alert => alert.remove());

    const alertDiv = document.createElement('div');
    alertDiv.className = 'custom-alert';
    
    const bgColor = type === 'error' 
        ? 'linear-gradient(135deg, #DC3545 0%, #E74C3C 100%)' 
        : 'linear-gradient(135deg, #28A745 0%, #20C997 100%)';
    
    const iconClass = type === 'error' ? 'fa-exclamation-triangle' : 'fa-check-circle';
    
    alertDiv.innerHTML = `
        <div style="
            background: ${bgColor};
            color: white;
            border: none;
            border-radius: 10px;
            padding: 15px 20px;
            box-shadow: 0 4px 15px rgba(${type === 'error' ? '220, 53, 69' : '40, 167, 69'}, 0.3);
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            animation: slideInRight 0.5s ease-out;
            max-width: 300px;
            font-family: inherit;
            font-size: 14px;
            display: flex;
            align-items: center;
            cursor: pointer;
        ">
            <i class="fas ${iconClass}" style="margin-right: 8px;"></i>
            ${message}
        </div>
    `;

    document.body.appendChild(alertDiv);

    // Auto remove after 4 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
            alertDiv.style.transform = 'translateX(100%)';
            alertDiv.style.opacity = '0';
            
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.parentNode.removeChild(alertDiv);
                }
            }, 300);
        }
    }, 4000);

    // Click to dismiss
    alertDiv.addEventListener('click', function() {
        if (this.parentNode) {
            this.style.transition = 'transform 0.3s ease, opacity 0.3s ease';
            this.style.transform = 'translateX(100%)';
            this.style.opacity = '0';
            
            setTimeout(() => {
                if (this.parentNode) {
                    this.parentNode.removeChild(this);
                }
            }, 300);
        }
    });
}

// Add CSS for slide animation
function addSlideAnimationStyles() {
    if (document.getElementById('slide-animation-styles')) return;
    
    const style = document.createElement('style');
    style.id = 'slide-animation-styles';
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .custom-alert {
            transition: all 0.3s ease;
        }
        
        .custom-alert:hover {
            transform: translateX(-5px);
        }
    `;
    document.head.appendChild(style);
}

// Form validation helper
function validateBulkForm() {
    const checkedBoxes = document.querySelectorAll('.seller-checkbox:checked');
    return checkedBoxes.length > 0;
}

// Confirmation dialog helper
function confirmAction(message, callback) {
    if (confirm(message)) {
        if (typeof callback === 'function') {
            callback();
        }
        return true;
    }
    return false;
}

// Initialize tooltips if Bootstrap is available
function initializeTooltips() {
    if (typeof $ !== 'undefined' && $.fn.tooltip) {
        $('[title]').tooltip();
    }
}

// Call initialize tooltips when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(initializeTooltips, 100);
    
    // Add click handlers for status toggle buttons
    document.querySelectorAll('.approve-btn, .reject-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            if (form) {
                const isApproveAction = this.classList.contains('approve-btn');
                const actionText = isApproveAction ? 'approve' : 'reject';
                
                if (confirm(`Are you sure you want to ${actionText} this seller?`)) {
                    // Show loading state
                    this.disabled = true;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    
                    // Handle status change with visual feedback
                    handleStatusChange(this, isApproveAction, form);
                }
            }
        });
    });
    
    // Add click handlers for delete buttons
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            if (form) {
                if (confirm('Are you sure you want to delete this seller? This action cannot be undone.')) {
                    // Show loading state
                    this.disabled = true;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    form.submit();
                }
            }
        });
    });
});

// Handle status change with immediate visual feedback
function handleStatusChange(button, isApproveAction, form) {
    const row = button.closest('tr');
    const statusCell = row.querySelector('td:nth-child(7)'); // Status column
    
    // Simulate the status change immediately for better UX
    setTimeout(() => {
        if (statusCell) {
            const statusBadge = statusCell.querySelector('.gold-badge-success, .gold-badge-warning');
            if (statusBadge) {
                if (isApproveAction) {
                    statusBadge.className = 'gold-badge-success';
                    statusBadge.textContent = 'Approved';
                } else {
                    statusBadge.className = 'gold-badge-warning';
                    statusBadge.textContent = 'Pending';
                }
            }
        }
        
        // Update the button to reflect new state
        if (isApproveAction) {
            button.className = 'custom-btn reject-btn';
            button.innerHTML = '<i class="fas fa-times"></i>';
            button.title = 'Reject Seller';
        } else {
            button.className = 'custom-btn approve-btn';
            button.innerHTML = '<i class="fas fa-check"></i>';
            button.title = 'Approve Seller';
        }
        
        button.disabled = false;
        
        // Show success message
        showAlert(`Seller ${isApproveAction ? 'approved' : 'rejected'} successfully!`, 'success');
        
        // Submit form after visual updates
        form.submit();
    }, 1000);
}
</script>
@endsection