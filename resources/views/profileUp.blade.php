<!DOCTYPE html>
<html>
<head>
<title>Update Profile</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>

body{
font-family: Arial, sans-serif;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.container{
background:white;
padding:30px;
width:400px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.container h2{
text-align:center;
margin-bottom:20px;
color:#333;
}

.input-group{
margin-bottom:15px;
}

.input-group label{
display:block;
margin-bottom:5px;
font-weight:bold;
color:#555;
}

.input-group input{
width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:6px;
outline:none;
transition:0.3s;
}

.input-group input:focus{
border-color:#007bff;
}

button{
width:100%;
padding:10px;
background:#007bff;
border:none;
color:white;
font-size:16px;
border-radius:6px;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#0056b3;
}

</style>
</head>

<body>

<div class="container">

<h2>Update Profile</h2>

<form method="POST" action="{{ route('updateProfile') }}">
@csrf
@method('PUT')
<div class="input-group">
<label>Name</label>
<input type="text" name="name" value="{{ $user->name }}">
</div>

<div class="input-group">
<label>Email</label>
<input type="email" name="email" value="{{ $user->email }}">
</div>

<div class="input-group">
<label>Mobile</label>
<input type="text" name="mobile" value="{{ $user->mobile }}">
</div>

<div class="input-group">
<label>Country</label>
<input type="text" name="country" value="{{ $user->country }}">
</div>

<button type="submit">Update Profile</button>

</form>

<a href="{{ route('reset.password') }}" class="text-primary">
    Forgot Password?
</a>

</div>
@if(session('success'))

<script>
alert("{{ session('success') }}");
</script>

@endif

@if(session('error'))

<script>
alert("{{ session('error') }}");
</script>

@endif
</body>
</html>
