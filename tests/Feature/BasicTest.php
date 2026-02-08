<?php

namespace Tests\Feature;
use App\Box;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BasicTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
*/
	public function w() 
	{
		$box = new Box(['cat','toy','dog']);
		$this->assertTrue($box->has('cat'));
		$this->assertFalse($box->has('pezhman'));
	}
	public function b(){ 
	$box = new Box(['cat']);
	$this->assertEquals('cat',$box->takeOne());
	//$this->assertNull($box->takeOne());
	}
	public function t() {
		$box = new box (['pezhman','saman','elham','iman']);
		$s = $box->StartsWith('p');
		$this->assertCount(3,$s);
	}
	$this->assertCount(3,$s);
	$this->assertContains('pezhman',$s);
	$this->assertContains('iman',$s);
	$this->assertEmpty($box->StartsWith('p'));
}
