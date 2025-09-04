<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 280px;
            --sidebar-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --sidebar-shadow: 0 10px 30px rgba(0,0,0,0.15);
            --nav-hover: rgba(255,255,255,0.1);
            --nav-active: rgba(255,255,255,0.2);
            --text-primary: #ffffff;
            --text-secondary: rgba(255,255,255,0.8);
            --border-color: rgba(255,255,255,0.1);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .main-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            box-shadow: var(--sidebar-shadow);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 4px;
        }

        /* Sidebar Header */
        .sidebar-header {
            padding: 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 1rem;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-primary);
            transition: all 0.3s ease;
        }

        .sidebar-brand:hover {
            color: var(--text-primary);
            transform: scale(1.05);
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            backdrop-filter: blur(10px);
        }

        .brand-text {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            background: linear-gradient(45deg, #fff, rgba(255,255,255,0.8));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Navigation */
        .sidebar-nav {
            padding: 0 1rem;
        }

        .nav-section {
            margin-bottom: 2rem;
        }

        .nav-section-title {
            color: var(--text-secondary);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 1rem 0.5rem;
            margin-bottom: 0.5rem;
        }

        .nav-item {
            margin-bottom: 0.25rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 0.875rem 1rem;
            border-radius: 12px;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-link:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 3px;
            height: 100%;
            background: #fff;
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--text-primary);
            background: var(--nav-hover);
            transform: translateX(5px);
            backdrop-filter: blur(10px);
        }

        .nav-link.active:before {
            transform: scaleY(1);
        }

        .nav-icon {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            opacity: 0.9;
        }

        .nav-text {
            font-size: 0.95rem;
            flex: 1;
        }

        .nav-badge {
            background: rgba(255,255,255,0.2);
            color: var(--text-primary);
            font-size: 0.75rem;
            padding: 0.2rem 0.5rem;
            border-radius: 10px;
            backdrop-filter: blur(10px);
        }

        /* User Profile */
        .user-profile {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1.5rem;
            border-top: 1px solid var(--border-color);
            background: rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.75rem;
            border-radius: 12px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .user-info:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-2px);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(45deg, #ff6b6b, #feca57);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
            font-size: 1rem;
        }

        .user-details {
            flex: 1;
            min-width: 0;
        }

        .user-name {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 0.9rem;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            color: var(--text-secondary);
            font-size: 0.75rem;
            margin: 0;
        }

        .logout-btn {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 1rem;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            color: #ff6b6b;
            background: rgba(255,107,107,0.1);
        }

        /* Content Area */
        .content-wrapper {
            flex: 1;
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .content-area {
            padding: 2rem;
            min-height: 100vh;
        }

        /* Mobile Toggle */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: var(--sidebar-bg);
            border: none;
            color: white;
            padding: 0.75rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
        }

        .sidebar-toggle:hover {
            transform: scale(1.05);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar-toggle {
                display: block;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .content-wrapper {
                margin-left: 0;
            }

            .content-area {
                padding: 5rem 1rem 2rem;
            }
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .nav-item {
            animation: slideIn 0.3s ease forwards;
            animation-delay: calc(var(--i) * 0.1s);
            opacity: 0;
        }

        .nav-item:nth-child(1) { --i: 1; }
        .nav-item:nth-child(2) { --i: 2; }
        .nav-item:nth-child(3) { --i: 3; }
        .nav-item:nth-child(4) { --i: 4; }
        .nav-item:nth-child(5) { --i: 5; }
        .nav-item:nth-child(6) { --i: 6; }

        /* Glassmorphism Effect */
        .glass-effect {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>
    <!-- Mobile Toggle Button -->
    <button class="sidebar-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <div class="main-container">
        <!-- Modern Sidebar -->
        <nav class="sidebar" id="sidebar">
            <!-- Sidebar Header -->
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="sidebar-brand">
                    <div class="brand-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <h1 class="brand-text">POS Pro</h1>
                </a>
            </div>

            <!-- Navigation Menu -->
            <div class="sidebar-nav">
                <div class="nav-section">
                    <div class="nav-section-title">Main Menu</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-home"></i>
                                <span class="nav-text">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cash-register"></i>
                                <span class="nav-text">Transactions</span>
                                <span class="nav-badge">New</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="nav-section">
                    <div class="nav-section-title">Management</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <span class="nav-text">Customers</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-box"></i>
                                <span class="nav-text">Products</span>
                            </a>
                        </li>
                        
                        {{-- Tampilkan menu Users hanya jika bukan Kasir --}}
                        @auth
                            @if(auth()->user()->jabatan !== 'Kasir')
                                <li class="nav-item">
                                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                        <i class="nav-icon fas fa-user-cog"></i>
                                        <span class="nav-text">User Management</span>
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </div>
            </div>

            <!-- User Profile Section -->
            <div class="user-profile">
                @auth
                <div class="user-info">
                    <div class="user-avatar">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="user-details">
                        <p class="user-name">{{ auth()->user()->name }}</p>
                        <p class="user-role">{{ auth()->user()->jabatan ?? 'User' }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="logout-btn" title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
                @else
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-details">
                        <p class="user-name">Guest User</p>
                        <p class="user-role">Not logged in</p>
                    </div>
                </div>
                @endauth
            </div>
        </nav>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <div class="content-area">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Real-time Clock
        function updateTime() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                timeZone: 'Asia/Jakarta'
            };
            
            const timeString = now.toLocaleDateString('id-ID', options);
            document.getElementById('timeDisplay').textContent = timeString;
        }
        
        // Update time every second
        setInterval(updateTime, 1000);
        updateTime(); // Initial call

        // Dynamic Page Title and Breadcrumb
        function updatePageInfo() {
            const path = window.location.pathname;
            const pageTitle = document.getElementById('pageTitle');
            const breadcrumb = document.getElementById('breadcrumbNav');
            
            let title = 'Dashboard';
            let breadcrumbHTML = '<i class="fas fa-home"></i><span>Dashboard</span>';
            
            if (path.includes('/customers')) {
                title = 'Customers';
                breadcrumbHTML = '<i class="fas fa-home"></i><span>Dashboard</span><i class="fas fa-chevron-right"></i><span>Customers</span>';
            } else if (path.includes('/products')) {
                title = 'Products';
                breadcrumbHTML = '<i class="fas fa-home"></i><span>Dashboard</span><i class="fas fa-chevron-right"></i><span>Products</span>';
            } else if (path.includes('/transactions')) {
                title = 'Transactions';
                breadcrumbHTML = '<i class="fas fa-home"></i><span>Dashboard</span><i class="fas fa-chevron-right"></i><span>Transactions</span>';
            } else if (path.includes('/users')) {
                title = 'User Management';
                breadcrumbHTML = '<i class="fas fa-home"></i><span>Dashboard</span><i class="fas fa-chevron-right"></i><span>Users</span>';
            }
            
            pageTitle.textContent = title;
            breadcrumb.innerHTML = breadcrumbHTML;
        }
        
        // Update page info on load
        updatePageInfo();

        // Toggle Sidebar for Mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.querySelector('.sidebar-toggle');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !toggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });

        // Add active class to current page
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
        });

        // Smooth hover effects
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px) scale(1.02)';
            });
            
            link.addEventListener('mouseleave', function() {
                if (!this.classList.contains('active')) {
                    this.style.transform = 'translateX(0) scale(1)';
                }
            });
        });

        // Notification click handler
        document.querySelector('.notification-btn').addEventListener('click', function() {
            // You can implement notification dropdown here
            alert('Notifications clicked! You can implement a dropdown here.');
        });
    </script>
</body>
</html>