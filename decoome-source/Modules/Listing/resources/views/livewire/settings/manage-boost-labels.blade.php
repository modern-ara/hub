<div class="p-4 xl:p-6 bg-white dark:bg-slate-900 rounded-2xl container mx-auto">
    <h2 class="text-2xl font-bold mb-4 text-slate-900 dark:text-white">مدیریت برچسب‌های Boost</h2>

    @if (session()->has('message'))
        <div class="mb-4 rounded-lg bg-green-100 text-green-800 px-3 py-2">
            {{ session('message') }}
        </div>
    @endif

    <div class="grid gap-4 lg:grid-cols-3 mb-6">
        <div class="lg:col-span-2 space-y-3">
            <div>
                <label class="block text-sm mb-1">عنوان</label>
                <input type="text" wire:model.defer="title" class="w-full rounded-lg border p-2 dark:bg-slate-800">
                @error('title') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm mb-1">SVG Icon</label>
                <textarea wire:model.defer="svg" rows="5" class="w-full rounded-lg border p-2 font-mono text-xs dark:bg-slate-800"></textarea>
                @error('svg') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="space-y-3">
            <div>
                <label class="block text-sm mb-1">قیمت</label>
                <input type="number" min="0" wire:model.defer="price" class="w-full rounded-lg border p-2 dark:bg-slate-800">
                @error('price') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <label class="inline-flex items-center gap-2">
                <input type="checkbox" wire:model="isActive" class="rounded">
                <span>فعال</span>
            </label>

            <div class="flex gap-2">
                <button wire:click="save" class="px-4 py-2 rounded-lg bg-blue-500 text-white">ذخیره</button>
                <button wire:click="resetForm" class="px-4 py-2 rounded-lg bg-slate-200 dark:bg-slate-700">لغو</button>
            </div>

            @if($svg)
                <div class="p-3 rounded-lg border bg-slate-50 dark:bg-slate-800">
                    <p class="text-xs mb-2">پیش‌نمایش آیکون:</p>
                    <div class="size-8 text-blue-600 dark:text-blue-400">{!! $svg !!}</div>
                </div>
            @endif
        </div>
    </div>

    <div class="space-y-3">
        @forelse($labels as $item)
            <div class="flex items-center justify-between rounded-xl border p-3 dark:border-slate-700">
                <div class="flex items-center gap-3">
                    <div class="size-6 text-slate-700 dark:text-slate-200">{!! $item['svg'] ?? '' !!}</div>
                    <div>
                        <p class="font-semibold">{{ $item['title'] ?? '-' }}</p>
                        <p class="text-xs text-slate-500">{{ number_format((int) ($item['price'] ?? 0)) }} {{ \App\Helpers\Configs::getCurrency() }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button wire:click="toggleActive('{{ $item['id'] }}')" class="px-2 py-1 rounded bg-amber-100 text-amber-800">
                        {{ !empty($item['active']) ? 'فعال' : 'غیرفعال' }}
                    </button>
                    <button wire:click="edit('{{ $item['id'] }}')" class="px-2 py-1 rounded bg-blue-100 text-blue-800">ویرایش</button>
                    <button wire:click="delete('{{ $item['id'] }}')" class="px-2 py-1 rounded bg-rose-100 text-rose-800">حذف</button>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500">هنوز برچسبی ساخته نشده است.</p>
        @endforelse
    </div>
</div>

