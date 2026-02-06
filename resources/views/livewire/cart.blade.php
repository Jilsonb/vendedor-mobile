<div class="relative">
    <div class="bg-white border rounded p-3 shadow-sm w-80">
        <div class="flex items-center justify-between">
            <div class="font-semibold">Carrinho</div>
            <button wire:click="clear" class="text-xs text-red-500">Limpar</button>
        </div>

        <div class="mt-3">
            @if(empty($items))
                <div class="text-sm text-gray-500">Carrinho vazio.</div>
            @else
                <ul class="divide-y">
                    @foreach($items as $it)
                        <li class="py-2 flex items-start justify-between">
                            <div>
                                <div class="text-sm font-medium">{{ $it['name'] }}</div>
                                <div class="text-xs text-gray-500">{{ number_format($it['price'],0,',','.') }} Kz x {{ $it['qty'] }}</div>
                            </div>
                            <div class="ml-3">
                                <button wire:click="remove({{ $it['id'] }})" class="text-xs text-gray-600">Remover</button>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-3 text-right font-semibold">Total: {{ number_format(collect($items)->reduce(fn($carry,$i)=>$carry + ($i['price']*$i['qty']),0),0,',','.') }} Kz</div>
                <div class="mt-3 flex gap-2">
                    <a href="{{ route('register') }}" class="flex-1 text-center px-3 py-2 rounded bg-emerald-600 text-white">Finalizar Compra</a>
                    <a href="{{ route('login') }}" class="flex-1 text-center px-3 py-2 rounded border">Entrar</a>
                </div>
            @endif
        </div>
    </div>
</div>
