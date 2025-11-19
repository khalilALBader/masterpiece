<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Gold & White Sidebar</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #ffffff 0%, #fefefe 50%, #f8f9fa 100%);
            box-shadow: 4px 0 20px rgba(212, 175, 55, 0.15);
            position: fixed;
            left: 0;
            top: 0;
            border-right: 1px solid rgba(212, 175, 55, 0.2);
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-logo {
            padding: 0;
        }

        .logo-header {
            background: linear-gradient(135deg, #d4af37 0%, #f4d03f 50%, #d4af37 100%);
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(212, 175, 55, 0.3);
            position: relative;
            overflow: hidden;
        }

        .logo-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
            font-size: 24px;
            font-weight: 700;
            z-index: 1;
            position: relative;
        }

        .logo i {
            margin-right: 12px;
            font-size: 28px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .nav-toggle {
            display: flex;
            gap: 8px;
            z-index: 1;
            position: relative;
        }

        .btn-toggle {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .btn-toggle:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .sidebar-wrapper {
            padding: 0;
            height: calc(100vh - 80px);
            overflow-y: auto;
        }

        .sidebar-wrapper::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .sidebar-wrapper::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #d4af37, #f4d03f);
            border-radius: 10px;
        }

        .sidebar-content {
            padding: 20px 0;
        }

        .nav {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-item {
            margin: 0 15px 8px 15px;
        }

        .nav-item a {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            color: #6c757d;
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            font-weight: 500;
            font-size: 15px;
        }

        .nav-item a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.1), transparent);
            transition: left 0.5s;
        }

        .nav-item a:hover::before {
            left: 100%;
        }

        .nav-item a:hover {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.1) 0%, rgba(244, 208, 63, 0.05) 100%);
            color: #d4af37;
            transform: translateX(8px);
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);
        }

        .nav-item.active a {
            background: linear-gradient(135deg, #d4af37 0%, #f4d03f 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
            transform: translateX(8px);
        }

        .nav-item.active a::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 60%;
            background: white;
            border-radius: 2px 0 0 2px;
        }

        .nav-item a i {
            font-size: 18px;
            margin-right: 16px;
            width: 24px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .nav-item a:hover i {
            transform: scale(1.1);
        }

        .nav-item.active a i {
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
        }

        .nav-item a p {
            margin: 0;
            font-weight: inherit;
            transition: all 0.3s ease;
        }

        /* Premium divider */
        .nav-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.3), transparent);
            margin: 20px 30px;
        }

        /* Hover effects for better UX */
        .nav-item a {
            border: 1px solid transparent;
        }

        .nav-item a:hover {
            border-color: rgba(212, 175, 55, 0.2);
        }

        .nav-item.active a {
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* Main content area */
        .main-content {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }

        .content-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .content-header h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }

        .content-header p {
            color: #6c757d;
            margin: 8px 0 0 0;
            font-size: 16px;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar" data-background-color="light">
        <div class="sidebar-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="gold">
                <a href="{{ route('seller.dashboard') }}" class="logo">
                    <i class="fas fa-crown"></i>
                    <span>Premium Store</span>
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="fas fa-angle-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more btn-toggle">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            </div>
            <!-- End Logo Header -->
        </div>
        
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">
                <ul class="nav nav-secondary">
                    
                    <div class="nav-divider"></div>
                    
                    <!-- Store Management -->
                    <li class="nav-item {{ request()->is('seller/stores*') ? 'active' : '' }}">
                        <a href="{{ route('seller.stores.index') }}">
                            <i class="fas fa-store-alt"></i>
                            <p>Store Management</p>
                        </a>
                    </li>
                    
                    <!-- About Page -->
                    <li class="nav-item {{ request()->is('seller/store/about*') ? 'active' : '' }}">
                        <a href="{{ route('seller.stores.about.edit') }}">
                            <i class="fas fa-info-circle"></i>
                            <p>About Page</p>
                        </a>
                    </li>
                    
                    <!-- Products -->
                    <li class="nav-item {{ request()->is('seller/products*') ? 'active' : '' }}">
                        <a href="{{ route('seller.products.index') }}">
                            <i class="fas fa-cube"></i>
                            <p>Products</p>
                        </a>
                    </li>
                    
                    <!-- Orders -->
                    <li class="nav-item {{ request()->is('seller/orders*') ? 'active' : '' }}">
                        <a href="{{ route('seller.orders.index') }}">
                            <i class="fas fa-shopping-bag"></i>
                            <p>Orders</p>
                        </a>
                    </li>

                    <div class="nav-divider"></div>

                    
                </ul>
            </div>

            <!-- Enhanced Logout Section -->
        <div class="logout-section">
          <ul class="nav">
            <li class="nav-item logout-item">
              <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i>
                <p>Logout</p>
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
              </form>
            </li>
          </ul>
        </div>
        </div>
    </div>

    <!-- Main Content Area -->
   

    <script>
        // Add interactive functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Remove the automatic active state switching since Laravel handles it
            // The active states are now controlled by Laravel's request()->is() method
            
            // Toggle sidebar on mobile
            const toggleBtns = document.querySelectorAll('.btn-toggle');
            const sidebar = document.querySelector('.sidebar');

            toggleBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            });
        });
    </script>
</body>
</html>