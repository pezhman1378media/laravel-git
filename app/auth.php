<?php

namespace App;
use App\Post;

use Illuminate\Database\Eloquent\Model;

class auth extends Model
{
    // در کنترلر
use Illuminate\Support\Facades\Auth;

public function user()
{
    $user = Auth::user(); // اطلاعات کاربر فعلی
    return view('/', ['user' => $user]);
}
}
