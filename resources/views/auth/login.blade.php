<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Log in | IT Helpdesk</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
<style>
    *{box-sizing:border-box}
    body{margin:0;min-height:100vh;font-family:Nunito,'Segoe UI',sans-serif;color:#2b2118;background:#2f4a14;padding:16px;display:flex}
    .page{flex:1;border-radius:22px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-around;gap:32px;padding:32px;background:linear-gradient(160deg,#b7a492,#8f735b)}
    .hero{color:#fff;max-width:440px}
    .hero h1{font-size:clamp(32px,4.5vw,52px);line-height:1.1;margin:0 0 14px;text-shadow:0 2px 12px #0004}
    .card{background:#fdf3e7;width:100%;max-width:400px;border-radius:24px;padding:34px;box-shadow:0 20px 50px #0004}
    h2{text-align:center;margin:0 0 24px}
    label{font-weight:700;font-size:14px}
    input{width:100%;padding:13px;margin:6px 0 16px;border:1px solid #eaddcd;border-radius:12px;font:inherit;background:#fff}
    input:focus{outline:3px solid #56a61f55;border-color:#3f7f17}
    button{width:100%;padding:13px;border:0;border-radius:12px;background:#3f7f17;color:#fff;font:inherit;font-weight:800;cursor:pointer}
    .show{display:flex;gap:8px;align-items:center;margin:-6px 0 18px;font-size:14px}
    .show input{width:auto;margin:0}
    .err{background:#fde2df;color:#8f1d16;padding:10px;border-radius:10px}
    small{display:block;text-align:center;margin-top:16px;color:#6d5a49}
</style>
</head>
<body>
<div class="page"
    @if(file_exists(public_path('images/login.jpg')))
        style="background:linear-gradient(#0003,#0003),url('{{ asset('images/login.jpg') }}') center/cover"
    @endif>

    <div class="hero">
        <h1>Good support keeps work moving</h1>
        <p>Report a problem, follow its progress and get back to your work.</p>
    </div>

    <div class="card">
        <h2>Log in to your account</h2>

        @foreach($errors->all() as $e)
            <p class="err">{{ $e }}</p>
        @endforeach

        <form method="post" action="/login">
            @csrf
            <label for="email">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Enter your password" required>

            <label class="show">
                <input type="checkbox" onclick="document.getElementById('password').type = this.checked ? 'text' : 'password'">
                Show password
            </label>

            <button>Log in</button>
        </form>

        <small>Forgot your password? Ask your IT administrator.</small>
    </div>
</div>
</body>
</html>