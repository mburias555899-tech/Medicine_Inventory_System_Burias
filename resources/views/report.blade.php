<!DOCTYPE html>
<html>
<head>
    <title>Fruit Reports</title>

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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .filter-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        select {
            padding: 10px;
            margin-right: 10px;
        }

        .btn {
            padding: 10px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: white;
            text-decoration: none;
        }

        .btn-filter {
            background: #16a34a;
        }

        .btn-pdf {
            background: #dc2626;
        }

        .btn-excel {
            background: #2563eb;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #f1f5f9;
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

            <a href="{{ route('dashboard') }}">
                Dashboard
            </a>

            <a href="{{ route('medicines.index') }}">
                Medicines
            </a>

            <a class="active"
               href="{{ route('reports.index') }}">
                Reports
            </a>

            <form method="POST"
                  action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="logout-btn">
                    Logout
                </button>
            </form>

        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="header">

            <h2>Medicine Reports</h2>

            <div>
                <a href="{{ route('reports.pdf') }}"
                   class="btn btn-pdf">
                    Export PDF
                </a>

                <a href="{{ route('reports.excel') }}"
                   class="btn btn-excel">
                    Export Excel
                </a>
            </div>

        </div>

        <!-- FILTER -->
        <div class="filter-box">

            <form method="GET"
                  action="{{ route('reports.index') }}">

                <select name="category">

                    <option value="">
                        All Categories
                    </option>

                    <option value="Analgesic">
                        Analgesic
                    </option>

                    <option value="Antibiotic">
                        Antibiotic
                    </option>

                    <option value="Cardiovascular_Agent">
                        Cardiovascular Agent
                    </option>

                </select>

                <select name="availability">

                    <option value="">
                        All Availability
                    </option>

                    <option value="1">
                        Available
                    </option>

                    <option value="0">
                        Out of Stock
                    </option>

                </select>

                <button type="submit"
                        class="btn btn-filter">
                    Filter
                </button>

            </form>

        </div>

        <!-- TABLE -->
        <table>

            <tr>
                <th>Medicine Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Description</th>
                <th>Availability</th>
            </tr>

            @foreach($medicines as $medicine)

            <tr>

                <td>{{ $medicine->medicine_name }}</td>
                <td>{{ $medicine->category }}</td>
                <td>₱{{ $medicine->price }}</td>
                <td>{{ $medicine->quantity }}</td>
                <td>{{ $medicine->description }}</td>

                <td>
                    {{ $medicine->availability ? 'Available' : 'Out of Stock' }}
                </td>

            </tr>

            @endforeach

        </table>

    </div>

</div>

</x-app-layout>

</body>
</html>