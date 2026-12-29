@extends('layout')
@section('content')
<h1>Dashboard</h1>
<div class="grid">
@foreach(['open'=> 'Open','in_progress' => 'In progress','resolved'=>'Resolved'] as $key => $label)
<div class="card">{{  $label }}<div class="big">{{ $counts[$key] ?? 0 }}</div></div>
@endforeach
</div>
<div class="card wrap"><table>
<tr>
    <th>Department</th>
    <th>Unfinished tickets</th>
</tr>
@endforeach
</table></div>
@endsection