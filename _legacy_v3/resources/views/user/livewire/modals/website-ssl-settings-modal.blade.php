<div>
    <div id="js-success-modal">
        <div class="modal-body text-center">

            <script>
               setTimeout(function () {
                   window.Livewire.emit('checkSSL');
               },300);
            </script>


           <div @if($sslStatus !== 'checking') style="display: none" @endif>
               <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> &nbsp
               Checking SSL status...
           </div>

           <div @if($sslStatus !== 'ok') style="display: none" @endif>
               <div>
                   <i class="mdi mdi-check" style="font-size:92px;color: #3dc47e;"></i>
               </div>
               <div>
                   <h5 class="text-success">
                       Your website is secured with SSL
                   </h5>
               </div>
               <p>

               </p>
               <button type="button" class="btn btn-outline-success" wire:click="$emit('closeModal', true)">
                   Ok
               </button>
           </div>

            <div @if($sslStatus !== 'error') style="display: none" @endif>
                <div>
                    <i class="mdi mdi-alert-outline" style="font-size:92px;color: #c43d4d;"></i>
                </div>
                <div>
                    <h5 class="text-danger">
                        Your website is not secured with SSL
                    </h5>
                </div>
                <p>

                </p>
                <button type="button" class="btn btn-danger" wire:click="runSslFix">

                    <div wire:loading wire:target="runSslFix">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> &nbsp
                        Securing your website...
                    </div>
                    <div wire:loading.remove wire:target="runSslFix">
                    Run SSL fix
                    </div>
                </button>

                <button type="button" class="btn btn-outline-danger" wire:click="$emit('closeModal', true)">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>
