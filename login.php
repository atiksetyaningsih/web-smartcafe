<?php
session_start();
if (!empty($_SESSION['username_smartcafe'])) {
    header('location:Home');
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Cafe</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            background-image: url(images/caf.jpg);
            background-repeat: no-repeat;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .login-container {
            background: #fff;
            color: #333;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 100%;
        }

        .login-header {
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }

        .form-label {
            font-weight: bold;
        }

        .form-control {
            border-radius: 5px;
            padding: 10px;
        }

        .btn-primary {
            background: #6a11cb;
            border: none;
        }

        .btn-primary:hover {
            background: #2575fc;
        }

        .alert {
            margin-top: 15px;
        }

        .footer-text {
            font-size: 0.9rem;
            text-align: center;
            margin-top: 20px;
            color: #ddd;
        }

        .footer-text a {
            color: #fff;
            text-decoration: none;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2 class="login-header">Smart Cafe Login</h2>
        <form action="proses/proses_login.php" method="POST" class="needs-validation" novalidate>
            <!-- Input Email -->
            <div class="mb-3">
                <label for="emailInput" class="form-label">Email Address</label>
                <input type="email" name="username" class="form-control" id="emailInput" placeholder="name@example.com" required>
            </div>

            <!-- Input Password -->
            <div class="mb-3">
                <label for="passwordInput" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="passwordInput" placeholder="Password" required>
            </div>

            <!-- Pesan Error -->
            <?php
            if (isset($_SESSION['error_message'])) {
                echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                unset($_SESSION['error_message']);
            }
            ?>

            <!-- Tombol Login -->
            <button type="submit" name="submit_validate" class="btn btn-primary w-100 py-2">Sign In</button>
        </form>

        <!-- Footer -->
        <div class="footer-text mt-4">
            <p>&copy; <?php echo date('Y'); ?> Smart Cafe. All rights reserved.</p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
