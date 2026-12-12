<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Library Book Borrowing Log</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Pacifico&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink-50: #fff0f6;
            --pink-100: #ffd6e7;
            --pink-300: #ff8fb8;
            --pink-500: #ec4899;
            --pink-600: #db2777;
            --pink-700: #be185d;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--pink-50);
            background-image:
                radial-gradient(var(--pink-100) 2px, transparent 2px);
            background-size: 28px 28px;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar-pink {
            background: linear-gradient(90deg, var(--pink-500), var(--pink-300));
            box-shadow: 0 4px 12px rgba(236, 72, 153, .3);
        }
        .navbar-brand {
            font-family: 'Pacifico', cursive;
            font-size: 1.6rem;
            color: #fff !important;
        }
        .navbar .nav-link {
            color: #fff !important;
            font-weight: 500;
            border-radius: 20px;
            padding: .4rem 1rem !important;
            margin-left: .25rem;
            transition: background .2s;
        }
        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            background: rgba(255, 255, 255, .25);
        }

        /* Headings */
        h2, h4 { color: var(--pink-700); font-weight: 600; }

        /* Cards and forms */
        .card {
            border: 2px solid var(--pink-100);
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(236, 72, 153, .12);
        }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid var(--pink-100);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--pink-500);
            box-shadow: 0 0 0 .2rem rgba(236, 72, 153, .2);
        }

        /* Tables */
        .table {
            --bs-table-striped-bg: var(--pink-50);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 18px rgba(236, 72, 153, .12);
        }
        .table thead th {
            background: var(--pink-500);
            color: #fff;
            border-color: var(--pink-500);
            font-weight: 500;
        }
        .table td { border-color: var(--pink-100); vertical-align: middle; }

        /* Buttons */
        .btn { border-radius: 20px; font-weight: 500; }
        .btn-primary {
            --bs-btn-bg: var(--pink-500);
            --bs-btn-border-color: var(--pink-500);
            --bs-btn-hover-bg: var(--pink-600);
            --bs-btn-hover-border-color: var(--pink-600);
            --bs-btn-active-bg: var(--pink-700);
            --bs-btn-active-border-color: var(--pink-700);
        }
        .btn-secondary {
            --bs-btn-bg: #fff;
            --bs-btn-color: var(--pink-600);
            --bs-btn-border-color: var(--pink-300);
            --bs-btn-hover-bg: var(--pink-100);
            --bs-btn-hover-color: var(--pink-700);
            --bs-btn-hover-border-color: var(--pink-300);
        }

        .table-danger > td {
            background-color: #ffd1d1 !important;
            color: #9b1c1c;
            font-weight: 500;
}

        /* Alerts */
        .alert { border-radius: 14px; border: none; box-shadow: 0 3px 10px rgba(0, 0, 0, .06); }
        .alert-success { background: #e6f9ef; color: #146c43; }
        .alert-danger { background: #ffe3ea; color: #b4233f; }

        /* Footer */
        footer { color: var(--pink-600); font-size: .9rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-pink mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('books.index') }}">
                <i class="bi bi-book-half"></i> Library Log
            </a>
            <div class="navbar-nav flex-row">
                <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
                   href="{{ route('books.index') }}"><i class="bi bi-journal-bookmark-fill"></i> Books</a>
                <a class="nav-link {{ request()->routeIs('borrowings.create') ? 'active' : '' }}"
                href="{{ route('borrowings.create') }}"><i class="bi bi-box-arrow-right"></i> Borrow a Book</a>
                <a class="nav-link {{ request()->routeIs('borrowings.index') ? 'active' : '' }}"
                href="{{ route('borrowings.index') }}"><i class="bi bi-clock-history"></i> Borrowing Log</a>
            </div>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <footer class="text-center py-4 mt-4">
        Library Book Borrowing Log <i class="bi bi-heart-fill"></i>
    </footer>
</body>
</html>