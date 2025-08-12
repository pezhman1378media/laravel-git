<?php

namespace App;
use App\post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softDeletes;


class post extends Model
{
	use softDeletes;
	public $directory = '/images/';
	protected $dates = ['deleted_at'];
    protected $fillable = ['title','content'];

    public function user() {
    	return $this->belongsTo('App\user');
    }
    public function posts() {
     return $this->hasMany(post::class);
}
   public function photos() {
    return $this->morphMany(photo::class,'imageable');
   }
   public function tags() {
        return $this->morphToMany(tag::class,'taggable');
    }
	public function setTitleAttribute($value){
	$this->attributes['title'] = strtoupper($value);
	}
	public function getPathAttribute($value){
		return $this->directory . $value;
	}
}

