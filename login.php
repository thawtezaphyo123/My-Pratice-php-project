<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Cars Brand</title>
    <link rel="stylesheet" href="style.css?v=2">
    <style>
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: url('image/car223.png') no-repeat center center/cover;
        }
        .login-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 400px;
            color: white;
            text-align: center;
        }
        .input-group { margin-bottom: 15px; text-align: left; }
        .input-group label { display: block; margin-bottom: 5px; }
        .input-group input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background: #00d2ff;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .submit-btn:hover { background: #0095b6; }
        /* Error စာသားအတွက် Style */
        .error-msg {
            color: #ff4d4d;
            font-size: 0.85rem;
            margin-top: 5px;
            display: block;
            background: rgba(255, 0, 0, 0.1);
            padding: 5px 10px;
            border-radius: 5px;
            border-left: 3px solid #ff4d4d;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="login-box">
            <h2>Welcome Back</h2>
            <form action="login_process.php" method="POST">
                
                <div class="input-group">
                    <label>Email</label>

                    <input type="email" name="email" required placeholder="Enter email" autocomplete="off"  value="<?php echo isset($_GET['email']) ? htmlspecialchars($_GET['email']) : ''; ?>" 
           autocomplete="off">>
                    
                    <?php if(isset($_GET['error']) && $_GET['error'] == 'emailnotfound'): ?>
                        <span class="error-msg">⚠️ ဤ Email ကို ရှာမတွေ့ပါ။ အကောင့်အရင်ဖွင့်ပါ။</span>
                    <?php endif; ?>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Enter password" autocomplete="off">
                    
                    <?php if(isset($_GET['error']) && $_GET['error'] == 'wrongpassword'): ?>
                        <span class="error-msg">⚠️ Password မှားယွင်းနေပါသည်။ ပြန်ကြိုးစားပါ။</span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="submit-btn">Login</button>
                
                <p style="margin-top: 15px;">
                    Don't have an account? <a href="register.php" style="color: #00d2ff; text-decoration: none;">Sign up</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>