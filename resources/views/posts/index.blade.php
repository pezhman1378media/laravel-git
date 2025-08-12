@extends('layouts.app')

@section('content')

<ul>
@foreach($posts as $post)
<div class="image-container col-sm-2">
<img class="image-responsive" height="100" src="{{$post->path}}">
</div>
   <li><a href="{{route('posts.show',$post->id)}}">{{ $post->title }}</a></li>
   <span>{{$post->user->name}}</span>
  @endforeach
</ul>

@endsection