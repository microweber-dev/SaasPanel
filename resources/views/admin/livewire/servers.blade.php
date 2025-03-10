<div>

    <div class="row">
        <div class="col-md-3 mt-2 mb-2">
            <button class="btn btn-outline-success" wire:click="$emit('openModal', 'panel::admin-new-server-modal', {})">
                <i class="fa fa-plus"></i> Add new server
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
            <th>#</th>
            <th>Name</th>
            <th>IP</th>
            <th>Type</th>
            <th>Action</th>
            </thead>
            <tbody>
            @foreach($servers as $server)
                <tr>
                    <td>{{$server->id}}</td>
                    <td>{{$server->name}}</td>
                    <td>{{$server->settings['ipAddress']}}</td>
                    <td>{{$server->type}}</td>
                    <td>
                        <button wire:click="deleteServer('{{$server->id}}')" class="btn btn-outline-danger btn-sm">
                            <i class="fa fa-times"></i> Delete
                        </button>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
