@extends('layout')

@section('content')

<h2>Edit Activity</h2>

<br>

<form action="{{ route('activities.update', $activity->id) }}" method="POST">

@csrf
@method('PUT')

<input type="hidden" name="subject_id" value="{{ $activity->subject_id }}">

<label>Activity Type</label>
<input type="text" name="type" value="{{ $activity->type }}" required>

<label>Date</label>
<input type="date" name="date" value="{{ $activity->date }}" required>

<label>Grade</label>
<input type="number" step="0.01" name="grade" value="{{ $activity->grade }}">

<label>Notes</label>
<textarea name="notes">{{ $activity->notes }}</textarea>

<button class="btn btn-success">
Update Activity
</button>

</form>

<br>

<a href="{{ route('subjects.show', $activity->subject_id) }}" class="btn btn-primary">
Back to Subject
</a>

@endsection