<?php

namespace App\Http\Requests;
use App\Http\Requests\CreatePostRequest;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\Uppercase;
class CreatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
           'title'=>['required','max:50'],
           'description'=>'required',
		   'file'=>['required','max:100','mimes:jpeg,png,jpg']
        ];
	}
		public function messages() {
			return [
			'title.required'=>'لطفا عنوان مطلب خود را بنویسید',
			'title.max'=>'حداکثر 2 کاراکتر باید باشد',
            'description.required'=>'لطفا توضیحات مطلب خود را وارد کنید ',
            'file.required'=>'بدون تصویر نمیتوانید عبور کنید',
            'file.max'=>'فایل عکس شما وزنش بیشتر از 1 مگابایت است',
            'file.mimes'=>'فایل عکس باید با فرمت های jpegیا png یا jpg باشد'
			];
    }
}
