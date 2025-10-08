<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login | AuthSystem</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <!-- Using Poppins font for the new design -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card fade-in">
            <div class="card-header">
                <div class="avatar">
                    <i class="fas fa-lock"></i>
                </div>
                <h1>Welcome Back</h1>
                <p>Sign in to your account</p>
            </div>
            <div class="card-body">
                <form action="login.php" method="POST" id="loginForm">
                    
                    <!-- MESSAGE DISPLAY AREA -->
                    <?php 
                    // Session Timeout Warning
                    if (isset($_GET['timeout'])) {
                        echo '<div class="alert alert-warning">
                            <i class="fas fa-clock"></i> Session expired due to inactivity. Please login again.
                        </div>';
                    // Logout Success Message
                    } elseif (isset($_GET['logout'])) {
                        echo '<div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Successfully logged out.
                        </div>';
                    // Login Invalid Error Message (Handles redirection from the new login.php)
                    } elseif (isset($_GET['error']) && $_GET['error'] == 'invalid') {
                        echo '<div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> Invalid Username or Password. Please try again.
                        </div>';
                    }
                    ?>
                    <!-- END MESSAGE DISPLAY AREA -->

                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" name="username" placeholder="Enter your username" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="Enter your password" required>
                        </div>
                    </div>

                    <div class="form-group" style="text-align: left;">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember"> Remember me
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary" id="loginBtn">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>
                </form>

                <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.2);">
                    <p style="color: rgba(255,255,255,0.7); margin-bottom: 1rem;">Demo Credentials</p>
                    <div style="background: rgba(255,255,255,0.1); padding: 1rem; border-radius: 8px; font-size: 0.9rem;">
                        <p><strong>Username:</strong> admin</p>
                        <p><strong>Password:</strong> password</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Use a custom solution for alerts in a production environment.
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginBtn');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = '<span class="loading"></span> Signing In...';
            btn.disabled = true;
            
            // Fallback to re-enable button
            setTimeout(() => {
                if (btn.disabled) {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    console.error('Login taking longer than expected. Please try again.'); 
                }
            }, 3000);
        });

        // Add some interactive effects to the card
        const inputs = document.querySelectorAll('.input-with-icon input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.closest('.login-card').style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.closest('.login-card').style.transform = 'scale(1)';
            });
        });

        // Auto-focus on username field
        document.querySelector('input[name="username"]').focus();
    </script>
</body>
</html>
