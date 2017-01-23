<?php

namespace Czone\Notifications\Services;

use Czone\Authorization\Services\AuthorizationService;
use Czone\Notifications\Models\NotificationTemplate;
use DB;

class TemplateService{

    protected $_authorizationService;

    public function __construct(AuthorizationService $authorizationService)
    {
        $this->_authorizationService = $authorizationService;
    }

    public function canViewTemplates($userId){

        return $this->_authorizationService->hasPermission($userId, 'templates.can_view_template');
    }

    public function canEditTemplate($userId){

        return $this->_authorizationService->hasPermission($userId, 'templates.can_edit_template');
    }

    public function getTemplates(array $criteria){

        $query = $this->getBaseQuery();

        return $query->get();
    }

    public function getTemplateById($templateId){

        $query = $this->getBaseQuery();
        $query->where('notification_templates.template_id', $templateId)
        ;
        return $query->first();
    }

    protected function getBaseQuery(){

        return NotificationTemplate::select('notification_templates.template_id', 'notification_templates.channel', 'notification_templates.subject', 'notification_templates.body', 'notification_events.name')
            ->join('notification_events', 'notification_events.event_id', '=', 'notification_templates.event_id')
        ;
    }

    public function editTemplate($templateId, $template){

        $templateObj = NotificationTemplate::findOrFail($templateId);
        $templateObj->update(['subject' => $template['subject'], 'body' => $template['body']]);
        return $templateObj;
    }
}