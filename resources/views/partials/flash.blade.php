@foreach (['success' => 'alert-success', 'info' => 'alert-info', 'error' => 'alert-error'] as $key => $class)
    @if (session($key))
        <div class="alert {{ $class }}" role="status">{{ session($key) }}</div>
    @endif
@endforeach
