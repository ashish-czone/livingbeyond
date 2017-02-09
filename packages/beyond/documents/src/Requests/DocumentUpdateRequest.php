<?php

namespace Beyond\Documents\Requests;

use Beyond\Documents\Requests\CommonRequest;

class DocumentUpdateRequest extends CommonRequest
{

    public function rules()
    {
        return $this->_rules;
    }

    public function messages()
    {
        return $this->_messages;
    }

}