<?php

namespace Beyond\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest{

    public function rules()
    {
        //define validations
        return [
            'revisit_interval'          =>  'required|numaric',
            'spouse'                    =>  'min:3|string',
            'father'                    =>  'required|min:3|string',
            'mother'                    =>  'required|min:3|string',
            'children.*.child'          =>  'required|min:3|string',
            'confidants.*.name'         =>  'required|string|min:3',
            'confidants.*.email'        =>  'required|email',
            'confidants.*.address'      =>  'required|min:5',
            'confidants.*.phone'        =>  'required|digits:10',
            'deliver_info_post_death'   =>  'required',
            'confidants'                =>  'required'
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
            'spouse.regex'                  =>  'Please enter alphabatic or space',
            'mother.regex'                  =>  'Please enter alphabatic or space',
            'father.regex'                  =>  'Please enter alphabatic or space',
            'children.*.child.required'     =>  'Confidant child name is required',
            'children.*.child.min'          =>  'Confidant child name must be 3 or more characters long',
            'confidants.*.name.required'    =>  'Please enter confidant name',
            'confidants.*.name.string'      =>  'Please enter alphabatics',
            'confidants.*.name.min'         =>  'Confidant name must be 3 or more characters long',
            'confidants.*.email.required'   =>  'Confidant email is required',
            'confidants.*.email.email'      =>  'Not a valid email',
            'confidants.*.address.required' =>  'Confidant address is required',
            'confidants.*.address.min'      =>  'Confidant address must be 5 or more characters long',
            'confidants.*.phone.required'   =>  'Confidant phone is required',
            'confidants.*.phone.digits'     =>  'Confidant phone must have 10 digits',
            'confidants.required'            =>  'Alteast one confidant is required',
            'deliver_info_post_death.required' => 'Delivery of information post death is required',

        ];
    }
}