<?php

namespace App\Livewire\Superadmin\User;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    protected string $paginationTheme = 'bootstrap';
    public $paginate = '10';
    public $search = '';
    public $name, $email, $role, $password, $password_confirmation;
    public function render()
    {
        $data = User::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->orderBy('role', 'asc')->paginate($this->paginate);
        return view('livewire.superadmin.user.index', ['data' => $data, 'title' => 'Data User']);
    }

    public function create()
    {
        $this->resetValidation();
        $this->reset([
            'name',
            'email',
            'role',
            'password',
            'password_confirmation'
        ]);
    }
    public function store()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required',
            'password' => 'required|confirmed|min:10',
            'password_confirmation' => 'required',
        ], [
            'name.required' => 'Name Cant be Null',
            'email.required' => 'email Cant be Null',
            'email.email' => 'email Invalid',
            'role.required' => 'role Cant be Null',
            'password.required' => 'password Cant be Null',
            'password.min' => 'password Minimal 10 caracter',
            'password.confirmed' => 'password not same',
            'password_confirmation.required' => 'password_confirmation Cant be Null',
        ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'password' => bcrypt($this->password)
        ]);
        $this->dispatch('closeCreateModal');
    }
}