<?php
$languages = \MicroweberPackages\Translation\LanguageHelper::getLanguagesWithDefaultLocale();


//Array ( [Afrikaans] => Array ( [name] => Afrikaans [language] => af [locale] => af_ZA [locales]
?>

<div>


    <div class="modal-header">
        <h5 class="modal-title">Setup your website</h5>
        <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
    </div>
    <div class="modal-body">

        @if(!$this->projectIdHash)
            <form wire:submit.prevent="createWebsite" autocomplete="on">
                <input type="text" wire:model.debounce.500ms="websiteName" class="form-control" placeholder="My cool Barber Shop"
                       required>
                <br>
                <input type="text" wire:model.debounce.500ms="websiteDescription" class="form-control"
                       placeholder="Barber shop in the center of New York" required>

                <br>
                <select wire:model.debounce.500ms="websiteLanguage" class="form-control form-select">
                    <option value="">Select language</option>
                        <?php foreach ($languages as $language) { ?>
                    <option value="<?php echo $language['locale']; ?>"><?php echo $language['name']; ?></option>
                    <?php } ?>
                </select>

                <button type="submit" class="btn btn-primary">Create website</button>

            </form>
        @endif

        @if (!$this->remoteDataDeployed and $this->jobStatus === 'completed')
            <h3 class="card-title"> Status: {{ $this->jobStatus }}</h3>
            <button wire:click="deployToWebsite" class="btn btn-primary">Deploy to website</button>

        @endif

        @if ($this->remoteDataDeployed and !empty($this->remoteDataDeployed) and $this->jobStatus === 'completed')
            <h3 class="card-title"> Your page is ready, check it out.</h3>
            @if (isset($this->remoteDataDeployed['deployDetailsAttrsLinks']) and !empty($this->remoteDataDeployed['deployDetailsAttrsLinks']))
                @foreach($this->remoteDataDeployed['deployDetailsAttrsLinks'] as $linkTitle=>$linkUrl)

                    <a href="<?php echo $linkUrl['url']; ?>"
                       target="_blank"><?php echo \Illuminate\Support\Str::headline($linkTitle); ?></a>

                @endforeach

            @endif
        @endif
        @if($this->startPoolingStatus)

            <div id="timer-rand-{{ $this->projectIdHash }}">
                @if ($this->jobStatus !== 'completed')
                    <div @if (!$this->jobStatus !== 'completed') wire:poll.visible.4s="poolWorkStatusOfCreateWebsite" @endif >


                        {{ $this->jobStatus }}


                        <ul class="steps    steps-vertical steps-green" style="max-height: 150px; overflow: scroll">

                            @if(isset($this->remoteData['logs'] ) and $this->remoteData['logs']  and !empty($this->remoteData['logs']))
                                @foreach($this->remoteData['logs'] as $status)
                                    <li class="step-item">
                                        <div class="h4 m-0"> {{ $status }}</div>
                                    </li>
                                @endforeach
                            @endif


                        </ul>


                    </div>
                @endif
            </div>

        @endif


    </div>
</div>
