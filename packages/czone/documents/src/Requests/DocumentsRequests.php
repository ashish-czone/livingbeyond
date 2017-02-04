<?php

namespace Czone\Clients\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentsRequests extends FormRequest{

    public function rules()
    {
        //define validations
        return [
            'type'=>'required|min:3',
            'title'=>'required|min:10',
            'file'=>'required',
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        // override the validations messages
        return [
            'type.required'=>'Document type is required.',
            'title.required'=>'Document title is required.',
            'file.required'=>'Please select a file.',
        ];
    }
}