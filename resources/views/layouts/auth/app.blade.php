<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AntriSawit</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background: linear-gradient(rgba(30, 39, 46, 0.85), rgba(30, 39, 46, 0.90)),
                        url("{{ asset('assets/img/bg/1.jpg') }}") center/cover no-repeat;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background-color: #ffffff;
            width: 100%;
            max-width: 390px;
            padding: 35px 32px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            text-align: center;
        }
        /* Logo Lingkaran di Atas */
        .logo-wrapper {
            width: 78px;
            height: 78px;
            margin: 0 auto 18px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            background: #fff;
        }
        .logo-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background-color: #f38230;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
        }
        .login-title {
            font-size: 20px;
            font-weight: 400;
            color: #4a5568;
            margin-bottom: 26px;
        }
        /* Input Garis Bawah */
        .input-line-group {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #cbd5e1;
            padding: 10px 4px;
            margin-bottom: 18px;
            transition: border-color 0.2s;
        }
        .input-line-group:focus-within {
            border-bottom-color: #3182ce;
        }
        .input-line-group i.icon-left {
            color: #94a3b8;
            font-size: 15px;
            width: 24px;
            text-align: left;
        }
        .input-line-group input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 14px;
            color: #334155;
            background: transparent;
        }
        .input-line-group input::placeholder {
            color: #94a3b8;
        }
        .toggle-password {
            color: #94a3b8;
            cursor: pointer;
            font-size: 14px;
        }
        /* Baris Checkbox & Lupa Password */
        .options-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12.5px;
            color: #64748b;
            margin-bottom: 22px;
        }
        .options-row label {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }
        .options-row a {
            color: #3182ce;
            text-decoration: none;
        }
        .options-row a:hover {
            text-decoration: underline;
        }
        /* Tombol Utama */
        .btn-action {
            display: block;
            width: 100%;
            padding: 11px;
            border: none;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .btn-action:hover {
            opacity: 0.92;
        }
        .btn-login {
            background-color: #3483c8;
            color: #ffffff;
            margin-bottom: 10px;
        }
        .btn-register {
            background-color: #cccccc;
            color: #4a5568;
        }
        /* Pemisah "atau" */
        .divider {
            display: flex;
            align-items: center;
            color: #94a3b8;
            font-size: 12.5px;
            margin: 18px 0;
        }
        .divider::before, .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }
        .divider span {
            padding: 0 12px;
        }
        /* Tombol Sosial Media */
        .btn-social {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 10px 14px;
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            margin-bottom: 8px;
        }
        .btn-social:hover {
            opacity: 0.92;
        }
        .btn-social i {
            width: 24px;
            text-align: center;
            font-size: 14px;
        }
        .btn-social .sep {
            margin: 0 12px;
            opacity: 0.4;
        }
        .btn-social .text {
            flex: 1;
            text-align: center;
            padding-right: 20px;
        }
        .bg-fb { background-color: #3b5998; }
        .bg-google { background-color: #e51c23; }
        .bg-yahoo { background-color: #8b008b; }
        .alert-error {
            background-color: #fee2e2;
            color: #b91c1c;
            font-size: 13px;
            padding: 8px 12px;
            margin-bottom: 14px;
            border-left: 3px solid #dc2626;
            text-align: left;
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
