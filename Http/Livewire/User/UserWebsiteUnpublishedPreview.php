<?php
namespace MicroweberPackages\Modules\Panel\Http\Livewire\User;

use LivewireUI\Modal\ModalComponent;

class UserWebsiteUnpublishedPreview extends ModalComponent
{
    public $password;
    public $websiteId;
    public $previewUrl;

    public function mount($websiteId)
    {
        $this->websiteId = $websiteId;
        $findWebsite = \MicroweberPackages\Modules\Panel\Models\Website::where('id', $websiteId)->first();
        if ($findWebsite) {
            $this->previewUrl = $findWebsite->domain . '?hidden_preview=1';
            if (empty($findWebsite->password_preview)) {
                $findWebsite->password_preview = \Illuminate\Support\Str::random(8);
                $findWebsite->save();
            }
            $this->password = $findWebsite->password_preview;
        }

    }
    public function render()
    {
        return view('panel::user.livewire.modals.website-unpublished-preview-modal');
    }

}
