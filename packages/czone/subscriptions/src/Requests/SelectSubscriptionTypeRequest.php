<?php
namespace Czone\Subscriptions\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SelectSubscriptionTypeRequest extends FormRequest{

    public function rules()
    {
        return [
            'name' => 'required',
            'father' => 'required',
            'email' => 'required|email',
            'mobile' => 'required|regex:/[0-9]{10}/',
            'pan' => 'required',
            'aadhaar' => 'required',
            'subscription_type_id' => 'required',
            'file' => 'required'
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        return [
            'subscription_type_id.required' => 'Please select a subscription type.',
        ];
    }
}