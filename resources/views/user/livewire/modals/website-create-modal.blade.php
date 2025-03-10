<div>
    <style>
        .lds-ellipsis {
            display: inline-block;
            position: relative;
            width: 80px;
            height: 80px;
        }
        .lds-ellipsis div {
            position: absolute;
            top: 33px;
            width: 13px;
            height: 13px;
            border-radius: 50%;
            background: #0078ff;
            animation-timing-function: cubic-bezier(0, 1, 1, 0);
        }
        .lds-ellipsis div:nth-child(1) {
            left: 8px;
            animation: lds-ellipsis1 0.6s infinite;
        }
        .lds-ellipsis div:nth-child(2) {
            left: 8px;
            animation: lds-ellipsis2 0.6s infinite;
        }
        .lds-ellipsis div:nth-child(3) {
            left: 32px;
            animation: lds-ellipsis2 0.6s infinite;
        }
        .lds-ellipsis div:nth-child(4) {
            left: 56px;
            animation: lds-ellipsis3 0.6s infinite;
        }
        @keyframes lds-ellipsis1 {
            0% {
                transform: scale(0);
            }
            100% {
                transform: scale(1);
            }
        }
        @keyframes lds-ellipsis3 {
            0% {
                transform: scale(1);
            }
            100% {
                transform: scale(0);
            }
        }
        @keyframes lds-ellipsis2 {
            0% {
                transform: translate(0, 0);
            }
            100% {
                transform: translate(24px, 0);
            }
        }
    </style>

  {{--  <script>
        window.addEventListener('redirectToWebsite', data => {
            window.location.href = data.detail.url;
        });
    </script>
--}}
    <div id="js-website-create-modal">
        <div class="modal-header">
            <h5 class="modal-title">Create new Website</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')">
            </button>
        </div>
        <div class="modal-body">

            @if(!$this->success)
                <div wire:loading.remove wire:target="build">
                    <div>
                        <label class="control-label d-block">{{  _e("Name") }}</label>
                        <input type="text" wire:keydown.enter="build" wire:model="name" class="form-control" />
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <br />

                    <button type="button" wire:click="build" class="btn btn-primary">
                        Build
                    </button>
                </div>
            @endif

            <div class="text-center">

                @if($this->success)




                    <!-- Event snippet for Website traffic conversion page -->
                    <script>
                        setTimeout(() => {
                            if (typeof gtag !== 'undefined') {


                                gtag('event', 'conversion', {'send_to': 'AW-11084281555/mCR6COCjkpEYENPtsqUp'});
                            }
                        }, 300);

                    </script>


                    <div>
                        <i class="mdi mdi-check" style="font-size:92px;color: #3dc47e;"></i>
                    </div>
                    <div>
                        <h5 class="text-success">Well done!</h5>
                    </div>
                    <p>
                        @if($this->templateId > 0)
                            Your website is created.
                            <br />
                            <br />
                            <a href="{{ $this->editLink }}" class="btn btn-outline-success">Edit Website</a>
                        @else
                        Now you can choose template for your website.
                        <br />
                        <br />
                        <a href="{{ $this->editLink }}" class="btn btn-outline-success">Choose template</a>
                        @endif
                    </p>
                @endif

                <div wire:loading wire:target="build">
                    <div class="lds-ellipsis"><div></div><div></div><div></div><div></div></div>
                    <div>
                      <div>
                          Just a moment, we are building your website...
                      </div>
                        <div wire:loading.delay.longest wire:target="build">
                           It may take 1 minute or longer, please wait...
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>
