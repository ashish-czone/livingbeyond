<?php
namespace Beyond\Documents\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest{

    public function rules()
    {
        //define validations

        return [
            'type'  => 'required|min:3',
            'title' => 'required|min:5',
            'file'  => 'required|max:2100|mimes:jpeg,jpg,png,doc,pdf,xls',
            'user'  =>  'required|numeric'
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
            'type.required'     => 'Please select document type.',
            'title.required'    => 'Document title is required.',
            'file.required'     => 'Please select a file.',
            'user.required'     =>  'Please select a user'
        ];
    }
}