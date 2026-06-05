<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Movies</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f7f3ff;
            color: #2a2444;
        }
        .page-shell {
            max-width: 1100px;
            margin: 0 auto;
            padding: 24px;
        }
        header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #6f42c1, #aa6cff);
            color: #fff;
            padding: 22px 28px;
            border-radius: 18px;
            box-shadow: 0 18px 40px rgba(112, 62, 194, 0.2);
        }
        header h1 {
            margin: 0;
            font-size: 1.9rem;
        }
        nav a {
            color: #ffffff;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 999px;
            transition: background .2s ease, transform .2s ease;
            font-weight: 600;
            background: rgba(255,255,255,0.18);
        }
        nav a:hover {
            background: rgba(255,255,255,0.32);
            transform: translateY(-1px);
        }
        .card {
            margin-top: 24px;
            background: #ffffff;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 18px 40px rgba(107, 92, 168, 0.12);
        }
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }
        th, td {
            padding: 14px 16px;
            text-align: left;
        }
        th {
            background: #f3e7ff;
            color: #2a2444;
            font-weight: 700;
            border-bottom: 3px solid #dcbae8;
        }
        tbody tr {
            background: #ffffff;
        }
        tbody tr:nth-child(even) {
            background: #f4efff;
        }
        tbody tr:hover {
            background: #e5d9ff;
        }
        .price-tag {
            display: inline-flex;
            padding: 6px 12px;
            border-radius: 999px;
            background: #f5e8ff;
            color: #7349af;
            font-weight: 700;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <header>
            <h1>Movie List</h1>
            <nav>
                <a href="/customers">Customers</a>
                <a href="/movies">Movies</a>
            </nav>
        </header>

        <div class="card">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Price</th>
                            <th>Author</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($movies as $movie)
                        <tr>
                            <td>{{ $movie->id }}</td>
                            <td>{{ $movie->name }}</td>
                            <td>{{ $movie->date }}</td>
                            <td><span class="price-tag">${{ number_format($movie->price, 2) }}</span></td>
                            <td>{{ $movie->author }}</td>
                            <td>{{ $movie->description }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
