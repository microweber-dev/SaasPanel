<div>
    <div id="js-success-modal">

        <div class="modal-body text-center">

            <div>
                <i class="fa fa-check" style="font-size:92px;color: #3dc47e;"></i>
            </div>
            <div>
                <h5 class="text-success">{{$title}}</h5>
            </div>
            <p>
                {{$message}}
            </p>
            <button type="button" class="btn btn-outline-success" wire:click="close()">Ok</button>
        </div>
    </div>
</div>
