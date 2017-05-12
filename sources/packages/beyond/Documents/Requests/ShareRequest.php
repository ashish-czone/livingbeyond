<?php
    namespace Beyond\Documents\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class ShareRequest extends FormRequest
    {
        public function rules()
        {
            return [
                'email'  => 'required|email',
                //'watermark' => 'max:15'
            ];
        }

        public function authorize()
        {
            return true;
        }


        public function messages()
        {
            return [
                'email.required' => 'Email is required.',
                'email.email'     => 'Please enter a valid email id.',
                'watermark.max' => 'Watermark should not exceed 15 characters.'
            ];
        }
    }