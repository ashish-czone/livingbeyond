<?php

namespace Beyond\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest{

    public function rules()
    {
        //define validations
        return [
            'revisit_interval'          =>  'required|numeric',
            'spouse'                    =>  'string|nullable',
            'father'                    =>  'required|string|nullable',
            'mother'                    =>  'string|nullable',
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

            'children.*.child.required'     =>  'Child name is required',
            'children.*.child.min'          =>  'Child name must be 3 or more characters long',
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
            'revisit_interval.required' =>  'Revisit interval is required',
            'revisit_interval.numeric'  =>  'Revisit interval must be numeric',
            'spouse.string'     =>  'Spouse name must be string',
            'father.string' =>  'Father name must be string',
            'father.required'   =>  'Father name is required',
            'mother.string' =>  'Mother name must be string',

        ];
    }
}