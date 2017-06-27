<?php

namespace Beyond\Users\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest{

    public function rules()
    {
        //define validations
        return [
            'revisit_interval'          =>  'required',
            'city'                      =>  'required',
            'state'                     =>  'required',
            'pin'                       =>  'required|digits:6',
            'country'                   =>  'required'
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
            'city.required'                 =>  'City is required.',
            'state.required'                =>  'State is required.',
            'country.required'              =>  'Country is required.',
            'pin.required'                  =>  'Pin is required.',
            'pin.digits'                    =>  'Pin must be six digits long.',
            'children.*.child.required'     =>  'Child name is required.',
            'children.*.child.min'          =>  'Child name must be 2 or more characters long.',
            'confidants.*.name.required'    =>  'Please enter confidant name.',
            'confidants.*.name.string'      =>  'Please enter alphabatics.',
            'confidants.*.name.min'         =>  'Confidant name must be 2 or more characters long.',
            'confidants.*.email.required'   =>  'Confidant email is required.',
            'confidants.*.email.email'      =>  'Not a valid email.',
            'confidants.*.address.required' =>  'Confidant address is required.',
            'confidants.*.address.min'      =>  'Confidant address must be 5 or more characters long.',
            'confidants.*.phone.required'   =>  'Confidant phone is required.',
            'confidants.*.phone.digits'     =>  'Confidant phone must have 10 digits.',
            'confidants.required'            =>  'Alteast one confidant is required.',
            'deliver_info_post_death.required' => 'Delivery of information post death is required.',
            'revisit_interval.required' =>  'Revisit interval is required.',
            'revisit_interval.numeric'  =>  'Revisit interval must be numeric.',
            'spouse.string'     =>  'Spouse name must be string.',
            'father.string' =>  'Father name must be string.',
            'father.required'   =>  'Father name is required.',
            'mother.string' =>  'Mother name must be string.',

        ];
    }
}