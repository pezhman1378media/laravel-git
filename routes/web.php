<?php

use app\user;
use App\post;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*
Route::get('/contact', function () {
    return "094399303";
});
Route::get('/about', function () {
    return "pezhman";
});
Route::get('/post/{id}/{name}', function ($id, $name) {
    return "id : " .$id ."".$name;
});
Route::get('admin/post/yek', function() {
	$url = route('admin');
    return "page is : " .$url;
})->name('admin');

Route::get('/admin/login', function () {
    return "Admin page";
});
//Route::redirect('admin/login','admin/post/yek',301);
Route::prefix('user')->group(function() {
    route::get('post/yek',function(){
    	return "group Admin";
    	});
        route::get('login',function(){
        	return "login Page";
        });
});

Route::get('/posts/{id?}','PostsController@index');
Route::get('/contact','PostsController@contact');
route::get('insert','PostsController@insert');
route::get('select','PostsController@select');
route::get('update','PostsController@updatep');
route::get('delete','PostsController@delete1');

route::get('save','PostsController@savePost');
route::get('updatepost','PostsController@newupdatepost');
route::get('delete-post','PostsController@newdeletePost');
route::get('data-Trash','PostsController@workWithTrash');
route::get('restore-post','PostsController@restorepost');
route::get('force-delete-post','PostsController@forceDelete');

route::get('posts','PostsController@getPost');

Route::get('Post/{id}/user', function($id){
    $user_post = \App\post::find($id)->user->email;
    return $user_post;
});

