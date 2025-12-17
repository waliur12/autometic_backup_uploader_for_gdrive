<?php

namespace App\Livewire\Partial;

use Illuminate\Support\Facades\Route;
use Livewire\Component;

class SidebarComponent extends Component
{
    public $sidebarSection;
    public $sidebarSecondaryCollapse;


    public function mount()
    {
        $this->sidebarSecondaryCollapse = session()->get('sidebar_secondary_collapse', 'on');
        $this->listenForRouteChanges();
    }


    public function render()
    {
        $this->listenForRouteChanges();
        return view('livewire.partial.sidebar-component');
    }


    public function listenForRouteChanges()
    {
        $currentRouteName = Route::current()->getName();
        if ($currentRouteName != 'livewire.update') {
            if ($currentRouteName === 'dashboard') {
                $this->sidebarSection = 'dashboard-sidebar';
            } elseif (in_array($currentRouteName, ['permission', 'role', 'user'])) {
                $this->sidebarSection = 'acl-sidebar';
            } else {
                $this->sidebarSection = 'default-sidebar';
            }
        }
        // dd($this->sidebarSection);
    }


    public function toggleSidebarSecondary()
    {
        $this->sidebarSecondaryCollapse = $this->sidebarSecondaryCollapse === 'on' ? 'off' : 'on';
        session()->put('sidebar_secondary_collapse', $this->sidebarSecondaryCollapse);
        $this->dispatch('sidebarStateChanged', $this->sidebarSecondaryCollapse);
    }
}
