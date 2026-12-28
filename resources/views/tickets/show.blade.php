@extends('layout')
@section('content')
<h1>{{ $ticket->id }}{{ $ticket->title }}</h1>
<p>{{ $ticket->department->name }}.Requested by{{ $ticket->rquester-name }} Officer:{{ $ticket->officer?->name ?? 'Unassigned' }}.</p>
<p>{{ $ticket->description }}</p>
@foreach($ticket->comments as $c)<p><b>{{ $c->user->name }}:</b>{{ $c->body }}</p>@endforeach
<form method="post" action ="{{ route('tickets.update',$ticket) }}">@csrf @method('PATCH')
    <label>Comment <textarea name="comment"></textarea></label>
    @if(auth()->user()->role !== 'staff')
        <label>Status <select name="status">@foreach(['open','in_progress','resolved'] as $s)<option value="{{ $s }}"
        @selected($ticket->status === $s)>{{ str_replace('_','',$s) }} </option>@endforeach</select></label>
    @endif
    <button>Save</button>
</form>
@endsection