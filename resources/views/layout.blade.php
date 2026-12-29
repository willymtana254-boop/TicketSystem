<!doctype html>
<html lang="en">
<head>   
<meta charset="utf-8"><meta name="viewport" content="width=device-width.initial-scale=1">
<title>IT Helpdesk</title>
<style> 
body{font-family:'Segoe UI',system-ui,sans-serif;margin:0;background:#f3f6f7;color:#14252b}
nav{background:#0b4f5c;padding:12px 20px;display:flex;gap:18px;align-items:center;flex-wrap:wrap}
nav a,nav b{color:#fff;text-decoration:none}nav form{margin-left:auto}
main{max-width:960px;margin:auto;padding:20px}
a{color:#0b4f5c}
.card{background:#fff;border:1px solid #dbe4e6;border-radius:8px;padding:16px;margin-bottom:16px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}
.big{font-size:32px;font-weight:700}
input,select,textarea{width:100%;box-sizing:border-box;padding:9px;margin:4px 0 10px;border:1px solid #9bb0b6;border-radius:6px;font:inherit}
button{background:#0b4f5c;color:#fff;border:0;border-radius:6px;padding:9px 16px;cursor:pointer}
.wrap{overflow-x:auto} table{width:100%;border-collapse:collapse}
td,th{text-align:left;padding:9px;border-bottom:1px solid #dbe4e6}
.badge{padding:3px 9px;border-radius:12px;font-size:13px;background:#e4ecee}
.high,.open{background:#fde2df;color:#8f1d16}.medium,.in_progress{background:#fdf0cc;color:#6d4d00}.low,.resolved{background:#dcf2e3;color:#14592f}
.ok{color:#17663a}.err{color:#a3231b}
</style>
</head>
<body>
@auth 
<nav><b>IT Helpdesk</b>
<a href="{{ route('tickets.index') }}">Tickets</a>
@if(auth()->user()->role ==='admin')
    <a href ="{{ route('dashboard') }}">Dashboard</a>
    <a href ="{{ route('rotations.index') }}">Rotations</a>
    <a href ="{{ route('people') }}">People </a>
@endif
<form method="post" action ="{{ route('logout') }}">@csrf <button>Log out</button></form></nav>
@endauth
<main>
@if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
@yield('content')
</main>
</body>
</html>
