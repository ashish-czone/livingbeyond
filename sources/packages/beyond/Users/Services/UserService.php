<?php

namespace Beyond\Users\Services;

use Beyond\Users\Models\User;
use Beyond\Users\Models\Confidant;
use Beyond\Users\Models\Children;
use Beyond\Users\Services\ConfidantService;
use Beyond\Users\Services\ChildrenService;
use Mail;


class UserService extends \Czone\Core\Users\Services\UserService
{
   protected $_confidantService;
   protected $_childrenService;

    public function __construct(ConfidantService $confidantService, ChildrenService $childrenService)
    {
        $this->_confidantService = $confidantService;
        $this->_childrenService = $childrenService;
    }

    public function getRevisitIntervals()
    {
        return ['7' =>  '7 Days',
                '15'    =>  '15 Days',
                '30'    =>  'Monthly',
                '90'    =>  'Quarterly',
        ];
    }

    public function getExtendedInfoById($userId){
        $user = User::with("children")
                ->with('confidants')
                ->findOrFail($userId);
        return $user;
    }

    public function addPostSubscriptionInfo($data)
    {
        //$currentdatetime    =   new \DateTime();
        $user = User::findOrFail($data['id']);

        if(($data['revisit_interval']!=$user->revisit_interval) && $user->revisit_interval!=NULL)
        {
            $revisit_intervals  =   $this->getRevisitIntervals();
            $this->sendMail('beyond.users.revisit_interval_change_mail',['email'=>$user->email,'subject'=>'MODIFICATION IN LOGIN SCHEDULE','user_name'=>$user->name, 'revisit_interval'=>$revisit_intervals[$data['revisit_interval']]]);
        }

        //$user->next_login   =   $data['revisit_interval']?$currentdatetime->modify('+'.$data['revisit_interval'].' day'):NULL;
        $user->fill($data);
        $user->save();

        $this->_updateChildren($user->id, $data['children'], $data['delete_children']);
        $this->_updateConfidants($user->id, $data['confidants'], $data['delete_confidants']);
        return $user;
    }

    // Add Children, Update, Delete
    private function _updateChildren($userId, $keepChildren, $deleteChildIds){

        if(!empty($keepChildren))
        {
            foreach($keepChildren as $data)
            {
                if(isset($data['children_id'])){
                    $child = Children::where('user_id', $userId)
                        ->where('children_id', $data['children_id'])
                        ->firstOrFail();
                    $child->update($data);
                }else{
                    // Add Children
                    $this->_childrenService->addChild($data);
                }
            }
        }

        // Delete Children
        if(!empty($deleteChildIds))
        {

            Children::whereIn('children_id', $deleteChildIds)
                        ->where('user_id', $userId)
                        ->delete();
        }

    }
    // Add Confidant
    private function _updateConfidants($userId, $keepConfidants, $deleteConfidantIds){

        if(!empty($keepConfidants))
        {
            foreach($keepConfidants as $data)
            {
                if((!empty($data['name']) && !empty($data['email'] ) && (!empty($data['notify_confidant'])) && trim($data['email'])!='')){
                    $alreadyExists  =   Confidant::select('email', 'notify_confidant')
                                        ->where('user_id', '=', $userId)
                                        ->where('email', '=', $data['email'])
                                        ->get();

                    if($alreadyExists->isEmpty() && $data['notify_confidant']=='yes')
                    {
                        // send mail to confidant if notify confidant is yes
                            $this->sendMail('beyond.users.mail_add_confidant', ['email'=>$data['email'], 'confidant_name'=>$data['name'],'user_name'   =>  \Auth::user()->name, 'subject'=>\Auth::user()->name.' has assigned YOU an important Responsibility']);

                    }
                }


                if(isset($data['confidant_id'])){
                    //Update
                    $confidant = Confidant::where('user_id', $userId)
                                    ->where('confidant_id', $data['confidant_id'])
                                    ->firstOrFail();
                    $confidant->update($data);

                }else{
                    // Add
                    $confidant  =   $this->_confidantService->addConfidant($data);
                }
            }
        }

        // Delete Confidant
        if(!empty($deleteConfidantIds))
        {
            foreach ($deleteConfidantIds as $confidantId)
            {
                $confidant  =   Confidant::where('confidant_id', $confidantId)
                    ->where('user_id', $userId)->first();

                // send mail to confidant if notify confidant is yes
               /* if($confidant->notify_confidant=='yes' && $confidant->email){
                    $this->sendMail('beyond.users.mail_remove_confidant', ['email'=>$confidant->email, 'confidant_name'=>$confidant->name,'user_name'   =>  \Auth::user()->name, 'subject'=>\Auth::user()->name.' Removed you as Confidant']);
                }*/

                $confidant->delete();
            }
        }
    }

    private function sendMail($template, $params)
    {
        if(isset($params['email']) && trim($params['email']) != ""){
            Mail::send($template,$params,function($message) use ($params){
                $message->to($params['email'], Null)
                        ->subject($params['subject']);
                $message->from(config("mail.from.address", 'info@livingbeyond.in'),config("mail.from.name", 'Livingbeyond'));
            });
        }
    }

}