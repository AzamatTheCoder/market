<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
        <link rel="icon" sizes="256x256" href="/image/market.png" />
    </head>

    <body>
       <style>
    /* BODY */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #1a1a1a, #333);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    /* GLASS FORM */
    .login-form {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border-radius: 20px;
        width: 350px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: 0 8px 30px rgba(0,0,0,0.4);
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    .login-form h2 {
        color: #e53935;
        margin-bottom: 30px;
        font-weight: 700;
    }

    .login-form input {
        width: 100%;
        padding: 14px 45px 14px 14px;
        margin-bottom: 20px;
        border: none;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.25);
        color: #fff;
        font-size: 14px;
    }

    .login-form input::placeholder {
        color: rgba(255,255,255,0.7);
    }

    .password-wrapper {
        position: relative;
    }

   

    /* SUBMIT BUTTON */
    .submit-btn {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 12px;
        background: #e53935;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }

    .submit-btn:hover {
        background: #b71c1c;
        transform: scale(1.05);
    }

    .error {
        color: #ff6b6b;
        font-size: 13px;
        margin-top: 10px;
    }
</style>

<form method="POST" action="{{ route('admin.login') }}" class="login-form" autocomplete="off">
    @csrf
    <h2>Admin Kirish</h2>

    <input type="text" name="username" placeholder="Login" autocomplete="off" required>

    <div class="password-wrapper">
        <input type="password" id="password" name="password" placeholder="Parol" autocomplete="new-password" required>
        
    </div>

    <button type="submit" class="submit-btn">Kirish</button>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif
</form>



        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
