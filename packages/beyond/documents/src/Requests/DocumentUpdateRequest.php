<?php

namespace Beyond\Documents\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return ['type'  => 'required|min:3',
                'file'  => 'max:2100|mimes:jpeg,jpg,png,doc,pdf,xls',
                'title' => 'required|min:5'
                ];
    }

    public function messages()
    {
        return ['type.required'     => 'Please select document type.',
                'title.required'    => 'Document title is required.',
                'file.mimes'        => 'File Extension must be jpeg, jpg, png, doc, pdf, xls'
                ];
    }

}