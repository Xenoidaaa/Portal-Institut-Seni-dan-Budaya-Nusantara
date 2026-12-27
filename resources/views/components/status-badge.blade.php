@props(['status', 'small' => false])

<span class="badge {{ $status->badgeClass() }} {{ $small ? 'badge-sm' : '' }}">{{ $status->label() }}</span>
