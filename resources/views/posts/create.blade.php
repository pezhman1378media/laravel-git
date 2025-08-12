@extends('layouts.app')

@section('content')

@if($errors->any())
<ul>
<div class="alert alert-danger">
@foreach($errors->all() as $error);
{{$error}}<br/>
@endforeach
</div>
</ul>
@endif

{!! Form::Open(['method'=>'POST','action'=>'PostsController@store','files'=>true]) !!}
<div class="form-group">
{!! Form::label('title','عنوان:') !!}
{!! Form::text('title', null ,['class'=>'form-control']) !!}
</div>
<br>
<div class="form-group">
{!! Form::label('description','توضیحات:') !!}
{!! Form::textarea('description', null , ['class'=>'form-control']) !!}
</div>
<br>
<div class="form-group">
{!! Form::label('file','عکس شما:') !!}
{!! Form::file('file', ['class'=>'form-control']) !!}
</div>
<br><br>
<div class="form-group">
{!! Form::submit('ذخیره', ['class'=>'btn btn-primary']) !!}
</div>
{!! Form::Close() !!}

<!-- <form method="post" action='/posts'>
	@csrf
	<input type="text" name="title" placeholder="search">
	<br><br>
	<textarea type="text" name="body" placeholder="search">
	</textarea>
	<br><br>
	<button type="submit" name="submit">ذخیره</button>
</form> -->

@endsection