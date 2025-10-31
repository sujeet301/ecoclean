 
<?php
session_start();
include 'connection.php';

$error = "";
$success = "";

// Handle registration
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate inputs
    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } else {
        // Check if username or email already exists
        $check_user = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check_user->bind_param("ss", $username, $email);
        $check_user->execute();
        $check_user->store_result();
        
        if ($check_user->num_rows > 0) {
            $error = "Username or email already exists!";
        } else {
            // Hash password and insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_user = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $insert_user->bind_param("sss", $username, $email, $hashed_password);
            
            if ($insert_user->execute()) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}

// Handle login
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Username and password are required!";
    } else {
        // Get user from database
        $get_user = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $get_user->bind_param("s", $username);
        $get_user->execute();
        $result = $get_user->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['loggedin'] = true;
                
                // Redirect to management page
                header("Location: manegment.php");
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "User not found!";
        }
    }
}

// Handle password reset (simple version - just update password directly)
if (isset($_POST['reset_password'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($username) || empty($email) || empty($new_password) || empty($confirm_password)) {
        $error = "All fields are required!";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters long!";
    } else {
        // Check if username and email match
        $check_user = $conn->prepare("SELECT id FROM users WHERE username = ? AND email = ?");
        $check_user->bind_param("ss", $username, $email);
        $check_user->execute();
        $check_user->store_result();
        
        if ($check_user->num_rows === 1) {
            // Hash new password and update user record
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_password = $conn->prepare("UPDATE users SET password = ? WHERE username = ? AND email = ?");
            $update_password->bind_param("sss", $hashed_password, $username, $email);
            
            if ($update_password->execute()) {
                $success = "Password reset successfully! You can now login with your new password.";
            } else {
                $error = "Error resetting password. Please try again.";
            }
        } else {
            $error = "No user found with that username and email combination.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EcoClean - Login</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #2E7D32;
      --secondary-color: #43A047;
      --accent-color: #66BB6A;
      --light-color: #E8F5E9;
      --dark-color: #1B5E20;
      --text-light: #f5f5f5;
      --text-dark: #333;
      --bg-light: #fafafa;
      --bg-dark: #121212;
      --card-light: #ffffff;
      --card-dark: #1e1e1e;
      --shadow-light: 0 10px 30px rgba(0, 0, 0, 0.1);
      --shadow-dark: 0 10px 30px rgba(0, 0, 0, 0.3);
      --transition: all 0.3s ease;
    }

    .dark-mode {
      --primary-color: #4CAF50;
      --secondary-color: #388E3C;
      --accent-color: #8BC34A;
      --light-color: #1B5E20;
      --text-light: #333;
      --text-dark: #f5f5f5;
      --bg-light: #121212;
      --bg-dark: #fafafa;
      --card-light: #1e1e1e;
      --card-dark: #ffffff;
      --shadow-light: 0 10px 30px rgba(0, 0, 0, 0.3);
      --shadow-dark: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      transition: var(--transition);
    }

    body {
      font-family: 'Poppins', sans-serif;
      line-height: 1.6;
      background-color: var(--bg-light);
      color: var(--text-dark);
      overflow-x: hidden;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    h1, h2, h3, h4 {
      font-family: 'Montserrat', sans-serif;
      font-weight: 700;
    }

    .login-container {
      background: var(--card-light);
      padding: 40px;
      border-radius: 20px;
      box-shadow: var(--shadow-light);
      width: 450px;
      max-width: 90%;
      position: relative;
    }

    
   
    .form-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .form-header h2 {
      color: var(--primary-color);
      margin-bottom: 10px;
    }

    .form-header p {
      color: var(--text-dark);
    }

    .input-group {
      margin-bottom: 20px;
    }

    .input-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: var(--text-dark);
    }

    .input-group input {
      width: 100%;
      padding: 15px;
      border: 1px solid #ddd;
      border-radius: 10px;
      font-size: 1rem;
      background: var(--bg-light);
      color: var(--text-dark);
      transition: all 0.3s ease;
    }

    .input-group input:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
    }

    .submit-btn {
      width: 100%;
      background: var(--primary-color);
      color: var(--text-light);
      border: none;
      padding: 15px;
      cursor: pointer;
      font-size: 1.1rem;
      font-weight: 600;
      border-radius: 10px;
      transition: all 0.3s ease;
      margin-top: 10px;
    }

    .submit-btn:hover {
      background: var(--dark-color);
      transform: translateY(-3px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .msg {
      text-align: center;
      margin-bottom: 30px;
      padding: 15px;
      border-radius: 10px;
      font-weight: 600;
    }

    .msg.success {
      background-color: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
    }

    .msg.error {
      background-color: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
    }

    .form-toggle-buttons {
      display: flex;
      justify-content: space-between;
      margin: 20px 0;
    }

    .toggle-btn {
      background: none;
      border: none;
      color: var(--primary-color);
      font-size: 16px;
      cursor: pointer;
      text-decoration: underline;
      font-weight: 600;
      padding: 5px 10px;
    }

    .toggle-btn:hover {
      color: var(--dark-color);
    }

    .toggle-btn.left {
      text-align: left;
    }

    .toggle-btn.right {
      text-align: right;
    }

    .form-container {
      display: none;
    }

    .active-form {
      display: block;
    }

    .back-link {
      text-align: center;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #ddd;
    }

    .back-link a {
      color: var(--primary-color);
      text-decoration: none;
      transition: color 0.3s;
      font-size: 14px;
    }

    .back-link a:hover {
      color: var(--dark-color);
    }
    .logo {
            font-size: 1.8rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 12px;
            justify-content: center;
        }

     .logo i {
            font-size: 2.2rem;
            color: #FFD700;
        }
      .logo span {
            background: linear-gradient(45deg, #FFD700, #74ff58ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 900;
        }
        /* Theme Toggle */
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1001;
            background: var(--card-light);
            width: 60px;
            height: 30px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            padding: 5px;
            cursor: pointer;
            box-shadow: var(--shadow-light);
        }

        .theme-toggle .toggle-thumb {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--primary-color);
            position: absolute;
            transition: transform 0.3s ease;
        }

        .theme-toggle.dark .toggle-thumb {
            transform: translateX(30px);
        }

        .theme-toggle i {
            font-size: 14px;
            z-index: 2;
            margin: 0 5px;
        }

        .theme-toggle .fa-sun {
            color: #FFD700;
        }

        .theme-toggle .fa-moon {
            color: #f5f5f5;
            margin-left: auto;
        }

  </style>
</head>
<body>
  <div class="login-container">
    <!-- Theme Toggle -->
    <div class="theme-toggle" id="theme-toggle">
        <i class="fas fa-sun"></i>
        <i class="fas fa-moon"></i>
        <div class="toggle-thumb"></div>
    </div>
    
  <div class="logo">
                <i class="fas fa-leaf"></i> <span>EcoClean</span>
            </div>

    <div class="form-header">
      <h2 id="form-title">Management Login</h2>
      
    </div>

    <?php if ($error): ?>
      <div class="msg error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
      <div class="msg success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form id="login-form" class="form-container active-form" method="POST">
      <div class="input-group">
        <input type="text" name="username" placeholder="Username" required>
      </div>
      <div class="input-group">
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <button type="submit" name="login" class="submit-btn">Login</button>
      
      <div class="form-toggle-buttons">
        <button type="button" class="toggle-btn left" onclick="showForm('register')">Create Account</button>
        <button type="button" class="toggle-btn right" onclick="showForm('reset')">Forget Password</button>
      </div>
    </form>

    <form id="register-form" class="form-container" method="POST">
      <div class="input-group">
        <input type="text" name="username" placeholder="Username" required>
      </div>
      <div class="input-group">
        <input type="email" name="email" placeholder="Email" required>
      </div>
      <div class="input-group">
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <div class="input-group">
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      </div>
      <button type="submit" name="register" class="submit-btn">Register</button>
      
      <div class="form-toggle-buttons">
        <button type="button" class="toggle-btn left" onclick="showForm('login')">Back to Login</button>
        <button type="button" class="toggle-btn right" onclick="showForm('reset')">Reset Password</button>
      </div>
    </form>

    <form id="reset-form" class="form-container" method="POST">
      <div class="input-group">
        <input type="text" name="username" placeholder="Username" required>
      </div>
      <div class="input-group">
        <input type="email" name="email" placeholder="Email" required>
      </div>
      <div class="input-group">
        <input type="password" name="new_password" placeholder="New Password" required>
      </div>
      <div class="input-group">
        <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
      </div>
      <button type="submit" name="reset_password" class="submit-btn">Reset Password</button>
      
      <div class="form-toggle-buttons">
        <button type="button" class="toggle-btn left" onclick="showForm('login')">Back to Login</button>
        <button type="button" class="toggle-btn right" onclick="showForm('register')">Create Account</button>
      </div>
    </form>

    <div class="back-link">
      <a href="https://ecoclean.ct.ws/">← Back to Main Site</a>
    </div>
  </div>

  <script>
    function showForm(formType) {
      document.getElementById('login-form').classList.remove('active-form');
      document.getElementById('register-form').classList.remove('active-form');
      document.getElementById('reset-form').classList.remove('active-form');
      
      if (formType === 'login') {
        document.getElementById('login-form').classList.add('active-form');
        document.getElementById('form-title').textContent = 'EcoClean Management Login';
      } else if (formType === 'register') {
        document.getElementById('register-form').classList.add('active-form');
        document.getElementById('form-title').textContent = 'Create Account';
      } else if (formType === 'reset') {
        document.getElementById('reset-form').classList.add('active-form');
        document.getElementById('form-title').textContent = 'Reset Password';
      }
    }

    // Theme Toggle Functionality
   const themeToggle = document.getElementById('theme-toggle');
        themeToggle.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            themeToggle.classList.toggle('dark');
            
            // Save theme preference to localStorage
            if (document.body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
            } else {
                localStorage.setItem('theme', 'light');
            }
        });
        
        // Check for saved theme preference
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark-mode');
            themeToggle.classList.add('dark');
        }
  </script>
</body>
</html>