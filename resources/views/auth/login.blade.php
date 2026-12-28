@extends('layout')
@section('content')
<h1>Log in</h1>
<form method="post" action="/login">@csrf 
<label>Email <input type="email" name="email" required></label>
<label>Password <input type="password" name="password" required></label>
<button>Log in</button></form>
@endsection