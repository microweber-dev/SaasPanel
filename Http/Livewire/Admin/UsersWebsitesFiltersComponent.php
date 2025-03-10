<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use Livewire\Component;

class UsersWebsitesFiltersComponent extends Component
{
    public $page;
    public $paginationLimit;
    public $filters = [];

    public $listeners = [
        'setFilterToUsersWebsites'=>'setFilter',
        'autoCompleteSelectItem'=>'setFilter',
        'hideFilterItem'=>'hideFilter'
    ];

    protected $queryString = ['filters', 'showFilters', 'page'];

    public $showFilters = [];

    public function refreshOrdersTable()
    {
        $this->emit('autocompleteRefresh');
        $this->emit('setFiltersToUsersWebsites', [
            'page' => 1,
            'filters' => $this->filters
        ]);
    }

    public function clearFilters()
    {
        $this->filters = [];
        $this->refreshOrdersTable();
    }

    public function updatedFilters()
    {
        $this->refreshOrdersTable();
    }

    public function updatedShowFilters($value)
    {
        $this->showFilters = array_filter($this->showFilters);
        if (!empty($this->showFilters)) {
            foreach ($this->showFilters as $filterKey=>$filterValue) {
                session()->flash('showFilter' . ucfirst($filterKey), '1');
            }
        }
    }

    public function render()
    {
        return view('panel::admin.livewire.users-websites-filters');
    }

    public function removeFilter($key)
    {
        unset($this->filters[$key]);
        $this->refreshOrdersTable();
    }

    public function setFilter($key, $value)
    {
        $this->filters[$key] = $value;
        $this->refreshOrdersTable();
    }

    public function hideFilter($key)
    {
        if (isset($this->showFilters[$key])) {
            unset($this->showFilters[$key]);
        }
        if (isset($this->filters[$key])) {
            unset($this->filters[$key]);
        }
    }

    public function orderBy($value)
    {
        $this->filters['orderBy'] = $value;
        $this->refreshOrdersTable();
    }

}

