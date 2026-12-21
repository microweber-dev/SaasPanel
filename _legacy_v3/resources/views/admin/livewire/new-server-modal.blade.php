<div>
    <style>
        .well {
            border: 1px solid #bfbfbf;
            border-radius: 4px;
            padding: 15px;
            background: #f0f0f0;
        }
    </style>
    <form>
        <div class="modal-header">
            <h5 class="modal-title">Add new server</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>
        <div class="modal-body">
            <div class="mt-2">
                Type <br/>
               <select wire:model="type" required="required" class="form-control">
                   <option value="">Select Provider</option>
                   <option value="phyre">Phyre</option>
                   <option value="whmcs">WHMCS</option>
                   <option value="plesk">Plesk</option>
                   <option value="cpanel">cPanel</option>
               </select>
            </div>
            <div>
                Name <br/>
                <input type="text" required="required" class="form-control" wire:model="name">
            </div>
            <div class="mt-2">

                @if($this->type == 'phyre' || $this->type == 'whmcs' || $this->type == 'plesk' || $this->type == 'cpanel')
                    <div class="well">
                        <div>
                            Endpoint URL <br/>
                            <input type="text" class="form-control" wire:model="provider.endpoint">
                        </div>
                        <div>
                            Ip Address <br/>
                            <input type="text" class="form-control" wire:model="provider.ipAddress">
                        </div>
                        <div>
                            Username <br/>
                            <input type="text" class="form-control" wire:model="provider.username">
                        </div>
                        <div>
                            Password <br/>
                            <input type="text" class="form-control" wire:model="provider.password">
                        </div>
                        <div class="mt-2">
                            @if($this->connectionMessage)
                                @if(isset($this->connectionMessage['success']))
                                    <div class="text-success">{{$this->connectionMessage['success']}}</div>
                                @endif
                                @if(isset($this->connectionMessage['error']))
                                    <div class="text-danger">{{$this->connectionMessage['error']}}</div>
                                @endif
                            @endif
                            <button type="button" wire:click="testConnection" class="btn btn-outline-success">Test Connection</button>
                        </div>
                    </div>
                @endif

            </div>
        </div>
        <div class="modal-footer">
            <button type="button" wire:click="save" class="btn btn-primary">Save</button>
        </div>
    </form>
</div>
