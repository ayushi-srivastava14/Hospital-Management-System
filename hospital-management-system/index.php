<!DOCTYPE html>
<html>
<head>

<title>Hospital Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background: linear-gradient(135deg,#0d6efd,#20c997);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    width:1200px;
    border-radius:20px;
}

</style>

</head>

<body>

<div class="container">

<div class="text-center mb-4">

<h1 class="text-white fw-bold">
🏥 Hospital Management System
</h1>

<p class="text-white fs-5">
Login or Register to Continue
</p>

</div>

<div class="card shadow">

<div class="row">

<div class="col-md-6 p-5">

<h2 class="text-primary text-center">
🏥 Login
</h2>

<form action="auth/login.php" method="POST">

    <input
    type="text"
    name="username"
    class="form-control mb-3"
    placeholder="Username"
    required>

    <input
    type="password"
    name="password"
    class="form-control mb-3"
    placeholder="Password"
    required>

    <button
    type="submit"
    class="btn btn-primary w-100">
    Login
    </button>

</form>

</div>

<div class="col-md-6 bg-light p-5">

<h2 class="text-success text-center">
Register
</h2>

<form action="auth/register.php" method="POST">

<input
type="text"
name="fullname"
class="form-control mb-2"
placeholder="Full Name"
required>

<input
type="email"
name="email"
class="form-control mb-2"
placeholder="Email"
required>

<input
type="text"
name="username"
class="form-control mb-2"
placeholder="Username"
required>

<input
type="password"
name="password"
class="form-control mb-2"
placeholder="Password"
required>

<input
type="password"
name="confirm_password"
class="form-control mb-2"
placeholder="Confirm Password"
required>

<button
type="submit"
class="btn btn-success w-100">
Register
</button>

</form>

</div>

</div>

</div>

</div>

</body>
</html>