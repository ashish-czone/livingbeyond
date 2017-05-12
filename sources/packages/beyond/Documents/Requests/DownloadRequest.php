<?php
    namespace Beyond\Documents\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class DownloadRequest extends FormRequest
    {
        public function rules()
        {
            return [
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
                'watermark.max' => 'Watermark should not exceed 15 characters.'
            ];
        }
    }