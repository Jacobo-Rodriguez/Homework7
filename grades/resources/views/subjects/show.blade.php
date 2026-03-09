@extends('layout')

@section('content')

<h2>{{$subject->name}}</h2>

<br>

<a href="/activities/create?subject_id={{$subject->id}}" class="btn btn-primary">
Add Activity
</a>

<table>

<tr>
<th>Type</th>
<th>Date</th>
<th>Grade</th>
<th>Actions</th>
</tr>

@foreach($activities as $activity)

<tr>

<td>{{$activity->type}}</td>
<td>{{$activity->date}}</td>
<td>{{$activity->grade}}</td>

<td>

<a href="{{route('activities.edit',$activity->id)}}" class="btn btn-warning">
Edit
</a>

<form action="{{ route('activities.destroy', $activity->id) }}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-danger">Delete</button>

</form>

</td>

</tr>

@endforeach

</table>

@endsection