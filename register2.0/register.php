<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirmPassword = trim($_POST['confirmPassword']);
    $gender = $_POST['gender'] ?? '';
    $hobbies = $_POST['hobbies'] ?? [];
    $country = $_POST['country'];

    $errors = [];
    if(empty($fullname)) $errors[] = "Full Name required";
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid Email required";
    if(empty($username)) $errors[] = "Username required";
    if(empty($password)) $errors[] = "Password required";
    if($password !== $confirmPassword) $errors[] = "Passwords do not match";

    // Check duplicate username or email
    $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows > 0) $errors[] = "Username or Email already exists";
    $stmt->close();

    // Start HTML output with styling
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Status</title>
    <link rel="stylesheet" href="style.css">
    </head>
    <body>';
    
    // Include header and footer
    echo '<header class="site-header">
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
    </header>';

    echo '<main class="main-content">
        <div class="container form-page-container">
            <div class="message-container">
                <div class="message-box">';

    if(empty($errors)){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $hobbiesStr = implode(',', $hobbies); 
        
        $stmt = $conn->prepare("INSERT INTO users (fullname,email,username,password,gender,hobbies,country) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssss",$fullname,$email,$username,$hashedPassword,$gender,$hobbiesStr,$country);
        
        if($stmt->execute()){
            $userData = [
                'fullname' => $fullname,
                'email' => $email,
                'username' => $username,
                'gender' => $gender,
                'hobbies' => $hobbiesStr, 
                'country' => $country,
                'timestamp' => date('Y-m-d H:i:s')
            ];
            
            // Save to text file
            file_put_contents('users.txt', json_encode($userData) . PHP_EOL, FILE_APPEND);
            
            echo '<div class="success-message">
                    <h2>🎉 Registration Successful!</h2>
                    <p>Welcome aboard, <strong>' . htmlspecialchars($fullname) . '</strong>!</p>
                    <p>Your account has been created successfully.</p>
                    <div class="user-details">
                        <p><strong>Username:</strong> ' . htmlspecialchars($username) . '</p>
                        <p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>
                    </div>
                    <div class="action-buttons">
                        <a href="login.php" class="cta-btn">Login to Your Account</a>
                        <a href="index.html" class="secondary-btn">Return to Home</a>
                    </div>
                  </div>';
        } else {
            echo '<div class="error-message">
                    <h2>❌ Registration Failed</h2>
                    <p>Sorry, there was an error creating your account.</p>
                    <p>Error: ' . htmlspecialchars($stmt->error) . '</p>
                    <a href="registration.html" class="cta-btn">Try Again</a>
                  </div>';
        }
        $stmt->close();
    } else {
        echo '<div class="error-message">
                <h2>⚠️ Registration Issues</h2>
                <p>Please fix the following errors:</p>
                <ul>';
        foreach($errors as $err) {
            echo '<li>' . htmlspecialchars($err) . '</li>';
        }
        echo '</ul>
                <a href="registration.html" class="cta-btn">Go Back to Registration</a>
              </div>';
    }

    // Close HTML structure
    echo '</div>
            </div>
        </div>
    </main>';

    echo '<footer class="site-footer">
        <div class="container">
            <p>&copy; 2025 Sample Landing Page. All Rights Reserved.</p>
        </div>
    </footer>';

    echo '</body>
    </html>';
}

$conn->close();
?>