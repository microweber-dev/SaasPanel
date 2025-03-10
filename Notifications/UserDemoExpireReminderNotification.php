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


class UserDemoExpireReminderNotification extends Notification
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
            'subject' => 'Your trial period will expire soon',
            'content'=>'Hey, {{first_name}}, <br /> <br />
Are you ready with your website? <br />
Just want to remind you that your are on a free-trail period which will expire in 7 days. <br />
You need to upgrade to continue using our platform. <br /> <br />
<a href="{{upgrade_link}}">Upgrade now!</a> <br />
Have a great day! <br />
',
            'variables' => [
                'first_name',
                'last_name',
                'upgrade_link'
            ]
        ];
    }


}
