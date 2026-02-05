<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;

class ManageUsers extends Component
{
    public $search = '';

    public function updateRole(int $userId, string $role): void
    {
        if (!in_array($role, ['admin', 'operator', 'client'])) {
            return;
        }

        $user = User::findOrFail($userId);
        $user->role = $role;
        $user->save();

        session()->flash('success', 'Permissão atualizada.');
    }

    public function render()
    {
        $query = User::query();
        if ($this->search !== '') {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                  ->orWhere('email', 'like', $search);
            });
        }

        return view('livewire.admin.manage-users', [
            'users' => $query->orderBy('name')->get(),
        ])->layout('layouts.admin');
    }
}
