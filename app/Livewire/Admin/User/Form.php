<?php

namespace App\Livewire\Admin\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class Form extends Component
{
    use WithFileUploads;

    public $user;
    public $isEdit = false;

    public $name;
    public $username;
    public $email;
    public $role;
    public $status = true;
    public $password;
    public $password_confirmation;
    public $avatar;
    public $avatarUrl;

    public function mount($id = null)
    {
        if ($id) {
            $this->isEdit = true;
            $this->user = User::findOrFail($id);
            $this->name = $this->user->name;
            $this->username = $this->user->username;
            $this->email = $this->user->email;
            $this->role = $this->user->role;
            $this->status = (bool) $this->user->status;
            $this->avatarUrl = $this->user->avatarUrl();
        }
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($this->user->id ?? null)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user->id ?? null)],
            'role' => 'required|string',
            'status' => 'required|boolean',
            'avatar' => 'nullable|image|max:1024',
        ];

        if (!$this->isEdit) {
            $rules['password'] = 'required|string|min:8|confirmed';
        } else {
            $rules['password'] = 'nullable|string|min:8|confirmed';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'role' => $this->role,
            'status' => $this->status,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        if ($this->avatar) {
            $data['avatar'] = $this->avatar->store('avatars', 'public');
        }

        if ($this->isEdit) {
            $this->user->update($data);
            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Berhasil!',
                'detail' => 'Pengguna berhasil diperbarui.'
            ]);
        } else {
            User::create($data);
            session()->flash('alert', [
                'type' => 'success',
                'message' => 'Berhasil!',
                'detail' => 'Pengguna berhasil ditambahkan.'
            ]);
        }

        return redirect()->route('admin.user.index');
    }

    public function render()
    {
        return view('livewire.admin.user.form');
    }
}
