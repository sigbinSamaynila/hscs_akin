<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HSCS Sales & Inventory System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #0b5ed7;
            --primary-light: #e3f2fd;
            --secondary: #6c757d;
            --success: #198754;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #212529;
            --sidebar-bg: linear-gradient(180deg, var(--primary) 0%, #1e88e5 100%);
            --card-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            color: var(--dark);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Elegant sidebar */
        .sidebar {
            height: 100vh;
            width: 280px;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--sidebar-bg);
            box-shadow: 5px 0 25px rgba(13, 110, 253, 0.15);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: var(--transition);
        }

        /* Profile section */
        .profile {
            text-align: center;
            padding: 40px 20px 30px;
            background: rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.8);
            object-fit: cover;
            margin-bottom: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .profile h5 {
            color: white;
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .profile-role {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            background: rgba(255, 255, 255, 0.15);
            padding: 4px 15px;
            border-radius: 20px;
            display: inline-block;
        }

        /* Navigation */
        .nav-links {
            padding: 0 20px;
            flex: 1;
            overflow-y: auto;
        }

        .nav-item {
            margin-bottom: 8px;
            position: relative;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 14px 20px;
            border-radius: 12px;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: var(--transition);
            font-weight: 500;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }

        .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            margin-right: 15px;
            text-align: center;
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            right: 20px;
            width: 6px;
            height: 6px;
            background: white;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Collapsible menu */
        .collapse-link {
            background: rgba(255, 255, 255, 0.1) !important;
        }

        .sub-menu {
            padding-left: 45px;
            margin-top: 5px;
        }

        .sub-link {
            padding: 10px 20px;
            font-size: 0.9rem;
            border-radius: 8px;
            margin-bottom: 4px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .sub-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .sub-link i {
            font-size: 1rem;
            width: 20px;
            margin-right: 12px;
            text-align: center;
        }

        /* Logout button */
        .logout-btn {
            margin: 20px;
            padding: 14px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: var(--transition);
            border: none;
            width: calc(100% - 40px);
            cursor: pointer;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* Main content area */
        .content {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Top navbar - FIXED FOR NO OVERLAP */
        .top-nav {
            background: white;
            padding: 20px 30px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 100;
        }

        .system-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .time-display {
            font-weight: 500;
            color: var(--secondary);
            background: var(--light);
            padding: 8px 20px;
            border-radius: 12px;
            font-size: 0.95rem;
        }

        /* Dashboard cards - PERFECTLY ALIGNED */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
            align-items: stretch;
        }

        .dashboard-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.8rem;
            color: white;
            flex-shrink: 0;
        }

        .icon-products { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .icon-sales { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .icon-stock { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }

        .card-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 100px;
        }

        .card-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
            line-height: 1;
        }

        .card-label {
            color: var(--secondary);
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .card-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--light);
            color: var(--secondary);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            white-space: nowrap;
        }

        /* Main content card */
        .main-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 35px;
            margin-bottom: 30px;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary);
        }

        /* Activity list */
        .activity-list {
            list-style: none;
            padding: 0;
        }

        .activity-item {
            padding: 20px;
            border-left: 4px solid var(--primary);
            margin-bottom: 15px;
            background: var(--light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: var(--transition);
        }

        .activity-item:hover {
            background: var(--primary-light);
            transform: translateX(5px);
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.1rem;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 3px;
        }

        .activity-time {
            color: var(--secondary);
            font-size: 0.85rem;
        }

        /* Responsive design */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .content {
                margin-left: 0;
                padding: 20px;
                padding-top: 80px; /* Added padding for mobile to prevent overlap */
            }
            
            .top-nav {
                padding: 15px 20px;
                position: fixed;
                top: 20px;
                left: 20px;
                right: 20px;
                z-index: 999;
            }
        }

        /* Mobile menu toggle */
        .menu-toggle {
            display: none;
            position: fixed;
            top: 25px;
            left: 25px;
            z-index: 1100;
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.3rem;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
            transition: var(--transition);
        }

        .menu-toggle:hover {
            background: var(--primary-dark);
            transform: rotate(90deg);
        }

        @media (max-width: 992px) {
            .menu-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
                top: 85px; /* Adjusted to not overlap with top-nav */
            }
        }

        /* Status indicators */
        .status-online {
            width: 10px;
            height: 10px;
            background: #43e97b;
            border-radius: 50%;
            display: inline-block;
            margin-right: 8px;
            animation: pulse 2s infinite;
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <!-- Profile Section -->
        <div class="profile">
            <img src="{{ asset('images/lebron.jpg') }}" alt="User Avatar" class="profile-img">
            <h5>{{ Auth::user()->firstname ?? 'Admin' }}</h5>
            <div class="profile-role capitalize">{{ Auth::user()->role ?? 'Administrator' }}</div>
        </div>

        <!-- Navigation Links -->
        <div class="nav-links">
            <div class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('inventory.index') }}" class="nav-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                    <i class="fas fa-boxes"></i>
                    <span>Inventory</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ route('pos.index') }}" class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart"></i>
                    <span>POS System</span>
                </a>
            </div>

            @if(Auth::check() && Auth::user()->role === 'admin')
                <div class="nav-item">
                    <a href="{{ route('sales.report') }}" class="nav-link {{ request()->routeIs('sales.report') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Sales Report</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="{{ route('activity.index') }}" class="nav-link {{ request()->routeIs('activity.index') ? 'active' : '' }}">
                        <i class="fas fa-history"></i>
                        <span>Activity Log</span>
                    </a>
                </div>

                <!-- Maintenance Menu -->
                <div class="nav-item">
                    <a class="nav-link collapse-link" data-bs-toggle="collapse" href="#maintenanceMenu">
                        <i class="fas fa-cog"></i>
                        <span>Maintenance</span>
                        <i class="fas fa-chevron-down ms-auto" style="font-size: 0.9rem;"></i>
                    </a>
                    <div class="collapse sub-menu" id="maintenanceMenu">
                        <a href="{{ route('maintenance.users.index') }}" class="sub-link">
                            <i class="fas fa-users"></i>
                            <span>Users</span>
                        </a>
                        <a href="{{ route('maintenance.categories.index') }}" class="sub-link">
                            <i class="fas fa-tags"></i>
                            <span>Categories</span>
                        </a>
                        <a href="{{ route('maintenance.products.index') }}" class="sub-link">
                            <i class="fas fa-box"></i>
                            <span>Products</span>
                        </a>
                        <a href="{{ route('maintenance.suppliers.index') }}" class="sub-link">
                            <i class="fas fa-truck"></i>
                            <span>Suppliers</span>
                        </a>
                        <a href="{{ route('maintenance.discount.vat.index') }}" class="sub-link">
                            <i class="fas fa-percent"></i>
                            <span>Discount & VAT</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Top Navigation - ONLY SHOWS ON DASHBOARD PAGE -->
        @if(request()->routeIs('dashboard'))
        <nav class="top-nav">
            <div class="system-title">
                <i class="fas fa-warehouse"></i>
                HSCS Sales & Inventory System
            </div>
            <div class="time-display" id="time-date"></div>
        </nav>
        @endif

        <!-- Dashboard Stats - ONLY SHOWS ON DASHBOARD PAGE -->
        @if(request()->routeIs('dashboard'))
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-icon icon-products">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="card-content">
                    <div class="card-value">123</div>
                    <div class="card-label">Total Products</div>
                </div>
                <div class="card-badge">
                    <span class="status-online"></span>
                    Updated
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-icon icon-sales">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="card-content">
                    <div class="card-value">₱45,000</div>
                    <div class="card-label">Total Sales</div>
                </div>
                <div class="card-badge">This Month</div>
            </div>

            <div class="dashboard-card">
                <div class="card-icon icon-stock">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="card-content">
                    <div class="card-value">8</div>
                    <div class="card-label">Low Stock Items</div>
                </div>
                <div class="card-badge">Needs Attention</div>
            </div>
        </div>

        <!-- Dashboard Overview -->
        <div class="main-card">
            <h3 class="section-title">
                <i class="fas fa-tachometer-alt"></i>
                Dashboard Overview
            </h3>
            
            <!-- REMOVED the duplicate "Recent Activity" text that was here -->
            @yield('content')
        </div>

        <!-- Recent Activity -->
        <div class="main-card">
            <h3 class="section-title">
                <i class="fas fa-history"></i>
                Recent Activity
            </h3>
            
            <ul class="activity-list">
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Product ABC was added to inventory</div>
                        <div class="activity-time">2 hours ago • Inventory Management</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Sale recorded: ₱1,500 by Staff</div>
                        <div class="activity-time">4 hours ago • POS System</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-user-tag"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Supplier XYZ updated contact details</div>
                        <div class="activity-time">Yesterday • Supplier Management</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">Monthly sales report generated</div>
                        <div class="activity-time">2 days ago • Reports</div>
                    </div>
                </li>
            </ul>
        </div>
        @else
       
        <div class="main-card">
            @yield('content')
        </div>
        @endif
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Live Time & Date
        function updateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('time-date').textContent = now.toLocaleDateString('en-US', options);
        }
        setInterval(updateTime, 1000);
        updateTime();

        // Mobile menu toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
            this.innerHTML = sidebar.classList.contains('active') 
                ? '<i class="fas fa-times"></i>' 
                : '<i class="fas fa-bars"></i>';
        });

        // Active link highlighting
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const links = document.querySelectorAll('.nav-link');
            
            links.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });

            // Auto-close sidebar on mobile when clicking outside
            document.addEventListener('click', function(event) {
                const sidebar = document.getElementById('sidebar');
                const menuToggle = document.getElementById('menuToggle');
                
                if (window.innerWidth <= 992 && 
                    sidebar.classList.contains('active') &&
                    !sidebar.contains(event.target) && 
                    !menuToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                    menuToggle.innerHTML = '<i class="fas fa-bars"></i>';
                }
            });
        });

        // Add loading effect to cards (only on dashboard)
        if (window.location.pathname === '/dashboard') {
            document.querySelectorAll('.dashboard-card').forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.style.animation = 'fadeIn 0.5s ease forwards';
            });
        }
    </script>
</body>
<style>
    .capitalize{
        text-transform:capitalize;
    }
</style>
</html>