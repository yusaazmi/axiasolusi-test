<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Axiasolusi - Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  </head>
<body>
    
<main>
  <div class="container-fluid py-4">
    <header class="pb-3 mb-4 border-bottom">
      {{-- <div class="container"> --}}
          <div class="d-flex align-items-center mx-3">
              <a href="/" class="text-dark text-decoration-none me-3">
                  <img src="{{asset('logo.jpg')}}" alt="Logo" width="150">
              </a>
  
              <nav class="d-flex gap-3">
                <a href="{{route('index')}}" class="nav-link text-dark">Dashboard</a>
                @auth
                  <a href="{{route('products.index')}}" class="nav-link text-dark">Product</a>
                  <a href="{{route('categories.index')}}" class="nav-link text-dark">Categories</a>
                  <a href="{{route('transactions.index')}}" class="nav-link text-dark">Transactions</a>
                  <a href="{{route('suppliers.index')}}" class="nav-link text-dark">Suppliers</a>
                  <a href="{{route('transactions.report')}}" class="nav-link text-dark">Reports</a>
                  <a href="{{route('users.index')}}" class="nav-link text-dark">Users</a>
                @endauth
              </nav>
              
              <div class="ms-auto">
                @if(!Auth::check())
                  <a class="btn btn-outline-primary" href="{{ route('login') }}">
                      {{ __('Login') }}
                  </a>
                @else
                  <a class="btn btn-outline-danger" href="{{ route('logout') }}"
                     onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                      {{ __('Logout') }}
                  </a>
                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                      @csrf
                  </form>
                @endauth
              </div>
          </div>
      {{-- </div> --}}
    </header>
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </div>
</main>

</body>
</html>