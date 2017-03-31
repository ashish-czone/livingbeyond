<?php
    namespace Beyond\Documents\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class ShareRequest extends FormRequest
    {
        public function rules()
        {
            return [
                'email'  => 'required|email',
                'media_id'  =>  'required|numeric',
                'watermark' => 'max:12'
            ];
        }

        public function authorize()
        {
            return true;
        }


        public function messages()
        {
            return [
                'email.required' => 'Email is required',
                'email.email'     => 'Please enter a valid email id',
                'media_id.required'     =>  'Media is required',
                'watermark.max' => 'Watermark should not exceed 12 characters'
            ];
        }
    }