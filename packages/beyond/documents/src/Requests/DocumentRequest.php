<?php

namespace Beyond\Documents\Requests;

use Beyond\Documents\Requests\CommonRequest;

class DocumentRequest extends CommonRequest{

    public function rules()
    {
        //define validations

        $this->appendRules([
            'file'  => 'required'
        ]);

        return $this->_rules;
    }

    public function messages()
    {
        // override the validations messages
        $this->appendMessages([
                'file.required'     => 'Please select a file.'
            ]);

        return $this->_messages;
    }
}