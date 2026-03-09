@extends('layout')

@section('content')

<h2>Add Subject</h2>

<br>

<form action="{{ route('subjects.store') }}" method="POST">

@csrf

<label>Subject Name</label>

<input type="text" name="name" required>

<label>Teacher</label>

<input type="text" name="teacher">

<button class="btn btn-primary">
Save Subject
</button>

</form>

@endsection