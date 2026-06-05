<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Agrosys</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background-color: #000000;
            color: #FAFAFA;
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .login-card {
            width: 360px;
            background-color: #0A0A0A;
            border: 1px solid #171717;
            padding: 40px;
        }
        .login-title {
            color: #FFFFFF;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 32px;
            letter-spacing: 1px;
        }
        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 16px;
            background-color: #171717;
            border: 1px solid #262626;
            color: #FFFFFF;
            font-size: 14px;
            outline: none;
        }
        input::placeholder { color: #525252; }
        input:focus { border-color: #404040; }
        button {
            width: 100%;
            padding: 12px;
            background-color: #FAFAFA;
            color: #000000;
            border: none;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 1px;
            cursor: pointer;
        }
        button:hover { background-color: #D4D4D4; }
    </style>
</head>
<body>
    <div class="login-card">
        <div style="display:flex; flex-direction:column; align-items:center; margin-bottom:28px; gap:12px;">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Agrosys" style="width:80px; height:80px; object-fit:contain; filter:invert(1);">
            <div class="login-title" style="margin-bottom:0;">LOGIN AGROSYS</div>
        </div>
        <input type="email" id="email" placeholder="Email">
        <input type="password" id="password" placeholder="Password">
        <button id="btn-login">MASUK</button>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        document.getElementById('btn-login').addEventListener('click', async () => {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            try {
                await login(email, password);
                window.location.href = "/dashboard";
            } catch (error) {
                alert("Login gagal, periksa email dan password!");
            }
        });
    </script>
</body>
</html>
