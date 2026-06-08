<!DOCTYPE html>
<html>
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body style="background:linear-gradient(135deg,#ff9ecf,#c084fc);">

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="card border-0 shadow-lg rounded-4 p-4 w-100"
         style="max-width:400px;">

        <h3 class="text-center mb-3"
            style="color:#ff4f8b;">

            💖 Login Budget Tracker

        </h3>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

        @endif

        <form method="POST" action="/login">

            @csrf

            <div class="mb-3">

                <label>Username</label>

                <input type="text"
                       name="username"
                       class="form-control rounded-4"
                       required>

            </div>

            <div class="mb-3">

                <label>Password</label>

                <input type="password"
                       name="password"
                       class="form-control rounded-4"
                       required>

            </div>

            <button class="btn w-100 text-white rounded-4"
                    style="background:#ff4f8b;">

                Masuk 💖

            </button>

        </form>

        <p class="text-center mt-3">

            Belum punya akun?

            <a href="/register"
               style="color:#ff4f8b;">

                Daftar

            </a>

        </p>

    </div>

</div>

</body>
</html>
