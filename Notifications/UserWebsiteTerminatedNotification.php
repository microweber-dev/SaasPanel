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


class UserWebsiteTerminatedNotification extends Notification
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
            'subject' => 'Your website {{website_name}} is terminated.',
            'content'=>'Hey, {{first_name}}, <br /> <br />
    Your website {{website_name}} is terminated. <br />
    Your website is deleted permanently and can\'t be restored. <br /> <br />
    Please contact us for more information. <br />
    {{saas_support_email}} <br />
    Thank you for using {{saas_website_title}}! <br />',
            'variables' => [
                'first_name',
                'last_name',
                'website_name',
                'saas_support_email',
                'saas_website_title'
            ]

        ];
    }

}
