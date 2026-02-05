<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\ProductRequest;

class ProductRequests extends Component
{
    public $statusFilter = 'all';

    public function approve(int $id): void
    {
        $this->updateStatus($id, 'contacted');
    }

    public function reject(int $id): void
    {
        $this->updateStatus($id, 'closed');
    }

    public function updateStatus(int $id, string $status): void
    {
        $allowed = ['new', 'contacted', 'closed'];
        if (!in_array($status, $allowed)) {
            return;
        }

        $request = ProductRequest::findOrFail($id);
        $request->status = $status;
        $request->save();
    }

    public function render()
    {
        $query = ProductRequest::with(['product', 'user'])->latest();
        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        return view('livewire.admin.product-requests', [
            'requests' => $query->get(),
        ])->layout('layouts.admin');
    }
}
