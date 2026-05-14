<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #0f172a;
            color: white;
            padding: 20px;
        }

        .menu a {
            display: block;
            padding: 12px;
            margin: 5px 0;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .menu a:hover {
            background: #1e293b;
        }

        .active {
            background: #16a34a;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .card h3 {
            margin: 0;
            color: #111827;
        }

        .card p {
            font-size: 22px;
            font-weight: bold;
            color: #16a34a;
            margin-top: 10px;
        }

        .logout-btn {
            width: 100%;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            background: #dc2626;
            color: white;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<x-app-layout>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h2>Medicine Inventory</h2>

        <div class="menu">

            <a class="active" href="{{ route('dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('medicines.index') }}">
                Medicines
            </a>

            <a href="{{ route('reports.index') }}">
                Reports
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>

        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <h1>Dashboard</h1>
        <p>Welcome to Medicine Inventory System</p>

        <div class="cards">

            <div class="card">
                <h3>Total Medicines</h3>
                <p>{{ \App\Models\Medicine::count() }}</p>
            </div>

            <div class="card">
                <h3>Expiration Status</h3>
                <p>{{ \App\Models\Medicine::where('expiration_status', 'expiring')->count() }}</p>
            </div>


        </div>

    </div>

</div>

</x-app-layout>

</body>
</html>