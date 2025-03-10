<div>
    <div id="js-error-modal">
        <div class="modal-body text-center">

            <div>
                <i class="fa fa-times" style="font-size:92px;color: #ff4f52;"></i>
            </div>
            <div>
                <h5 class="text-danger">{{$title}}</h5>
            </div>
            <p>
                {{$message}}
            </p>
            <button type="button" class="btn btn-outline-danger" wire:click="close()">Ok</button>
        </div>
    </div>
</div>
