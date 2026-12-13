<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Library Book Borrowing Log</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Pacifico&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink-50: #fff0f6;
            --pink-100: #ffd6e7;
            --pink-200: #ffbdd8;
            --pink-300: #ff8fb8;
            --pink-500: #ec4899;
            --pink-600: #db2777;
            --pink-700: #be185d;
            --ink-700: #4a2c3a;
            --ink-500: #725463;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background-color: var(--pink-50);
            background-image:
                radial-gradient(var(--pink-100) 2px, transparent 2px);
            background-size: 28px 28px;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar-pink {
            background: var(--pink-100);
            border-bottom: 1px solid var(--pink-200);
            box-shadow: 0 4px 16px rgba(190, 24, 93, .08);
        }
        .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: .65rem;
            padding: .25rem 0;
            color: var(--pink-700) !important;
            text-decoration: none;
        }
        .brand-logo {
            display: block;
            height: 52px;
            width: auto;
            object-fit: contain;
        }
        .brand-name {
            font-family: 'Pacifico', cursive;
            font-size: 1.55rem;
            line-height: 1;
            letter-spacing: .01em;
        }
        .navbar .nav-link {
            color: var(--pink-700) !important;
            font-weight: 500;
            border-radius: 20px;
            padding: .4rem 1rem !important;
            margin-left: .25rem;
            transition: background .2s, color .2s;
        }
        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            background: var(--pink-500);
            color: #fff !important;
        }

        /* Headings */
        h1, h2, h4 {
            color: var(--pink-700);
            font-weight: 700;
            letter-spacing: -.02em;
        }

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
            margin-bottom: 0;
        }
        .table thead th {
            background: var(--pink-100);
            color: var(--pink-700);
            border-color: var(--pink-200);
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .035em;
            text-transform: uppercase;
            padding: .95rem 1.1rem;
            white-space: nowrap;
        }
        .table td {
            border-color: var(--pink-100);
            vertical-align: middle;
            padding: 1rem 1.1rem;
        }
        .table tbody tr {
            transition: background-color .15s ease;
        }
        .table tbody tr:hover {
            --bs-table-hover-bg: #fff7fa;
        }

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

        .btn-action {
            --bs-btn-padding-y: .35rem;
            --bs-btn-padding-x: .65rem;
            --bs-btn-font-size: .78rem;
            border-radius: 10px;
            box-shadow: none;
        }
        .btn-view {
            --bs-btn-bg: var(--pink-100);
            --bs-btn-border-color: var(--pink-100);
            --bs-btn-color: var(--pink-700);
            --bs-btn-hover-bg: var(--pink-200);
            --bs-btn-hover-border-color: var(--pink-200);
            --bs-btn-hover-color: var(--pink-700);
        }
        .btn-edit {
            --bs-btn-bg: #fff;
            --bs-btn-border-color: var(--pink-300);
            --bs-btn-color: var(--pink-600);
            --bs-btn-hover-bg: var(--pink-50);
            --bs-btn-hover-border-color: var(--pink-500);
            --bs-btn-hover-color: var(--pink-700);
        }
        .btn-delete {
            --bs-btn-bg: var(--pink-600);
            --bs-btn-border-color: var(--pink-600);
            --bs-btn-color: #fff;
            --bs-btn-hover-bg: var(--pink-700);
            --bs-btn-hover-border-color: var(--pink-700);
        }

        .page-header {
            background: rgba(255, 255, 255, .82);
            border: 1px solid var(--pink-100);
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(190, 24, 93, .08);
            padding: 1.35rem 1.5rem;
        }
        .page-title {
            color: var(--ink-700);
            font-size: clamp(1.55rem, 3vw, 2rem);
            font-weight: 600;
            margin: 0;
        }
        .page-subtitle {
            color: var(--ink-500);
            font-size: .92rem;
            margin: .35rem 0 0;
        }
        .book-count {
            background: var(--pink-50);
            border: 1px solid var(--pink-100);
            border-radius: 999px;
            color: var(--pink-700);
            font-size: .82rem;
            font-weight: 600;
            padding: .45rem .85rem;
        }
        .table-card {
            background: #fff;
            border: 1px solid var(--pink-100);
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(190, 24, 93, .09);
            overflow: hidden;
        }
        .book-title {
            color: var(--ink-700);
            font-weight: 600;
        }
        .book-meta {
            color: var(--ink-500);
        }
        .copies-badge {
            background: var(--pink-50);
            border: 1px solid var(--pink-100);
            border-radius: 999px;
            color: var(--pink-700);
            display: inline-block;
            font-size: .82rem;
            font-weight: 600;
            min-width: 2.25rem;
            padding: .35rem .65rem;
            text-align: center;
        }
        .action-group {
            display: flex;
            flex-wrap: nowrap;
            gap: .45rem;
            justify-content: flex-end;
        }
        .empty-state {
            color: var(--ink-500);
            padding: 3rem 1rem !important;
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

        @media (max-width: 767.98px) {
            .navbar .container {
                flex-wrap: wrap;
                gap: .75rem;
            }
            .navbar-nav {
                overflow-x: auto;
                width: 100%;
            }
            .navbar .nav-link {
                white-space: nowrap;
            }
            .page-header {
                align-items: flex-start !important;
                gap: 1rem;
            }
            .action-group {
                justify-content: flex-start;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-pink mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('books.index') }}">
                <img src="{{ asset('snoopy-books-logo.png') }}?v=2"
                     alt="Snoopy sleeping on books"
                     class="brand-logo">
                <span class="brand-name">Library Log</span>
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