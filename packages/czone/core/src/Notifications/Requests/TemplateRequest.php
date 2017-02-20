<?php
namespace Czone\Core\Notifications\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TemplateRequest extends FormRequest{

    public function rules()
    {
        return [
            'body'  => 'required'
        ];
    }

    public function authorize()
    {
        return true;
    }

}