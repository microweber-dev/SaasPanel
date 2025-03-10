<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use MicroweberPackages\Modules\Panel\Models\WebsiteTemplate;

class UserWebsiteTemplates extends \Livewire\Component
{
    public $keyword = '';
    public $websiteId;
    public $searchDisplay = false;
    public $selectedTemplateId = false;
    public $queryString = ['keyword'];

    protected $listeners = [
        'selectKeyword' => 'selectKeyword',
        'selectTemplateForWebsite' => 'selectTemplateForWebsite',
    ];

    public function mount()
    {
        $this->websiteId = request()->get('websiteId');
    }

    public function toggleSearchDisplay()
    {
        $this->searchDisplay = !$this->searchDisplay;
    }

    public function selectKeyword($keyword)
    {
        $this->keyword = $keyword;
    }

    public function selectTemplateForWebsite($templateId)
    {

        $this->selectedTemplateId = $templateId;

        $website = \MicroweberPackages\Modules\Panel\Models\Website::find($this->websiteId);
        if ($website) {

            $website->website_template_id = $templateId;
            $website->save();

            if (user_can_use_ai_assistant()) {
                //setup with ai assistant

                $this->dispatchBrowserEvent('redirectToWebsite', [
                    'url' => route('user.websites.edit', $website->id),
                    'templateId' => $templateId,
                ]);


//                $this->dispatchBrowserEvent('redirectToWebsite', [
//                    'url' => route('user.websites.setup', $website->id),
//                    'templateId' => $templateId,
//                ]);
            } else {
                //edit
                $this->dispatchBrowserEvent('redirectToWebsite', [
                    'url' => route('user.websites.edit', $website->id),
                    'templateId' => $templateId,
                ]);
            }

        }
    }

    public function render()
    {
        $user = auth()->user();

        $websiteTemplateQuery = WebsiteTemplate::query();

        if ($this->keyword == 'all') {
            $this->keyword = '';
        }

        if (!empty($this->keyword)) {
            $websiteTemplateQuery->where(function ($query) {
                $query->where('keywords', 'like', '%' . $this->keyword . '%');
                $query->orWhere('categories', 'like', '%' . $this->keyword . '%');
                $query->orWhere('name', 'like', '%' . $this->keyword . '%');
            });
        }

        $websiteTemplateQuery->where('is_disabled', '!=',1);
        $websiteTemplateQuery->orWhereNull('is_disabled');
        $websiteTemplateQuery->orderBy('position', 'asc');
     //  dump($websiteTemplateQuery->toRawSql());
        $templates = $websiteTemplateQuery->get()->toArray();

        $keywords = array(
            'Business',
            'Services',
            'Store',
            'Events',
            'Nutrition',
            'Travel',
            'Blog',
            'Hotel',
            'Education',
        );
        $keywords = [];

        return view('panel::user.livewire.website-templates', [
            'templates' => $templates,
            'keywords' => $keywords,
            'user' => $user,
        ]);

    }
}
