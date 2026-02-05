<?php

namespace App\Livewire\Products;

use Livewire\Component;
use App\Models\Product;
use App\Models\Account;
use App\Models\ExchangeRate;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class ManageProducts extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public $name;
    public $imei;
    public $image_url;
    public $ebay_item_id;
    public $purchase_price_usd;
    public $transport_usd = 0;
    public $exchange_rate;
    public $customs_fee = 0;
    public $other_costs = 0;
    public $card_purchase_fee_kz = 0;
    public $card_load_fee_kz = 0;
    public $bank_fees_kz = 0;
    public $vat_kz = 0;
    public $sale_price_kz;
    public $public_price_kz;
    public $operator_profit_percent = 0;
    public $account_id;

    public $editingId = null;
    public $isAdminMode = false;
    public $activeTab = 'stock';

    public $search = '';
    public $statusFilter = 'stock';
    public $mineOnly = false;
    public $perPage = 10;

    public function mount(): void
    {
        $this->isAdminMode = Auth::user()?->isAdmin() ?? false;
        $latestRate = ExchangeRate::latest('id')->value('rate');
        if ($latestRate) {
            $this->exchange_rate = $latestRate;
        }
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedMineOnly(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function save(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'imei' => 'nullable|string|max:255|unique:products,imei',
            'image_url' => 'nullable|url|max:2048',
            'ebay_item_id' => 'nullable|string|max:50',
            'purchase_price_usd' => 'required|numeric|min:0',
            'transport_usd' => 'nullable|numeric|min:0',
            'exchange_rate' => 'required|numeric|min:0',
            'card_purchase_fee_kz' => 'nullable|numeric|min:0',
            'card_load_fee_kz' => 'nullable|numeric|min:0',
            'bank_fees_kz' => 'nullable|numeric|min:0',
            'vat_kz' => 'nullable|numeric|min:0',
            'customs_fee' => 'nullable|numeric|min:0',
            'other_costs' => 'nullable|numeric|min:0',
            'sale_price_kz' => 'nullable|numeric|min:0',
            'public_price_kz' => 'nullable|numeric|min:0',
            'operator_profit_percent' => 'nullable|numeric|min:0|max:100',
            'account_id' => 'required|exists:accounts,id',
        ]);

        if (!$this->ebay_item_id) {
            $this->ebay_item_id = $this->extractEbayItemIdFromUrl($this->image_url);
        }

        if (!$this->image_url && $this->ebay_item_id) {
            $this->fetchEbayImageSilently();
        }

        if ($this->image_url && str_contains($this->image_url, "ebay")) {
            $local = $this->storeImageLocally($this->image_url);
            if ($local) {
                $this->image_url = $local;
            }
        }

        $usdTotal = (float) $this->purchase_price_usd + (float) ($this->transport_usd ?? 0);
        $purchaseKz = $usdTotal * (float) $this->exchange_rate;
        $total = $purchaseKz
            + (float) ($this->card_purchase_fee_kz ?? 0)
            + (float) ($this->card_load_fee_kz ?? 0)
            + (float) ($this->bank_fees_kz ?? 0)
            + (float) ($this->vat_kz ?? 0)
            + (float) ($this->customs_fee ?? 0)
            + (float) ($this->other_costs ?? 0);

        DB::transaction(function () use ($purchaseKz, $total) {
            $product = Product::create([
                'name' => $this->name,
                'imei' => $this->imei ?: null,
                'image_url' => $this->image_url ?: null,
                'ebay_item_id' => $this->ebay_item_id ?: null,
                'purchase_price_usd' => $this->purchase_price_usd,
                'transport_usd' => $this->transport_usd ?? 0,
                'exchange_rate' => $this->exchange_rate,
                'purchase_price_kz' => $purchaseKz,
                'card_fee' => 0,
                'card_purchase_fee_kz' => $this->card_purchase_fee_kz ?? 0,
                'card_load_fee_kz' => $this->card_load_fee_kz ?? 0,
                'bank_fees_kz' => $this->bank_fees_kz ?? 0,
                'vat_kz' => $this->vat_kz ?? 0,
                'customs_fee' => $this->customs_fee ?? 0,
                'other_costs' => $this->other_costs ?? 0,
                'total_cost' => $total,
                'sale_price_kz' => $this->sale_price_kz ?? null,
                'operator_profit_percent' => $this->isAdminMode ? ($this->operator_profit_percent ?? 0) : 0,
                'status' => 'stock',
                'account_id' => $this->account_id,
                'created_by' => Auth::id(),
            ]);

            $account = Account::lockForUpdate()->findOrFail($this->account_id);
            $account->balance = ($account->balance ?? 0) - $total;
            $account->save();

            Transaction::create([
                'account_id' => $this->account_id,
                'type' => 'purchase',
                'amount' => $total,
                'description' => 'Compra de produto #' . $product->id,
                'created_by' => Auth::id(),
            ]);
        });

        session()->flash('success', 'Produto registado com sucesso.');
        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $product = Product::findOrFail($id);

        if (!$this->isAdminMode && $product->created_by !== Auth::id()) {
            session()->flash('error', 'Contacte o administrador.');
            return;
        }

        if (!$this->isAdminMode && !$product->canEdit(Auth::user())) {
            session()->flash('error', 'Edição bloqueada após 60 minutos. Contacte o administrador.');
            return;
        }

        if ($product->status !== 'stock') {
            session()->flash('error', 'Apenas produtos em stock podem ser editados.');
            return;
        }

        $this->editingId = $product->id;
        $this->name = $product->name;
        $this->imei = $product->imei;
        $this->image_url = $product->image_url;
        $this->ebay_item_id = $product->ebay_item_id;
        $this->purchase_price_usd = $product->purchase_price_usd;
        $this->transport_usd = $product->transport_usd;
        $this->exchange_rate = $product->exchange_rate;
        $this->card_purchase_fee_kz = $product->card_purchase_fee_kz;
        $this->card_load_fee_kz = $product->card_load_fee_kz;
        $this->bank_fees_kz = $product->bank_fees_kz;
        $this->vat_kz = $product->vat_kz;
        $this->customs_fee = $product->customs_fee;
        $this->other_costs = $product->other_costs;
        $this->sale_price_kz = $product->sale_price_kz;
        $this->public_price_kz = $product->public_price_kz;
        $this->operator_profit_percent = $product->operator_profit_percent ?? 0;
        $this->account_id = $product->account_id;
        $this->activeTab = 'create';
    }

    public function update(): void
    {
        if (!$this->editingId) {
            return;
        }

        $product = Product::lockForUpdate()->findOrFail($this->editingId);

        if (!$this->isAdminMode && $product->created_by !== Auth::id()) {
            session()->flash('error', 'Contacte o administrador.');
            return;
        }

        if (!$this->isAdminMode && !$product->canEdit(Auth::user())) {
            session()->flash('error', 'Edição bloqueada após 60 minutos. Contacte o administrador.');
            return;
        }

        if ($product->status !== 'stock') {
            session()->flash('error', 'Apenas produtos em stock podem ser editados.');
            return;
        }

        $this->validate([
            'name' => 'required|string|max:255',
            'imei' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('products', 'imei')->ignore($product->id),
            ],
            'image_url' => 'nullable|url|max:2048',
            'ebay_item_id' => 'nullable|string|max:50',
            'purchase_price_usd' => 'required|numeric|min:0',
            'transport_usd' => 'nullable|numeric|min:0',
            'exchange_rate' => 'required|numeric|min:0',
            'card_purchase_fee_kz' => 'nullable|numeric|min:0',
            'card_load_fee_kz' => 'nullable|numeric|min:0',
            'bank_fees_kz' => 'nullable|numeric|min:0',
            'vat_kz' => 'nullable|numeric|min:0',
            'customs_fee' => 'nullable|numeric|min:0',
            'other_costs' => 'nullable|numeric|min:0',
            'sale_price_kz' => 'nullable|numeric|min:0',
            'public_price_kz' => 'nullable|numeric|min:0',
            'operator_profit_percent' => 'nullable|numeric|min:0|max:100',
            'account_id' => 'required|exists:accounts,id',
        ]);

        if (!$this->ebay_item_id) {
            $this->ebay_item_id = $this->extractEbayItemIdFromUrl($this->image_url);
        }

        if (!$this->image_url && $this->ebay_item_id) {
            $this->fetchEbayImageSilently();
        }

        if ($this->image_url && str_contains($this->image_url, "ebay")) {
            $local = $this->storeImageLocally($this->image_url);
            if ($local) {
                $this->image_url = $local;
            }
        }

        $usdTotal = (float) $this->purchase_price_usd + (float) ($this->transport_usd ?? 0);
        $purchaseKz = $usdTotal * (float) $this->exchange_rate;
        $newTotal = $purchaseKz
            + (float) ($this->card_purchase_fee_kz ?? 0)
            + (float) ($this->card_load_fee_kz ?? 0)
            + (float) ($this->bank_fees_kz ?? 0)
            + (float) ($this->vat_kz ?? 0)
            + (float) ($this->customs_fee ?? 0)
            + (float) ($this->other_costs ?? 0);

        DB::transaction(function () use ($product, $purchaseKz, $newTotal) {
            $oldTotal = (float) $product->total_cost;
            $oldAccountId = (int) $product->account_id;
            $newAccountId = (int) $this->account_id;

            $product->update([
                'name' => $this->name,
                'imei' => $this->imei ?: null,
                'image_url' => $this->image_url ?: null,
                'ebay_item_id' => $this->ebay_item_id ?: null,
                'purchase_price_usd' => $this->purchase_price_usd,
                'transport_usd' => $this->transport_usd ?? 0,
                'exchange_rate' => $this->exchange_rate,
                'purchase_price_kz' => $purchaseKz,
                'card_purchase_fee_kz' => $this->card_purchase_fee_kz ?? 0,
                'card_load_fee_kz' => $this->card_load_fee_kz ?? 0,
                'bank_fees_kz' => $this->bank_fees_kz ?? 0,
                'vat_kz' => $this->vat_kz ?? 0,
                'customs_fee' => $this->customs_fee ?? 0,
                'other_costs' => $this->other_costs ?? 0,
                'total_cost' => $newTotal,
                'sale_price_kz' => $this->sale_price_kz ?? null,
                'public_price_kz' => $this->public_price_kz ?? null,
                'account_id' => $this->account_id,
                'operator_profit_percent' => $this->isAdminMode
                    ? ($this->operator_profit_percent ?? 0)
                    : $product->operator_profit_percent,
            ]);

            if ($oldAccountId === $newAccountId) {
                $delta = $oldTotal - $newTotal;
                if ($delta != 0) {
                    $account = Account::lockForUpdate()->findOrFail($newAccountId);
                    $account->balance = ($account->balance ?? 0) + $delta;
                    $account->save();

                    Transaction::create([
                        'account_id' => $newAccountId,
                        'type' => 'adjustment',
                        'amount' => $delta,
                        'description' => 'Ajuste compra produto #' . $product->id,
                        'created_by' => Auth::id(),
                    ]);
                }
            } else {
                $oldAccount = Account::lockForUpdate()->findOrFail($oldAccountId);
                $oldAccount->balance = ($oldAccount->balance ?? 0) + $oldTotal;
                $oldAccount->save();

                $newAccount = Account::lockForUpdate()->findOrFail($newAccountId);
                $newAccount->balance = ($newAccount->balance ?? 0) - $newTotal;
                $newAccount->save();

                Transaction::create([
                    'account_id' => $oldAccountId,
                    'type' => 'adjustment',
                    'amount' => $oldTotal,
                    'description' => 'Estorno compra produto #' . $product->id,
                    'created_by' => Auth::id(),
                ]);

                Transaction::create([
                    'account_id' => $newAccountId,
                    'type' => 'adjustment',
                    'amount' => -$newTotal,
                    'description' => 'Ajuste compra produto #' . $product->id,
                    'created_by' => Auth::id(),
                ]);
            }
        });

        session()->flash('success', 'Produto atualizado com sucesso.');
        $this->resetForm();
    }

    public function fetchEbayImage(): void
    {
        if (!$this->ebay_item_id) {
            $this->ebay_item_id = $this->extractEbayItemIdFromUrl($this->image_url);
        }

        if (!$this->ebay_item_id) {
            session()->flash('error', 'Informe o ID do item da eBay ou cole a URL.');
            return;
        }

        $appId = config('services.ebay.app_id');
        if (!$appId) {
            session()->flash('error', 'Configure EBAY_APP_ID no .env.');
            return;
        }

        $response = Http::get('https://open.api.ebay.com/shopping', [
            'callname' => 'GetSingleItem',
            'responseencoding' => 'JSON',
            'appid' => $appId,
            'siteid' => 0,
            'version' => 967,
            'ItemID' => $this->ebay_item_id,
            'IncludeSelector' => 'Pictures',
        ]);

        if (!$response->ok()) {
            session()->flash('error', 'Falha ao consultar a eBay.');
            return;
        }

        $data = $response->json();
        $url = $data['Item']['PictureURL'][0] ?? $data['Item']['GalleryURL'] ?? null;
        if (!$url) {
            session()->flash('error', 'Imagem n?o encontrada para este item.');
            return;
        }

        $local = $this->storeImageLocally($url);
        $this->image_url = $local ?: $url;
        session()->flash('success', 'Imagem da eBay carregada.');
    }

    private function extractEbayItemIdFromUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }
        $patterns = [
            '/\/itm\/\d+(?:\?.*)?$/i',
        ];

        if (preg_match('/\/itm\/(?:[^\/]+\/)?(\d+)/i', $url, $m)) {
            return $m[1];
        }

        if (preg_match('/item\/(\d+)/i', $url, $m)) {
            return $m[1];
        }

        return null;
    }

    private function storeImageLocally(string $url): ?string
    {
        try {
            $response = Http::get($url);
            if (!$response->ok()) {
                return null;
            }
            $ext = 'jpg';
            if (preg_match('/\.(jpe?g|png|webp)/i', $url, $m)) {
                $ext = strtolower($m[1]);
            }
            $filename = 'products/' . Str::uuid()->toString() . '.' . $ext;
            $dir = public_path('images/products');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $full = public_path('images/' . $filename);
            file_put_contents($full, $response->body());
            return asset('images/' . $filename);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function fetchEbayImageSilently(): bool
    {
        if (!$this->ebay_item_id) {
            return false;
        }

        $appId = config('services.ebay.app_id');
        if (!$appId) {
            return false;
        }

        $response = Http::get('https://open.api.ebay.com/shopping', [
            'callname' => 'GetSingleItem',
            'responseencoding' => 'JSON',
            'appid' => $appId,
            'siteid' => 0,
            'version' => 967,
            'ItemID' => $this->ebay_item_id,
            'IncludeSelector' => 'Pictures',
        ]);

        if (!$response->ok()) {
            return false;
        }

        $data = $response->json();
        $url = $data['Item']['PictureURL'][0] ?? $data['Item']['GalleryURL'] ?? null;
        if (!$url) {
            return false;
        }

        $local = $this->storeImageLocally($url);
        $this->image_url = $local ?: $url;
        return true;
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset([
            'name',
            'imei',
            'image_url',
            'ebay_item_id',
            'purchase_price_usd',
            'transport_usd',
            'exchange_rate',
            'card_purchase_fee_kz',
            'card_load_fee_kz',
            'bank_fees_kz',
            'vat_kz',
            'customs_fee',
            'other_costs',
            'sale_price_kz',
            'public_price_kz',
            'operator_profit_percent',
            'account_id',
            'editingId',
        ]);

        $this->customs_fee = 0;
        $this->other_costs = 0;
        $this->card_purchase_fee_kz = 0;
        $this->card_load_fee_kz = 0;
        $this->bank_fees_kz = 0;
        $this->vat_kz = 0;
        $this->transport_usd = 0;
        $this->operator_profit_percent = 0;
        $this->public_price_kz = null;
        $this->image_url = null;
        $this->ebay_item_id = null;
        $this->activeTab = 'stock';

        $latestRate = ExchangeRate::latest('id')->value('rate');
        if ($latestRate) {
            $this->exchange_rate = $latestRate;
        }
    }

    public function render()
    {
        $query = Product::query()->with(['account', 'creator']);

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        if ($this->mineOnly) {
            $query->where('created_by', Auth::id());
        }

        if ($this->search !== '') {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)
                    ->orWhere('imei', 'like', $search);
            });
        }

        $accountsQuery = Account::where('active', true)->orderBy('name');
        if (!$this->isAdminMode) {
            $accountsQuery->where('created_by', Auth::id());
        }

        return view('livewire.products.manage-products', [
            'accounts' => $accountsQuery->get(),
            'products' => $query->latest()->paginate($this->perPage),
            'isAdminMode' => $this->isAdminMode,
        ])->layout($this->isAdminMode ? 'layouts.admin' : 'layouts.operator');
    }
}
