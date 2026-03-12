<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HSCS Sales & Inventory System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #0b5ed7;
            --danger: #dc3545;
            --warning: #ffc107;
            --success: #198754;
            --glass-bg: rgba(255, 255, 255, 0.2);
            --glass-border: rgba(255, 255, 255, 0.3);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #f7f7f7 25%, #1561b9 50%, #ffffff 75%, #0d6efd 100%);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            padding: 20px;
            transition: background 0.5s ease;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container { width: 100%; max-width: 450px; }

        .card {
            padding: 40px 35px;
            border-radius: 25px;
            backdrop-filter: blur(20px);
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            box-shadow: 0 25px 45px rgb(108, 147, 255), inset 0 0 0 1px rgba(0, 17, 255, 0.2);
            animation: slideFade 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            opacity: 0;
            transform: translateY(-40px);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 5px;
            background: linear-gradient(90deg, var(--primary) 0%, #e4e5e9 50%, #1374b4 100%);
            border-radius: 25px 25px 0 0;
        }

        @keyframes slideFade { to { opacity: 1; transform: translateY(0); } }

        .logo { text-align: center; margin-bottom: 30px; }

        .logo-icon {
            font-size: 3.5rem;
            color: var(--primary);
            margin-bottom: 10px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float { 0%,100%{transform:translateY(0);}50%{transform:translateY(-10px);} }

        .logo h4 { font-size: 1.8rem; font-weight: 700; color: #212529; margin-bottom: 5px; }
        .logo p { color: #666; font-size: 1.1rem; font-weight: 500; margin-top: 10px; }

        .form-group { position: relative; margin-bottom: 30px; }
        .form-group label {
            position: absolute; left: 15px; top: 50%; transform: translateY(-50%);
            color: #777; transition: all 0.3s ease; pointer-events: none;
            display: flex; align-items: center; gap: 8px;
        }
        .form-group label i { width: 20px; text-align: center; }
        .form-group input {
            width: 100%; padding: 18px 15px 18px 50px;
            border-radius: 15px; border: 2px solid rgba(255, 255, 255, 0.3);
            outline: none; font-size: 1rem; background: rgba(255,255,255,0.9);
            transition: all 0.3s ease;
        }
        .form-group input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(13,110,253,0.2); background:white; }
        .form-group input:focus + label, .form-group input:not(:placeholder-shown) + label {
            top: 0; left: 10px; background: var(--primary); color: white; padding: 0 10px; font-size: 0.85rem; border-radius: 20px; transform: translateY(-50%);
        }
        .form-group input:focus + label i, .form-group input:not(:placeholder-shown) + label i { color:white; }

        .password-toggle {
            position: absolute; right: 15px; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: #666; cursor: pointer; font-size: 1.2rem;
            transition: color 0.3s; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 50%;
        }
        .password-toggle:hover { color: var(--primary); background: rgba(13,110,253,0.1); }

        .error-message {
            background: rgba(220, 53, 69, 0.1);
            color: var(--danger);
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid var(--danger);
            display: flex; align-items: center; gap: 10px;
            animation: shake 0.5s ease;
        }
        @keyframes shake { 0%,100%{transform:translateX(0);}25%{transform:translateX(-5px);}75%{transform:translateX(5px);} }

     
        .btn-login {
            width: 100%; padding: 18px; border-radius: 15px; border: none;
            font-weight: 600; font-size: 1.1rem; color: white;
            background: linear-gradient(135deg, var(--primary), #026cf7);
            cursor: pointer; transition: all 0.3s ease; position: relative; overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            min-height: 56px;
        }
        
        .btn-login::before {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        
        .btn-login:hover::before { left: 100%; }
        .btn-login:hover:not(.loading) { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(13,110,253,0.4); }
        .btn-login:active:not(.loading) { transform: translateY(-1px); }
        
        .btn-login.loading { 
            pointer-events: none; 
            background: linear-gradient(135deg, #0b5ed7, #0a58ca);
            cursor: wait;
        }

      
        .login-spinner {
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
            display: none;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

     
        .auth-steps {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin: 20px 0;
            opacity: 0;
            height: 0;
            overflow: hidden;
            transition: all 0.5s ease;
        }

        .auth-steps.active {
            opacity: 1;
            height: 80px;
            margin: 25px 0;
        }

        .auth-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            opacity: 0.3;
            transform: translateY(10px);
            transition: all 0.5s ease;
        }

        .auth-step.active {
            opacity: 1;
            transform: translateY(0);
        }

        .auth-step.error {
            opacity: 1;
            transform: translateY(0);
        }

        .auth-step.error .step-icon {
            background: var(--danger) !important;
            border-color: var(--danger) !important;
            animation: errorPulse 0.5s ease 3;
        }

        @keyframes errorPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .step-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(13, 110, 253, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1rem;
            font-weight: 600;
            border: 2px solid rgba(13, 110, 253, 0.2);
            transition: all 0.3s ease;
        }

        .auth-step.active .step-icon {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
            animation: stepPulse 2s infinite;
        }

        @keyframes stepPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .step-label {
            font-size: 0.85rem;
            color: #666;
            font-weight: 500;
            text-align: center;
            min-width: 80px;
        }

        .auth-step.active .step-label {
            color: var(--primary);
            font-weight: 600;
        }

        .auth-step.error .step-label {
            color: var(--danger) !important;
            font-weight: 600;
        }

        .message {
            padding: 12px 15px; border-radius: 10px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px; animation: slideIn 0.5s ease;
        }
        
        @keyframes slideIn { 
            from { opacity:0; transform: translateY(-20px); } 
            to { opacity:1; transform: translateY(0); } 
        }

        .success { 
            background: rgba(25,135,84,0.1); 
            color:#198754; 
            border-left: 4px solid #198754; 
        }
        
        .error { 
            background: rgba(220,53,69,0.1); 
            color:#dc3545; 
            border-left: 4px solid #dc3545; 
        }
        
        .warning { 
            background: rgba(255,193,7,0.1); 
            color:#ffc107; 
            border-left: 4px solid #ffc107; 
        }
        
        .info { 
            background: rgba(13,110,253,0.1); 
            color:#0d6efd; 
            border-left: 4px solid #0d6efd; 
        }

        @media (max-width: 480px) {
            .card { padding: 30px 20px; margin: 0 10px; }
            .logo-icon { font-size: 2.8rem; }
            .logo h4 { font-size: 1.5rem; }
            .logo p { font-size: 1rem; }
            .auth-steps { gap: 15px; }
            .step-label { font-size: 0.75rem; min-width: 60px; }
        }

    
        h4 {
            font-family: "Times New Roman", Times, serif;
            font-weight: bold;
        }
        
        p {
            font-family: "Times New Roman", Times, serif;
        }

      
        .role-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
            background: rgba(13, 110, 253, 0.1);
            color: var(--primary);
            border: 1px solid rgba(13, 110, 253, 0.2);
            display: inline-block;
            margin: 0 5px;
        }

        
        .input-error {
            border-color: var(--danger) !important;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.2) !important;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card" id="loginCard">
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-warehouse"></i>
                </div>
                <h4>HSCS SYSTEM</h4>
                <p>Sales & Inventory Management</p>
                
                <div style="margin-top: 15px;">
                    <small class="text-muted">Authorized Users:</small><br>
                    <span class="role-badge">Admin</span>
                    <span class="role-badge">Staff</span>
                </div>
            </div>

            {{-- Laravel Error messages --}}
            @if ($errors->any())
                <div class="error-message" id="laravelError">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Success message (for logout, etc.) --}}
            @if (session('status'))
                <div class="message success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form id="loginForm" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <input type="email" name="email" id="email" placeholder=" " required autocomplete="email" autofocus 
                           value="{{ old('email') }}">
                    <label for="email"><i class="fas fa-envelope"></i> Email Address</label>
                </div>

                <div class="form-group">
                    <input type="password" name="password" id="password" placeholder=" " required autocomplete="current-password">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

             
                <div class="auth-steps" id="authSteps">
                    <div class="auth-step" id="step1">
                        <div class="step-icon">1</div>
                        <div class="step-label">Verifying</div>
                    </div>
                    
                    <div class="auth-step" id="step2">
                        <div class="step-icon">2</div>
                        <div class="step-label">Validating</div>
                    </div>
                    
                    <div class="auth-step" id="step3">
                        <div class="step-icon">3</div>
                        <div class="step-label">Accessing</div>
                    </div>
                </div>

                <button type="submit" class="btn-login" id="loginButton">
                    <div class="login-spinner" id="loginSpinner"></div>
                    <span id="buttonText">Login to System</span>
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.querySelector('.password-toggle i');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('loginForm');
            const loginButton = document.getElementById('loginButton');
            const buttonText = document.getElementById('buttonText');
            const loginSpinner = document.getElementById('loginSpinner');
            const loginCard = document.getElementById('loginCard');
            const authSteps = document.getElementById('authSteps');
            
        
            let isAuthenticating = false;
            let shouldStopAtValidation = false;

           
            function showAuthSteps() {
                authSteps.classList.add('active');
                
          
                setTimeout(() => {
                    activateStep(1);
                    
                   
                    setTimeout(() => {
                     
                        const email = document.getElementById('email').value;
                        const password = document.getElementById('password').value;
                        
                      
                        const isValid = checkCredentials(email, password);
                        
                        if (!isValid) {
                           
                            showValidationError();
                            return; 
                        }
                        
                      
                        activateStep(2);
                        
                        setTimeout(() => {
                            activateStep(3);
                            
                        
                            setTimeout(() => {
                                submitFormToLaravel();
                            }, 700);
                        }, 700);
                    }, 700);
                }, 300);
            }

        
            function checkCredentials(email, password) {
              
                
                
                const validCredentials = [
                    { email: 'admin@example.com', password: 'password' },
                    { email: 'staff@example.com', password: 'password' }
                ];
                
             
                return validCredentials.some(cred => 
                    cred.email === email && cred.password === password
                );
            }


            function showValidationError() {
               
                const step2 = document.getElementById('step2');
                step2.classList.add('error');
                
        
                const step2Icon = step2.querySelector('.step-icon');
                step2Icon.innerHTML = '<i class="fas fa-times"></i>';
                step2Icon.style.background = 'var(--danger)';
                step2Icon.style.borderColor = 'var(--danger)';
                
             
                buttonText.textContent = 'Validation Failed';
                loginSpinner.style.display = 'none';
                
            
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.innerHTML = `
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Invalid credentials. Please check your email and password.</span>
                `;
                
                const logo = document.querySelector('.logo');
                logo.parentNode.insertBefore(errorDiv, logo.nextSibling);
                
               
                setTimeout(() => {
                    if (errorDiv.parentNode) {
                        errorDiv.remove();
                    }
                }, 5000);
                
             
                setTimeout(() => {
                    resetLoginButton();
                }, 2000);
            }

          
            function activateStep(stepNumber) {
                const step = document.getElementById(`step${stepNumber}`);
                if (step) {
                    step.classList.add('active');
                    
               
                    switch(stepNumber) {
                        case 1:
                            buttonText.textContent = 'Verifying credentials...';
                            break;
                        case 2:
                            buttonText.textContent = 'Validating access...';
                            break;
                        case 3:
                            buttonText.textContent = 'Granting access...';
                            break;
                    }
                }
            }

         
            function resetAuthSteps() {
                authSteps.classList.remove('active');
                
             
                for (let i = 1; i <= 3; i++) {
                    const step = document.getElementById(`step${i}`);
                    if (step) {
                        step.classList.remove('active');
                        step.classList.remove('error');
              
                        const icon = step.querySelector('.step-icon');
                        if (icon) {
                            icon.innerHTML = i;
                            icon.style.background = '';
                            icon.style.borderColor = '';
                            icon.style.animation = '';
                        }
                    }
                }
            }

     
            function resetLoginButton() {
                loginButton.classList.remove('loading');
                loginSpinner.style.display = 'none';
                buttonText.textContent = 'Login to System';
                loginCard.style.transform = 'scale(1)';
                isAuthenticating = false;
                resetAuthSteps();
            }

          
            function showError(message) {
            
                const existingError = document.querySelector('.error-message:not([style*="display: none"])');
                if (existingError && !existingError.hasAttribute('data-laravel')) {
                    existingError.remove();
                }
                
             
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.innerHTML = `
                    <i class="fas fa-exclamation-circle"></i>
                    <span>${message}</span>
                `;
                
                const logo = document.querySelector('.logo');
                logo.parentNode.insertBefore(errorDiv, logo.nextSibling);
                
             
                const emailInput = document.getElementById('email');
                const passwordInput = document.getElementById('password');
                
                if (!emailInput.value.trim()) {
                    emailInput.classList.add('input-error');
                    emailInput.focus();
                } else if (!passwordInput.value.trim()) {
                    passwordInput.classList.add('input-error');
                    passwordInput.focus();
                }
                
            
                resetLoginButton();
            }

  
            function submitFormToLaravel() {
             
                buttonText.textContent = 'Redirecting to dashboard...';
                loginSpinner.style.display = 'none';
                
         
                const step3Icon = document.querySelector('#step3 .step-icon');
                if (step3Icon) {
                    step3Icon.innerHTML = '<i class="fas fa-check"></i>';
                    step3Icon.style.background = 'var(--success)';
                    step3Icon.style.borderColor = 'var(--success)';
                    step3Icon.style.animation = 'none';
                }
                
              
                setTimeout(() => {
                  
                    loginForm.submit();
                }, 1000);
            }

     
            loginForm.addEventListener('submit', function(e) {
                
                e.preventDefault();
                
               
                if (isAuthenticating) return;
                
              
                const email = document.getElementById('email').value.trim();
                const password = document.getElementById('password').value.trim();
      
                if (!email || !password) {
                    showError('Please enter both email and password');
                    return;
                }

        
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email)) {
                    showError('Please enter a valid email address');
                    return;
                }

           
                isAuthenticating = true;
           
                loginButton.classList.add('loading');
                loginSpinner.style.display = 'inline-block';
                buttonText.textContent = 'Initializing authentication...';
                loginCard.style.transform = 'scale(0.98)';
   
                const errorMessage = document.querySelector('.error-message');
                if (errorMessage && errorMessage.id !== 'laravelError') {
                    errorMessage.style.display = 'none';
                }
            
                showAuthSteps();
            });

   
            const inputs = document.querySelectorAll('.form-group input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.classList.remove('input-error');
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    if (!this.value) {
                        this.parentElement.classList.remove('focused');
                    }
                });
            });

          
            setTimeout(() => {
                const emailInput = document.getElementById('email');
                emailInput.focus();
                emailInput.parentElement.classList.add('focused');
            }, 600);

    
            window.addEventListener('load', function() {
                const errorMessage = document.querySelector('.error-message');
                if (errorMessage) {
                 
                    resetLoginButton();
                    
       
                    const emailInput = document.getElementById('email');
                    const passwordInput = document.getElementById('password');
                    
                    if (emailInput.value === '') {
                        emailInput.focus();
                        emailInput.classList.add('input-error');
                    } else {
                        passwordInput.focus();
                        passwordInput.classList.add('input-error');
                    }
                }
            });

         
            window.addEventListener('pageshow', function(event) {
                if (event.persisted) {
                    resetLoginButton();
                }
            });
        });
    </script>
</body>
</html>