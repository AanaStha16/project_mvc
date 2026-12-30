<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Students') | StudentHub</title>
    <link rel="stylesheet" href="{{ asset('css/students.css') }}">
    <script src="{{ asset('js/students.js') }}" defer></script>
</head>
<body>
    <div class="site-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('students.index') }}" aria-label="StudentHub Home">
                <span class="brand-symbol">S<span class="brand-dot">.</span></span>
                <span class="brand-name">Student<span>Hub</span><small>ACADEMIC PORTAL</small></span>
            </a>

            <div class="nav-section-title">WORKSPACE</div>
            <nav class="side-nav" aria-label="Main navigation">
                <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.index', 'students.show') ? 'active' : '' }}">
                    <span class="nav-icon">▦</span><span>All Students</span>
                </a>
                <a href="{{ route('students.create') }}" class="nav-link {{ request()->routeIs('students.create') ? 'active' : '' }}">
                    <span class="nav-icon">＋</span><span>Add Student</span>
                </a>
            </nav>
            <div class="sidebar-bottom">
                <div class="sidebar-help"><span class="help-icon">✦</span><strong>Student management</strong><p>Create, view, edit and manage student records in one place.</p></div>
                <span class="version">MVC CRUD DEMONSTRATION</span>
            </div>
        </aside>

        <div class="main-column">
            <header class="topbar">
                <button class="mobile-menu" id="menu-toggle" aria-label="Open navigation" aria-expanded="false">☰</button>
                <div class="breadcrumb"><span>Workspace</span><span class="crumb-separator">/</span><strong>@yield('breadcrumb', 'Students')</strong></div>
                <div class="topbar-right"><span class="live-dot"></span> Student Records <span class="top-avatar">SH</span></div>
            </header>
            <main class="content">
                @if(session('success'))
                    <div class="alert alert-success" role="status"><span>✓</span><div>{{ session('success') }}</div><button type="button" class="alert-close" aria-label="Dismiss message">×</button></div>
                @endif
                @if($errors->any())
                    <div class="alert alert-error" role="alert"><span>!</span><div><strong>Please check your information.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div><button type="button" class="alert-close" aria-label="Dismiss message">×</button></div>
                @endif
                @yield('content')
            </main>
            <footer class="footer">StudentHub <span>•</span> Built with Laravel MVC, HTML, CSS &amp; JavaScript</footer>
        </div>
    </div>
    <div class="modal-backdrop" id="delete-modal" hidden>
        <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="delete-title" aria-describedby="delete-description">
            <div class="modal-icon">!</div>
            <h2 id="delete-title">Delete student?</h2>
            <p id="delete-description">Are you sure you want to delete this student? This action cannot be undone.</p>
            <div class="modal-actions"><button class="button button-secondary" type="button" id="cancel-delete">Cancel</button><button class="button button-danger-solid" type="button" id="confirm-delete">Yes, Delete Student</button></div>
        </div>
    </div>
</body>
</html>
