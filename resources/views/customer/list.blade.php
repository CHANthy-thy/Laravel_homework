<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Customers</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #eef4fb;
            color: #21314f;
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
            background: linear-gradient(135deg, #2f6fd1, #5aa6ff);
            color: #fff;
            padding: 22px 28px;
            border-radius: 18px;
            box-shadow: 0 18px 40px rgba(45, 89, 182, 0.2);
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
            background: rgba(255,255,255,0.16);
        }
        nav a:hover {
            background: rgba(255,255,255,0.28);
            transform: translateY(-1px);
        }
        .card {
            margin-top: 24px;
            background: #ffffff;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 18px 40px rgba(100, 121, 161, 0.12);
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
            background: #eef6ff;
            color: #1f2d4f;
            font-weight: 700;
            border-bottom: 3px solid #d6e8ff;
        }
        tbody tr {
            background: #ffffff;
        }
        tbody tr:nth-child(even) {
            background: #f7fbff;
        }
        tbody tr:hover {
            background: #e9f2ff;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 700;
            color: #fff;
        }
        .badge-female {
            background: #d142a1;
        }
        .badge-male {
            background: #216eff;
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <header>
            <h1>Customer List</h1>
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
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Gender</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                        <tr>
                            <td>{{ $customer->id }}</td>
                            <td>{{ $customer->name }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td>{{ $customer->email }}</td>
                            <td>
                                <span class="badge {{ strtolower($customer->gender) === 'female' ? 'badge-female' : 'badge-male' }}">
                                    {{ $customer->gender }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
