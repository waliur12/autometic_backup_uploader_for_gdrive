<?php

namespace App\Livewire\ACL;

use Laratrust\Models\Permission;
use Livewire\Component;

class PermissionComponent extends Component
{
    public $permissions, $editedName, $editedDescription, $pEditId;


    public function mount()
    {
        $this->permissions = Permission::all();
        foreach ($this->permissions as $p) {
            $p['roles'] = $p->roles()->get();
        }
    }


    public function render()
    {
        return view('livewire.a-c-l.permission-component')->extends('components.layouts.app')->section('content');
    }


    public function edit($pid)
    {
        $this->resetValidation();
        $pEdit = Permission::findOrFail($pid);
        $this->pEditId = $pid;
        $this->editedName = $pEdit->display_name;
        $this->editedDescription = $pEdit->description;
        $this->dispatch('edit_modal_show');
    }


    public function update()
    {
        $this->validate([
            'editedName' => 'required|string|min:1|max:191',
            'editedDescription' => 'required|string|min:1|max:191',
        ]);
        $p = Permission::findOrFail($this->pEditId);
        $p->display_name = $this->editedName;
        $p->description = $this->editedDescription;
        $p->update();
        $this->permissions = Permission::all();
        $this->dispatch('edit_modal_hide');
        $this->dispatch('successToaster', message: 'The Permission has been updated successfully.');
    }
}
