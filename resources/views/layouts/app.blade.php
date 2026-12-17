<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Employee Management')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #252b36;
        }

        header {
            background: #172554;
            color: white;
            padding: 18px 5%;
        }

        header a {
            color: white;
            text-decoration: none;
            margin-right: 22px;
        }

        .brand {
            font-size: 20px;
            font-weight: bold;
            margin-right: 35px;
        }

        main {
            width: 90%;
            max-width: 1200px;
            margin: 32px auto;
        }

        .card {
            background: white;
            border: 1px solid #e3e7ed;
            border-radius: 8px;
            padding: 22px;
            margin-bottom: 20px;
        }

        h1 {
            margin-top: 0;
            font-size: 26px;
        }

        h2 {
            font-size: 20px;
        }

        label {
            display: block;
            margin: 14px 0 6px;
            font-weight: 600;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #cbd2dc;
            border-radius: 5px;
            font: inherit;
        }

        textarea {
            min-height: 90px;
        }

        button,
        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: 0;
            border-radius: 5px;
            background: #1d4ed8;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font: inherit;
        }

        .btn-secondary {
            background: #64748b;
        }

        .btn-danger {
            background: #dc2626;
        }

        .btn-success {
            background: #15803d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th,
        td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f8fafc;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .filters {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
        }

        .alert {
            padding: 13px;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 12px;
            background: #e2e8f0;
            font-size: 12px;
        }

        .badge-active {
            background: #dcfce7;
            color: #166534;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-on_leave {
            background: #fef3c7;
            color: #92400e;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 4px;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 20px;
        }

        footer {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        @media (max-width: 700px) {
            header a {
                display: inline-block;
                margin: 8px;
            }

            .filters {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 13px;
            }

            th,
            td {
                padding: 8px;
            }

            main {
                width: 95%;
            }
        }
    </style>
</head>

<body>
    <header>
        <a class="brand" href="{{ route('employees.index') }}">
            Employee Management
        </a>

        <a href="{{ route('employees.index') }}">Employees</a>
        <a href="{{ route('employees.create') }}">Register Employee</a>
        <a href="{{ route('employees.trashed') }}">Deleted Employees</a>
        <a href="{{ route('projects.index') }}">Projects</a>
    </header>

    <main>
        @include('partials.flash')
        @yield('content')
    </main>

    <footer>
        Employee Management System
    </footer>
</body>

</html>
