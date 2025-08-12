<?php

namespace App\listener;

use App\Events\PostViewEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class PostViewCount implements ShouldQueue
{
    /*
     * Create the event listener.
     *
     * @return void
     */
	 public $post;
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  PostViewEvent  $event
     * @return void
     */
    public function handle(PostViewEvent $event)
    {
	   $this->post = $event->post;
       $this->post->count +=1;
       $this->post->save();
    }
}
