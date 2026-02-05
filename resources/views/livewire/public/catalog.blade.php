<div class="min-h-screen bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div style="width:64px;height:64px;overflow:hidden;border-radius:12px;">
                    <img src="{{ asset('images/logo-jb-engineer.jpeg') }}" alt="JB Engineer" style="width:100%;height:100%;object-fit:cover;">
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">JB Engineer</h1>
                    <p class="text-sm text-gray-500">Soluções pensadas, sistemas confiáveis.</p>
                </div>
            </div>
            <div class="flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded bg-emerald-600 text-white">Entrar</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded bg-emerald-600 text-white">Entrar</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded border">Registar</a>
                @endauth
            </div>
        </div>

        <div class="mt-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($products as $product)
                <div class="bg-white border rounded-lg p-4 shadow-sm">
                    @if($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width:100%;height:180px;object-fit:cover;border-radius:8px;">
                    @endif
                    <div class="text-lg font-semibold">{{ $product->name }}</div>
                    <div class="text-sm text-gray-500">IMEI: {{ $product->imei ?? 'N/A' }}</div>
                    <div class="mt-2 text-emerald-700 font-bold text-xl">
                        {{ number_format($product->public_price_kz, 2, ',', '.') }} Kz
                    </div>

                    <button class="mt-4 w-full px-3 py-2 rounded bg-gray-900 text-white"
                        wire:click="selectProduct({{ $product->id }})">
                        Solicitar este produto
                    </button>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500">Sem produtos disponíveis.</div>
            @endforelse
        </div>

        <div class="mt-10 bg-white border rounded-lg p-6">
            <h2 class="text-lg font-semibold">Solicitar produto</h2>
            @if (session()->has('success'))
                <div class="mt-3 p-3 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <form class="mt-4" wire:submit.prevent="submitRequest">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm">Produto</label>
                        <select class="w-full border rounded px-3 py-2" wire:model="selectedProductId">
                            <option value="">-- Selecionar --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} ({{ number_format($product->public_price_kz, 0, ',', '.') }} Kz)</option>
                            @endforeach
                        </select>
                        @error('selectedProductId') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="text-sm">Telefone</label>
                        <input type="text" class="w-full border rounded px-3 py-2" wire:model="phone">
                        @error('phone') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                    </div>

                    @guest
                        <div>
                            <label class="text-sm">Nome</label>
                            <input type="text" class="w-full border rounded px-3 py-2" wire:model="name">
                            @error('name') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-sm">Email</label>
                            <input type="email" class="w-full border rounded px-3 py-2" wire:model="email">
                            @error('email') <div class="text-red-500 text-sm">{{ $message }}</div> @enderror
                        </div>
                    @endguest
                </div>

                <div class="mt-4">
                    <label class="text-sm">Mensagem (opcional)</label>
                    <textarea class="w-full border rounded px-3 py-2" rows="3" wire:model="message"></textarea>
                </div>

                <div class="mt-4 flex flex-wrap gap-3 items-center">
                    <button class="px-4 py-2 rounded bg-emerald-600 text-white">Enviar pedido</button>
                    @guest
                        <div class="text-sm text-gray-500">Ou registe-se para acompanhar pedidos.</div>
                        <a href="{{ route('register') }}" class="px-3 py-2 rounded border">Registar com Email</a>
                        <button type="button" class="px-3 py-2 rounded border opacity-50" disabled>Registar com Facebook (em breve)</button>
                    @endguest
                </div>
            </form>
        </div>
    </div>
</div>
