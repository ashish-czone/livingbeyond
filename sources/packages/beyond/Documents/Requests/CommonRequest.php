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
            'type'  => 'required|min:2',
            'title' => 'required|min:3',
            'file'  => 'max:2100|mimes:jpeg,jpg,png,pdf'
        ];

        $this->_messages=[
            'type.required'     => 'Please select document type.',
            'title.required'    => 'Document title is required.',
            'file.mimes'        => 'File extension must be jpeg, jpg, png, pdf',
            'file.max'          =>  'File size should not exceed 2MB'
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