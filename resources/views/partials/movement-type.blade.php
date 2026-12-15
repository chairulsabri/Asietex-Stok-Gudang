@php($class = $movement->isCorrection() ? 'badge-fix' : ['in' => 'badge-in', 'out' => 'badge-out', 'opname' => 'badge-opname'][$movement->type])
<span class="badge {{ $class }}">{{ $movement->typeLabel() }}</span>
