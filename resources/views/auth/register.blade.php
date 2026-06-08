<!DOCTYPE html>
<html>
<head>

    <title>Register</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body style="background:linear-gradient(135deg,#ffb6d5,#a78bfa);">

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="card border-0 shadow-lg rounded-4 p-4 w-100"
         style="max-width:400px;">

        <h3 class="text-center mb-3"
            style="color:#ff4f8b;">

            🌸 Register Akun

        </h3>

        <form method="POST" action="/register">

            @csrf

            <div class="mb-3">

                <label>Nama</label>

                <input type="text"
                       name="name"
                       class="form-control rounded-4"
                       required>

            </div>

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

                Daftar 💖

            </button>

        </form>

        <p class="text-center mt-3">

            Sudah punya akun?

            <a href="/login"
               style="color:#ff4f8b;">

                Login

            </a>

        </p>

    </div>

</div>

</body>
</html>
