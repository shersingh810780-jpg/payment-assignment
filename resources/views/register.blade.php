<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<style>

body{
font-family: Arial;
background: linear-gradient(120deg,#4facfe,#00f2fe);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.container{
background:white;
padding:40px;
width:350px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

input{
width:100%;
padding:12px;
margin-top:10px;
border:1px solid #ccc;
border-radius:6px;
}

button{
width:100%;
padding:12px;
margin-top:20px;
border:none;
background:#4facfe;
color:white;
border-radius:6px;
cursor:pointer;
}



</style>

</head>

<body>

<div class="container">

<h2>Create Account</h2>

<form method="POST" action="/api/register">

@csrf

<input type="text" name="name" placeholder="Enter Name" required>

<input type="email" name="email" placeholder="Enter Email" required>

<input type="number" name="mobile" placeholder="Enter Mobile" required>

<input type="text" name="country" placeholder="Enter Country" required>


<input type="password" name="password" placeholder="Enter Password" required>

<button name="submit" type="submit">Register</button>

</form>

<br>

<a href="/login">Login</a>

</div>




</body>
</html>