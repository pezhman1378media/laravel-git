<?php

namespace App\Http\Controllers;
use App\Post;

use Illuminate\Support\Facades\Auth;
use App\Events\PostViewEvent;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\CreatePostRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
		
	//	echo asset('storage/cover-1.jpg');
        $posts = Post::with('user')->get();
        return view('posts.index',compact(['posts']));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreatePostRequest $request)
    {
		        $post = new post();
		        if($file = $request->file('file')){
				
				$file->store('public/images');
				/*
			   $name = $file->getClientOriginalName();

				$file->move('images',$name);

                $post->path = $name;				
			}
		    $this->validate($request, [
            'title'=>'required | max:3',
            'description'=>'required'
			],[
			'title.required'=>'لطفا عنوان مطلب خود را بنویسید',
			'title.max'=>'حداکثر 2 کاراکتر باید باشد',
            'description.required'=>'لطفا توضیحات مطلب خود را وارد کنید '
 
  ]);
  */
       $post->title = $request->title;
       $post->content = $request->description;
       $post->user_id = 1;
       $post->save();
    }
}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $post = post::findorfail($id);
		Event(new PostViewEvent($post));
        return view('posts.show',compact(['post']));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
		
        $post = Post::FindOrFail($id);
		$user = Auth::User();
		return view('posts.edit',compact(['post']));
		//if($user->can('update',$post)){
		
	//	} else {
	  //  return "شما اجازه دسترسی به مطلب را ندارید";
		//}
	}
		//if(Gate::denies('edit-post',$post)){


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
       $post = post::FindOrFail($id);
        $post->title = $request->title;
        $post->content = $request->description;
        $post->save();
        return redirect('posts');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = post::findorfail($id);
        $post->delete();

        return redirect('posts');
    }

}