@props(['category', 'small' => false])

@if ($category)
    <span class="badge badge-cat {{ $small ? 'badge-sm' : '' }}">{{ $category->label() }}</span>
@endif
