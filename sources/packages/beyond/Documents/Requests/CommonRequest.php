<?php

namespace Beyond\Documents\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommonRequest extends FormRequest
{
    protected $_rules;

    protected $_messages;

    public function __construct()
    {
        parent::__construct();

        $this->_rules=[
            'type'  => 'required',
            'title' => 'required',
            'file'  => 'max:2000|mimes:jpeg,jpg,png,gif,pdf',
            // GD Image only supports above file types excluding pdf, other image file extensions may lead to errors
        ];

        $this->_messages=[
            'type.required'     => 'Please select document type.',
            'title.required'    => 'Document title is required.',
            'file.mimes'        => 'File extension must be jpeg, jpg, png, gif, pdf.',
            'file.max'          => 'File size should not exceed 2MB.'
        ];
    }

    protected function appendRules($appends=array())
    {
        if(!empty($appends))
        {
            foreach($appends as $key => $ruleToAppend)
            {
                $this->_rules[$key] = array_key_exists($key,$this->_rules) ? $this->_rules[$key].'|'.$ruleToAppend : $ruleToAppend;
            }
        }
    }

    protected function appendMessages($appends = array())
    {
        if(!empty($appends))
        {
            foreach($appends as $key => $msgToAppend)
            {
                $this->_messages[$key] = $msgToAppend;
            }
        }
    }

    public function authorize()
    {
        return true;
    }

}