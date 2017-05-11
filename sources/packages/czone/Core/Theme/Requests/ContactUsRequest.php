<?php

    namespace Czone\Core\Theme\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class ContactUsRequest extends FormRequest
    {
        public function authorize()
        {
            return true;
        }

        public function rules()
        {
            return [
                'name'  =>  'required',
                'email' =>  'required|email',
                'phone' =>  'required',
            ];
        }

        public function messages()
        {
            return [
                'name.required' =>  'Name is required.',
                'email.required' =>  'Email is required.',
                'email.email' =>  'Email must be a valid email id.',
                'phone.required' =>  'Phone is required.'
            ];
        }
    }