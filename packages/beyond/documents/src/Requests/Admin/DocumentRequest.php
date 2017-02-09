<?php
namespace Beyond\Documents\Requests\Admin;

use Beyond\Documents\Requests\CommonRequest;

class DocumentRequest extends CommonRequest{

    public function rules()
    {
        //define validations
        $this->appendRules([
            'file'  => 'required',
            'user'  =>  'required|numeric'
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