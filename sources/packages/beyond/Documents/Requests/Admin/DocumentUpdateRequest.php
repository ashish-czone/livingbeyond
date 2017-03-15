<?php
namespace Beyond\Documents\Requests\Admin;

use Beyond\Documents\Requests\CommonRequest;

class DocumentUpdateRequest extends CommonRequest
{

    public function rules()
    {
        $this->appendRules([
            'user'  =>  'required|numeric'
        ]);

        return $this->_rules;
    }

    public function messages()
    {
        $this->appendMessages([
            'user.required'     =>  'Please select a user'
        ]);

        return $this->_messages;
    }

}