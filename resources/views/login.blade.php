<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<style>

body{
font-family: Arial, Helvetica, sans-serif;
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

h2{
text-align:center;
margin-bottom:20px;
}

input{
width:100%;
padding:12px;
margin-top:10px;
border:1px solid #ccc;
border-radius:6px;
outline:none;
}

input:focus{
border-color:#4facfe;
}

button{
width:100%;
padding:12px;
margin-top:20px;
border:none;
background:#4facfe;
color:white;
font-size:16px;
border-radius:6px;
cursor:pointer;
}

button:hover{
background:#2f80ed;
}

.register{
text-align:center;
margin-top:15px;
}

.register a{
text-decoration:none;
color:#4facfe;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2>Login Account</h2>

<form method="POST" action="/login">
@csrf

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit">Login</button>

</form>

<div class="register">
Don't have account? <a href="/register">Register</a>
</div>


</div>


</body>
</html>