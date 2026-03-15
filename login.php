<?php
session_start();
require 'config.php';
require 'audit_logger.php';

$loginSuccess = false;
$errorMessage = "";
$redirectUrl = "index.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];
            $loginSuccess = true;
            
            log_audit($conn, $user['user_id'], $user['fullname'], $user['role'], 'LOGIN', 'User logged into the system');
            
            if ($user['role'] === 'Super Admin' || $user['role'] === 'Manager') {
                $redirectUrl = 'admin/dashboard.php';
            } elseif ($user['role'] === 'Employee') {
                $redirectUrl = 'employee/dashboard.php';
            } elseif ($user['role'] === 'Security') {
                $redirectUrl = 'security/dashboard.php';
            } else {
                $redirectUrl = 'index.php'; 
            }
        } else {
            $errorMessage = "Invalid password.";
        }
    } else {
        $errorMessage = "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - John Hay Hotels</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;600&display=swap');
        
        :root {
            --brand-navy: #1a2a4c;
            --brand-gold: #c5a367;
            --brand-cream: #fdfdfd;
        }

        body, html { height: 100%; margin: 0; font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f0f2f5; }
        
        .main-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        
        .auth-card { 
            background: white; 
            width: 100%; 
            max-width: 1100px; 
            height: 600px;
            display: flex; 
            overflow: hidden; 
            box-shadow: 0 30px 60px rgba(0,0,0,0.12);
            border-radius: 12px;
        }

        /* Left Side */
        .form-section { 
            flex: 1; 
            padding: 3rem; 
            background-color: var(--brand-cream);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        /* Right Side */
        .image-section { 
            flex: 1; 
            background-color: var(--brand-navy); 
            display: flex; 
            align-items: center; 
            justify-content: center;
            position: relative;
            padding: 3rem;
        }

        /* Circular Logo Styling */
        .circle-logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #ddd;
            padding: 5px;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .big-circle-logo {
            width: 280px;
            height: 280px;
            border-radius: 50%;
            object-fit: cover;
            border: 8px solid rgba(197, 163, 103, 0.3); /* Gold tint border */
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .serif-header { font-family: 'Playfair Display', serif; color: #333; font-size: 2.8rem; line-height: 1.2; }
        .serif-sub { font-family: 'Cinzel', serif; color: #888; letter-spacing: 2px; font-size: 0.9rem; }
        .side-title { font-family: 'Playfair Display', serif; color: #e5e7eb; font-size: 2.5rem; margin-left: 20px; border-left: 1px solid rgba(255,255,255,0.2); padding-left: 20px; }

        /* Input Styles */
        .input-box {
            width: 100%;
            max-width: 350px;
            background: #eef2f7;
            border: 1px solid #d1d9e6;
            border-radius: 8px;
            padding: 12px 15px 12px 45px;
            font-size: 14px;
            transition: 0.3s;
        }
        .input-box:focus { outline: none; border-color: #3b82f6; background: white; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); }
        .icon-container { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; }

        .btn-signin {
            width: 100%;
            max-width: 350px;
            background: #3b82f6;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 10px;
            transition: 0.3s;
        }
        .btn-signin:hover { background: #2563eb; transform: translateY(-1px); }

        @media (max-width: 850px) {
            .image-section { display: none; }
            .auth-card { max-width: 450px; height: auto; }
        }
    </style>
</head>
<body>

    <div class="main-container">
        <div class="auth-card">
            
            <div class="form-section">
                <p class="serif-sub mb-4">The John Hay Hotels</p>
                <img src="asset/john-logo.jpg" alt="Logo" class="circle-logo mb-6">
                
                <div class="text-center mb-8">
                    <h1 class="serif-header">Mabuhay!</h1>
                    <p class="text-slate-500 font-medium mt-1">Sign In</p>
                </div>

                <form method="POST" action="" class="w-full flex flex-col items-center space-y-4">
                    <div class="relative w-full max-w-[350px]">
                        <i class="far fa-envelope icon-container"></i>
                        <input type="email" name="email" required placeholder="admin@test.com" class="input-box">
                    </div>

                    <div class="relative w-full max-w-[350px]">
                        <i class="far fa-lock icon-container"></i>
                        <input type="password" name="password" required placeholder="Password" class="input-box">
                    </div>

                    <button type="submit" class="btn-signin">Sign In</button>
                    
                    <div class="text-center pt-2">
                        <p class="text-xs text-slate-500">Don't have an account? <a href="#" class="text-slate-800 font-bold hover:underline">Register</a></p>
                        <p class="serif-sub text-[10px] mt-10 opacity-70">Garden Wing </p>
                    </div>
                </form>
            </div>

            <div class="image-section">
                <div class="flex items-center">
                    <img src="asset/john-logo.jpg" alt="Camp John Hay" class="big-circle-logo">
                    <h2 class="side-title">The <br>Garden Wing </h2>
                </div>

                <div class="absolute bottom-8 right-8 text-white opacity-30">
                    <i class="fas fa-compass fa-2x"></i>
                </div>
            </div>

        </div>
    </div>

    <?php if ($loginSuccess): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Login Successful',
            text: 'Welcome, <?php echo $_SESSION['fullname']; ?>',
            showConfirmButton: false,
            timer: 1500
        }).then(() => {
            window.location.href = '<?php echo $redirectUrl; ?>';
        });
    </script>
    <?php elseif ($errorMessage != ""): ?>
    <script>
        Swal.fire({ icon: 'error', title: 'Login Failed', text: '<?php echo $errorMessage; ?>', confirmButtonColor: '#1a2a4c' });
    </script>
    <?php endif; ?>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
