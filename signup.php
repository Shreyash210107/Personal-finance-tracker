<?php
$conn = mysqli_connect("localhost", "root", "", "contactdb21");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure hashing

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration successful! Please login.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Error: Username might already exist.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: linear-gradient(120deg,#4e73df,#1cc88a); min-height:100vh; display: flex; align-items: center;">
    <div class="container">
        <div class="card shadow-lg mx-auto" style="max-width: 400px; border-radius:15px;">
            <div class="card-body">
                <h2 class="text-center mb-4" style="color:#4e73df;">Sign Up</h2>
                <form method="post">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required style="border-radius:10px;">
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required style="border-radius:10px;">
                    </div>
                    <button class="btn btn-primary w-100" style="border-radius:10px;">Register</button>
                </form>
                <div class="text-center mt-3">
                    <a href="login.php">Already have an account? Login</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>