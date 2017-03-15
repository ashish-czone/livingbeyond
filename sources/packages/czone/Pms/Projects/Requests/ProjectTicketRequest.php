<?php
namespace Czone\Pms\Projects\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectTicketRequest extends FormRequest{

    public function rules()
    {
        return [
            'ticketable_id' => 'required',
            'title' => 'required'
        ];
    }

    public function authorize()
    {
        return true;
    }

}