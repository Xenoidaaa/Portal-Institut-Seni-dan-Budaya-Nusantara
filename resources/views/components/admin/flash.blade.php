@if (session('success'))
    <div class="admin-flash-stack" aria-live="polite">
        <div class="alert admin-alert admin-alert-success" role="status" x-data="{ show: true }" x-show="show" x-transition>
            <x-icon name="check" class="icon icon-18" />
            <span class="admin-alert-text">{{ session('success') }}</span>
            <button type="button" class="admin-alert-close" @click="show = false" aria-label="Tutup pesan sukses">
                <x-icon name="close" class="icon icon-16" />
            </button>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="admin-flash-stack" aria-live="assertive">
        <div class="alert admin-alert admin-alert-error" role="alert" x-data="{ show: true }" x-show="show" x-transition>
            <x-icon name="close" class="icon icon-18" />
            <span class="admin-alert-text">{{ session('error') }}</span>
            <button type="button" class="admin-alert-close" @click="show = false" aria-label="Tutup pesan kesalahan">
                <x-icon name="close" class="icon icon-16" />
            </button>
        </div>
    </div>
@endif
