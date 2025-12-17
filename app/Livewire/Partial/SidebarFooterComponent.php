<?php

namespace App\Livewire\Partial;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class SidebarFooterComponent extends Component
{
    public $name, $email, $role, $image;


    protected $listeners = [
        'profilePicUpdatedEvent' => 'updateProfilePicListener'
    ];


    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->image = $user->image;
        $roles = $user->roles()->get();
        if (count($roles) > 0) {
            $this->role = $roles[0]->name;
        } else {
            $this->role = 'Pro';
        }
    }


    public function render()
    {
        return view('livewire.partial.sidebar-footer-component');
    }


    public function updateProfilePicListener()
    {
        $user = Auth::user();
        $this->image = $user->image;
    }
}
