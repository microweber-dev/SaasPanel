<?php

namespace Modules\SaasPanel\Http\Livewire\Admin;

use LivewireUI\Modal\ModalComponent;
use Modules\SaasPanel\Server\ServerManager;
use Modules\SaasPanel\Models\WebsiteServer;
use MicroweberPackages\Notification\Models\MailTemplate;

class SystemEmailEditModal extends ModalComponent
{

    public $className = '';

    public $subject = '';

    public $content = '';

    public $mailTemplateId = '';

    public function mount($className)
    {
        $this->className = $className;

        $mailTemplate = MailTemplate::where('type', $this->className)->first();
        if ($mailTemplate) {
            $this->mailTemplateId = $mailTemplate->id;
            $this->subject = $mailTemplate->subject;
            $this->content = $mailTemplate->message;
        } else {
            $this->resetToDefault();
        }
    }

    public function resetToDefault()
    {
        $instanceOfNotification = app()->make('Modules\SaasPanel\Notifications\\' . $this->className);
        MailTemplate::where('type', $this->className)->delete();

        if (method_exists($instanceOfNotification, 'contentToArray')) {

            $contentToArray = $instanceOfNotification->contentToArray();

            $newSystemEmail = new MailTemplate();
            $newSystemEmail->type = $this->className;
            $newSystemEmail->subject = $contentToArray['subject'];
            $newSystemEmail->message = $contentToArray['content'];
            $newSystemEmail->save();

            $this->mailTemplateId = $newSystemEmail->id;

            $this->subject = $contentToArray['subject'];
            $this->content = $contentToArray['content'];
        }
    }

    public function save()
    {
        $findSystemEmail = MailTemplate::where('type', $this->className)->first();
        if ($findSystemEmail) {
            $findSystemEmail->subject = $this->subject;
            $findSystemEmail->message = $this->content;
            $findSystemEmail->save();
        } else {
            $systemEmail = new MailTemplate();
            $systemEmail->type = $this->className;
            $systemEmail->subject = $this->subject;
            $systemEmail->message = $this->content;
            $systemEmail->save();
        }

        $this->emit('systemEmailUpdated');
        $this->closeModal();
    }

    public function render()
    {
        $instanceOfNotification = app()->make('Modules\SaasPanel\Notifications\\' . $this->className);
        $contentToArray = $instanceOfNotification->contentToArray();
        $variables = [];
        if (isset($contentToArray['variables'])) {
            foreach ($contentToArray['variables'] as $variable) {
                $variables[] = '{{' . $variable . '}}';
            }
        }

        return view('panel::admin.livewire.system-email-edit-modal',[
            'className' => $this->className,
            'variables' => $variables
        ]);
    }
}
