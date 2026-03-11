<x-alert type="error" :message="$name">NOW</x-alert>
<h1 @style([
    'background-color: red',
    'font-weight: bold' => $isActive,
])>Hello, {{ $name }} : {{ $compliment }}, {{ $status }}</h1>
