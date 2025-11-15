<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'PDF Manager')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
    @stack('styles')
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background: #f8fafd;
            margin: 0;
            padding-bottom: 70px;
        }
        .branding-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 28px 0 18px 0; /* vertical and bottom gap */
        }
        .navbar-brand-saas {
            font-weight: 700;
            font-size: 1.33rem;
            color: #0050c6 !important;
            display: flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;

        }
        .navbar-brand-saas img {
            height: 36px;
            width: auto;


        }
        .btn-signout {
            background: #0d6efd;
            border-radius: 15px;
            font-weight: 600;
            color: #fff;
            padding: 10px 25px;
            font-size: 1rem;
            border: none;
            box-shadow: 0 1px 8px #207cf233;
            transition: background 0.17s;
        }
        .btn-signout:hover {
            background: #0554c7;
        }
        @media (max-width: 700px) {
            .branding-header {padding:16px 0 14px 0;}
            .navbar-brand-saas {font-size: 1rem;}
            .btn-signout {padding:8px 18px; font-size:.95rem;}
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="branding-header">
            <a class="navbar-brand-saas" href="{{ route('pdf-list') }}">
                <img src="{{ asset('images/Frame.png') }}" alt="Logo">
                PDF
            </a>

            <form action="{{ route('saml.logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-signout">
                    <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                </button>
            </form>

        </div>

        {{-- Page Content, always vertically with header for SaaS look --}}
        @yield('content')
    </div>

    {{-- <footer class="footer-saas">
        &copy; {{ date('Y') }} e-medo. All rights reserved.
    </footer> --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
