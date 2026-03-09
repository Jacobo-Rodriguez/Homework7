@extends('layout')

@section('content')

<h2>Subjects</h2>

<br>

<a href="{{route('subjects.create')}}" class="btn btn-primary">
Add Subject
</a>

<br><br>

<div class="grid">

@foreach($subjects as $subject)

<div class="card">

<h3>{{$subject->name}}</h3>

<br>

<a href="{{route('subjects.show',$subject->id)}}" class="btn btn-success">
View Grades
</a>

</div>

@endforeach

</div>

@endsection