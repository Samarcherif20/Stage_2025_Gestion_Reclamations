<?php?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Système de Réclamation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --form-green: #a9dfa1;
            --primary-green: #4CAF50;
            --accent-green: #2E8B57;
            --link-blue: #1a73e8;
            --icon-gray: #5f6368;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
             background-color: #a9dfa1; /* Your exact background color */
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: white;
        }

        .login-wrapper {
            display: flex;
            align-items: center;
            background-color: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            overflow: hidden;
            max-width: 900px;
            width: 90%;
        }

        .image-side {
            flex: 1;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: white;
        }

        .image-side img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .form-side {
            flex: 1;
            padding: 50px;
            background-color: white;
        }

        .login-container {
            width: 100%;
        }
        
        h1 {
            text-align: center;
            margin-bottom: 35px;
            color: var(--accent-green);
            font-size: 26px;
            font-weight: 600;
        }
        
        .input-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            top: 42px;
            color: var(--icon-gray);
        }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-size: 15px;
            font-weight: 500;
        }
        
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 14px 14px 45px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            box-sizing: border-box;
            transition: all 0.3s;
        }
        
        input:focus {
            border-color: var(--primary-green);
            outline: none;
            box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .remember-me input {
            margin-right: 10px;
            width: 16px;
            height: 16px;
        }
        
        button {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            color: white;
            border: none;
            padding: 16px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(76, 175, 80, 0.6);
        }
        
        .forgot-password {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .forgot-password a {
            color: var(--link-blue);
            text-decoration: underline;
            transition: color 0.3s;
            font-size: 15px;
        }
        
        .forgot-password a:hover {
            color: #0d5bba;
        }
        
        .forgot-password i {
            color: var(--icon-gray);
            margin-right: 8px;
        }
        
        .admin-note {
            font-size: 13px;
            color: #7f8c8d;
            text-align: center;
            margin-top: 25px;
            font-style: italic;
        }
        
        .admin-note i {
            color: var(--icon-gray);
        }

        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
                width: 95%;
            }
            
            .image-side {
                padding: 20px;
                display: none; /* Hide image on mobile */
            }
            
            .form-side {
                padding: 30px;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="image-side">
            <img src="../images/admin.png" alt="Admin Illustration">
        </div>
        
        <div class="form-side">
            <div class="login-container">
                <h1><i class="fas fa-lock" style="color: var(--icon-gray)"></i> ADMIN LOGIN</h1>
                
                <form>
                    <div class="input-group">
                        <label for="admin-email">Admin Email</label>
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="admin-email" placeholder="admin@entreprise.com" required>
                    </div>
                    
                    <div class="input-group">
                        <label for="admin-password">Password</label>
                        <i class="fas fa-key"></i>
                        <input type="password" id="admin-password" placeholder="••••••••" required>
                    </div>
                    
                    <div class="remember-me">
                        <input type="checkbox" id="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    
                    <button type="submit">
                        <i class="fas fa-sign-in-alt" style="color: white"></i> LOG IN
                    </button>
                    
                    <div class="forgot-password">
                        <a href="#"><i class="fas fa-question-circle"></i> Forgot Password?</a>
                    </div>
                </form>
                
                <p class="admin-note">
                    <i class="fas fa-shield-alt"></i> Administrative access only. All activities are logged.
                </p>
            </div>
        </div>
    </div>
</body>
</html>