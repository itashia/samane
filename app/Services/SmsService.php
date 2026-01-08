<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Kavenegar\Exceptions\ApiException;
use Kavenegar\Exceptions\HttpException;
use Kavenegar\KavenegarApi;

class SmsService
{
    private ?KavenegarApi $api = null;
    private string $sender;

    public function __construct()
    {
        $this->sender = config('services.kavenegar.sender', '2000660110');

        if (app()->environment('production') && config('services.kavenegar.api_key')) {
            $this->api = new KavenegarApi(config('services.kavenegar.api_key'));
        }
    }

    public function send(string $receptor, string $message): bool
    {
        if (app()->environment('local', 'testing', 'staging')) {
            Log::channel('sms')->info('SMS Sent', [
                'receptor' => $receptor,
                'message' => $message,
                'sender' => $this->sender,
                'environment' => app()->environment()
            ]);

            return true;
        }

        if (!$this->api) {
            Log::channel('sms')->error('SMS Services API not configured');
            return false;
        }

        try {
            $result = $this->api->Send($this->sender, $receptor, $message);

            Log::channel('sms')->info('SMS Successfully Sent', [
                'receptor' => $receptor,
                'message_id' => $result[0]->messageid ?? null,
                'status' => $result[0]->status ?? null,
                'statustext' => $result[0]->statustext ?? null
            ]);

            return true;
        } catch (ApiException $e) {
            Log::channel('sms')->error('SMS Services API Exception', [
                'receptor' => $receptor,
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
        } catch (HttpException $e) {
            Log::channel('sms')->error('SMS Services HTTP Exception', [
                'receptor' => $receptor,
                'error' => $e->getMessage(),
                'code' => $e->getCode()
            ]);
        }

        return false;
    }

    public function sendSms(string $receptor, string $message): bool
    {
        return $this->send($receptor, $message);
    }

    public function sendVerificationCode(string $receptor, string $code): bool
    {
        $message = "کد تأیید شما: $code\n" . config('app.name');
        return $this->send($receptor, $message);
    }

    public function sendResetPasswordLink(string $receptor, string $url): bool
    {
        $message = "لینک تغییر رمز عبور:\n$url\n" . config('app.name');
        return $this->send($receptor, $message);
    }
}
