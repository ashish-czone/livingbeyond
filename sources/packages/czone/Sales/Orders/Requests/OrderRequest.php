<?php

namespace Czone\Sales\Orders\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest{

    public function rules()
    {

        // this request is not in use please reffer to Czone\Subscriptions\Requests\SelectSubscriptionTypeRequest
        return [

            'reference_no'  =>  'required',
            'amount'  =>  'required',
            'currency'  =>  'required',
            'description'  =>  'required',
            'return_url'  =>  'required',
            'mode'  =>  'required',
            'name'  =>  'required',
            'address'  =>  'required',
            'city'  =>  'required',
            'state'  =>  'required',
            'postal_code'  =>  'required|digits:6',
            'country'  =>  'required|size:3',
            'email'  =>  'required',
            'phone'  =>  'required',
        ];
    }

    public function authorize()
    {
        return true;
    }

    public function messages()
    {
        return [
            'reference_no.required' =>  'Reff No is required.',
            'amount.required'   =>  'Amount is required.',
            'currency.required' =>  'Currency is required.',
            'description.required'   =>  'Description is required.',
            'return_url.required' =>  'Return url is required.',
            'mode.required' =>  'Mode is required.',
            'name.required' =>  'Name is required.',
            'address.required' =>  'Address is required.',
            'city.required' =>  'City is required.',
            'state.required' =>  'State is required.',
            'postal_code.required' =>  'Postal Code is required.',
            'postal_code.digits'    =>  'Postal Code must be six digits long.',
            'country.required' =>  'Country is required.',
            'country.size' =>  'Country\'s ISO Code is required.',
            'email.required' =>  'Email is required.',
            'phone.required' =>  'Phone is required.',
        ];
    }
}