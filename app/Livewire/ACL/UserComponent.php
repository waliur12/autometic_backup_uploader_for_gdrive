<?php

namespace App\Livewire\ACL;

use Livewire\Component;
use App\Models\{Role, User};
use Illuminate\Support\Facades\DB;

class UserComponent extends Component
{
    public $allUsers, $allRoles, $name, $email, $uEditId, $editedName, $editedEmail;
    public $assignedRoles = [];
    public $assignedEditedRoles = [];


    public function mount()
    {
        $this->allUsers = User::where('id', '>', 6)->get();
        foreach ($this->allUsers as $u) {
            $u['roles'] = $u->roles()->get();
        }
        $this->allRoles = Role::where('id', '>', 3)->get();
    }


    public function render()
    {
        return view('livewire.a-c-l.user-component')->extends('components.layouts.app')->section('content');
    }


    public function create()
    {
        $this->resetValidation();
        $this->dispatch('create_modal_show');
    }


    public function store()
    {
        $this->validate([
            'name' => 'required|string|min:1|max:191',
            'email' => 'required|email|min:1|max:191|unique:mysql.users,email',
            'assignedRoles' => 'required',
        ]);
        DB::beginTransaction();
        try {
            $u = new User;
            $u->name = $this->name;
            $u->email = $this->email;
            $u->password = bcrypt('123456789');
            $u->save();
            foreach ($this->assignedRoles as $m) {
                $u->addRole($m);
            }
            DB::commit();
            $u['roles'] = $u->roles()->get();
            $this->allUsers->push($u);
            $this->dispatch('create_modal_hide');
            $this->reset('name', 'email', 'assignedRoles');
            $this->dispatch('successToaster', message: 'The user has been created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            $this->dispatch('create_modal_hide');
            $this->reset('name', 'email', 'assignedRoles');
            $this->dispatch('errorToaster', message: 'Something went wrong :(');
        }
    }


    public function edit($id)
    {
        abort_unless($id > 6, 403);
        $this->resetValidation();
        $this->uEditId = $id;
        $uEdit = User::findOrFail($id);
        $this->editedName = $uEdit->name;
        $this->editedEmail = $uEdit->email;
        $rEdits = $uEdit->roles()->get();
        $this->reset('assignedEditedRoles');
        foreach ($rEdits as $r) {
            $this->assignedEditedRoles[] = "$r->id";
        }
        $this->dispatch('edit_modal_show');
    }


    public function update()
    {
        $this->validate([
            'editedName' => 'required',
            'editedEmail' => 'required|email|unique:mysql.users,email,'.$this->uEditId.',id',
        ]);
        DB::beginTransaction();
        try {
            $u = User::findOrFail($this->uEditId);
            $u->name = $this->editedName;
            $u->email = $this->editedEmail;
            $u->update();
            $u->syncRoles($this->assignedEditedRoles);
            DB::commit();
            $this->allUsers = User::where('id', '>', 6)->get();
            foreach ($this->allUsers as $u) {
                $u['roles'] = $u->roles()->get();
            }
            $this->dispatch('edit_modal_hide');
            $this->dispatch('successToaster', message: 'The user has been updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            $this->dispatch('edit_modal_hide');
            $this->dispatch('errorToaster', message: 'Something went wrong :(');
        }
    }


    public function statusChange($id, $state)
    {
        abort_unless(($id > 6 || $state == '0' || $state == '1'), 403);
        $u = User::findOrFail($id);
        if ($state == '1') {
            $u->is_active = 1;
        } else {
            $u->is_active = 0;
        }
        $u->update();
        $this->allUsers = User::where('id', '>', 6)->get();
        foreach ($this->allUsers as $u) {
            $u['roles'] = $u->roles()->get();
        }
        $this->dispatch('successToaster', message: "Status of $u->name has been changed.");
    }
}
