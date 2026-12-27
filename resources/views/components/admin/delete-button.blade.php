@props([
    'action',
    'title' => 'Hapus data ini?',
    'description' => 'Data yang dihapus tidak dapat dikembalikan.',
    'label' => 'Hapus',
    'triggerLabel' => null,
    'triggerClass' => 'icon-btn is-danger',
])

@php
    $modalId = 'modal-hapus-'.\Illuminate\Support\Str::random(8);
    $accessibleLabel = $triggerLabel ?? $label;
@endphp

<div class="admin-delete" x-data="{ confirmOpen: false }" @keydown.escape.window="confirmOpen = false">
    <button type="button"
            class="{{ $triggerClass }}"
            @click="confirmOpen = true"
            title="{{ $label }}"
            aria-label="{{ $accessibleLabel }}"
            aria-haspopup="dialog">
        <x-icon name="trash" class="icon icon-16" />
    </button>

    <template x-teleport="body">
        <div class="admin-modal-backdrop"
             x-show="confirmOpen"
             x-cloak
             x-transition.opacity
             role="dialog"
             aria-modal="true"
             aria-labelledby="{{ $modalId }}-title"
             @click.self="confirmOpen = false">
            <div class="admin-modal-panel" x-show="confirmOpen" x-transition>
                <div class="admin-modal-head">
                    <span class="admin-modal-icon" aria-hidden="true">
                        <x-icon name="trash" class="icon icon-20" />
                    </span>
                    <div>
                        <h2 id="{{ $modalId }}-title">{{ $title }}</h2>
                        <p>{{ $description }}</p>
                    </div>
                </div>

                <div class="admin-modal-actions">
                    <button type="button" class="btn btn-outline btn-sm" @click="confirmOpen = false">Batal</button>
                    <form method="POST" action="{{ $action }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <x-icon name="trash" class="icon icon-16" />
                            <span>Ya, Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