route::get('u/{id}/p',function($id) {
    $a = \App\User::find($id)->posts;
    foreach ($a as $post) {
        echo $post->title;
        echo "</br>";
    }
    */
/*    route::get('page/{id}/roles',function($id) {
    $user = \App\User::find($id);
    foreach ($user->roles as $role) {
        echo $role->name;
        echo "<br/>";
    }
route::get('user/pivot',function() {
    $user = \App\User::find(1);
    foreach ($user->roles as $role) {
    return $role->pivot->created_at;
    echo "<br/>";
}*/
// route::get('user/country',function() {
//    $country = \App\country::find(1);
//    foreach ($country->posts as $post){
//    echo $post->title;
//    echo "</br>";
// }
// route::get('user/photos',function() {
//    $s = \App\User::find(1);
//    foreach ($s->photos as $photo){
//    echo $photo->path;
//    echo "</br>";
// }
// });
// route::get('post/photos',function() {
//    $s = \App\post::find(2);
//    foreach ($s->photos as $photo){
//    echo $photo->path;
//    echo "</br>";
// }
// });
// route::get('photo/{id}/post',function(){ 
// $photo = \App\photo::find(1);
// return $photo->imageable;
// });
// route::get('post/tags',function() {
//    $s = \App\post::find(2);
//    foreach ($s->tags as $tag){
//    echo $tag->name;
//    echo "</br>";
// };
// });
// route::get('video/tags',function() {
//    $s = \App\video::find(1);
//    foreach ($s->tags as $tag){
//    echo $tag->name;
//    echo "</br>";
// };
// });
// route::get('tag/{id}/post',function($id) {
//    $s = \App\tag::find($id);
// foreach ($s->posts as $post){
//    echo $post->title;
//    echo "</br>";
// };
// });

// route::get('/create',function() {
//    $user = \App\user::find(1);
//    $post = new \App\Post();
//    $post->title = 'one to Many crud';
//    $post->content = 'Content new Post';
//    // $post->user_id = $user_id;
//    $user->posts()->save($post);
// });

// route::get('/read', function(){
// $user = \App\User::find(1);

// foreach($user->posts as $post){
// echo $post->title;
// echo "<br/>";
// }
// });
// route::get('/update', function() {
//  $user = \App\user::find(1);
//  $user->posts()->whereId(4)->update(['title'=>'post tinker','content'=>'mohammadi']);
// });
// route::get('/delete', function() {
//     $user = \App\User::find(1);
//     $user->posts()->whereId(4)->delete();
// });
// route::get('create', function() {
//    $user = \App\User::find(1);
//    $role = new \App\Role();
//    $role->name = 'Nevisandeh';
//    $user->roles()->save($role);
// });
// route::get('read', function() {
//    $user = \App\User::find(1);
//    foreach ($user->roles as $role){
//    echo $role->name;
//    echo "<br/>";
// }
// });
// route::get('update',function(){
//     $user = \App\user::find(1);
//     if($user->has('roles')){
//      foreach($user->roles as $role){
//        if($role->name == 'Nevisandeh'){
//         $role->name = 'Auther';
//         $role->save();
//     }
//     }
//     }
// });
// route::get('delete',function(){
//  $user = \App\User::find(1);
//  foreach($user->roles as $role){
//     if($role->name =='Auther'){
//     $role->delete();
//  }
// }
// });
// route::get('detach',function(){
//     $user = \App\User::find(1);
//     $user->roles()->detach();
// });
// route::get('attach',function(){
//     $user = \App\User::find(1);
//     $user->roles()->attach(1);
// });
// route::get('sync',function(){
//     $user = \App\User::find(1);
//     $user->roles()->sync([2,3,4]);
// });

// route::get('create',function(){
//    $video = \App\Video::find(1);
//    $video->tags()->create(['name'=>'video']);
// });
// route::get('read',function(){
//   $video = \App\Video::find(1);
//   foreach($video->tags as $tag){
//   echo $tag->name;
//   echo "<br/>";
// }
// });
// route::get('update',function(){
// $video = \App\Video::find(1);
// $tag = $video->tags;
// $newtags = $tag->where('id',3)->first();
// $newtags->name = 'Best new tag';
// $newtags->save();
// });
// route::get('delete',function(){
// $video = \App\Video::find(1);
// $tag = $video->tags;
// $deletedTag = $tag->where('id',3)->first();
// $deletedTag->delete();
// });
// route::get('detach',function(){
// $video = \App\Video::find(1);
// $video->tags()->detach();
// });
// route::get('attach',function(){
// $video = \App\Video::find(1);
// $video->tags()->attach(1);
// });
// route::get('sync',function(){
// $video = \App\Video::find(1);
// $video->tags()->sync([1,2]);
// });
//route::resource('posts','PostsController');

/*use Illuminate\Support\Facades\storage;
route::get('file',function(){
	/*
	$file = Illuminate\Support\Facades\storage::disk('public')->get('/images/6vbePwV6sHQAyjK7o2DsGopHOKczravfG1G47J8O.jpg');
	 echo Illuminate\Support\Facades\storage::url('/images/6vbePwV6sHQAyjK7o2DsGopHOKczravfG1G47J8O.jpg');

return storage::disk('files')->download('/hero.jpg');
});


use Illuminate\Support\Facades\Auth;

Auth::routes(['verify'=>true]);

route::middleware(['auth','verified'])->group(function(){
	Route::get('/home','HomeController@index')->name('home');
	route::resource('/posts','PostsController');

});
route::get('/',function(){
	$user = Auth::user();
	return $user;
});
//route::get('session',function(request $request){
	//session(["email"=>"pezhman1378media@gmail.com"]);
//	$request->session()->put(["username"=>"pezhman"]);
   // $request->session()->forget('username');
   //$request->session()->flush();
   //$request->session()->reflash(); 
   // $request->session()->keep('message');
//	$request->session()->flush();
 //  return $request->session()->all(); 
//});
/*	route::get('/');
route::get('/',function(){
$id = Auth::id();
	$user = Auth::user();
	if(Auth::check()){
		echo "Hello:".$user->name;
		echo "<br/>";
		echo "Use is :".$id;
		}else{
			return redirect()->to('home');
		}

//$email = 'pezhman1378media@gmail.com';
//$password = '1234567';
//$auth = Auth::attempt(['email'=>$email,'password'=>$password]);
//$user = Auth::once(['email'=>$email,'password'=>$password]);
//dd($user);
//$main_user = \App\User::findOrfail(14);
//$user = Auth::login($main_user);
//dd($user);

//$user = Auth::loginUsingId(14);
//dd($user);
//Auth::logout();


route::post('/admin',function() {
$user = \App\User::find(21);
	$user_role = $user->roles();
	//dd($user_role);
	
	echo "Hello Admin Page";
})->middleware('isAdmin:نویسنده');
*////dsffsdsfsf
/
<h1>asdas</h1>
route::prefix('fa')->group(function(){
	App::setlocale('fa');
	/*$locale = App::getlocale();
	if (App::isLocale('fa')){
		dd('زبان فارسی شد');
	}
	*/
	route::get('message',function(){
	return view ('message');
});
});