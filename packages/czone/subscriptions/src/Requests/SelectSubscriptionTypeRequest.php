<?php
namespace Czone\Subscriptions\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SelectSubscriptionTypeRequest extends FormRequest{

    public function rules()
    {
        return [
            'subscription_type_id' => 'required'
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