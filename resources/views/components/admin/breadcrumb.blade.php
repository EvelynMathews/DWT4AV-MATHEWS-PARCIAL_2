@props([
    'items' => []
])

<nav aria-label="breadcrumb" class="mb-4">
  <ol class="breadcrumb">
    @foreach($items as $item)
      @if(isset($item['active']) && $item['active'])
        <li class="breadcrumb-item active" aria-current="page">{{ $item['label'] }}</li>
      @else
        <li class="breadcrumb-item">
          <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
        </li>
      @endif
    @endforeach
  </ol>
</nav>
