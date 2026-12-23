<div>
    <div id="js-error-modal">
        <div class="modal-body text-center">

            <div>
                <i class="mdi mdi-close" style="font-size:92px;color: #3dc47e;"></i>
            </div>
            <div>
                <h5 class="text-danger">{{$title}}</h5>
            </div>
            <p>
                {!! $message !!}
            </p>
            <button type="button" class="btn btn-outline-danger" wire:click="$emit('closeModal', true)">Ok</button>
        </div>
    </div>
</div>
