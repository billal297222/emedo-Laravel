<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Back - Sign In</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            background: linear-gradient(135deg, #e8eef7 0%, #f3e8ff 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        header {
            position: absolute;
            top: 20px;
            left: 50px;
        }




        .underline {
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%);
            margin-top: 8px;
            border-radius: 2px;
        }

        .login-container {
            background: white;
            border-radius: 24px;
            padding: 60px 50px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            max-width: 450px;
            width: 100%;
            text-align: center;
        }

        .lock-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        }

        .lock-icon svg {
            width: 44px;
            height: 44px;
            stroke: white;
            stroke-width: 2;
        }

        h1 {
            font-size: 32px;
            color: #1e40af;
            margin-bottom: 12px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 40px;
            line-height: 1.5;
        }

        .sso-button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #6366f1 0%, #5b21b6 100%);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        .sso-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.4);
        }

        .sso-button:active {
            transform: translateY(0);
        }

        .sso-button svg {
            width: 20px;
            height: 20px;
            stroke: white;
            stroke-width: 2;
        }

        footer {
            position: absolute;
            bottom: 20px;
            color: #94a3b8;
            font-size: 14px;
        }

        @media (max-width: 640px) {
            header {
                left: 20px;
            }

            .login-container {
                padding: 40px 30px;
            }

            h1 {
                font-size: 28px;
            }

            .subtitle {
                font-size: 15px;
            }
        }
    </style>
</head>

<body>

    <main class="login-container">
        <div class="lock-icon">
            <svg viewBox="0 0 24 24" fill="none">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
        </div>

        <h1>Welcome Back</h1>
        <p class="subtitle">Sign in to your account to continue</p>

        {{-- {{ route('pdf-list') }} --}}

        <form action="{{ route('login.sso') }}" method="GET" style="width:100%;">
            <button type="submit" class="sso-button">
                <svg viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
                Sign In with SSO
            </button>
        </form>

    </main>


</body>

</html>
