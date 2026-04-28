<?php
session_start();
include 'db_connection.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verify the hashed password
        // Inside your login.php where password_verify is successful
        if (password_verify($pass, $user['password'])) {
            $_SESSION['admin_name'] = $user['fullname']; // For the "Welcome" message
            $_SESSION['user_role'] = $user['role'];      // "Admin" or "Staff"
            
            header("Location: index.php");
            exit();
        } else { $error = "Incorrect password."; }
    } else { $error = "No account found with that email."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ICore Tech - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
       body { font-family: 'Inter', sans-serif; height: 100vh; overflow: hidden; margin: 0; }
        .full-height { height: 100vh; }
        
        /* Left Side: The Image Background */
        .left-panel { 
            background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), 
                              url('landing_bg.jpg'); /* diri ilisi ang background ug dili ka ganahan */
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        /* Right Side: The Dark Minimalist Action Area */
        .right-panel { 
            background-color: #1a1d20; /* Deep dark theme from your reference */
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        
        .hero-text { text-align: center; text-shadow: 0 4px 10px rgba(0,0,0,0.5); }
        .hero-text h1 { font-weight: 800; font-size: 4rem; margin-bottom: 0; }
        .hero-text span { color: #5170ff; }

        .action-box { width: 100%; max-width: 350px; text-align: center; color: white; }
        .action-box h2 { font-weight: 700; letter-spacing: -1px; margin-bottom: 10px; }
        .action-box p { opacity: 0.7; font-size: 0.95rem; margin-bottom: 40px; line-height: 1.6; }
        
        /* Button following your ICore blue theme */
        .btn-custom { 
            background-color: #5170ff; 
            color: white; 
            border: none; 
            font-weight: 600; 
            padding: 16px; 
            border-radius: 12px; 
            transition: 0.3s; 
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-custom:hover { 
            background-color: #3d5ce6; 
            color: white; 
            transform: translateY(-3px); 
            box-shadow: 0 8px 20px rgba(81, 112, 255, 0.4); 
        }

        .secondary-link { color: #6c757d; text-decoration: none; font-size: 0.85rem; margin-top: 20px; display: inline-block; transition: 0.2s; }
        .secondary-link:hover { color: #5170ff; }
        .auth-box { width: 100%; max-width: 350px; color: white; }
        .form-control { background: #2b2f33; border: 1px solid #3d4246; color: white; padding: 12px; border-radius: 8px; }
        .form-control:focus { background: #343a40; color: white; border-color: #5170ff; box-shadow: none; }
        .btn-custom { background-color: #5170ff; color: white; border: none; font-weight: 600; padding: 14px; border-radius: 10px; width: 100%; transition: 0.3s; }
        .btn-custom:hover { background-color: #3d5ce6; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(81, 112, 255, 0.3); }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="row g-0 full-height">
            <div class="col-md-7 d-none d-md-flex left-panel">
                <div class="hero-text">
                    <h1>ICore <span>Tech</span></h1>
                    <p class="lead">Empowering Hardware Logistics</p>
                </div>
            </div>

            <div class="col-md-5 right-panel">
                <div class="auth-box">
                    <h2 class="fw-bold mb-1">Login</h2>
                    <p class="mb-4 small">Please enter your admin credentials.</p>
                    <?php if(isset($error)) echo "<div class='alert alert-danger py-2 small'>$error</div>"; ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="small fw-bold mb-1">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="name@icore.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="small fw-bold mb-1">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-custom">Sign In</button>
                    </form>
                    <div class="text-center mt-4"><a href="register.php" class="text-decoration-none small" style="color: #6c757d;">Create an account</a></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>