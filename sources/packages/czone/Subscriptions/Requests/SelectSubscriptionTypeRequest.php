<?php
namespace Czone\Subscriptions\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SelectSubscriptionTypeRequest extends FormRequest{

    public function rules()
    {
        return [
            /*'name' => 'required',
            'father' => 'required',
            'email' => 'required|email',
            'mobile' => 'required|digits:10',*/
            'pan' => 'required',
            'aadhaar' => 'required',
            'subscription_type_id' => 'required',
            'tnc'   =>  'required'
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        return [
            'tnc.required'  =>  'Please check Terms & Conditions.',
            'subscription_type_id.required' => 'Please select a subscription type.',
            'name.required' => 'Name is required',
            'father.required' => 'Father  is required',
            'email.required' => 'Email  is required',
            'mobile.required' => 'Mobile  is required',
            'pan.required' => 'PAN is required.',
            'aadhaar.required' => 'AADHAAR is required.',
            'mobile.digits' => 'Mobile must have 10 digits'
        ];
    }
}