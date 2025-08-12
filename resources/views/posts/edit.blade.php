@extends('layouts.app')

@section('content')

	<h3>Post Views</h3>

@can('update',$post);
{!! Form::model($post,['method'=>'patch','action'=>['PostsController@update',$post->id]]) !!}
<div class="form-group">
{!! form::label('title','عنوان:') !!}
{!! form::text('title', $post->title , ['class'=>'form-controll']) !!}
</div>
<br>
<div class="form-group">
{!! form::label('description','متن:') !!}
{!! form::textarea('description', $post->content , ['class'=>'form-controll']) !!}
</div>
<div class="form-group">
{!! form::submit('update', ['class'=>'btn btn-warning']) !!}
</div>
{!! Form::Close() !!}
<br>
{!! form::model($post,['method'=>'DELETE','action'=>['PostsController@destroy',$post->id]]) !!}
<div class="form-group">
{!! form::submit('Delete', ['class'=>'btn btn-danger']) !!}
</div>
{!! form::close() !!}
@elsecan('create',$post);

@endcan
<!-- <form method="post" action="/posts/{{$post->id}}">
	@csrf
	<input type="hidden" name="_method" value="patch">
	<input type="text" name="title" placeholder="search" value="{{$post->title}}">
	<br/>
	<textarea type="text" name="description" placeholder="search">{{$post->body}}</textarea>
	<br><br>
	<button type="submit" name="submit">ذخیره</button>
</form>
<form method="post" action="/posts/{{$post->id}}">
	@csrf
	<input type="hidden" name="_method" value="delete">
	
	<button type="submit" name="submit">حذف</button>
</form> -->

@endsection