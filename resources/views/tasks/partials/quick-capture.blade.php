{{--
    Quick capture — always-visible input. Enter = straight to inbox (AJAX).
    Drop-in: @include('tasks.partials.quick-capture')
--}}
<div
    x-data="quickCapture()"
    class="surface p-3"
    style="border-left: var(--border-accent-gold);"
>
    <form @submit.prevent="submit" class="flex items-center gap-2">
        <i class="ti ti-bolt text-[20px] text-gold shrink-0"></i>
        <input
            x-model="title"
            type="text"
            class="input border-0 bg-transparent focus:shadow-none px-1"
            style="background: transparent; border: none;"
            placeholder="{{ app_content('task.add_placeholder', 'Task apa? Tulis natural aja…') }}"
            :disabled="busy"
            autocomplete="off"
        >
        <button type="submit" class="btn btn-gold py-1.5 px-3 text-sm shrink-0" :disabled="busy || !title.trim()">
            <span x-show="!busy">Tambah</span>
            <span x-show="busy" x-cloak>…</span>
        </button>
    </form>
    <p x-show="msg" x-cloak x-transition class="text-xs text-success-light mt-2 px-1" x-text="msg"></p>
</div>

@once
@push('scripts')
<script>
function quickCapture() {
    return {
        title: '',
        busy: false,
        msg: '',
        async submit() {
            if (!this.title.trim() || this.busy) return;
            this.busy = true;
            this.msg = '';
            try {
                const res = await fetch('{{ route('api.tasks.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: JSON.stringify({ title: this.title.trim() }),
                });
                const data = await res.json();
                if (data.ok) {
                    this.title = '';
                    this.msg = data.message;
                    window.dispatchEvent(new CustomEvent('task-captured', { detail: data.task }));
                    setTimeout(() => this.msg = '', 4000);
                }
            } catch (e) {
                this.msg = 'Koneksi lagi ga stabil. Coba lagi ya.';
            } finally {
                this.busy = false;
            }
        },
    };
}
</script>
@endpush
@endonce
