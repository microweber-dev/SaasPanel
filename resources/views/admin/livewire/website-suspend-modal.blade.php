<div>
    <div id="js-website-change-package-modal">
        <div class="modal-header">
            <h5 class="modal-title">Suspend website</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>
        <div class="modal-body">
        <div class="container">

            <div class="alert alert-warning">
                <strong>Warning!</strong> This will suspend the website and all its services.
            </div>

            <div>
                <h3>
                    Are you sure you want to suspend the website?
                </h3>
            </div>

            <br />
          <div class="d-flex gap-3">
              <button type="button" wire:click="$emit('closeModal')" class="btn btn-outline-info">
                  Cancel
              </button>
              <button type="button" wire:click="confirm" class="btn btn-success">
                  Suspend
              </button>
          </div>
            <br />
            <br />

        </div>
        </div>
    </div>
</div>
