@extends('layout')
@section('content')
<h1>Team</h1>
<form class="card" method="post"action="{{ route('team.leave') }}">@csrf 
    <h3>Leave and phone</h3>
    <label>Officer 
        <select> name="user_id">
            @foreach($officers as $0)
                @if(auth()->user()->role === 'admin' || auth()->id() === $0->id)
                    <option value="{{ $o->id }}">{{ $o->name }}
                        @if($o->on_leave_until >= today()->toDateString()) (on leave to {{ $o->on_leave_until }})@endif
                    </option>
                @endif
            @endforeach
        </select>
    </label>
    <label>
        On leave until(leave empty if available) <input type="date" name="on_leave_until">
    </label>
    <label>
        Phone for SMS<input name="phone" placeholder="+2547XXXXXXXX">
    </label>
    <button>Save</button>
</form>
    <form class="card" method="post" action="{{ route('team.note') }}">@csrf 
        <h3>Handover note </h3>
        <label>Department<select name="department_id">
           @foreach($department as $d)<option value="{{ $d-id }}">{{ $d->name }}</option>@endforeach</select>
        </label>
        <label>what should the next officer know? 
            <textarea name="body" required></textarea>
        </label>
        <button>Save note</button>
    </form>
    @foreach($notes as $n)
        <div class="card"><b>{{ $n->department }}<b>: {{ $n->author }},{{\Carbon\Carbon::parse($n->created_at)->format('j M Y') }}
            <p style="white-space:pre-line">{{ $n->body }}</p>
        </div>
    @endforeach
@endsection