@php
    $isActive = true;
@endphp

<html>
<body>
@include('greetingHearder', ['status' => 'completed'])
@if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif
<span @class([
    'p-4',
    'font-bold' => $isActive,
    'text-gray-500' => !$isActive,
])>The current UNIX timestamp is {{ time() }}.</span>
<p>Display curly @{{ $key }}.</p>

<input
    type="checkbox"
    name="active"
    value="active"
    @checked($isActive)
/>
</body>
</html>
