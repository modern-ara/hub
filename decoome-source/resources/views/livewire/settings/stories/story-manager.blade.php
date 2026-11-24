<div>
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 container mx-auto">
        <h2 class="mb-4 text-xl font-semibold">@lang('ui.add') @lang('settings.story')</h2>

        @if (session()->has('success'))
            <div class="mb-4 rounded-md border border-green-200 bg-green-100 px-4 py-2 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit.prevent="save" class="grid gap-4">
            <div class="form-control">
                <label class="label">
                    <span class="label-text dark:text-white">@lang('ui.title')</span>
                </label>
                <input type="text"
                       wire:model.defer="title"
                       class="input input-bordered bg-slate-100 border-slate-300 dark:bg-gray-800 dark:text-white dark:border-0"
                       placeholder="@lang('ui.title')"/>
                @error('title')
                <span class="mt-1 text-sm text-rose-600">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-control">
                <label class="label">
                    <span class="label-text dark:text-white">@lang('ui.file')</span>
                </label>
                <input type="file"
                       wire:model="media"
                       accept="image/*,video/*"
                       class="file-input file-input-bordered bg-slate-100 border-slate-300 dark:bg-gray-800 dark:text-white dark:border-0"/>
                @if ($errors->has('media'))
                    @foreach ($errors->get('media') as $message)
                        <span class="mt-1 block text-sm text-rose-600">{{ $message }}</span>
                    @endforeach
                @endif
                <div wire:loading wire:target="media" class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                    @lang('ui.please_wait')
                </div>
                @if ($media && method_exists($media, 'temporaryUrl'))
                    <div
                        class="mt-3 w-full max-w-[14rem] rounded-lg border border-dashed border-slate-300 p-3 dark:border-slate-700">
                        <p class="mb-2 text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">@lang('ui.preview')</p>
                        @if (str_starts_with($media->getMimeType(), 'video'))
                            <video src="{{ $media->temporaryUrl() }}" controls class="w-full rounded-lg"></video>
                        @else
                            <img src="{{ $media->temporaryUrl() }}" alt="{{ $title }}"
                                 class="aspect-square w-full rounded-lg object-cover">
                        @endif
                    </div>
                @endif
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="form-control">
                    <label class="label">
                        <span class="label-text dark:text-white">@lang('ui.link')</span>
                    </label>
                    <input type="url"
                           wire:model.defer="link"
                           class="input input-bordered bg-slate-100 border-slate-300 dark:bg-gray-800 dark:text-white dark:border-0"
                           placeholder="https://example.com"/>
                    @error('link')
                    <span class="mt-1 text-sm text-rose-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-control">
                    <label class="label">
                        <span class="label-text dark:text-white">@lang('ui.expires_in')</span>
                    </label>
                    <input type="datetime-local"
                           wire:model.defer="expire_at"
                           min="{{ now()->format('Y-m-d\TH:i') }}"
                           class="input input-bordered bg-slate-100 border-slate-300 dark:bg-gray-800 dark:text-white dark:border-0"/>
                    @error('expire_at')
                    <span class="mt-1 text-sm text-rose-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="flex flex-col gap-2 md:flex-row md:items-center">
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-md bg-blue-500 px-5 py-2 text-white transition hover:bg-blue-700">
                    @lang('ui.save_changes')
                </button>
            </div>
        </form>

        @php
            $storiesUseFtp = (int) \App\Helpers\Configs::get('use_ftp', 0) === 1;
            $storiesBaseUrl = $storiesUseFtp
                ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
                : null;
        @endphp

        @if ($stories->isNotEmpty())
            <div class="mt-8">
                <h3 class="mb-3 text-lg font-semibold">@lang('ui.manage') @lang('settings.story')</h3>
                <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-700 hidden md:block">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                        <thead class="bg-slate-100 dark:bg-gray-800">
                        <tr>
                            <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.preview')</th>
                            <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.title')</th>
                            <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.type')</th>
                            <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.link')</th>
                            <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.expires_in')</th>
                            <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.actions')</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                        @foreach ($stories as $story)
                            @php
                                $mediaUrl = $story->media_url
                                    ?? ($story->media_path
                                        ? ($storiesBaseUrl
                                            ? $storiesBaseUrl . '/storage/' . ltrim($story->media_path, '/')
                                            : \Illuminate\Support\Facades\Storage::disk('public')->url($story->media_path))
                                        : null);
                                $isExpired = $story->expire_at && $story->expire_at->isPast();
                            @endphp
                            <tr class="bg-white dark:bg-slate-900">
                                <td class="px-4 py-3">
                                    @if ($mediaUrl)
                                        @if ($story->type === 'video')
                                            <video src="{{ $mediaUrl }}" controls
                                                   class="h-16 w-28 rounded-lg object-cover"></video>
                                        @else
                                            <img src="{{ $mediaUrl }}" alt="{{ $story->title }}"
                                                 class="h-16 w-28 rounded-lg object-cover">
                                        @endif
                                    @else
                                        <span class="text-sm text-slate-500">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm font-medium text-slate-900 dark:text-slate-100">
                                    {{ $story->title }}
                                </td>
                                <td class="px-4 py-3 text-sm uppercase text-slate-600 dark:text-slate-300">
                                    {{ $story->type }}
                                </td>
                                <td class="px-4 py-3 text-sm text-blue-600 dark:text-blue-400">
                                    @if ($story->link)
                                        <a href="{{ $story->link }}" target="_blank" rel="noopener"
                                           class="break-all hover:underline">
                                            {{ $story->link }}
                                        </a>
                                    @else
                                        <span class="text-slate-500">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-300">
                                    @if ($story->expire_at)
                                        @formatDate($story->expire_at)
                                    @else
                                        <span class="text-slate-500">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div class="flex items-center gap-2">
                                        @if ($isExpired)
                                            <button type="button"
                                                    wire:click="openRenewModal({{ $story->id }})"
                                                    class="rounded-md bg-emerald-600 px-3 py-1 text-white transition hover:bg-emerald-700">
                                                تمدید
                                            </button>
                                        @endif
                                        <button type="button"
                                                wire:click="deleteStory({{ $story->id }})"
                                                class="rounded-md bg-rose-600 px-3 py-1 text-white transition hover:bg-rose-700">
                                            @lang('ui.delete')
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 grid gap-3 md:hidden">
                    @foreach ($stories as $story)
                        @php
                            $mediaUrl = $story->media_url
                                ?? ($story->media_path
                                    ? ($storiesBaseUrl
                                        ? $storiesBaseUrl . '/storage/' . ltrim($story->media_path, '/')
                                        : \Illuminate\Support\Facades\Storage::disk('public')->url($story->media_path))
                                    : null);
                            $isExpired = $story->expire_at && $story->expire_at->isPast();
                        @endphp
                        <div
                            class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                                <div class="w-full sm:w-32">
                                    @if ($mediaUrl)
                                        @if ($story->type === 'video')
                                            <video src="{{ $mediaUrl }}" controls
                                                   class="h-24 w-full rounded-lg object-cover"></video>
                                        @else
                                            <img src="{{ $mediaUrl }}" alt="{{ $story->title }}"
                                                 class="h-24 w-full rounded-lg object-cover">
                                        @endif
                                    @else
                                        <div
                                            class="flex h-24 w-full items-center justify-center rounded-lg border border-dashed border-slate-300 text-sm text-slate-500 dark:border-slate-700">
                                            —
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                        {{ $story->title }}
                                    </div>
                                    <div class="mt-1 text-xs uppercase text-slate-500 dark:text-slate-400">
                                        {{ $story->type }}
                                    </div>
                                    <div class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                                        <span class="text-slate-500">@lang('ui.expires_in'):</span>
                                        @if ($story->expire_at)
                                            @formatDate($story->expire_at)
                                        @else
                                            —
                                        @endif
                                    </div>
                                    <div class="mt-2 text-sm text-blue-600 dark:text-blue-400">
                                        @if ($story->link)
                                            <a href="{{ $story->link }}" target="_blank" rel="noopener"
                                               class="break-all hover:underline">
                                                {{ $story->link }}
                                            </a>
                                        @else
                                            <span class="text-slate-500">—</span>
                                        @endif
                                    </div>
                                    <div class="mt-3">
                                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                            @if ($isExpired)
                                                <button type="button"
                                                        wire:click="openRenewModal({{ $story->id }})"
                                                        class="w-full rounded-md bg-emerald-600 px-3 py-2 text-sm text-white transition hover:bg-emerald-700 sm:w-auto">
                                                    تمدید
                                                </button>
                                            @endif
                                            <button type="button"
                                                    wire:click="deleteStory({{ $story->id }})"
                                                    class="w-full rounded-md bg-rose-600 px-3 py-2 text-sm text-white transition hover:bg-rose-700 sm:w-auto">
                                                @lang('ui.delete')
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <p class="mt-8 rounded-md border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-600 dark:border-slate-700 dark:text-slate-300">
                @lang('ui.no_result')
            </p>
        @endif

        @if ($showRenewModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
                 wire:click.self="closeRenewModal">
                <div class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl dark:bg-slate-900">
                    <h4 class="text-lg font-semibold text-slate-900 dark:text-slate-100">تمدید استوری منقضی‌شده</h4>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">مبدا محاسبه تاریخ تمدید، زمان فعلی
                        است.</p>

                    <div class="mt-4 grid gap-2">
                        @foreach ($renewDurationOptions as $value => $label)
                            <label
                                class="flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700 transition hover:border-slate-300 dark:border-slate-700 dark:text-slate-200 dark:hover:border-slate-600">
                                <input type="radio" wire:model="renewDuration" value="{{ $value }}"
                                       class="radio radio-sm">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>

                    @error('renewDuration')
                    <span class="mt-2 block text-sm text-rose-600">{{ $message }}</span>
                    @enderror

                    <div class="mt-5 flex items-center justify-end gap-2">
                        <button type="button"
                                wire:click="closeRenewModal"
                                class="rounded-md border border-slate-300 px-4 py-2 text-sm text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:text-slate-200 dark:hover:bg-slate-800">
                            @lang('ui.cancel')
                        </button>
                        <button type="button"
                                wire:click="renewStory"
                                class="rounded-md bg-emerald-600 px-4 py-2 text-sm text-white transition hover:bg-emerald-700">
                            تمدید
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto mt-2">
        <h2>تنظیمات استوری</h2>
        <hr class="my-2">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf
            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">عنوان استوری در صفحه اصلی</span></label>
                <input name="stories_title"
                       value="{{ \App\Helpers\Configs::get('stories_title' , null) }}"
                       type="text"
                       placeholder="@lang('ui.title')"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-8">
                <label class="label"><span
                        class="dark:text-white label-text">اجازه استوری توسط کاربران</span></label>
                <select name="enable_story_boost"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('enable_story_boost' , 1) != '0') selected
                            @endif value="1">
                        @lang('ui.enable')
                    </option>
                    <option @if(\App\Helpers\Configs::get('enable_story_boost' , 1) == '0') selected
                            @endif value="0">
                        @lang('ui.disable')
                    </option>
                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('settings.story_cost')</span></label>
                <input
                    @if (in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان'])) x-init="getStoryPrice()"
                    @endif id="story_price" name="story_price"
                    value="{{ App\Helpers\Configs::get('story_price' , 20000) }}"
                    type="number"
                    placeholder="@lang('settings.story_cost')"
                    class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
                <span id="price_label_story_price" class="mt-4 text-xs"></span>
            </div>


            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>

</div>
