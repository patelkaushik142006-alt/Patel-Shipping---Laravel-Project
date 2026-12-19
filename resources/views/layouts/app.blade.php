@php
    $globalSettings = DB::table('company_settings')
        ->where('id', 1)
        ->first();

    $isDarkMode = $globalSettings
        && $globalSettings->theme_enabled
        && $globalSettings->theme == 'dark';
@endphp
<!DOCTYPE html>
<html>
<head>
    <title>Patel Shipping</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>
        
         .subtitle {
            color: #777;
            margin-bottom: 25px;
        }


        /* SUMMARY CARDS */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;

            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;

            border-radius: 10px;
            border-left: 5px solid #5b9bd5;

            box-shadow: 0 2px 8px #ddd;
        }

        .card h3 {
            color: #666;
            font-size: 17px;
            margin-bottom: 12px;
        }

        .card p {
            font-size: 28px;
            color: #444;
        }

        .pending {
            border-color: #f0a36b;
        }

        .completed {
            border-color: #72a987;
        }


        /* BOX */

        .box {
            background: white;
            padding: 25px;

            border-radius: 10px;
            margin-bottom: 25px;

            box-shadow: 0 2px 8px #ddd;
        }

        .box h2 {
            margin-bottom: 20px;
            color: #444;
        }


        /* FORM HEADING */

        .section-heading {
            background: #294b7a;
            color: white;

            padding: 14px 18px;
            border-radius: 5px;

            margin-bottom: 20px;
        }


        /* FORM */

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
        }

        input, select {
            width: 100%;
            padding: 12px;

            border: 1px solid #ccc;
            border-radius: 5px;

            background: white;
        }


        /* BUTTONS */

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button, .btn {
            padding: 11px 18px;

            border: none;
            border-radius: 5px;

            color: white;
            cursor: pointer;
            text-decoration: none;
        }

        .generate {
            background: #3987c9;
        }

        .reset {
            background: #777;
        }

        .download {
            background: #479d70;
        }

        .print {
            background: #2467b2;
        }


        /* TABLE */

        .table-box {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            min-width: 950px;
        }

        th {
            background: #294b7a;
            color: white;
            padding: 14px;
        }

        td {
            padding: 13px;
            text-align: center;
            border: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background: #f4f6f9;
        }


        /* DOWNLOAD */

        .report-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-bottom: 20px;
        }


        /* RESPONSIVE */

        @media(max-width: 1000px) {

            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 700px) {

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }

            .cards,
            .form-grid {
                grid-template-columns: 1fr;
            }
        }


        /* PRINT */

        @media print {

            .navbar,
            .sidebar,
            .form-box,
            .report-buttons {
                display: none;
            }

            .main {
                margin: 0;
                padding: 10px;
            }

            body {
                background: white;
            }

            .box {
                box-shadow: none;
            }
        }
        body {
            margin: 0;
            background: #f3f7ff;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #102f60;
            padding: 18px;
        }

        .navbar-brand {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }
        

        .sidebar {
            background: white;
            min-height: 90vh;
            padding: 20px 12px;
            border-right: 1px solid #dce5f5;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #102f60;
            padding: 14px;
            margin-bottom: 8px;
            border-radius: 8px;
            font-weight: bold;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0965c8;
            color: white;
        }

        .main-content {
            padding: 25px;
        }

        .stat-card {
            padding: 25px;
            border-radius: 12px;
            background: white;
            box-shadow: 0 2px 8px #dce5f5;
            margin-bottom: 20px;
        }

        .blue {
            border-left: 5px solid #0875db;
        }

        .orange {
            border-left: 5px solid orange;
        }

        .green {
            border-left: 5px solid green;
        }

        .page-footer {
            text-align: center;
            padding: 20px;
            background: #e5efff;
            color: #102f60;
        }

        @media(max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
        }
        
/* ========== GLOBAL DARK MODE ========== */

body.dark-mode {
    background: #172033 !important;
    color: #ffffff !important;
}

body.dark-mode .main-content {
    background: #172033 !important;
    color: white !important;
}

body.dark-mode .sidebar {
    background: #26354c !important;
    border-color: #53647b !important;
}

body.dark-mode .sidebar a {
    color: white !important;
}

body.dark-mode .sidebar a:hover,
body.dark-mode .sidebar a.active {
    background: #0965c8 !important;
    color: white !important;
}

/* Cards and Boxes */

body.dark-mode .card,
body.dark-mode .box,
body.dark-mode .stat-card,
body.dark-mode .settings-card {
    background: #26354c !important;
    color: white !important;
    box-shadow: none !important;
}

body.dark-mode h1,
body.dark-mode h2,
body.dark-mode h3,
body.dark-mode h4,
body.dark-mode p,
body.dark-mode label,
body.dark-mode .subtitle {
    color: white !important;
}

/* Forms */

body.dark-mode input,
body.dark-mode select,
body.dark-mode textarea,
body.dark-mode .form-control,
body.dark-mode .form-select {
    background: #172033 !important;
    color: white !important;
    border-color: #53647b !important;
}

body.dark-mode input::placeholder,
body.dark-mode textarea::placeholder {
    color: #cccccc !important;
}

/* Tables */

body.dark-mode table {
    background: #26354c !important;
    color: white !important;
}

body.dark-mode td {
    background: #26354c !important;
    color: white !important;
    border-color: #53647b !important;
}

body.dark-mode tr:nth-child(even) td {
    background: #33445e !important;
}

body.dark-mode th {
    background: #102f60 !important;
    color: white !important;
}

/* Footer */

body.dark-mode .page-footer {
    background: #26354c !important;
    color: white !important;
}

/* ========== GLOBAL LIGHT MODE ========== */

body.light-mode {
    background: #f3f7ff !important;
    color: #222222 !important;
}

    </style>
</head>

<body class="{{ $isDarkMode ? 'dark-mode' : 'light-mode' }}">


<nav class="navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <h3>
    🚢 {{ DB::table('company_settings')->where('id', 1)->value('company_name') ?? 'Patel Shipping' }}
</h3>
        </a>

        <a href="{{ url('/logout') }}" class="btn btn-danger">
            Logout
        </a>
    </div>
</nav>


<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 sidebar">

            <a href="{{ route('dashboard') }}">🏠 Dashboard</a>

            <a href="{{ route('shipments.store') }}">📦 Shipments</a>

            <a href="{{ route('customers.store') }}">👥 Customers</a>

           <a href="{{ route('tracking.index') }}">📍 Tracking</a>

            <a href="{{ route('reports.index') }}">📊 Reports</a>

            <a href="{{ route('settings.index') }}">⚙ Settings</a>

            @if (auth()->user()->role === "admin")
            <a href="{{ route('employees.create') }}">+ Add Employees </a>
            @endif


        </div>

        <div class="col-md-10 main-content">

            @yield('content')

        </div>

    </div>
</div>



</body>
</html>