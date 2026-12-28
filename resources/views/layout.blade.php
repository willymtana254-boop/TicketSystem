<!doctype html>
<html lang="en">
<head>   
<meta charset="utf-8"><meta name="viewport" content="width=device-width.initial-scale=1">
<title>IT Helpdesk</title>
<style> 
body{font-family:'Segoe UI',system-ui,sans-serif;margin:0;background:#f3f6f7;color:#14252b}
header{background:#0b4f5c;padding:12px 16px;display:flex;gap:16px;align-items:center;flex-wrap:wrap}
header a,header b{color:#fff}
main{max-width:860px;margin:auto;padding:16px}
input,select,textarea{width:100%;box-sizing:border-box;padding:9px;margin:4px 0 10px;border:1px;border:1px solid #9bb0b6;border-radius:4px;font:inherit}
button{background:#0b4f5c;color:#fff;border:0;border-radius:4px;padding:px 16px;cursor:pointer}
table{width:100%;border-collapse:collapse;background:#fff}
td,th{text-align:left;padding:8px;border-bottom:1px solid #dbe4e6}
.wrap{overflow-x:auto}.ok{color:#17663a}.err{color:#a3231b}
</style>
</head>
<body>
@auth 
<header><b>IT Helpdesk</b><a href="{{ route('tickets.index') }}">Tickets</a>
@if(auth()->user()->role ==='admin')<a href ="{{ route('rotations.index') }}">Rotations</a>@endif
<form method="post" action ="{{ route('logout') }}">@csrf <button>Log out</button></form></header>
@endauth
<main>
@if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
@yield('content')
</main>
</body>
</html>
