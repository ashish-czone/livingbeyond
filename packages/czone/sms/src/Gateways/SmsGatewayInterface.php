<?php namespace Czone\Sms\Gateways;

interface SmsGatewayInterface {

    public function getUrl();

    public function sendSms($mobile, $message);

    public function sendOtp($mobile);
}