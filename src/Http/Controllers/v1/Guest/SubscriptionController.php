<?php

namespace Damoscky\Ecommerce\Http\Controllers\v1\Guest;

use Damoscky\Ecommerce\Helpers\ProcessAuditLog;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Damoscky\Ecommerce\Responser\JsonResponser;
use Damoscky\Ecommerce\Helpers\UserMgtHelper;
use Damoscky\Ecommerce\Models\EcommerceNewsletterSubscriber;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Damoscky\Ecommerce\Notifications\NewsLetterSubscriptionNotification;

class SubscriptionController extends BaseController
{

    public function newsletterSubscription(Request $request)
    {
        $validate = $this->validateSubscriber($request);

        if ($validate->fails()) {
            return JsonResponser::send(true, $validate->errors()->first(), $validate->errors()->all());
        }
        DB::beginTransaction();

        try {

            $subscription = EcommerceNewsletterSubscriber::create([
                "email" => $request->email,
                "is_active" => 1
            ]);

            $data = [
                "id" => $subscription->id,
                "email" => $request->email
            ];

            Notification::route('mail', $request->email)->notify(new NewsLetterSubscriptionNotification($data));

            DB::commit();
            return JsonResponser::send(false, "You've sucessfully subscribed to our newsletter", $subscription, 200);
        } catch (\Throwable $error) {
            DB::rollBack;
            logger($error);
            return JsonResponser::send(true, $error->getMessage(), [], 500);
        }
    }

    public function validateSubscriber(Request $request)
    {
        $rules = [
            'email' => 'required|unique:ecommerce_newsletter_subscribers|email:rfc,dns'
        ];

        return Validator::make($request->all(), $rules);
    }
}