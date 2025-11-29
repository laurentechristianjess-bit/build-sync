<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Build Sync</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            overflow-x: hidden;
        }

        /* Sidebar */
        #sidebar {
            background-color: #d4c4a8;
            width: 220px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 60px;
            padding-bottom: 20px;
            /* extra padding for logout button */
            border-right: 1px solid #c0b28f;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, margin-left 0.3s ease;
            z-index: 1050;
            overflow-y: auto;
            /* allow scroll on mobile if content too tall */
        }

        #sidebar.collapsed {
            transform: translateX(-220px);
        }

        #sidebar .nav-link {
            color: #3a2f1f;
            font-size: 0.95rem;
        }

        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background-color: #5b472f;
            color: #fffbe0;
            border-radius: 2px;
        }

        #sidebar .profile-pic {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

        #sidebar .btn-logout {
            background-color: #3a2f1f;
            color: #fffbe0;
            border: 1px solid #3a2f1f;
            border-radius: 2px;
            width: 90%;
            margin: 0 auto;
            /* center in sidebar */
        }

        #sidebar .btn-logout:hover {
            background-color: #5b472f;
            border-color: #5b472f;
        }

        /* Main content */
        #main-content {
            margin-left: 220px;
            padding: 20px;
            transition: margin-left 0.3s ease;
        }

        #main-content.collapsed {
            margin-left: 0;
        }

        /* Toggle button */
        #sidebarToggle {
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            background-color: #3a2f1f;
            border: none;
            color: #fff;
            border-radius: 4px;
            transition: 0.3s;
        }

        #sidebarToggle:hover {
            background-color: #5b472f;
        }

        /* Overlay for mobile */
        #overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-220px);
                height: 100vh;
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #main-content {
                margin-left: 0;
            }

            #overlay.show {
                display: block;
            }
        }

        /* Company Name and Welcome */
        .company-name {
            font-weight: bold;
            font-size: 1.2rem;
            color: #3a2f1f;
        }

        .welcome-user {
            font-weight: lighter;
            font-size: 1rem;
            color: #3a2f1f;
        }
    </style>

</head>

<body>

    <!-- Sidebar -->
    <aside id="sidebar" class="collapsed"> <!-- collapsed by default -->
        <div class="text-center mb-3">
            <div class="company-name">BuildSync</div>
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="profile-pic mt-2 mb-1"
                alt="Profile">
            <div class="welcome-user">Welcome, {{ Auth::user()->first_name }}!</div>
        </div>

        <nav class="nav flex-column px-3">
            <a class="nav-link" href="{{ url('/home') }}"><i class="bi bi-house me-2"></i>Home</a>
            <a class="nav-link" href="{{ url('/shop') }}"><i class="bi bi-cart3 me-2"></i>Shop Items</a>
            <a class="nav-link" href="{{ url('/receipt') }}"><i class="bi bi-receipt me-2"></i>Receipts</a>
            <a class="nav-link" href="{{ url('/estimate-order') }}"><i class="bi bi-calculator me-2"></i>Estimate
                Order</a>
            <a class="nav-link" href="{{ url('/message') }}"><i class="bi bi-chat-fill me-2"></i>Message</a>
            @if (Auth::user()->username == 'admin')
                <a class="nav-link" href="{{ url('/add-client') }}"><i class="bi bi-person me-2"></i>Client</a>
                <a class="nav-link" href="{{ url('/add-item') }}"><i class="bi bi-book me-2"></i>Add Item</a>
                <a class="nav-link" href="{{ url('/view-order') }}"><i class="bi bi-box-seam me-2"></i>View Order</a>
                <a class="nav-link" href="{{ url('/product-inventory') }}"><i class="bi bi-briefcase me-2"></i>Product
                    Inventory</a>
            @endif
        </nav>

        <div class="text-center mb-3">
            <form method="GET" action="{{ url('/logout') }}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <button type="submit" class="btn btn-logout">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Overlay -->
    <div id="overlay"></div>

    <!-- Toggle Button -->
    <button id="sidebarToggle" class="btn btn-sm btn-dark">
        <i class="bi bi-list"></i>
    </button>

    <!-- Main Content -->
    <main id="main-content" class="collapsed"> <!-- collapsed by default -->
        @yield('content')
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const overlay = document.getElementById('overlay');
        const mainContent = document.getElementById('main-content');

        // Toggle sidebar
        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth > 768) {
                // Desktop: toggle collapsed
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('collapsed');
            } else {
                // Mobile: toggle show class
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            }
        });

        // Click overlay to close mobile sidebar
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });

        // Reset mobile classes if resized to desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        });

        // Disable right-click, text selection, copy
        document.addEventListener('contextmenu', e => e.preventDefault());
        document.addEventListener('selectstart', e => e.preventDefault());
        document.addEventListener('copy', e => e.preventDefault());
    </script>
</body>

</html>
