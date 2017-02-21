<?php
namespace Czone\Pms\Projects\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProjectRequest extends FormRequest{

    public function rules()
    {
        return [
            'title' => $this->project?'required|unique:projects,title,'.$this->project->id.',id':'required|unique:projects'
        ];
    }

    public function authorize()
    {
        return true;
    }

}