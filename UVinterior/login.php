
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Urban Vastu Interior</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background:
                linear-gradient(rgba(15, 20, 18, 0.55),
                                rgba(15, 20, 18, 0.65)),
                url("https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1920&q=85")
                center center / cover no-repeat fixed;
        }

        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 38px;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 20px;
            box-shadow: 0 20px 55px rgba(0, 0, 0, 0.25);
        }

        .brand-logo {
            width: 360px;
            height: 200px;
            background: white;
            
        }

        .brand-name {
            color: #806044;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        h1 {
            font-size: 32px;
            font-weight: 700;
            color: #242424;
        }

        .form-control {
            min-height: 48px;
            border-radius: 9px;
            border: 1px solid #d6d6d6;
        }

        .form-control:focus {
            border-color: #a17c5b;
            box-shadow: 0 0 0 0.2rem rgba(161, 124, 91, 0.2);
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 65px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #806044;
            font-size: 13px;
            font-weight: 600;
        }

        .login-btn {
            background: #806044;
            border: none;
            color: white;
            min-height: 48px;
            border-radius: 9px;
            font-weight: 600;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #5d432f;
            color: white;
        }

        a {
            color: #806044;
            text-decoration: none;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

        .small-text {
            font-size: 14px;
            color: #6b6b6b;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 26px 22px;
            }

            body {
                background-attachment: scroll;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    <div class="login-card">

    <img
      src="https://www.asenseinterior.com/assets/mediafile/beautiful-luxury-living-room-with-interior.webp"
      class="img-fluid rounded-top"
      alt=""
    />

        <h3 class="text-center mb-2">Login</h3>

        <p class="text-center small-text mb-4">
            Log in to continue designing your dream space
        </p>

        <form id="loginForm" action="login.php" method="POST">

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                    Username
                </label>

                <input type="text"
                       class="form-control"
                       id=""
                       name="username"
                       placeholder="Enter your username"
                       >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                    Password
                </label>

                <div class="password-box">
                    <input type="password"
                           class="form-control"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           autocomplete="current-password"
                           required>

                    <button type="button"
                            class="show-password"
                            id="togglePassword"
                            >
                        Show
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox"
                           class="form-check-input"
                           id="remember"
                           name="remember">

                    <label class="form-check-label small-text" for="remember">
                        Remember me
                    </label>
                </div>

                <a href="forgot-password.php" class="small-text">
                    Forgot password?
                </a>
            </div>

            <button type="submit" class="btn login-btn w-100">
                Login
            </button>

            <p class="text-center small-text mt-4 mb-0">
                Don't have an account?
                <a href="signup.html">Sign Up</a>
            </p>

        </form>
    </div>
</div>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<script>
    const password = document.getElementById("password");
    const toggle = document.getElementById("togglePassword");

    toggle.addEventListener("click", function () {
        const isHidden = password.type === "password";

        password.type = isHidden ? "text" : "password";
        toggle.textContent = isHidden ? "Hide" : "Show";

        toggle.setAttribute(
            "aria-label",
            isHidden ? "Hide password" : "Show password"
        );
    });
</script>

</body>
</html>