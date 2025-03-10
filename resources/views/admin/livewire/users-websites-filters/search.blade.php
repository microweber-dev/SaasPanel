<div class="d-flex gap-2 keyword-blade-filters-menu input-icon col-xl-12 col-lg-5 col ms-auto">

    <input type="text" wire:model.debounce.500ms="filters.keyword" placeholder="<?php _e("Search by keyword"); ?>..." class="form-control" autocomplete="off">

    <div>
        <button type="button" class="btn btn-outline-info" data-bs-toggle="dropdown" aria-expanded="false" ><!-- Download SVG icon from http://tabler-icons.io/i/adjustments -->
            <svg xmlns="http://www.w3.org/2000/svg" data-bs-toggle="tooltip" aria-label="Search settings" data-bs-original-title="Search settings" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"></path><path d="M4 10a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path><path d="M6 4v4"></path><path d="M6 12v8"></path><path d="M10 16a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path><path d="M12 4v10"></path><path d="M12 18v2"></path><path d="M16 7a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"></path><path d="M18 4v1"></path><path d="M18 9v11"></path></svg>
            Filters
        </button>
        <div class="dropdown-menu p-3">

            <label class="dropdown-item"><input type="checkbox" wire:model="filters.isDemo"> Demo Users</label>
            <label class="dropdown-item"><input type="checkbox" wire:model="filters.withoutWebsites"> Users without websites</label>

<!--            <label class="dropdown-item"><input type="checkbox" wire:model="showFilters.isPublished"> Published</label>-->
            <label class="dropdown-item"><input type="checkbox" wire:model="showFilters.isPaid"> Payment Status</label>
            <label class="dropdown-item"><input type="checkbox" wire:model="showFilters.userId"> Owner </label>

            <h6 class="dropdown-header">Date</h6>
            <label class="dropdown-item">
                <input type="checkbox" wire:model="showFilters.createdAt"> Created at
            </label>
            <label class="dropdown-item">
                <input type="checkbox" wire:model="showFilters.dateBetween"> Date Range
            </label>
        </div>
    </div>

</div>


