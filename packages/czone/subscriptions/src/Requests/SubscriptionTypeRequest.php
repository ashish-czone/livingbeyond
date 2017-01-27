<?php
namespace Czone\Subscriptions\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubscriptionTypeRequest extends FormRequest{

    public function rules()
    {
        return [
            'title' => 'required|unique:subscription_types',
            'duration_type' => 'required',
            'duration' => 'required'
        ];
    }

    public function authorize()
    {
        return true;
    }

}