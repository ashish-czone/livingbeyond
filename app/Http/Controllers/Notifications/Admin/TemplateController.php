<?php

namespace App\Http\Controllers\Notifications\Admin;

use App\Http\Controllers\Controller;
use Czone\Core\Notifications\Models\NotificationTemplate;
use Czone\Core\Notifications\Services\TemplateService;
use Czone\Core\Notifications\Requests\TemplateRequest;
use Request;

class TemplateController extends Controller
{
    protected $_templateService;

    public function __construct(TemplateService $templateService)
    {
        $this->_templateService = $templateService;
    }

    public function index(){

        $templates = $this->_templateService->getTemplates();
        return view('templates.admin.index', compact('templates'));
    }

    public function edit(NotificationTemplate $notificationTemplate){

        $templateId = $notificationTemplate->template_id;
        $template = $this->_templateService->getTemplateById($templateId);
        return response()->json(['success' => 1, 'template' => $template]);
    }

    public function update(NotificationTemplate $notificationTemplate, TemplateRequest $templateRequest){

        $templateId = $notificationTemplate->template_id;
        $request = Request::all();

        $this->_templateService->editTemplate($templateId, $request);
        $template = $this->_templateService->getTemplateById($templateId);
        $response = ['success' => 1, 'template' => $template];

        return response()->json($response);
    }

}