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


class UserDemoExpireLastReminderNotification extends Notification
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
            'subject' => 'Your website is going to be suspended',
            'content'=>'Hey, {{first_name}}, <br /> <br />
The Free-trail period is over. <br />
You need to upgrade now or your website will be suspended in the next 48 hours. <br />
You can upgrade for $1 dollar per month for the next 3 months. <br /> <br />
<a href="{{upgrade_link}}">Upgrade now!</a> <br />',
            'variables' => [
                'first_name',
                'last_name',
                'upgrade_link'
            ]

        ];
    }



}
