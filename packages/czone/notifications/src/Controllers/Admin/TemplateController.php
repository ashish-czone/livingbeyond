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

        $templates = $this->_templateService->getTemplates();
        return view('templates::admin.index', compact('templates'));
    }

    public function edit(NotificationTemplate $notificationTemplate){

        $templateId = $notificationTemplate->template_id;
        $template = $this->_templateService->getTemplateById($templateId);
        return response()->json(['success' => 1, 'template' => $template]);
    }

    public function update(NotificationTemplate $notificationTemplate){

        $templateId = $notificationTemplate->template_id;
        $request = Request::all();

        $validator = Validator::make($request, NotificationTemplate::$validationRules, NotificationTemplate::$validationMessages);

        if ($validator->passes()) {
            $this->_templateService->editTemplate($templateId, $request);
            $template = $this->_templateService->getTemplateById($templateId);
            $response = ['success' => 1, 'template' => $template];

        }else{
            $response = ['success' => 0, 'message' => $validator];
        }

        return response()->json($response);
    }

}