<div class="col-md-12">

    <div class="col-md-4">
        @include('panel::admin.livewire.users-websites-filters.search')
    </div>

    <div class="d-flex flex-wrap mt-3 mb-3">

        @if(isset($showFilters['isDemo']) && $showFilters['isDemo'])
            @include('panel::admin.livewire.users-websites-filters.is_demo')
        @endif

        @if(isset($showFilters['isPublished']) && $showFilters['isPublished'])
            @include('panel::admin.livewire.users-websites-filters.is_published')
        @endif

        @if(isset($showFilters['orderStatus']) && $showFilters['orderStatus'])
            @include('order::admin.orders.livewire.table-filters.order_status')
        @endif

        @if(isset($showFilters['isPaid']) && $showFilters['isPaid'])
            @include('order::admin.orders.livewire.table-filters.payment_status')
        @endif

        @if(isset($showFilters['userId']) && $showFilters['userId'])
            @include('order::admin.orders.livewire.table-filters.user')
        @endif

        @if(isset($showFilters['createdAt']) && $showFilters['createdAt'])
            @include('content::admin.content.livewire.table-filters.createdAt')
        @endif

        @if(isset($showFilters['dateBetween']) && $showFilters['dateBetween'])
            @include('content::admin.content.livewire.table-filters.dateBetween')
        @endif
    </div>

    @livewire('panel::admin-users-websites', ['filters'=>$filters])

</div>
