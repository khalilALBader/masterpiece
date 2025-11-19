@extends('layouts.admin.app')

@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #fdfbf7 0%, #fff8e7 100%);">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0" style="color: #b8860b; font-weight: 600;">All Users</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right" style="background: rgba(184, 134, 11, 0.1); border-radius: 20px; padding: 8px 15px;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #b8860b; text-decoration: none;">Home</a></li>
                        <li class="breadcrumb-item active" style="color: #8b6914;">Users</li>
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
                <div class="alert alert-dismissible fade show" role="alert" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border: 1px solid #b8860b; color: #8b6914; border-radius: 10px;">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="color: #8b6914;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card" style="background: white; border: 2px solid #ffd700; border-radius: 15px; box-shadow: 0 8px 25px rgba(184, 134, 11, 0.2);">
                <div class="card-header" style="background: linear-gradient(135deg, #ffd700, #ffed4e); border-radius: 15px 15px 0 0; border: none;">
                    <h3 class="card-title" style="color: white; font-weight: 600; margin: 0;">
                        <i class="fas fa-users mr-2"></i>User List
                    </h3>
                </div>
                
                <!-- Search Bar -->
                <div class="card-body" style="padding: 1.5rem 2rem 0 2rem; background: white;">
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <div class="input-group">
                                <input type="text" 
                                       id="searchInput" 
                                       class="form-control" 
                                       placeholder="Search by ID, Name, Email, or Orders Count..." 
                                       style="border: 2px solid #f0e68c; border-radius: 25px 0 0 25px; padding: 10px 15px; background: #fdfbf7;">
                                <div class="input-group-append">
                                    <button class="btn" 
                                            type="button" 
                                            id="searchBtn"
                                            style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: white; border: none; border-radius: 0 25px 25px 0; font-weight: 500; padding: 10px 20px;">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button class="btn" 
                                    id="clearBtn"
                                    style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; border: none; border-radius: 25px; font-weight: 500; padding: 10px 20px; width: 100%;">
                                <i class="fas fa-times"></i> Clear Search
                            </button>
                        </div>
                    </div>
                    
                    <!-- Search Stats -->
                    <div class="row mb-2">
                        <div class="col-12">
                            <div id="searchStats" style="color: #8b6914; font-size: 0.9rem; display: none;">
                                <i class="fas fa-info-circle mr-1"></i>
                                Showing <span id="visibleCount">0</span> of <span id="totalCount">{{ count($users) }}</span> users
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body table-responsive p-0" style="padding-top: 0 !important;">
                    <table class="table table-hover text-nowrap" id="usersTable" style="margin: 0;">
                        <thead style="background: #fdfbf7;">
                            <tr>
                                <th style="color: #b8860b; font-weight: 600; padding: 1rem;">ID</th>
                                <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Name</th>
                                <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Email</th>
                                <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Orders Count</th>
                                <th style="color: #b8860b; font-weight: 600; padding: 1rem;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                            <tr style="border-bottom: 1px solid #f0e68c;" class="user-row">
                                <td style="color: #8b6914; padding: 1rem;">{{ $user->id }}</td>
                                <td style="color: #8b6914; padding: 1rem;">{{ $user->name }}</td>
                                <td style="color: #8b6914; padding: 1rem;">{{ $user->email }}</td>
                                <td style="color: #b8860b; font-weight: 600; padding: 1rem;">{{ $user->orders_count }}</td>
                                <td style="padding: 1rem;">
                                    <a href="{{ route('admin.users.show', $user) }}" 
                                       class="btn btn-sm mb-1"
                                       style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: white; border: none; padding: 6px 12px; border-radius: 15px; font-weight: 500; text-decoration: none;">
                                        <i class="fas fa-eye mr-1"></i>View Orders
                                    </a>

                                    @if(!$user->is_admin)
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm"
                                                    style="background: linear-gradient(135deg, #dc3545, #c82333); color: white; border: none; padding: 6px 12px; border-radius: 15px; font-weight: 500;"
                                                    onclick="return confirm('Are you sure you want to delete this user?');">
                                                <i class="fas fa-trash mr-1"></i>Delete
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    <!-- No Results Message (Hidden by default) -->
                    <div id="noResults" style="display: none; text-align: center; padding: 3rem;">
                        <div style="background: #fdfbf7; border: 2px solid #f0e68c; border-radius: 15px; padding: 2rem; margin: 2rem;">
                            <i class="fas fa-search" style="font-size: 3rem; color: #b8860b; margin-bottom: 1rem;"></i>
                            <h4 style="color: #b8860b; margin-bottom: 0.5rem;">No Users Found</h4>
                            <p style="color: #8b6914; margin: 0;">No users match your search criteria.</p>
                        </div>
                    </div>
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
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(184, 134, 11, 0.4) !important;
    transition: all 0.3s ease;
}

