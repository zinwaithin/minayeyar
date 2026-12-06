
<!DOCTYPE html>
<html lang="my">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login | MIN AYEYAR</title>

    <link rel="stylesheet"
          href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('assets/css/style.css') }}">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: #47232B;
            color: #F6EFE3;
            font-family: 'Noto Sans Myanmar', sans-serif;
        }

        .admin-login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .admin-login-card {
            width: 100%;
            max-width: 430px;
            padding: 45px 35px;
            background: #35171D;
            border: 1px solid rgba(185, 154, 91, 0.4);
            border-radius: 8px;
        }

        .admin-login-brand {
            margin-bottom: 12px;
            color: #B99A5B;
            font-family: Georgia, serif;
            font-size: 24px;
            letter-spacing: 3px;
            text-align: center;
        }

        .admin-login-subtitle {
            margin-bottom: 35px;
            color: #D8C6B9;
            font-size: 13px;
            text-align: center;
        }

        .admin-login-label {
            display: block;
            margin-bottom: 10px;
            color: #F6EFE3;
            font-size: 13px;
        }

        .admin-login-input {
            width: 100%;
            padding: 13px 15px;
            background: #47232B;
            border: 1px solid rgba(185, 154, 91, 0.4);
            border-radius: 4px;
            color: #F6EFE3;
            outline: none;
        }

        .admin-login-input:focus {
            border-color: #B99A5B;
        }

        .admin-login-button {
            width: 100%;
            margin-top: 12px;
            padding: 15px;
            background: #B99A5B;
            border: none;
            border-radius: 4px;
            color: #241713;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .admin-login-button:hover {
            background: #D7B97C;
        }

        .admin-login-error {
            margin-top: 7px;
            color: #F0A5A5;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <main class="admin-login-page">

        <div class="admin-login-card">

            <div class="admin-login-brand">
                MIN AYEYAR
            </div>

            <p class="admin-login-subtitle">
                Administration Login
            </p>

            <form action="{{ route('admin.login.submit') }}"
                  method="POST">

                @csrf

                <!-- EMAIL -->
                <div class="mb-4">

                    <label for="email"
                           class="admin-login-label">
                        Email Address
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           class="admin-login-input"
                           value="{{ old('email') }}"
                           autocomplete="username"
                           required>

                    @error('email')
                        <div class="admin-login-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <!-- PASSWORD -->
                <div class="mb-4">

                    <label for="password"
                           class="admin-login-label">
                        Password
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           class="admin-login-input"
                           autocomplete="current-password"
                           required>

                    @error('password')
                        <div class="admin-login-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

                <!-- SUBMIT -->
                <button type="submit"
                        class="admin-login-button">

                    Login to Dashboard

                </button>

            </form>

        </div>

    </main>

</body>
</html>
