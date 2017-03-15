<?php
namespace Czone\Subscriptions\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubscriptionRequest extends FormRequest{

    public function rules()
    {
        return [
            'starting_from' => 'required',
            'expiring_at' => 'required'
        ];
    }

    public function authorize()
    {
        return true;
    }

}