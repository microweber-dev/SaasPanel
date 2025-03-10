@if(!$domain)
    <h1>Domain not found</h1>
@else

<div>
    <div id="js-website-rename-modal">
        <div class="modal-header">
            <h5 class="modal-title">
                Transfer <b>{{$domain}}</b> to another user
            </h5>
            <button type="button" class="btn btn-link" wire:click="$emit('closeModal')">
                <i class="mdi mdi-close" style="font-size:22px;"></i>
            </button>
        </div>
        <div class="modal-body">

            @if($this->emailConfirmationSent)
                <div class="alert alert-success">
                    <p>
                        <b>Success!</b> An email has been sent to your email address <b>{{user_email()}}</b> to confirm the transfer.
                    </p>
                </div>

                <div class="mt-2">
                    <label class="control-label d-block">
                        New owner email address.
                    </label>
                    <input type="text" disabled="disabled" wire:model="newOwnerEmail" class="form-control" />
                </div>

                <div class="mt-2">
                    <label class="control-label d-block">
                        Received security code from your email address.
                    </label>
                    <input type="text" placeholder="Type received security code from your email.." wire:model="codeFromEmail" class="form-control" />
                    @error('codeFromEmail')
                    <div class="alert alert-danger mt-2">
                        {{$message}}
                    </div>
                    @enderror
                </div>

                <div class="mt-2">
                    <button type="button" wire:click="transfer" class="btn btn-primary text-center w-100">
                        <span wire:loading wire:target="transfer">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            Transfering... Please wait.
                        </span> &nbsp;
                        <span wire:loading.remove wire:target="transfer">
                            Confirm Transfer
                        </span>
                    </button>
                </div>

            @else

                <div>
                    <p>
                        This action <b>cannot</b> be undone.
                        This will transfer the <b>{{$domain}}</b> project to another user.
                    </p>
                </div>


                <div class="mt-2">
                    <label class="control-label d-block">
                        Please type the new owner email address to confirm.
                    </label>
                    <input type="text" placeholder="Type new owner email address.." wire:model="newOwnerEmail" class="form-control" />

                    @error('newOwnerEmail')
                        <div class="alert alert-danger mt-2">
                            {{$message}}
                        </div>
                    @enderror
                </div>

                <br />

                <button type="button" wire:click="sendEmailConfirmation" class="btn btn-primary text-center w-100">
                    <span wire:loading wire:target="sendEmailConfirmation">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                        Transfering... Please wait.
                    </span>
                    <span wire:loading.remove wire:target="sendEmailConfirmation">
                      Transfer this website
                    </span>
                </button>
            @endif


        </div>
    </div>
</div>
@endif
