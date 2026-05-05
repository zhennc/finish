<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Registrasi | Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>

<style>
    :root {
        --navy-dark: #0f172a;
        --navy-accent: #334155;
        --bg-body: #f1f5f9;
        --white: #ffffff;
        --border-color: #e2e8f0;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Inter', sans-serif;
    }

    body {
        background: radial-gradient(circle at top right, #e2e8f0, #ccdef5);
        height: 100vh;
        overflow: hidden;
    }

    .container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .login-card {
        width: 100%;
        max-width: 400px;
        background: var(--white);
        border-radius: 20px;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        border: 1px solid rgba(226, 232, 240, 0.8);
    }

    .card-header {
        background-color: var(--navy-dark);
        padding: 30px;
        color: white;
        text-align: center;
    }

    .card-header h1 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .card-header p {
        font-size: 13px;
        opacity: 0.7;
        margin-top: 5px;
    }

    form {
        padding: 40px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .input-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .input-group label {
        font-size: 11px;
        font-weight: 700;
        color: var(--navy-accent);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    input {
        border: 2px solid #f1f5f9;
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
        background-color: #f8fafc;
        transition: all 0.3s ease;
        outline: none;
    }

    input:focus {
        border-color: var(--navy-dark);
        background-color: white;
        box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.05);
    }

    button {
        border: none;
        border-radius: 12px;
        padding: 14px;
        color: white;
        font-weight: 600;
        font-size: 14px;
        background-color: var(--navy-dark);
        cursor: pointer;
        transition: all 0.2s ease;
        margin-top: 10px;
    }

    button:hover {
        background-color: #000;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(15, 23, 42, 0.3);
    }

    .footer-links {
        text-align: center;
        margin-top: 10px;
    }

    a {
        font-size: 13px;
        color: var(--navy-accent);
        text-decoration: none;
        transition: color 0.2s;
    }

    a:hover {
        color: #2563eb;
        text-decoration: underline;
    }

    hr {
        border: 0;
        border-top: 1px solid var(--border-color);
        margin: 5px 0;
    }
</style>

<body>
    <div class="container">
        <div class="login-card">
            <div class="card-header">
                <h1>Hallo :D</h1>
                <p>Please register to your account</p>
            </div>

            <form action="/login" method="POST">
                @csrf
                <div class="input-group">
                    <label for="name">Username</label>
                    <input type="text" id="name" name="name" placeholder="contoh:Erika Chrystalia" required>
                </div>
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="name@company.com" required>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit">Sign In</button>

                <hr>

                <div class="footer-links">
                    <a href="/login">Have an account? <strong>Login here</strong></a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
