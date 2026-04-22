<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Tommy Marketplace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #ffffff; font-family: 'Inter', sans-serif; }
        .btn-primary { background-color: #2B59C3; border: none; }
        .signup-container { max-width: 450px; margin-top: 70px; }
        .form-control:focus { border-color: #2B59C3; box-shadow: 0 0 0 0.25rem rgba(43, 89, 195, 0.25); }
    </style>
</head>
<body>

<div class="container signup-container">
    <div class="card border-0 shadow-sm p-4">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Create Account</h2>
            <p class="text-muted">Join Tommy Marketplace today</p>
        </div>

        <form action="auth_signup.php" method="POST">
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="fullname" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="fullname" name="fullname" placeholder="John Doe" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="terms" required>
                <label class="form-check-label small" for="terms">I agree to the Terms & Conditions</label>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2">Create Account</button>
        </form>

        <div class="text-center mt-4">
            <p class="small">Already have an account? <a href="login.php" style="color: #2B59C3; text-decoration: none;">Log In</a></p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>