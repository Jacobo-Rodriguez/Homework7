@extends('layout')

@section('content')

<h2>Edit Subject</h2>

<form action="{{ route('subjects.update',$subject->id) }}" method="POST">

@csrf
@method('PUT')

<label>Subject Name</label>

<input type="text" name="name" value="{{$subject->name}}" required>

<label>Teacher</label>

<input type="text" name="teacher" value="{{$subject->teacher}}">

<button class="btn btn-success">
Update Subject
</button>

</form>

@endsection