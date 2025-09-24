<?php
session_start();
include 'db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE username=?");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($user_id, $fullname, $hashedPassword);

    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Status</title>
    <link rel="stylesheet" href="style.css">
    </head>
    <body>';
    
    // Include header
    echo '<header class="site-header">
        <div class="container">
            <h1 class="logo">My Sample Site</h1>
            <nav>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="registration.html">Register</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>';

    echo '<main class="main-content">
        <div class="container form-page-container">
            <div class="message-container">
                <div class="message-box">';

    if($stmt->num_rows > 0){
        $stmt->fetch();
        if(password_verify($password, $hashedPassword)){
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['fullname'] = $fullname;
            $_SESSION['loggedin'] = true;
            
            echo '<div class="success-message">
                    <h2>✅ Login Successful!</h2>
                    <p>Welcome back, <strong>' . htmlspecialchars($fullname) . '</strong>!</p>
                    <p>Redirecting you to the homepage...</p>
                    <div class="action-buttons">
                        <a href="index.html" class="cta-btn">Go to Homepage Now</a>
                    </div>
                  </div>';
            echo '<script>setTimeout(function(){ window.location.href = "index.html"; }, 3000);</script>';
        } else {
            echo '<div class="error-message">
                    <h2>❌ Login Failed</h2>
                    <p>Invalid username or password. Please try again.</p>
                    <div class="action-buttons">
                        <a href="login.php" class="cta-btn">Try Again</a>
                        <a href="registration.html" class="secondary-btn">Register New Account</a>
                    </div>
                  </div>';
        }
    } else {
        echo '<div class="error-message">
                <h2>❌ Login Failed</h2>
                <p>Invalid username or password. Please try again.</p>
                <div class="action-buttons">
                    <a href="login.php" class="cta-btn">Try Again</a>
                    <a href="registration.html" class="secondary-btn">Register New Account</a>
                </div>
              </div>';
    }

    echo '</div></div></div></main>';
    echo '<footer class="site-footer"><div class="container"><p>&copy; 2025 Sample Landing Page. All Rights Reserved.</p></div></footer>';
    echo '</body></html>';
    
    $stmt->close();
} 

else {

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   
    </head>
    <body>
        <!-- Header -->
        <header class="site-header">
            <div class="container">
                <h1 class="logo">Maze Site</h1>
                <nav>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="registration.html">Register</a></li>
                        <li><a href="login.php">Login</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <div class="container form-page-container">
                <div class="form-container">
                    <form id="loginForm" action="login.php" method="POST">
                        <h2>Login to Your Account</h2>

                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" required>
                        <span class="error" id="loginUsernameError"></span>

                        <label for="password">Password:</label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" required>
                            <span class="toggle-password" id="toggleLoginPassword">🙈</span>
                        </div>
                        <span class="error" id="loginPasswordError"></span>

                        <button type="submit">Login</button>
                        
                        <div class="form-footer">
                            <p>Don't have an account? <a href="registration.html">Register here</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="site-footer">
            <div class="container">
                <p>&copy; 2025 Sample Landing Page. All Rights Reserved.</p>
            </div>
        </footer>

        <script>
        $(document).ready(function(){
            // Password toggle for login
            $('#toggleLoginPassword').on('click', function(){
                const passwordInput = $('#password');
                const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
                passwordInput.attr('type', type);
                $(this).toggleClass('active');
                $(this).text(type === 'password' ? '🙈' : '👁️');
            });

            $('#loginForm').on('submit', function(e){
                let valid = true;
                $('#loginUsernameError, #loginPasswordError').text('');

                if($('#username').val().trim() === ''){
                    $('#loginUsernameError').text('Username required');
                    valid = false;
                }
                if($('#password').val().trim() === ''){
                    $('#loginPasswordError').text('Password required');
                    valid = false;
                }
                if(!valid) e.preventDefault();
            });
        });
        </script>
    </body>
    </html>
    <?php
}

$conn->close();
?>