.table-hover tbody tr:hover {
    background-color: rgba(255, 215, 0, 0.1) !important;
}

/* Search highlight */
.highlight {
    background-color: rgba(255, 215, 0, 0.4) !important;
    font-weight: bold;
    border-radius: 3px;
    padding: 1px 2px;
}

/* Smooth transitions */
.user-row {
    transition: all 0.3s ease;
}

.fade-out {
    opacity: 0.3;
    transition: opacity 0.3s ease;
}

/* Search input focus */
#searchInput:focus {
    outline: none;
    border-color: #b8860b;
    box-shadow: 0 0 0 0.2rem rgba(184, 134, 11, 0.25);
}

/* Loading animation */
.loading {
    position: relative;
}

.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #b8860b;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    const clearBtn = document.getElementById('clearBtn');
    const usersTable = document.getElementById('usersTable');
    const noResults = document.getElementById('noResults');
    const userRows = document.querySelectorAll('.user-row');
    const searchStats = document.getElementById('searchStats');
    const visibleCount = document.getElementById('visibleCount');
    const totalCount = document.getElementById('totalCount');

    let searchTimeout;

    // Function to update search stats
    function updateStats(visible, total) {
        visibleCount.textContent = visible;
        totalCount.textContent = total;
        
        if (searchInput.value.trim() !== '') {
            searchStats.style.display = 'block';
        } else {
            searchStats.style.display = 'none';
        }
    }

    // Function to perform search
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        let visibleRows = 0;

        // Add loading effect
        searchBtn.classList.add('loading');
        searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Searching...';

        setTimeout(() => {
            userRows.forEach(row => {
                const id = row.children[0].textContent.toLowerCase();
                const name = row.children[1].textContent.toLowerCase();
                const email = row.children[2].textContent.toLowerCase();
                const ordersCount = row.children[3].textContent.toLowerCase();

                const isMatch = id.includes(searchTerm) || 
                               name.includes(searchTerm) || 
                               email.includes(searchTerm) || 
                               ordersCount.includes(searchTerm);

                if (isMatch || searchTerm === '') {
                    row.style.display = '';
                    row.classList.remove('fade-out');
                    visibleRows++;
                    
                    // Highlight matching text
                    if (searchTerm !== '') {
                        highlightText(row, searchTerm);
                    } else {
                        removeHighlight(row);
                    }
                } else {
                    row.style.display = 'none';
                    removeHighlight(row);
                }
            });

            // Show/hide no results message
            if (visibleRows === 0 && searchTerm !== '') {
                usersTable.style.display = 'none';
                noResults.style.display = 'block';
            } else {
                usersTable.style.display = '';
                noResults.style.display = 'none';
            }

            // Update stats
            updateStats(visibleRows, userRows.length);

            // Remove loading effect
            searchBtn.classList.remove('loading');
            searchBtn.innerHTML = '<i class="fas fa-search"></i> Search';
        }, 300);
    }

    // Function to highlight matching text
    function highlightText(row, searchTerm) {
        const cells = row.querySelectorAll('td:not(:last-child)'); // Exclude actions column
        cells.forEach(cell => {
            const originalText = cell.getAttribute('data-original') || cell.innerHTML;
            cell.setAttribute('data-original', originalText);
            
            const regex = new RegExp(`(${escapeRegExp(searchTerm)})`, 'gi');
            const highlightedText = originalText.replace(regex, '<span class="highlight">$1</span>');
            cell.innerHTML = highlightedText;
        });
    }

    // Function to remove highlights
    function removeHighlight(row) {
        const cells = row.querySelectorAll('td:not(:last-child)');
        cells.forEach(cell => {
            const originalText = cell.getAttribute('data-original');
            if (originalText) {
                cell.innerHTML = originalText;
            }
        });
    }

    // Function to escape special regex characters
    function escapeRegExp(string) {
        return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    // Function to clear search
    function clearSearch() {
        searchInput.value = '';
        userRows.forEach(row => {
            row.style.display = '';
            row.classList.remove('fade-out');
            removeHighlight(row);
        });
        
        usersTable.style.display = '';
        noResults.style.display = 'none';
        searchStats.style.display = 'none';
        
        searchInput.focus();
    }

    // Event listeners
    if (searchBtn) {
        searchBtn.addEventListener('click', performSearch);
    }
    
    if (clearBtn) {
        clearBtn.addEventListener('click', clearSearch);
    }
    
    if (searchInput) {
        // Real-time search with debounce
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 400);
        });

        // Search on Enter key
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                clearTimeout(searchTimeout);
                performSearch();
            }
        });

        // Search on Escape key (clear)
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                clearSearch();
            }
        });
    }

    // Advanced search features
    const advancedSearchPatterns = {
        id: /^id:\s*(\d+)$/i,
        name: /^name:\s*(.+)$/i,
        email: /^email:\s*(.+)$/i,
        orders: /^orders:\s*(\d+)$/i
    };

    // Enhanced search function for advanced patterns
    function enhancedSearch(searchTerm) {
        let isAdvancedSearch = false;
        let searchField = '';
        let searchValue = '';

        // Check for advanced search patterns
        for (const [field, pattern] of Object.entries(advancedSearchPatterns)) {
            const match = searchTerm.match(pattern);
            if (match) {
                isAdvancedSearch = true;
                searchField = field;
                searchValue = match[1].toLowerCase();
                break;
            }
        }

        let visibleRows = 0;

        userRows.forEach(row => {
            let isMatch = false;

            if (isAdvancedSearch) {
                // Advanced search by specific field
                switch (searchField) {
                    case 'id':
                        isMatch = row.children[0].textContent.includes(searchValue);
                        break;
                    case 'name':
                        isMatch = row.children[1].textContent.toLowerCase().includes(searchValue);
                        break;
                    case 'email':
                        isMatch = row.children[2].textContent.toLowerCase().includes(searchValue);
                        break;
                    case 'orders':
                        isMatch = row.children[3].textContent.includes(searchValue);
                        break;
                }
            } else {
                // Regular search across all fields
                const id = row.children[0].textContent.toLowerCase();
                const name = row.children[1].textContent.toLowerCase();
                const email = row.children[2].textContent.toLowerCase();
                const ordersCount = row.children[3].textContent.toLowerCase();

                isMatch = id.includes(searchTerm) || 
                         name.includes(searchTerm) || 
                         email.includes(searchTerm) || 
                         ordersCount.includes(searchTerm);
            }

            if (isMatch || searchTerm === '') {
                row.style.display = '';
                visibleRows++;
                
                if (searchTerm !== '') {
                    highlightText(row, isAdvancedSearch ? searchValue : searchTerm);
                } else {
                    removeHighlight(row);
                }
            } else {
                row.style.display = 'none';
                removeHighlight(row);
            }
        });

        return visibleRows;
    }

    // Update perform search to use enhanced search
    const originalPerformSearch = performSearch;
    performSearch = function() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        
        searchBtn.classList.add('loading');
        searchBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Searching...';

        setTimeout(() => {
            const visibleRows = enhancedSearch(searchTerm);

            // Show/hide no results message
            if (visibleRows === 0 && searchTerm !== '') {
                usersTable.style.display = 'none';
                noResults.style.display = 'block';
            } else {
                usersTable.style.display = '';
                noResults.style.display = 'none';
            }

            // Update stats
            updateStats(visibleRows, userRows.length);

            // Remove loading effect
            searchBtn.classList.remove('loading');
            searchBtn.innerHTML = '<i class="fas fa-search"></i> Search';
        }, 300);
    };

    // Show search tips on focus
    searchInput.addEventListener('focus', function() {
        if (!this.value) {
            this.placeholder = 'Try: "name:john", "email:@gmail", "id:123", "orders:5" or just type...';
        }
    });

    searchInput.addEventListener('blur', function() {
        if (!this.value) {
            this.placeholder = 'Search by ID, Name, Email, or Orders Count...';
        }
    });
});
</script>
@endsection