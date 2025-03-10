<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use Livewire\Component;
use MicroweberPackages\Modules\Panel\Models\WebsiteTemplate;

class UserWebsiteTemplatePreview extends Component
{
    public $template;
    public $websiteId;

    public $listeners = [
        'userWebsiteTemplatePreview'=> 'preview'
    ];

    public function selectTemplate($templateId)
    {
        if ($this->websiteId) {
            $website = \MicroweberPackages\Modules\Panel\Models\Website::find($this->websiteId);
            if ($website) {

                $website->website_template_id = $templateId;
                $website->save();

                $this->dispatchBrowserEvent('redirectToWebsite', [
                    'url' => route('user.websites.edit', $website->id),
                    'templateId' => $templateId,
                ]);
                return;
            }
        }

        $this->emit('openModal', 'panel::user-website-create',[
            'templateId' => $templateId
        ]);
    }

    public function preview($data)
    {
        $templateId = $data['templateId'];
        $this->websiteId = $data['websiteId'];

        $findTemplate = WebsiteTemplate::where('id', $templateId)->first();
        if ($findTemplate) {
            $this->template = $findTemplate->toArray();
        }

        $this->emit('userWebsiteTemplatePreviewLoaded');
    }

    public function next()
    {
        $currentId = $this->template['id'];

        $findTemplate = WebsiteTemplate::nextTemplate($currentId);
        $this->template = $findTemplate->toArray();
    }

    public function previous()
    {
        $currentId = $this->template['id'];

        $findTemplate = WebsiteTemplate::previousTemplate($currentId);
        $this->template = $findTemplate->toArray();
    }

    public function mount()
    {
        $findTemplate = WebsiteTemplate::orderBy('id', 'asc')->first();
        if ($findTemplate) {
            $this->template = $findTemplate->toArray();
        }
    }

    public function render()
    {
        return view('panel::user.livewire.website-template-preview');
    }
}
