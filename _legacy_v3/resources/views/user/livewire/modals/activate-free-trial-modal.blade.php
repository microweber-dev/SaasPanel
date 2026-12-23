<div>
    <div id="js-activate-free-trial-modal">

        <button type="button" class="btn-close" wire:click="$emit('closeModal', true)"></button>

        <div class="modal-title text-center text-success">
            Free Trial Activation


        </div>

        <div class="modal-body text-center">

            <p style="font-weight: 500; margin-bottom: 50px;"> Great! <br> You can use features of {{get_option('brand_name', 'panel')}} to their full capacity for 15 days.</p>

                <div class="text-success">
                   <div class="d-flex flex-wrap justify-content-center align-items-center text-start information-blocks">
                       <div class="col-md-3">
                           <p><i class="mdi mdi-check"></i> <span style="font-weight: 700;">1 </span> website</p>
                           <p><i class="mdi mdi-check"></i> <span style="font-weight: 700;">1GB </span> storage</p>
                           <p><i class="mdi mdi-check"></i> <span style="font-weight: 700;">500 </span> pages</p>
                       </div>
                       <div class="col-md-3">
                           <p><i class="mdi mdi-check"></i> <span style="font-weight: 700;">Premium </span> Blocks</p>
                           <p><i class="mdi mdi-check"></i> <span style="font-weight: 700;">No ads </span> bar</p>
                           <p><i class="mdi mdi-check"></i> <span style="font-weight: 700;">Custom </span> Domain</p>
                       </div>
                   </div>

                </div>

            <p style="margin-bottom: 35px;">
                After the trial period expires, you will need to purchase one of our plans <br> to continue using the system at maximum capacity.

            </p>

            <button type="button" class="btn btn-outline-success" wire:click="activate">
                <div wire:loading wire:target="activate">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  &nbsp;
                    Activating...
                </div>
                <div wire:loading.remove wire:target="activate">
                Activate Free Trial
                </div>
            </button>
        </div>
    </div>
</div>
