<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Reception Dashboard') - Hospital Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body { background: #f4f7fb; color: #263238; }
        .sidebar { min-height: 100vh; background: #123c69; }
        .brand { color: white; font-weight: 700; font-size: 19px; padding: 24px 20px; }
        .sidebar .nav-link { color: #dbeafe; padding: 13px 20px; border-radius: 8px; margin: 3px 12px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #1f5f9c; color: white; }
        .topbar { background: white; border-bottom: 1px solid #e5e7eb; padding: 15px 24px; }
        .content { padding: 24px; }
        .stat-card { border: 0; border-radius: 14px; box-shadow: 0 4px 18px rgba(15, 23, 42, .06); }
        .stat-icon { width: 48px; height: 48px; border-radius: 12px; display: grid; place-items: center; background: #eaf3ff; color: #1769aa; }
        .table-card { border: 0; border-radius: 14px; box-shadow: 0 4px 18px rgba(15, 23, 42, .06); }
        .btn-primary { background: #1769aa; border-color: #1769aa; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- ===================================================== -->
        <!-- SIDEBAR -->
        <!-- ===================================================== -->
        <aside class="col-lg-2 col-md-3 sidebar px-0">
            <div class="brand">
                <i class="fa-solid fa-hospital me-2"></i> Hospital Management
            </div>

            <nav class="nav flex-column">
                <!-- Dashboard -->
                <a href="{{ route('reception.dashboard') }}" class="nav-link {{ request()->routeIs('reception.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high me-2"></i> Dashboard
                </a>

                <!-- Register Patient -->
                <!-- FIXED: Updated to link name 'reception.create_patient' to match web.php -->
                <a href="{{ route('reception.create_patient') }}" class="nav-link {{ request()->routeIs('reception.create_patient') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-plus me-2"></i> Register Patient
                </a>

                <!-- Patient Management -->
                <!-- FIXED: Updated link to match the patient list index page layout name 'reception.patients' -->
                <a href="{{ route('reception.patients') }}" class="nav-link {{ request()->routeIs('reception.patients') ? 'active' : '' }}">
                    <i class="fa-solid fa-users me-2"></i> Patient Management
                </a>

                <!-- Logout -->
                <!-- FIXED: Added standard logout submission mapping -->
                <form method="POST" action="" class="mt-2">
                    @csrf
                    <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent" style="box-shadow: none;">
                        <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- ===================================================== -->
        <!-- MAIN -->
        <!-- ===================================================== -->
        <main class="col-lg-10 col-md-9 px-0">
            <!-- TOP BAR -->
            <header class="topbar d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">@yield('page_title', 'Reception Dashboard')</h5>
                    <small class="text-muted">Hospital Management System</small>
                </div>

                <div class="text-end">
                    <strong>{{ auth()->user()->user_name ?? 'Reception' }}</strong>
                    <div class="small text-muted">Reception</div>
                </div>
            </header>

            <!-- CONTENT -->
            <section class="content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fa-solid fa-circle-check me-1"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </section>
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>