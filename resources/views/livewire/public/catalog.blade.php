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

        <!-- Promotional hero: marketplace preview for visitors -->
        <div class="mt-10">
            <div class="bg-gradient-to-r from-rose-50 via-white to-indigo-50 border rounded-lg p-6 flex flex-col md:flex-row items-center gap-6 shadow-md">
                <div class="flex-1">
                    <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900">Marketplace JB — produtos premium, ofertas especiais</h2>
                    <p class="mt-2 text-gray-600">Veja iPhone e MacBook selecionados. Torne-se cliente para receber financiamento, garantias e atendimento prioritário.</p>

                    <div class="mt-4 flex flex-wrap gap-3">
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded bg-emerald-600 text-white shadow">Quero ser cliente</a>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded border">Já sou cliente</a>
                        <a href="#products" class="inline-flex items-center gap-2 px-4 py-2 rounded bg-gray-900 text-white">Ver produtos</a>
                    </div>
                </div>

                <div class="w-full md:w-1/3 grid grid-cols-2 gap-3">
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                        <img src="https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?q=80&w=800&auto=format&fit=crop&ixlib=rb-4.0.3&s=9c6d2b7c" alt="iPhone" class="w-full h-28 object-cover">
                        <div class="p-3">
                            <div class="text-sm font-semibold">iPhone selecionado</div>
                            <div class="text-xs text-gray-500">Comece com entrada reduzida</div>
                        </div>
                    </div>
                    <div class="rounded-lg overflow-hidden shadow-lg bg-white">
                        <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?q=80&w=800&auto=format&fit=crop&ixlib=rb-4.0.3&s=1f8a8f" alt="MacBook" class="w-full h-28 object-cover">
                        <div class="p-3">
                            <div class="text-sm font-semibold">MacBook Pro</div>
                            <div class="text-xs text-gray-500">Parcelas acessíveis</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="products" class="mt-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <div class="group bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-shadow duration-300">
                        <div class="bg-white">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                                <!-- Hero (left text, right image) -->
                                <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                                    <div class="space-y-6">
                                        <h1 class="text-4xl font-extrabold leading-tight text-gray-900">Loja de Eletrónicos Renovados</h1>
                                        <p class="text-lg text-gray-600">Peças verificadas, garantia e entregas rápidas. Encontre telemóveis, acessórios e muito mais.</p>

                                        <div class="flex items-center gap-4">
                                            <a href="#products" class="inline-flex items-center gap-2 bg-emerald-600 text-white px-5 py-3 rounded-full font-semibold">Ver produtos</a>
                                            <a href="/contact" class="text-emerald-600 font-medium">Contacte-nos</a>
                                        </div>

                                        <div class="mt-6">
                                            <input type="text" wire:model.debounce.500ms="search" placeholder="Pesquisar por modelo, marca ou IMEI" class="w-full border rounded-full px-4 py-3 focus:ring-2 focus:ring-emerald-300">
                                        </div>
                                    </div>

                                    <div class="relative">
                                        <img src="/images/hero-store.jpg" alt="hero" class="w-full rounded-2xl shadow-lg object-cover h-80 md:h-[480px] lg:h-[520px] w-full">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent rounded-2xl"></div>
                                        <div class="absolute bottom-6 left-6 bg-white/95 px-4 py-3 rounded-lg shadow">
                                            <div class="text-xs text-gray-500">Promoção</div>
                                            <div class="font-bold text-lg text-gray-900">Até 40% off em modelos selecionados</div>
                                        </div>
                                    </div>
                                </section>

                                <!-- Categories horizontal -->
                                <nav class="mt-10">
                                    <div class="overflow-x-auto no-scrollbar -mx-4 px-4">
                                        <div class="inline-flex gap-4 items-center">
                                            @foreach($categories as $category)
                                                <button wire:click="filterByCategory('{{ $category->slug }}')" class="inline-flex flex-col items-center px-4 py-3 rounded-2xl hover:bg-gray-100">
                                                    <img src="{{ $category->icon_url ?? '/images/category-placeholder.png' }}" class="w-12 h-12 object-cover rounded-full" alt="{{ $category->name }}">
                                                    <span class="mt-2 text-sm text-gray-700">{{ $category->name }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </nav>

                                <div class="mt-10 grid grid-cols-1 lg:grid-cols-4 gap-8">
                                    <!-- Main products -->
                                    <main class="lg:col-span-3">
                                        <div id="products" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                            @forelse($products as $product)
                                                <article class="bg-white border rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-200">
                                                    <!-- Card header: avatar, seller, time -->
                                                    <header class="flex items-center gap-3 p-4">
                                                        <div class="shrink-0">
                                                            @if(optional($product->creator)->profile_photo_path ?? false)
                                                                <img src="{{ optional($product->creator)->profile_photo_url }}" alt="{{ optional($product->creator)->name }}" class="w-10 h-10 rounded-full object-cover">
                                                            @else
                                                                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-semibold">{{ strtoupper(substr(optional($product->creator)->name ?? 'U',0,1)) }}</div>
                                                            @endif
                                                        </div>

                                                        <div class="flex-1 min-w-0">
                                                            <div class="flex items-center justify-between">
                                                                <div>
                                                                    <div class="text-sm font-semibold text-gray-900 truncate">{{ optional($product->creator)->name ?? 'Vendedor' }}</div>
                                                                    <div class="text-xs text-gray-500">{{ $product->created_at->diffForHumans() }}</div>
                                                                </div>
                                                                <div class="text-xs text-gray-400">{{ $product->status ?? '' }}</div>
                                                            </div>
                                                        </div>
                                                    </header>

                                                    <!-- Image / media -->
                                                    <div class="w-full bg-gray-50">
                                                        @if($product->image_url)
                                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-96 object-cover">
                                                        @else
                                                            <div class="w-full h-96 bg-gray-100 flex items-center justify-center text-gray-300">Sem imagem</div>
                                                        @endif
                                                    </div>

                                                    <!-- Content -->
                                                    <div class="p-4">
                                                        <h3 class="text-lg font-semibold text-gray-900">{{ $product->name }}</h3>
                                                        <p class="mt-2 text-sm text-gray-600">IMEI: {{ $product->imei ?? 'N/A' }}</p>

                                                        <div class="mt-4 flex items-center justify-between">
                                                            <div class="flex items-center gap-4">
                                                                <div class="flex items-center gap-2 text-gray-500">
                                                                    <button class="inline-flex items-center gap-2 text-sm hover:text-rose-600">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path d="M3.172 5.172a4 4 0 015.657 0L10 6.343l1.172-1.171a4 4 0 115.657 5.657L10 18.829l-6.829-6.829a4 4 0 010-5.657z"/></svg>
                                                                        <span class="text-sm">{{ $product->likes_count ?? 0 }}</span>
                                                                    </button>

                                                                    <button class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path d="M18 10c0 3.866-3.582 7-8 7a8.64 8.64 0 01-3-.5L2 17l1.5-3A7.97 7.97 0 012 10c0-3.866 3.582-7 8-7s8 3.134 8 7z"/></svg>
                                                                        <span>0</span>
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <div class="text-right">
                                                                <div class="text-2xl font-bold text-emerald-600">{{ number_format($product->public_price_kz,0,',','.') }} Kz</div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Actions row -->
                                                    <div class="px-4 pb-4">
                                                        <div class="mt-2 flex items-center gap-3">
                                                            <button wire:click="$emit('addToCart', {{ $product->id }})" class="flex-1 inline-flex items-center justify-center gap-2 bg-emerald-600 text-white px-4 py-3 rounded-full font-semibold">Adicionar ao carrinho</button>
                                                            <button wire:click="selectProduct({{ $product->id }})" class="px-4 py-3 rounded-full border text-sm">Solicitar</button>
                                                            <button class="px-3 py-3 rounded-full border text-sm text-gray-600 hover:bg-gray-100" title="Partilhar">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path d="M15 8a3 3 0 10-2.83-4H9a3 3 0 100 6h3.17A3 3 0 0015 8zM4 12a3 3 0 116 0v3a3 3 0 11-6 0v-3z"/></svg>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </article>
                                            @empty
                                                <div class="col-span-full text-center text-gray-500">Sem produtos disponíveis.</div>
                                            @endforelse
                                        </div>
                                    </main>

                                    <!-- Sidebar (destaques & cart) -->
                                    <aside class="hidden lg:block">
                                        <div class="sticky top-6 space-y-6">
                                            <div class="bg-white border rounded-xl p-4 shadow-sm">
                                                <h4 class="text-sm font-semibold">Destaques</h4>
                                                <div class="mt-3 space-y-3">
                                                    @foreach($featured as $f)
                                                        <div class="flex items-center gap-3">
                                                            <img src="{{ $f->image_url ?? '/images/product-thumb.png' }}" class="w-12 h-12 object-cover rounded-md" alt="">
                                                            <div>
                                                                <div class="text-sm font-medium">{{ $f->name }}</div>
                                                                <div class="text-xs text-gray-500">{{ number_format($f->public_price_kz,0,',','.') }} Kz</div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            @livewire('cart')
                                        </div>
                                    </aside>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500">Sem produtos disponíveis.</div>
                @endforelse
            </div>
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
