<?php
    namespace Beyond\Documents\Requests;

    use Illuminate\Foundation\Http\FormRequest;

    class ShareRequest extends FormRequest
    {
        public function rules()
        {
            //define validations
            $this->appendRules([
                'media_id'  => 'required',
                'media_id'  =>  'required|numeric'
            ]);

            return $this->_rules;
        }


        public function messages()
        {
            // override the validations messages
            $this->appendMessages([
                'file.required'     => 'Please select a file.',
                'user.required'     =>  'Please select a user'
            ]);

            return $this->_messages;
        }
    }