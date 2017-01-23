<?php

namespace Czone\Notifications\Controllers\Admin;

use App\Http\Controllers\Controller;
use Czone\Notifications\Models\NotificationTemplate;
use Czone\Notifications\Services\TemplateService;
use Illuminate\Auth\Access\AuthorizationException;
use Request;
use Validator;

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

    public function store($id = null){

        $userId = \Auth::id();
        $request = Request::all();

        if($id){
            $validator = Validator::make($request, NotificationTemplate::$validationRules, NotificationTemplate::$validationMessages);

            if ($validator->passes()) {
                if($this->_templateService->canEditTemplate($userId, $id)){
                    $this->_templateService->editTemplate($id, $request);
                    $template = $this->_templateService->getTemplateById($id);
                    $response = ['success' => 1, 'template' => $template];
                }else{
                    $response = ['success' => 0, 'message' => 'You are not authorized.'];
                }

            }else{
                $response = ['success' => 0, 'message' => $validator];
            }
        }

        return response()->json($response);
    }

}