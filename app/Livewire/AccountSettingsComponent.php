<?php

namespace App\Livewire;

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};
use Livewire\{Component, WithFileUploads};
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AccountSettingsComponent extends Component
{
    use WithFileUploads;

    public $oldPassword, $password, $confirmPassword, $image;
    public $imageUploadID = 99;


    public function render()
    {
        return view('livewire.account-settings-component')->extends('components.layouts.app')->section('content');
    }


    public function passwordUpdate()
    {
        $this->validate([
            'oldPassword' => 'required',
            'password' => 'required',
            'confirmPassword' => 'required',
        ]);
        if (Hash::check($this->oldPassword, Auth::user()->password)) {
            if ($this->password == $this->confirmPassword) {
                $u = Auth::user();
                $u->password = bcrypt($this->password);
                $u->update();
                $this->reset('oldPassword', 'password', 'confirmPassword');
                $this->dispatch('successToaster', message: 'Your password has been changed successfully');
            } else {
                $this->reset('oldPassword', 'password', 'confirmPassword');
                $this->dispatch('errorToaster', message: 'Password and confirmed password do not match.');
            }
        } else {
            $this->reset('oldPassword', 'password', 'confirmPassword');
            $this->dispatch('errorToaster', message: 'Yor old password does not match.');
        }
    }


    public function imageUpdate()
    {
        $this->validate([
            'image' => 'required|image',
        ]);
        $u = Auth::user();
        if ($u->image && file_exists($u->image)) {
            unlink($u->image);
        }
        $name = substr(uniqid(rand(), true), 8, 8) . time() . '.' . $this->image->getClientOriginalExtension();
        $save_path = 'uploads/profile_pic/';
        if (!file_exists($save_path)) {
            mkdir($save_path, 666, true);
        }
        // Intervention Image 3 using Gd Driver
        $manager = new ImageManager(new Driver());
        $image = $manager->read($this->image);
        $image->scale(300, 300);
        $image->save($save_path . $name);
        $u->image = $save_path . $name;
        $u->save();
        $this->dispatch('profilePicUpdatedEvent');
        $this->reset('image');
        $this->imageUploadID++;
        $this->dispatch('successToaster', message: 'Your profile pic has been updated successfully successfully.');
    }

}
