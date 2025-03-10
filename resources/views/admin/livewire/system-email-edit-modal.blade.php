<div>
    <form>
        <div class="modal-header" style="margin-top:10px;">
            <h5 class="modal-title">
                Edit system email
            </h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>
        <div style="padding: 20px">
            <div class="modal-body">

                <div class="mt-2">
                    Notification Class <br/>
                    <input type="text" disabled="disabled" class="form-control" value="{{$className}}">
                </div>

                <div>
                    <br />
                    Variables:
                    <ul>
                        @foreach($variables as $variable)
                            <li>
                                 {{$variable}}
                            </li>
                        @endforeach
                    </ul>
                    You can use variables inside the body and subject of the email.
                </div>

                <div class="mt-2">
                    Subject <br/>
                    <input type="text" required="required" class="form-control" wire:model="subject">
                </div>
                <div class="mt-2">
                    Body <br/>
                    <textarea rows="10" class="form-control" wire:model="content"></textarea>
                </div>

            </div>
            <div class="modal-footer" style="display: flex;gap:6px">
                <button type="button" wire:click="resetToDefault" class="btn btn-outline-primary">Reset to default</button>


                <a href="{{route('admin.panel.system-email-preview', $className)}}" target="_blank" class="btn btn-outline-success">
                    Preview
                </a>

                <button type="button" wire:click="save" class="btn btn-success">Save</button>
            </div>
        </div>
    </form>
</div>
