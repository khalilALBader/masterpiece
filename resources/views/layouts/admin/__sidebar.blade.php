<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Premium Gold & White Admin Sidebar</title>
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
      overflow-y: hidden;
      z-index: 1000;
      display: flex;
      flex-direction: column;
    }

    .sidebar-logo {
      padding: 0;
      flex-shrink: 0;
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
      0% {
        transform: translateX(-100%);
      }

      100% {
        transform: translateX(100%);
      }
    }

    .logo {
      display: flex;
      align-items: center;
      text-decoration: none;
      color: white;
      font-size: 20px;
      font-weight: 700;
      z-index: 1;
      position: relative;
    }

    .navbar-brand {
      height: 28px;
      margin-right: 12px;
      filter: brightness(0) saturate(100%) invert(100%);
      transition: transform 0.3s ease;
    }

    .navbar-brand:hover {
      transform: scale(1.1);
    }

    .nav-toggle {
      display: flex;
      gap: 8px;
      z-index: 1;
      position: relative;
    }

    .btn-toggle,
    .topbar-toggler {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.3);
      color: white;
      padding: 8px 12px;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
    }

    .btn-toggle:hover,
    .topbar-toggler:hover {
      background: rgba(255, 255, 255, 0.3);
      transform: translateY(-2px) scale(1.05);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .sidebar-wrapper {
      padding: 0;
      flex: 1;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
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

    .sidebar-wrapper::-webkit-scrollbar-thumb:hover {
      background: linear-gradient(180deg, #b8941f, #d4af37);
    }

    .sidebar-content {
      padding: 20px 0;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .nav {
      list-style: none;
      margin: 0;
      padding: 0;
      flex: 1;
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
      border: 1px solid transparent;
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
      border-color: rgba(212, 175, 55, 0.2);
    }

    .nav-item.active a {
      background: linear-gradient(135deg, #d4af37 0%, #f4d03f 100%);
      color: white;
      box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
      transform: translateX(8px);
      font-weight: 600;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
      border-color: rgba(255, 255, 255, 0.2);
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

    /* Logout section styling */
    .logout-section {
      margin-top: auto;
      padding: 20px 15px 20px 15px;
      border-top: 1px solid rgba(212, 175, 55, 0.2);
      background: linear-gradient(135deg, rgba(212, 175, 55, 0.05) 0%, rgba(244, 208, 63, 0.02) 100%);
    }

    .logout-item {
      margin: 0;
    }

    .logout-item a {
      background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
      color: white;
      border: 2px solid #dc3545;
      font-weight: 600;
      text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
      position: relative;
      overflow: hidden;
    }

    .logout-item a::before {
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    }

    .logout-item a:hover {
      background: linear-gradient(135deg, #c82333 0%, #dc3545 100%);
      color: white;
      transform: translateX(8px) translateY(-2px);
      box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
      border-color: #c82333;
    }

    .logout-item a i {
      color: white;
    }

    /* Alternative logout button style */
    .logout-button-alt {
      background: linear-gradient(135deg, rgba(220, 53, 69, 0.1) 0%, rgba(231, 76, 60, 0.05) 100%);
      border: 2px solid rgba(220, 53, 69, 0.3);
      color: #dc3545;
    }

    .logout-button-alt:hover {
      background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%);
      color: white;
      border-color: #dc3545;
    }

    /* User info section (optional) */
    .user-info {
      padding: 15px 20px;
      margin: 0 15px 15px 15px;
      background: linear-gradient(135deg, rgba(212, 175, 55, 0.1) 0%, rgba(244, 208, 63, 0.05) 100%);
      border-radius: 12px;
      border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .user-info .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, #d4af37 0%, #f4d03f 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      margin-right: 12px;
      font-size: 16px;
    }

    .user-info .user-details {
      flex: 1;
    }

    .user-info .user-name {
      font-weight: 600;
      color: #2c3e50;
      margin: 0;
      font-size: 14px;
    }

    .user-info .user-role {
      color: #6c757d;
      margin: 2px 0 0 0;
      font-size: 12px;
    }

    .user-info-container {
      display: flex;
      align-items: center;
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

    /* Demo styles for active states */
    .demo-buttons {
      position: fixed;
      top: 20px;
      right: 20px;
      background: white;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
      z-index: 1001;
    }

    .demo-buttons button {
      display: block;
      margin: 5px 0;
      padding: 8px 15px;
      background: #d4af37;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 12px;
    }

    .demo-buttons button:hover {
      background: #b8941f;
    }
  </style>
</head>

<body>
  <div class="sidebar" data-background-color="light">
    <div class="sidebar-logo">
      <!-- Logo Header -->
      <div class="logo-header" data-background-color="gold">
        <a href="#" class="logo">
          <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 40'%3E%3Ctext x='50' y='25' text-anchor='middle' fill='white' font-family='Arial, sans-serif' font-size='16' font-weight='bold'%3ELOGO%3C/text%3E%3C/svg%3E" alt="navbar brand" class="navbar-brand" height="20">
          <span>Admin Panel</span>
        </a>
        <div class="nav-toggle">
          <button class="btn btn-toggle toggle-sidebar">
            <i class="fas fa-bars"></i>
          </button>
          <button class="btn btn-toggle sidenav-toggler">
            <i class="fas fa-angle-left"></i>
          </button>
        </div>
        <button class="topbar-toggler more">
          <i class="fas fa-ellipsis-v"></i>
        </button>
      </div>
      <!-- End Logo Header -->
    </div>

    <div class="sidebar-wrapper scrollbar scrollbar-inner">
      <div class="sidebar-content">
        <ul class="nav nav-secondary">

          <!-- Categories -->
          <li class="nav-item">
            <a href="{{ route('admin.categories.index') }}">
              <i class="fas fa-folder"></i>
              <p>Categories</p>
            </a>
          </li>

          <!-- Sellers -->
          <li class="nav-item">
            <a href="{{ route('admin.sellers.index') }}">
              <i class="fas fa-users"></i>
              <p>Sellers</p>
            </a>
          </li>

          <!-- Stores -->
          <li class="nav-item">
            <a href="{{ route('admin.stores.index') }}">
              <i class="fas fa-store"></i>
              <p>Stores</p>
            </a>
          </li>

          <!-- Users -->
          <li class="nav-item">
            <a href="{{ route('admin.users.index') }}">
              <i class="fas fa-user-friends"></i>
              <p>Users</p>
            </a>
          </li>
        </ul>

        <!-- User Info Section (Optional) -->
        <div class="user-info">
          <div class="user-info-container">
            <div class="user-avatar">
              <i class="fas fa-user"></i>
            </div>
            <div class="user-details">
              <p class="user-name">Admin User</p>
              <p class="user-role">Administrator</p>
            </div>
          </div>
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
  </div>

  

  

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const navItems = document.querySelectorAll('.nav-item');

      navItems.forEach(item => {
        item.addEventListener('click', function(e) {
          const link = this.querySelector('a');

          // إذا الرابط يبدأ بـ "#" (يعني تبويب داخل الصفحة) امنع التنقل
          if (link && link.getAttribute('href').startsWith('#')) {
            e.preventDefault();

            // فعل العنصر النشط فقط للتبويبات الداخلية
            navItems.forEach(nav => nav.classList.remove('active'));
            this.classList.add('active');
          }
          // إذا الرابط هو Laravel route حقيقي، ما تعمل preventDefault
        });
      });

      // Toggle sidebar on mobile
      const toggleBtns = document.querySelectorAll('.btn-toggle');
      const sidebar = document.querySelector('.sidebar');

      toggleBtns.forEach(btn => {
        btn.addEventListener('click', function() {
          sidebar.classList.toggle('show');
        });
      });
    });

    // Demo function to set active states
    function setActive(section) {
      const navItems = document.querySelectorAll('.nav-secondary .nav-item');
      navItems.forEach(item => item.classList.remove('active'));
      
      const sectionMap = {
        'dashboard': 0,
        'categories': 1,
        'sellers': 2,
        'stores': 3,
        'users': 4
      };
      
      if (sectionMap[section] !== undefined) {
        navItems[sectionMap[section]].classList.add('active');
      }
    }

    // Logout confirmation (optional)
    document.querySelector('.logout-item a').addEventListener('click', function(e) {
      if (!confirm('Are you sure you want to logout?')) {
        e.preventDefault();
        return false;
      }
    });
  </script>
</body>

</html>