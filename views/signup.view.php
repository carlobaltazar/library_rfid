<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ISU Library - Sign Up</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Stylesheets -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/variables.css" rel="stylesheet">
    <link href="assets/css/auth.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <div class="auth-content">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <img class="brand" src="<?= BASE_PATH ?>/assets/img/school-logo.png" alt="ISU Library">
                        <h1 class="brand-title">ISU Library</h1>
                    </div>
                    <h6 class="mb-4 text-muted">Create your account</h6>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger text-start">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <form action="<?= BASE_PATH ?>/signup" method="POST">
                        <div class="mb-3 text-start">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Create a password" required>
                        </div>
                        <div class="mb-4 text-start">
                            <div class="form-check">
                                <input class="form-check-input" name="confirm" type="checkbox" value="1" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" tabindex="-1">terms and policy</a>
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary mb-4">Create Account</button>
                    </form>
                    <p class="mb-0 text-muted">Already have an account? <a href="<?= BASE_PATH ?>/login">Log in</a></p>
                </div>
            </div>
        </div>
    </div>
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
