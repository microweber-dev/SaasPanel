<div>
    <div id="js-website-rename-modal">
        <div class="modal-header">
            <h5 class="modal-title">Are you absolutely sure?</h5>
            <button type="button" class="btn btn-link" wire:click="$emit('closeModal')">
                <i class="mdi mdi-close" style="font-size:22px;"></i>
            </button>
        </div>
        <div class="modal-body">


                <div class="alert alert-warning">
                    Unexpected bad things will happen if you don’t read this!
                </div>

                <div>
                    <p>
                        This action <b>cannot</b> be undone.
                        This will permanently delete the <b>{{$domain}}</b> project with pages, posts, media, users, and remove all project data.
                    </p>
                </div>

                <div class="mt-2">
                    <label class="control-label d-block">
                        Please type <kbd onclick="

                        function copyDomainNameForDelete(el) {
                             var copyText = el;

                            copyText = el.innerText;


                           try {
                                // Copy the text inside the text field
                                navigator.clipboard.writeText(copyText);
                                // Alert the copied text
                               // alert('Copied the text: ' + copyText);
                               mw.notification.warning('Copied the project name in clipboard: ' + copyText);
                            } catch (err) {
                             //   alert('Failed to copy text: ' + err);
                            }

                        }

                        copyDomainNameForDelete(this);

                        ">{{$domain}}</kbd> to confirm.
                    </label>
                    <input type="text" wire:model="confirmDomainToDelete" class="form-control" />
                </div>

                <br />


                <button type="button" @if($confirmDomainToDelete !== $domain) disabled="disabled" @endif wire:click="confirm" class="btn btn-danger text-center w-100">
                    <div wire:loading wire:target="confirm">
                        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    </div> &nbsp;
                    I understand the consequences, delete this website
                </button>


        </div>
    </div>
</div>
