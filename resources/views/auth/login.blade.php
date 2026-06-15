<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XegaaIn — Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* ============================================================
           XegaaIn Login Page — style.css
           ============================================================ */

        /* ---------- Reset & Base ---------- */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ---------- CSS Variables ---------- */
        :root {
            --left-bg-start: #2b35c9;
            --left-bg-end: #3d28d4;
            --white: #ffffff;
            --right-bg: #ffffff;
            --text-dark: #111111;
            --text-mid: #555555;
            --text-light: #999999;
            --input-border: #cccccc;
            --input-border-focus: #111111;
            --input-placeholder: #aaaaaa;
            --btn-login-bg: #111111;
            --btn-login-hover: #2b2b2b;
            --btn-google-border: #dddddd;
            --btn-google-hover: #f5f5f5;
            --link-color: #111111;
            --forgot-link-color: #111111;
            --error-color: #e03e3e;
            --font-brand: 'Syne', sans-serif;
            --font-body: 'DM Sans', sans-serif;
            --transition-fast: 0.18s ease;
            --transition-med: 0.28s ease;
        }

        /* ---------- Layout Wrapper ---------- */
        .login-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ============================================================
           LEFT PANEL
           ============================================================ */
        .panel-left {
            position: relative;
            width: 57%;
            background: linear-gradient(145deg, var(--left-bg-start) 0%, var(--left-bg-end) 100%);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .panel-left__inner {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            height: 100%;
            padding: 52px 64px 44px 64px;
        }

        /* Arc SVG decoration */
        .arc-decoration {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
        }

        .arc-decoration svg {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
        }

        /* Star logo */
        .brand-logo {
            display: flex;
            align-items: flex-start;
        }

        .star-icon {
            width: 60px;
            height: 60px;
            flex-shrink: 0;
        }

        /* Hero text */
        .panel-left__content {
            margin-top: auto;
            padding-bottom: 32px;
        }

        .hero-title {
            font-family: var(--font-brand);
            font-weight: 800;
            font-size: clamp(48px, 5.5vw, 72px);
            line-height: 1.08;
            color: var(--white);
            letter-spacing: -0.02em;
            display: flex;
            flex-direction: column;
            gap: 0;
            margin-bottom: 28px;
        }

        .hero-title__line {
            display: block;
        }

        .hero-title__line--brand {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: nowrap;
        }

        .wave-emoji {
            font-size: clamp(40px, 4.5vw, 60px);
            line-height: 1;
            display: inline-block;
            animation: wave 2.4s ease-in-out infinite;
            transform-origin: 70% 80%;
        }

        @keyframes wave {

            0%,
            60%,
            100% {
                transform: rotate(0deg);
            }

            10%,
            30% {
                transform: rotate(18deg);
            }

            20% {
                transform: rotate(-8deg);
            }

            40% {
                transform: rotate(12deg);
            }

            50% {
                transform: rotate(-4deg);
            }
        }

        .hero-desc {
            font-family: var(--font-body);
            font-size: 16px;
            font-weight: 300;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.72);
            max-width: 380px;
        }

        /* Copyright footer */
        .panel-left__footer {
            margin-top: auto;
            padding-top: 24px;
        }

        .copyright {
            font-family: var(--font-body);
            font-size: 13px;
            color: rgba(255, 255, 255, 0.45);
            letter-spacing: 0.01em;
        }

        /* ============================================================
           RIGHT PANEL
           ============================================================ */
        .panel-right {
            width: 43%;
            background: var(--right-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 52px 48px;
        }

        .panel-right__inner {
            width: 100%;
            max-width: 360px;
        }

        /* App name top-left of right panel */
        .app-name {
            font-family: var(--font-brand);
            font-size: 20px;
            font-weight: 700;
            color: var(--text-dark);
            letter-spacing: -0.01em;
            margin-bottom: 64px;
        }

        /* Form header */
        .form-header {
            margin-bottom: 36px;
        }

        .form-title {
            font-family: var(--font-brand);
            font-size: clamp(28px, 3vw, 36px);
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.025em;
            margin-bottom: 12px;
            line-height: 1.1;
        }

        .form-subtitle {
            font-size: 14px;
            font-weight: 400;
            color: var(--text-mid);
            line-height: 1.6;
        }

        .form-subtitle__link {
            color: var(--link-color);
            font-weight: 500;
            text-decoration: underline;
            text-underline-offset: 2px;
            transition: opacity var(--transition-fast);
        }

        .form-subtitle__link:hover {
            opacity: 0.65;
        }

        /* ============================================================
           FORM FIELDS
           ============================================================ */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 28px;
        }

        .field-input {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1.5px solid var(--input-border);
            outline: none;
            padding: 10px 0 10px 0;
            font-family: var(--font-body);
            font-size: 15px;
            color: var(--text-dark);
            transition: border-color var(--transition-fast);
            border-radius: 0;
            -webkit-appearance: none;
            appearance: none;
        }

        .field-input::placeholder {
            color: var(--input-placeholder);
            font-weight: 300;
        }

        .field-input:focus {
            border-bottom-color: var(--input-border-focus);
        }

        .field-input.is-invalid {
            border-bottom-color: var(--error-color);
        }

        .field-error {
            display: block;
            font-size: 12px;
            color: var(--error-color);
            margin-top: 5px;
            min-height: 16px;
            transition: opacity var(--transition-fast);
        }

        /* ============================================================
           BUTTONS
           ============================================================ */
        .btn-login {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            background: var(--btn-login-bg);
            color: var(--white);
            border: none;
            border-radius: 6px;
            padding: 15px 24px;
            font-family: var(--font-body);
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.01em;
            cursor: pointer;
            transition: background var(--transition-fast), transform var(--transition-fast);
            margin-bottom: 12px;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            background: var(--btn-login-hover);
        }

        .btn-login:active {
            transform: scale(0.99);
        }

        .btn-login.is-loading .btn-login__text {
            opacity: 0;
        }

        .btn-login.is-loading .btn-login__spinner {
            display: block;
        }

        .btn-login__spinner {
            display: none;
            position: absolute;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: var(--white);
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            background: var(--white);
            color: var(--text-dark);
            border: 1.5px solid var(--btn-google-border);
            border-radius: 6px;
            padding: 13px 24px;
            font-family: var(--font-body);
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            transition: background var(--transition-fast), border-color var(--transition-fast), transform var(--transition-fast);
            letter-spacing: 0.01em;
        }

        .btn-google:hover {
            background: var(--btn-google-hover);
            border-color: #bbbbbb;
        }

        .btn-google:active {
            transform: scale(0.99);
        }

        .google-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* ============================================================
           FORGOT PASSWORD ROW
           ============================================================ */
        .forgot-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: 24px;
        }

        .forgot-label {
            font-size: 13.5px;
            color: var(--text-light);
            font-weight: 400;
        }

        .forgot-link {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--forgot-link-color);
            text-decoration: underline;
            text-underline-offset: 2px;
            letter-spacing: 0.01em;
            transition: opacity var(--transition-fast);
        }

        .forgot-link:hover {
            opacity: 0.65;
        }

        /* ============================================================
           RESPONSIVE
           ============================================================ */
        @media (max-width: 900px) {
            .login-wrapper {
                flex-direction: column;
            }

            .panel-left {
                width: 100%;
                min-height: 340px;
                padding: 40px 32px;
            }

            .panel-left__inner {
                padding: 36px 32px 36px 32px;
            }

            .hero-title {
                font-size: 40px;
            }

            .panel-right {
                width: 100%;
                padding: 48px 32px;
            }

            .app-name {
                margin-bottom: 36px;
            }
        }

        @media (max-width: 480px) {
            .panel-right {
                padding: 36px 24px;
            }

            .panel-left__inner {
                padding: 28px 24px;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">

        <!-- LEFT PANEL -->
        <div class="panel-left">
            <div class="panel-left__inner">
                <div class="brand-logo">
                    <svg class="star-icon" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30 2L33.5 26.5L58 30L33.5 33.5L30 58L26.5 33.5L2 30L26.5 26.5L30 2Z" stroke="white"
                            stroke-width="2.5" stroke-linejoin="round" />
                        <path d="M30 10L32.5 27.5L50 30L32.5 32.5L30 50L27.5 32.5L10 30L27.5 27.5L30 10Z" fill="white"
                            fill-opacity="0.15" />
                    </svg>
                </div>

                <div class="panel-left__content">
                    <h1 class="hero-title">
                        <span class="hero-title__line">Hello</span>
                        <span class="hero-title__line hero-title__line--brand">XegaaIn!<span
                                class="wave-emoji">👋</span></span>
                    </h1>
                    <p class="hero-desc">
                        Skip repetitive and manual sales-marketing tasks. Get highly productive through automation and
                        save tons of time!
                    </p>
                </div>

                <div class="arc-decoration" aria-hidden="true">
                    <svg viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg"
                        preserveAspectRatio="xMidYMid meet">
                        <path d="M500 500 Q 380 120, 60 30" stroke="white" stroke-opacity="0.08" stroke-width="1.2"
                            fill="none" />
                        <path d="M500 500 Q 400 150, 90 10" stroke="white" stroke-opacity="0.07" stroke-width="1.2"
                            fill="none" />
                        <path d="M500 500 Q 420 180, 130 -10" stroke="white" stroke-opacity="0.06" stroke-width="1.2"
                            fill="none" />
                        <path d="M500 500 Q 440 210, 170 -30" stroke="white" stroke-opacity="0.05" stroke-width="1.2"
                            fill="none" />
                        <path d="M500 500 Q 460 240, 210 -50" stroke="white" stroke-opacity="0.04" stroke-width="1.2"
                            fill="none" />
                    </svg>
                </div>

                <footer class="panel-left__footer">
                    <p class="copyright">&copy; 2024 XegaaIn. All rights reserved.</p>
                </footer>
            </div>
        </div>

        <!-- RIGHT PANEL -->
        <div class="panel-right">
            <div class="panel-right__inner">

                <div class="app-name">XegaaIn</div>

                <div class="form-header">
                    <h2 class="form-title">Welcome Back!</h2>
                    <p class="form-subtitle">
                        Don't have an account? <a href="#" class="form-subtitle__link">Create a new account now</a>,<br>
                        it's FREE! Takes less than a minute.
                    </p>
                </div>

                <form class="login-form" id="loginForm" novalidate>
                    <div class="field-group">
                        <input type="email" id="email" name="email" class="field-input" placeholder="Email address"
                            autocomplete="email" required>
                        <span class="field-error" id="emailError"></span>
                    </div>

                    <div class="field-group">
                        <input type="password" id="password" name="password" class="field-input" placeholder="Password"
                            autocomplete="current-password" required>
                        <span class="field-error" id="passwordError"></span>
                    </div>

                    <button type="submit" class="btn-login" id="loginBtn">
                        <span class="btn-login__text">Login Now</span>
                        <span class="btn-login__spinner" aria-hidden="true"></span>
                    </button>

                    <button type="button" class="btn-google" id="googleBtn">
                        <svg class="google-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"
                                fill="#4285F4" />
                            <path
                                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"
                                fill="#34A853" />
                            <path
                                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"
                                fill="#FBBC05" />
                            <path
                                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"
                                fill="#EA4335" />
                        </svg>
                        Login with Google
                    </button>

                    <div class="forgot-row">
                        <span class="forgot-label">Forget password</span>
                        <a href="#" class="forgot-link" id="forgotLink">Click here</a>
                    </div>
                </form>

            </div>
        </div>

    </div>

    <script src="assets/js/script.js"></script>
    <script>
        /* ============================================================
    XegaaIn Login Page — script.js
    ============================================================ */

        (function () {
            'use strict';

            /* ---------- Element References ---------- */
            const loginForm = document.getElementById('loginForm');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const emailError = document.getElementById('emailError');
            const passwordError = document.getElementById('passwordError');
            const loginBtn = document.getElementById('loginBtn');
            const googleBtn = document.getElementById('googleBtn');
            const forgotLink = document.getElementById('forgotLink');

            /* ---------- Validation Helpers ---------- */

            function isValidEmail(value) {
                return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
            }

            function showError(input, errorEl, message) {
                input.classList.add('is-invalid');
                errorEl.textContent = message;
            }

            function clearError(input, errorEl) {
                input.classList.remove('is-invalid');
                errorEl.textContent = '';
            }

            function validateEmail() {
                const val = emailInput.value.trim();
                if (!val) {
                    showError(emailInput, emailError, 'Email address is required.');
                    return false;
                }
                if (!isValidEmail(val)) {
                    showError(emailInput, emailError, 'Please enter a valid email address.');
                    return false;
                }
                clearError(emailInput, emailError);
                return true;
            }

            function validatePassword() {
                const val = passwordInput.value;
                if (!val) {
                    showError(passwordInput, passwordError, 'Password is required.');
                    return false;
                }
                if (val.length < 6) {
                    showError(passwordInput, passwordError, 'Password must be at least 6 characters.');
                    return false;
                }
                clearError(passwordInput, passwordError);
                return true;
            }

            /* ---------- Live Validation (on blur) ---------- */

            emailInput.addEventListener('blur', validateEmail);
            passwordInput.addEventListener('blur', validatePassword);

            emailInput.addEventListener('input', function () {
                if (emailInput.classList.contains('is-invalid')) {
                    validateEmail();
                }
            });

            passwordInput.addEventListener('input', function () {
                if (passwordInput.classList.contains('is-invalid')) {
                    validatePassword();
                }
            });

            /* ---------- Login Form Submit ---------- */

            loginForm.addEventListener('submit', function (e) {
                e.preventDefault();

                const emailOk = validateEmail();
                const passwordOk = validatePassword();

                if (!emailOk || !passwordOk) return;

                setLoadingState(true);

                /* Simulate async auth request */
                setTimeout(function () {
                    setLoadingState(false);
                    /* TODO: replace with real auth logic / fetch() call */
                    console.log('Login attempted with:', emailInput.value.trim());
                }, 1800);
            });

            function setLoadingState(loading) {
                loginBtn.classList.toggle('is-loading', loading);
                loginBtn.disabled = loading;
                emailInput.disabled = loading;
                passwordInput.disabled = loading;
            }

            /* ---------- Google Login ---------- */

            googleBtn.addEventListener('click', function () {
                /* TODO: trigger OAuth provider */
                console.log('Google login triggered');
            });

            /* ---------- Forgot Password ---------- */

            forgotLink.addEventListener('click', function (e) {
                e.preventDefault();
                /* TODO: redirect to password reset page */
                console.log('Forgot password clicked');
            });

            /* ---------- Enter key support ---------- */

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' && document.activeElement !== loginBtn) {
                    loginForm.dispatchEvent(new Event('submit'));
                }
            });

        })();
    </script>
</body>

</html>