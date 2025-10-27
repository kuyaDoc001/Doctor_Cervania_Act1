<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 0; background:#f8fafc; }
        header { background:#0f172a; color:#fff; padding:16px 20px; }
        header a { color:#93c5fd; text-decoration:none; margin-right: 12px; }
        main { max-width: 960px; margin: 24px auto; background:#fff; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); }
        .btn { display:inline-block; background:#1d4ed8; color:#fff; padding:8px 12px; border-radius:6px; text-decoration:none; }
        .btn.secondary { background:#64748b; }
        .btn.danger { background:#dc2626; }
        table { width:100%; border-collapse: collapse; }
        th, td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; }
        form.inline { display:inline; }
        .flash { background:#ecfeff; border:1px solid #a5f3fc; color:#0c4a6e; padding:10px; border-radius:6px; margin-bottom:12px; }
        nav.breadcrumbs a { color:#475569; margin-right:8px; }
        label { display:block; margin:8px 0 4px; font-weight:600; }
        input, select { width:100%; padding:8px; border:1px solid #cbd5e1; border-radius:6px; }
        .actions { display:flex; gap:8px; }
    </style>
    @stack('head')
    @yield('head')
    @stack('styles')
    @yield('styles')
    @stack('scripts-head')
    @yield('scripts-head')
    @stack('meta')
    @yield('meta')
</head>
<body>
    <header>
        <strong>Library System</strong>
        <nav style="margin-top:8px;">
            <a href="/">Home</a>
            <a href="/books">Books</a>
            <a href="/members">Members</a>
            <a href="/loans">Loans</a>
        </nav>
    </header>
    <main>
        @if(session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>


