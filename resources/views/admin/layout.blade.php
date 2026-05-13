<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | BuildPro Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
    :root {
        --bg-pure-white: #ffffff;
        --sidebar-bg: #ffffff;
        --accent-orange: #ff6b00;
        --text-dark: #000000; /* أسود صريح للتباين */
        --text-gray: #666666;
        --border-soft: #f2f2f2;
        --light-gray: #fcfcfc;
    }

    body { 
        font-family: 'Inter', sans-serif; 
        background-color: var(--light-gray); 
        color: var(--text-dark);
        margin: 0;
    }

    /* Sidebar الأبيض النقي */
    .sidebar { 
        width: 260px; 
        background: var(--sidebar-bg); 
        position: fixed; 
        height: 100vh; 
        padding: 40px 0;
        z-index: 1000;
        border-right: 1px solid var(--border-soft);
    }

    .sidebar-brand { 
        padding: 0 30px 40px; 
        font-size: 24px; 
        font-weight: 800; 
        color: var(--text-dark); 
        text-decoration: none; 
        display: block;
        letter-spacing: -1px;
    }

    .nav-link-adm { 
        color: var(--text-gray); 
        text-decoration: none; 
        padding: 15px 30px; 
        display: flex; 
        align-items: center; 
        transition: all 0.3s ease; 
        font-size: 15px;
        font-weight: 500;
        margin: 4px 15px;
        border-radius: 8px;
    }

    .nav-link-adm:hover, .nav-link-adm.active { 
        color: var(--text-dark) !important; 
        background: #f8f8f8; /* تمييز خفيف جداً عند التحديد */
    }

    .nav-link-adm.active {
        border-left: 4px solid var(--accent-orange);
        background: #fff9f5;
        color: var(--accent-orange) !important;
    }

    .nav-link-adm i { margin-right: 12px; font-size: 18px; width: 25px; }

    /* منطقة المحتوى */
    .content-wrap { 
        margin-left: 260px; 
        padding: 40px 50px; 
    }

    /* كروت بيضاء ناعمة */
    .panel-card {
        background: #fff;
        border: 1px solid var(--border-soft);
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.03);
    }

    .section-title {
        font-weight: 700;
        font-size: 28px;
        margin-bottom: 30px;
    }

    /* تحسين شكل الأزرار */
    .btn-main {
        background: var(--text-dark);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-main:hover {
        background: var(--accent-orange);
        transform: translateY(-2px);
    }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        BUILD<span style="color: var(--accent-orange);">PRO</span>
    </a>
    
    <nav class="nav-menu">
        <a href="{{ route('admin.dashboard') }}" class="nav-link-adm {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line"></i> Dashboard
        </a>
        <a href="{{ route('admin.products') }}" class="nav-link-adm {{ request()->routeIs('admin.products') ? 'active' : '' }}">
            <i class="fa-solid fa-box-open"></i> Products
        </a>
        <a href="{{ route('admin.orders') }}" class="nav-link-adm {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
            <i class="fa-solid fa-cart-shopping"></i> Orders
        </a>
        <hr style="margin: 20px 30px; color: #eee;">
        <a href="/" class="nav-link-adm">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Visit Store
        </a>
    </nav>
</div>

<div class="content-wrap">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>