@extends('layout')
@section('content')
<h1>Solutions</h1>
<form class="card" method="get"><input name="search" value="{{ request('search') }}" placeholder="Search solutions"><button>Search</button></form>
@if(auth()->user()->role !== 'staff')
    <form class="card" method="post" action="{{ route('solutions.store') }}">@csrf 
        <label>Problem <input name="title" required></label>
        <label>Steps to fix <textarea name="steps" required></textarea></label>
        <button>Save solution</button>
    </form>
@endif
@forelse($solutions as $s)
<details class="card"><summary>{{ $s->title }}</summary>
 <p style="white-space:pre-line">{{ $s->steps }}</p>
</details>
@empty
<p>No solutions found.</p>
@endforelse
@endsection