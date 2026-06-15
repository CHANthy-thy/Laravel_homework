<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? ' Laravel App' }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; margin: 0; background: #f3f4f6; color: #111827; }
        header { background: #1f2937; color: #fff; padding: 1rem 2rem; }
        header a { color: #93c5fd; text-decoration: none; margin-right: 1rem; }
        header a:hover { text-decoration: underline; }
        nav { background: #fff; padding: 0.75rem 2rem; border-bottom: 1px solid #e5e7eb; }
        nav a { color: #374151; text-decoration: none; margin-right: 1rem; font-weight: 500; }
        nav a:hover { color: #111827; }
        main { max-width: 960px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: #fff; border-radius: 0.5rem; padding: 1.25rem; margin-bottom: 1rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 0.5rem; border-bottom: 1px solid #e5e7eb; }
        th { font-size: 0.875rem; text-transform: uppercase; color: #6b7280; }
        .btn { display: inline-block; padding: 0.5rem 1rem; border-radius: 0.375rem; text-decoration: none; font-size: 0.875rem; font-weight: 500; }
        .btn-primary { background: #2563eb; color: #fff; border: none; cursor: pointer; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-danger { background: #dc2626; color: #fff; border: none; cursor: pointer; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-secondary { background: #e5e7eb; color: #111827; }
        .btn-secondary:hover { background: #d1d5db; }
        form label { display: block; font-weight: 500; margin-bottom: 0.25rem; margin-top: 1rem; }
        form input, form textarea, form select { width: 100%; padding: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.375rem; margin-top: 0.25rem; }
        .actions { display: flex; gap: 0.5rem; }
        .badge { display: inline-block; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; background: #dbeafe; color: #1e40af; }
        .flash { padding: 0.75rem 1rem; border-radius: 0.375rem; margin-bottom: 1rem; background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
    <header>
        <strong>LStudent</strong>
    </header>
    <nav>
       
        <a href="{{ route('student.index') }}">Student</a>

    </nav>
    <main>
        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
