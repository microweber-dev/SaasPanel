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


class UserDemoHowIsGoingNotification extends Notification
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
            'subject' => 'Creating a website using {website_title}',
            'content'=>'Hey, {{first_name}}, <br /> <br />
How creating website using {{website_title}} going? <br />
Do you need any help? <br />
Just want to remind you that you are still in a Free Trail Period, but don’t worry <br />
you have 10 days before your website expire. <br /> <br />
<a href="{{upgrade_link}}">Upgrade now</a> <br />
Let us know if we can be helpful with anything. <br />',
            'variables' => [
                'first_name',
                'last_name',
                'website_title',
                'upgrade_link'
            ]
        ];
    }

}
