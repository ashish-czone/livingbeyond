<?php

namespace Czone\Notifications\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Notifications\Services\TemplateService;
use Illuminate\Auth\Access\AuthorizationException;

class TemplateController extends Controller
{
    protected $_templateService;

    public function __construct(TemplateService $templateService)
    {
        $this->_templateService = $templateService;
    }

    public function index(){

        $userId = \Auth::id();
        if($this->_templateService->canViewTemplates($userId)){
            $templates = $this->_templateService->getTemplates([]);
            return view('templates::admin.index', compact('templates'));
        }else{
            throw new AuthorizationException('You are not authorized');
        }
    }

    public function edit($id){

        $userId = \Auth::id();

        if($this->_templateService->canEditTemplate($userId, $id)){
            $template = $this->_templateService->getTemplateById($id);
            return response()->json(['success' => 1, 'template' => $template]);
        }else{
            return response()->json(['success' => 0, 'message' => 'You are not authorized']);
        }
    }

}