<!doctype html>
<html lang="en">
<head>   
<meta charset="utf-8"><meta name="viewport" content="width=device-width.initial-scale=1">
<title>IT Helpdesk</title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wghts@400;600;800&display=swap" rel="stylesheet">
<style> 
:root{--ink:#2b2118;--side:#2f4a14;--brand:#3f7f17;--accent:#f0a368;--line:#eaddcd}
*{box-sizing:border-box}
body{margin:0;font-family:'Plus Jakarta Sans','Segoe UI',sans-serif;background:#f6ebdd;color:var(--ink)}
.side{position:fixed;inset:0 auto 0 0;width:236px;background:var(--side);color:#fff;padding:22px 14px;display:flex;flex-direction:column;gap:4px;overflow-y:auto}
.logo{font-weight:800;font-size:20px;margin:0 10px 22px}.logo span{color:var(--accent)}
.side a{color:#e8efdc;text-decoration:none;padding:11px 12px;border-radius:10px;font-weight:600}
.side a:hover{background:#41641f;color:#fff}
.side a.on{background:var(--brand);color:#fff;box-shadow:inset 4px 0 0 var(--accent)}
.me{margin-top:auto;padding:14px 10px 0;border-top:1px solid #4c6b2e}.me small{display:block;color:#c3d3ad;text-transform:capitalize;margin-bottom:10px}
main{padding:28px;margin-left:236px;max-width:1340px}
main.guest{margin:8vh auto;max-width: 420px;background:#fff;border-radius:18px;box-shadow:0 12px 40px #2f4a1422}
h1{font-weight:800;margin-top:0}a{color:var(--brand)}
.card{background-color:#fffaf3;border:1px solid var(--line);border-radius:16px;padding:20px;margin-bottom:18px;box-shadow:0 4px 16px  #2f4a140d}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;align-items:center}
.grid>.card{border-top:4px solid var(--brand)}
.big{font-size:38px;font-weight:800}
summary{cursor:pointer;font-weight:600}
input,select,textarea{width:100%;padding:11px;margin:5px 0 12px;border:1px solid #d9c9b6;border-radius:10px;font:inherit;background:#fff}
input:focus,select:focus,textarea:focus{outline:3px solid #3f7f1744;border-color:var(--brand)}
button{background:var(--brand);color:#fff;border:0;border-radius:10px;padding:11px 18px;font:inherit;font-weight:600;cursor:pointer}
button:hover{filter:brightness(1.12)}
.wrap{overflow-x:auto}table{width:100%;border-collapse:collapse}
th{font-size:13px;color:#7a6554}td,th{text-align:left;padding:12px ;border-bottom:1px solid var(--line)}
tr:hover td{background:#faf1e5}
.badge{display:inline-block;padding:4px 10px;border-radius: 20px;font-size:12px;font-weight:600;background:#e4ecee}
.high,.open{background:#fde2df;color:#8f1d16}.medium,.in_progress{background:#fdf0cc;color:#6d4d00}.low,.resolved{background:#dcf2e3;color:#14592f}
.ok,.err{padding:12px 16px;border-radius:10px}.ok{background:#dcf2e3;color:#14592f}.err{background:#fde2df;color:#8f1d16}
@media(max-width:760px){
    .side{position:static;width:auto;flex-direction:row;flex-wrap:wrap;align-items:center}
    .logo{width:100%;margin-bottom:8px}.me{margin:0;border:0}
    main{margin-left:0;padding:16px}
}
</style>
</head>
<body>
@auth 
@php 
   $role = auth()->user()->role;
   $links = ['tickets.index' => $role === 'staff'? 'My tickets' : 'Tickets', 'solutions' => 'Solutions'];
   if ($role === 'admin') {
       $links = ['dashboard' => 'Dashboard'] + $links
       + ['rotations.index' => 'Rotations', 'people' => 'People','report' => 'Report'];
    }
@endphp
<aside class="side">
    <div class="logo">IT <span>Helpdesk</span></div>
    @foreach($links as $name => $label)
        @if(Route::has($name))
            <a href="{{ route($name) }}" class="{{ request()->routeIs($name) || ($name === 'tickets.index'&& request()->routeIs('tickets.*')) ? 'on' : ''}}">{{ $label }}</a>
        @endif
    @endforeach
    <div class="me">
        <b>{{ auth()->user()->name }}</b><small>{{ $role }}</small>
        <form method="post" action="{{ route('logout') }}">@csrf <button>Log out</button></form>
    </div>
</aside>
@endauth
<main class="@guest guest @endguest">
@if(session('ok'))<p class="ok">{{ session('ok') }}</p>@endif
@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
@yield('content')
</main>
</body>
</html>
