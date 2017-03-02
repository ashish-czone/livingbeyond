<?php
    namespace Beyond\Investments\Requests;

    use Illuminate\Foundation\Http\FormRequest;
    use Illuminate\Http\Request;

    class InvestmentRequest extends FormRequest
    {
        public function authorize()
        {
            return true;
        }

        public function rules()
        {
            return [];
        }

        public function messages()
        {
            return [];
        }
    }