<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tommy Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #ffffff; font-family: 'Inter', sans-serif; }
        .btn-primary { background-color: #2B59C3; border: none; }
        .btn-primary:hover { background-color: #1e44a1; }
        .login-container { max-width: 400px; margin-top: 100px; }
        .form-control:focus { border-color: #2B59C3; box-shadow: 0 0 0 0.25rem rgba(43, 89, 195, 0.25); }
    </style>
</head>
<body>

<div class="container login-container">
    <div class="card border-0 shadow-sm p-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Welcome Back</h2>
            <p class="text-muted">Please enter your details to sign in</p>
        </div>
        
        <form action="auth_login.php" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Sign In</button>
        </form>

        <div class="text-center mt-4">
            <p class="small">Don't have an account? <a href="signup.php" style="color: #2B59C3; text-decoration: none;">Sign Up</a></p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>