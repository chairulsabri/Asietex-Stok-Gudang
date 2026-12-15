<span class="{{ $movement->quantity > 0 ? 'plus' : ($movement->quantity < 0 ? 'minus' : 'muted') }}">
    {{ $movement->quantity > 0 ? '+' : '' }}{{ angka($movement->quantity) }}
</span>
