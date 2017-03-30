<?php

namespace App\Http\Controllers\Admin\Core\Notifications;

use App\Http\Controllers\AdminController;
use Czone\Core\Notifications\Models\NotificationTemplate;
use Czone\Core\Notifications\Services\TemplateService;
use Czone\Core\Notifications\Requests\TemplateRequest;
use Request;

class TemplateController extends AdminController
{
    protected $_templateService;

    public function __construct(TemplateService $templateService)
    {
        $this->_templateService = $templateService;
    }

    public function index(){

        $templates = $this->_templateService->getTemplates();
        return view('core.notifications.index', compact('templates'));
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