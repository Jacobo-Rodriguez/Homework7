@extends('layout')

@section('content')

<h2>Add Activity</h2>

<form action="{{ route('activities.store') }}" method="POST">

@csrf

<input type="hidden" name="subject_id" value="{{$subject_id}}">

<label>Activity Type</label>
<input type="text" name="type">

<label>Date</label>
<input type="date" name="date">

<label>Grade</label>
<input type="number" step="0.01" name="grade">

<label>Notes</label>
<textarea name="notes"></textarea>

<button class="btn btn-primary">
Save Activity
</button>

</form>

@endsection