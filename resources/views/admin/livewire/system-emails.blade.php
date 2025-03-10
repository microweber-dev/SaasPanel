<div>
    <br />
    <div class="table-responsive">
    <table class="table">
        <tr>
            <td>
                Name
            </td>
            <td>
                Actions
            </td>
        </tr>

    @foreach($notificationClasses as $notification)

        <tr>
            <td>
                {{ $notification['name'] }}
            </td>
            <td>
                <button class="btn btn-outline-primary"
                        wire:click="$emit('openModal', 'panel::admin-system-email-edit-modal', {className: '{{ $notification['class'] }}'})"
                      >
                    Edit
                </button>
            </td>
        </tr>


    @endforeach

    </table>
    </div>
</div>
