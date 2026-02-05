<?php

namespace App\Livewire\Installments;

use Livewire\Component;
use App\Models\Sale;
use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Traits\CanEditWithinTime;

class ManageInstallments extends Component
{
    use CanEditWithinTime;

    public $sale_id, $amount;

    public function pay()
    {
        $this->validate([
            'sale_id' => 'required|exists:sales,id',
            'amount' => 'required|numeric|min:1',
        ]);

        $sale = Sale::find($this->sale_id);

        if (!$sale->canEdit(Auth::user())) {
            session()->flash('error', 'Pagamento bloqueado após 60 minutos. Contacte o administrador.');
            return;
        }

        DB::transaction(function () use ($sale) {
            $sale->paid_amount += $this->amount;
            $sale->remaining_amount -= $this->amount;
            if ($sale->remaining_amount < 0) {
                $sale->remaining_amount = 0;
            }
            $sale->save();

            $account = Account::lockForUpdate()->findOrFail($sale->account_id);
            $account->balance = ($account->balance ?? 0) + $this->amount;
            $account->save();

            Transaction::create([
                'account_id' => $sale->account_id,
                'type' => 'installment',
                'amount' => $this->amount,
                'description' => 'Prestação venda #' . $sale->id,
                'created_by' => Auth::id(),
            ]);
        });

        session()->flash('success', 'Prestação registada com sucesso');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.installments.manage-installments', [
            'sales' => Sale::where('remaining_amount', '>', 0)
                ->where('created_by', Auth::id())
                ->get()
        ]);
    }
}
