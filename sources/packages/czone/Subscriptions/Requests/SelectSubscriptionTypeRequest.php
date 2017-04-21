<?php
namespace Czone\Subscriptions\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SelectSubscriptionTypeRequest extends FormRequest{

    public function rules()
    {
        return [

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
        ];
    }
}