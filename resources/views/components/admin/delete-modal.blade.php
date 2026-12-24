<div x-show="deleteOpen"
     x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="delete-modal-title"
     @keydown.escape.window="deleteOpen = false">
    <div x-show="deleteOpen"
         x-transition.opacity
         class="absolute inset-0 bg-charcoal/50"
         @click="deleteOpen = false"
         aria-hidden="true"></div>

    <div x-show="deleteOpen"
         x-transition
         class="relative w-full max-w-md rounded-xl border border-outline-variant bg-surface p-5 shadow-xl">
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-error-container text-error">
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">delete</span>
            </span>
            <div class="min-w-0">
                <h2 id="delete-modal-title" class="font-display text-title-lg text-on-surface">Hapus Data?</h2>
                <p class="mt-1 text-body-md text-on-surface-variant">
                    Data <span class="font-semibold text-on-surface" x-text="deleteTitle"></span> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>

        <form :action="deleteAction" method="POST" class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            @csrf
            @method('DELETE')
            <button type="button"
                    class="inline-flex min-h-11 items-center justify-center rounded-md border border-outline-variant bg-surface px-4 text-label-lg text-on-surface transition hover:border-primary/40 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/40"
                    @click="deleteOpen = false">
                Batal
            </button>
            <button type="submit"
                    class="inline-flex min-h-11 items-center justify-center rounded-md bg-error px-4 text-label-lg text-white transition hover:bg-error/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error/40">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>
