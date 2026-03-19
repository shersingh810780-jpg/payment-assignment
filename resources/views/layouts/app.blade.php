<!DOCTYPE html>
<html>
<head>

<title>Laravel Payment App</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
   .pagination {
    justify-content: center;
}

.page-item .page-link {
    border-radius: 50px;
    margin: 0 5px;
    color: #4e73df;
    border: none;
    padding: 8px 15px;
    transition: 0.3s;
}

.page-item .page-link:hover {
    background: #4e73df;
    color: #fff;
}

.page-item.active .page-link {
    background: linear-gradient(45deg, #4e73df, #224abe);
    color: white;
    font-weight: bold;
}

.page-item.disabled .page-link {
    color: #aaa;

    }
</style>

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark py-3">
<div class="container d-flex justify-content-between">

<a class="navbar-brand">💳 Payment App</a>

<div class="nav-btns d-flex align-items-center gap-3">
	
<a href="/dashboard" class="btn btn-outline-light btn-sm">Dashboard</a>

<a href="/payment" class="btn btn-success btn-sm">Make Payment</a>

@if(auth()->check())
<a href="{{ route('profileUp', auth()->user()->id) }}" class="btn btn-warning btn-sm">Profile</a>
@endif

<form action="{{ route('logout.user') }}" method="POST" class="d-inline">
@csrf
<button class="btn btn-danger btn-sm">Logout</button>
</form>

</div>
 
</div>

</nav>


<!-- MAIN CONTENT -->
<div class="container mt-5">

<div class="content-box">

@yield('content')

</div>

</div>

<!-- FOOTER -->
<footer>
    © 2026 Payment App | Secure Transactions 🔒
</footer>

</body>
</html>