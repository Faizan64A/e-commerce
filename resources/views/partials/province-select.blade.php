@php
    $selectedProvince = $selected ?? '';
    $isDisabled = $disabled ?? false;
    $focusClass = $focusColor ?? 'focus:border-[#B08D57]';
    $provinces = \App\Support\Provinces::all();
@endphp

<div class="relative" data-province-dropdown>
    <select name="province" @disabled($isDisabled) required tabindex="-1" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full opacity-0" data-province-native>
        <option value="">Select Province</option>
        @foreach ($provinces as $province)
            <option value="{{ $province }}" @selected($selectedProvince === $province)>{{ $province }}</option>
        @endforeach
    </select>

    <button
        type="button"
        data-province-trigger
        aria-haspopup="listbox"
        aria-expanded="false"
        class="flex w-full items-center justify-between gap-2 rounded-xl border border-stone-200 bg-[#FAF9F6] px-4 py-3 text-left text-sm transition outline-none hover:border-stone-300 {{ $focusClass }} focus:bg-white"
    >
        <span data-province-label class="truncate {{ $selectedProvince !== '' ? 'font-medium text-[#141413]' : 'text-stone-400' }}">
            {{ $selectedProvince !== '' ? $selectedProvince : 'Select Province' }}
        </span>
        <svg class="h-4 w-4 shrink-0 text-stone-400 transition-transform duration-200" data-province-chevron fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/>
        </svg>
    </button>

    <div
        data-province-menu
        role="listbox"
        class="absolute left-0 z-50 mt-2 hidden min-w-full w-max max-w-[280px] rounded-2xl border border-stone-200 bg-white p-1.5 shadow-xl ring-1 ring-black/5"
    >
        @foreach ($provinces as $province)
            @php $active = $selectedProvince === $province; @endphp
            <button
                type="button"
                role="option"
                data-province-option="{{ $province }}"
                aria-selected="{{ $active ? 'true' : 'false' }}"
                class="flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm transition {{ $active ? 'bg-[#FAF8F4] font-semibold text-[#141413]' : 'text-stone-700 hover:bg-[#F3F1EC] hover:text-[#141413]' }}"
            >
                <span class="truncate">{{ $province }}</span>
                <svg class="h-4 w-4 shrink-0 text-[#B08D57] {{ $active ? '' : 'hidden' }}" data-province-check fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/>
                </svg>
            </button>
        @endforeach
    </div>
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const closeAll = (except = null) => {
                document.querySelectorAll('[data-province-dropdown]').forEach((root) => {
                    if (root === except) return;
                    root.querySelector('[data-province-menu]')?.classList.add('hidden');
                    root.querySelector('[data-province-trigger]')?.setAttribute('aria-expanded', 'false');
                    root.querySelector('[data-province-chevron]')?.classList.remove('rotate-180');
                });
            };

            document.querySelectorAll('[data-province-dropdown]').forEach((root) => {
                const native = root.querySelector('[data-province-native]');
                const trigger = root.querySelector('[data-province-trigger]');
                const label = root.querySelector('[data-province-label]');
                const chevron = root.querySelector('[data-province-chevron]');
                const menu = root.querySelector('[data-province-menu]');
                const options = root.querySelectorAll('[data-province-option]');

                trigger?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = !menu.classList.contains('hidden');
                    closeAll(root);
                    menu.classList.toggle('hidden', isOpen);
                    trigger.setAttribute('aria-expanded', String(!isOpen));
                    chevron?.classList.toggle('rotate-180', !isOpen);
                });

                options.forEach((opt) => {
                    opt.addEventListener('click', () => {
                        const value = opt.dataset.provinceOption || '';
                        if (native) {
                            native.value = value;
                            native.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                        if (label) {
                            label.textContent = value;
                            label.classList.remove('text-stone-400');
                            label.classList.add('font-medium', 'text-[#141413]');
                        }
                        options.forEach((o) => {
                            const selected = o === opt;
                            o.setAttribute('aria-selected', String(selected));
                            o.className = 'flex w-full items-center justify-between rounded-xl px-3.5 py-2.5 text-left text-sm transition ' + (
                                selected
                                    ? 'bg-[#FAF8F4] font-semibold text-[#141413]'
                                    : 'text-stone-700 hover:bg-[#F3F1EC] hover:text-[#141413]'
                            );
                            o.querySelector('[data-province-check]')?.classList.toggle('hidden', !selected);
                        });
                        closeAll();
                    });
                });
            });

            document.addEventListener('click', () => closeAll());
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeAll();
            });
        });
    </script>
@endonce
