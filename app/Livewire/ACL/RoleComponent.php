<?php

namespace App\Livewire\ACL;

use Livewire\Component;
use App\Models\{Permission, Role, User};
use Illuminate\Support\Facades\DB;

class RoleComponent extends Component
{
    public $allRoles, $allPermissions, $name, $description, $editedName, $editedDescription, $rEditId;
    public $assignedPermissions = [];
    public $assignedEditedPermissions = [];


    public function mount()
    {
        $this->allRoles = Role::where('id', '>', 3)->get();
        foreach ($this->allRoles as $r) {
            $r['permissions'] = $r->permissions()->get();
            $r['users'] = $r->users()->get();
        }
        $this->allPermissions = Permission::all();
    }


    public function render()
    {
        return view('livewire.a-c-l.role-component')->extends('components.layouts.app')->section('content');
    }


    public function create()
    {
        $this->resetValidation();
        $this->dispatch('create_modal_show');
    }


    public function store()
    {
        $this->validate([
            'name' => 'required|string|min:1|max:50|unique:roles,name',
            'description' => 'required|string|min:1|max:191',
            'assignedPermissions' => 'required',
        ]);
        DB::beginTransaction();
        try {
            $r = new Role;
            $r->name = $this->name;
            $r->description = $this->description;
            $r->save();
            foreach ($this->assignedPermissions as $m) {
                $r->givePermission($m);
            }
            DB::commit();
            $r['permissions'] = $r->permissions()->get();
            $r['users'] = $r->users()->get();
            $this->allRoles->push($r);
            $this->dispatch('create_modal_hide');
            $this->reset('name', 'description', 'assignedPermissions');
            $this->dispatch('successToaster', message: 'The role has been created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            $this->dispatch('create_modal_hide');
            $this->reset('name', 'description', 'assignedPermissions');
            $this->dispatch('errorToaster', message: 'Something went wrong :(');
        }
    }


    public function edit($id)
    {
        abort_unless($id > 3, 403);
        $this->resetValidation();
        $this->rEditId = $id;
        $rEdit = Role::findOrFail($id);
        $this->editedName = $rEdit->name;
        $this->editedDescription = $rEdit->description;
        $pEdits = $rEdit->permissions()->select('id')->get();
        $this->reset('assignedEditedPermissions');
        foreach ($pEdits as $p) {
            $this->assignedEditedPermissions[] = "$p->id";
        }
        $this->dispatch('edit_modal_show');
    }


    public function update()
    {
        $this->validate([
            'editedName' => 'required|string|min:3|max:50|unique:mysql.roles,name,' . $this->rEditId . ',id',
            'editedDescription' => 'required|string|min:3|max:191',
            'assignedEditedPermissions' => 'required',
        ]);
        DB::beginTransaction();
        try {
            $r = Role::findOrFail($this->rEditId);
            $r->name = $this->editedName;
            $r->description = $this->editedDescription;
            $r->update();
            $r->syncPermissions($this->assignedEditedPermissions);
            DB::commit();
            $this->allRoles = Role::where('id', '>', 3)->get();
            foreach ($this->allRoles as $r) {
                $r['permissions'] = $r->permissions()->get();
                $r['users'] = $r->users()->get();
            }
            $this->dispatch('edit_modal_hide');
            $this->dispatch('successToaster', message: 'The role has been updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            $this->dispatch('edit_modal_hide');
            $this->dispatch('errorToaster', message: 'Something went wrong :(');
        }
    }


    public function delete($id)
    {
        $role = Role::findOrFail($id);
        $users = User::whereHasRole($role->name)->get();
        if (count($users) > 0) {
            $this->dispatch('warningToaster', message: 'The Role has assigned users. Cannot delete !');
        } else {
            $role->delete();
            $this->allRoles = $this->allRoles->except($id);
            $this->dispatch('successToaster', message: 'The Role has been deleted successfully.');
        }
    }
}
