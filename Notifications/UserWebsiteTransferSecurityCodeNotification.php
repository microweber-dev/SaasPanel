<?php

namespace MicroweberPackages\Modules\Panel\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use MicroweberPackages\Modules\Panel\Notifications\Traits\HasEditableNotificationContent;
use MicroweberPackages\Notification\Channels\AppMailChannel;
use MicroweberPackages\Option\Facades\Option;


class UserWebsiteTransferSecurityCodeNotification extends Notification
{
    use Queueable;
    use InteractsWithQueue, SerializesModels;
    use HasEditableNotificationContent;

    public $notification;

    public $notificationData = [];

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($data = [])
    {
        $this->notificationData = $data;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [AppMailChannel::class];
    }

    public function contentToArray()
    {
        return [
            'type' => class_basename(self::class),
            'subject' => 'Request to transfer your website {{website_domain}} ({{website_name}}) to {{new_owner_email}} is pending.',
            'content'=>'Hey, {{first_name}}, <br /> <br />
You have requested to transfer your website {{website_domain}} ({{website_name}}) to {{new_owner_email}} <br />
To confirm this action please enter the following code in the website transfer form: <br />
{{security_transfer_code}} <br /> <br />
If you did not request this action, please ignore this email. <br />',
            'variables' => [
                'first_name',
                'last_name',
                'website_name',
                'website_domain',
                'new_owner_email',
                'security_transfer_code'
            ]
        ];
    }


}
