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
        $previous = $user->role;
        $user->role = $role;
        $user->save();

        // flash a friendly message for the admin
        session()->flash('success', 'Permissão atualizada.');

        // if the user was promoted to operator, notify them by email
        if ($previous !== 'operator' && $role === 'operator') {
            try {
                $user->notify(new \App\Notifications\RoleChanged('operator'));
            } catch (\Exception $e) {
                // keep silent on notification failures, but log if needed
                logger()->error('Failed to notify user of role change: ' . $e->getMessage());
            }
        }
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
