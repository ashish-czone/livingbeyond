<?php

namespace Beyond\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest{

    public function rules()
    {
        //define validations
        return [
            'revisit_interval'          =>  'required',
            'spouse'                    =>  'min:3|string',
            'father'                    =>  'required|min:3|regex:/^[\pL\s\-]+$/u',
            'mother'                    =>  'required|min:3|regex:/^[\pL\s\-]+$/u',
            'deliver_info_post_death'   =>  'required',
            'confidants.*.name'         =>  'required|string'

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
            'spouse.regex'=>'Please enter alphabatic or space',
            'mother.regex'=>'Please enter alphabatic or space',
            'father.regex'=>'Please enter alphabatic or space',
        ];
    }
}