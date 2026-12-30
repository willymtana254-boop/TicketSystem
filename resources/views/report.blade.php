@extends('layout')
@section('content')
<h1>Report</h1>
<div class="card wrap">
<table>
    <tr>
        <th>Department</th>
        <th>Ticket</th>
        <th>Resolved</th>
        <th>Average hours</th>
    </tr>
    @foreach($rows as $row)
        <tr>
            <td>{{ $row['name'] }}</td>
            <td>{{ $row['total'] }}</td>
            <td>{{ $row['resolved'] }}</td>
            <td>{{ $row['hours'] }}</td>
            <td>{{ $row['rating'] ?: '-'}}</td>
        </tr>
   @endforeach
</table></div>
@endsection