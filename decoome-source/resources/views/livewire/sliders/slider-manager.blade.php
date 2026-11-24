<div x-data="{ page: @entangle('page'), previewOpen: false, previewSrc: '', previewAlt: '' }">
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">@lang('ui.slides')</h2>

        <div class="mt-4 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-4">
            <h3 class="text-sm font-medium text-slate-700 dark:text-slate-100">@lang('ui.create_new_slide')</h3>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-300">@lang('ui.slide_image_note')</p>
            <div wire:loading wire:target="selectDevice,page,category"
                 class="mt-2 inline-flex items-center gap-2 rounded-md bg-sky-50 px-2 py-1 text-xs text-sky-700 dark:bg-sky-900/30 dark:text-sky-300">
                <span
                    class="inline-block size-3 rounded-full border-2 border-current border-r-transparent animate-spin"></span>
                در حال بروزرسانی...
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-4">
                <div class="form-control">
                    <label class="label"><span class="label-text dark:text-white">@lang('ui.title')</span></label>
                    <input type="text"
                           wire:model="title"
                           placeholder="@lang('ui.title')"
                           class="w-full h-11 rounded-lg border border-slate-200 bg-white dark:bg-slate-900 dark:border-slate-700 dark:text-white focus:ring-1 focus:ring-sky-500">
                    @error('title') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control">
                    <label class="label"><span class="label-text dark:text-white">@lang('ui.link')</span></label>
                    <input type="text"
                           wire:model="link"
                           dir="ltr"
                           placeholder="@lang('ui.link')"
                           class="w-full h-11 rounded-lg border border-slate-200 bg-white dark:bg-slate-900 dark:border-slate-700 dark:text-white focus:ring-1 focus:ring-sky-500">
                </div>

                <div class="form-control">
                    <label class="label"><span class="label-text dark:text-white">@lang('ui.display_on')</span></label>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button"
                                wire:click="selectDevice('desktop')"
                                wire:loading.attr="disabled"
                                wire:target="selectDevice"
                                class="h-12 rounded-lg border px-3 flex items-center justify-center gap-2 transition {{ $device === 'desktop' ? 'border-sky-500 bg-sky-50 text-sky-700 dark:bg-sky-900/30 dark:text-sky-300 dark:border-sky-500' : 'border-slate-200 bg-white text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200' }}">
                            <svg class="size-5" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg"
                                 fill="currentColor">
                                <g fill="none" fill-rule="evenodd">
                                    <path d="m0 0h32v32h-32z"></path>
                                    <path
                                        d="m24 2c2.7614237 0 5 2.23857625 5 5l-.0009991 13.819 1.9239857 5.1276297c.5609832 1.4959552-.1498568 3.1573075-1.592356 3.7956959l-.1632612.0666619c-.3368312.1263117-.6936345.1910125-1.0533703.1910125h-24.22799816c-1.65685425 0-3-1.3431458-3-3 0-.3597359.06470077-.7165391.19101246-1.0533703l1.92198754-5.1276297.00099906-13.819c0-2.6887547 2.12230671-4.88181811 4.78311038-4.99538049l.21688962-.00461951zm3.306 20h-22.613l-1.74332824 4.6488766c-.02806927.0748513-.04701099.1526615-.05651999.2317477l-.00715083.1193757c0 .5522847.44771525 1 1 1h24.22799816c.1199119 0 .2388463-.0215669.3511234-.0636708.5171203-.1939201.7791259-.7703323.5852057-1.2874526zm-3.306-18h-16c-1.65685425 0-3 1.34314575-3 3v13h22v-13c0-1.59768088-1.24892-2.90366088-2.8237272-2.99490731z"
                                        fill="currentColor" fill-rule="nonzero"></path>
                                </g>
                            </svg>
                            <span class="text-sm font-medium">@lang('ui.desktop')</span>
                        </button>

                        <button type="button"
                                wire:click="selectDevice('mobile')"
                                wire:loading.attr="disabled"
                                wire:target="selectDevice"
                                class="h-12 rounded-lg border px-3 flex items-center justify-center gap-2 transition {{ $device === 'mobile' ? 'border-sky-500 bg-sky-50 text-sky-700 dark:bg-sky-900/30 dark:text-sky-300 dark:border-sky-500' : 'border-slate-200 bg-white text-slate-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200' }}">
                            <svg class="size-5" fill="currentColor" viewBox="0 0 32 32"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M22 0.75h-12c-1.794 0.002-3.248 1.456-3.25 3.25v24c0.002 1.794 1.456 3.248 3.25 3.25h12c1.794-0.001 3.249-1.456 3.25-3.25v-24c-0.002-1.794-1.456-3.248-3.25-3.25h-0zM22.75 28c-0 0.414-0.336 0.75-0.75 0.75h-12c-0.414-0-0.75-0.336-0.75-0.75v-24c0.001-0.414 0.336-0.749 0.75-0.75h12c0.414 0 0.75 0.336 0.75 0.75v0zM14.939 24.959c-0.271 0.264-0.439 0.633-0.439 1.040 0 0 0 0 0 0.001v-0c0 0.002 0 0.003 0 0.005 0 0.208 0.044 0.406 0.124 0.584l-0.004-0.009c0.072 0.189 0.181 0.35 0.319 0.48l0.001 0.001c0.26 0.271 0.625 0.44 1.029 0.44 0.011 0 0.022-0 0.033-0l-0.002 0c0.209-0.003 0.407-0.039 0.593-0.104l-0.013 0.004c0.186-0.088 0.345-0.202 0.479-0.34l0-0c0.139-0.131 0.248-0.292 0.317-0.472l0.003-0.009c0.076-0.169 0.12-0.367 0.12-0.575 0-0.002 0-0.004 0-0.005v0c-0-0.408-0.169-0.777-0.44-1.041l-0-0c-0.274-0.264-0.648-0.427-1.060-0.427s-0.786 0.163-1.061 0.427l0-0z"></path>
                            </svg>
                            <span class="text-sm font-medium">@lang('ui.mobile')</span>
                        </button>
                    </div>
                </div>

                <div class="form-control">
                    <label class="label"><span class="label-text dark:text-white">@lang('ui.display_on')</span></label>
                    <select wire:model="page"
                            x-model="page"
                            wire:loading.attr="disabled"
                            wire:target="page"
                            class="w-full h-11 rounded-lg border border-slate-200 bg-white dark:bg-slate-900 dark:border-slate-700 dark:text-white">
                        <option value="home">@lang('ui.homepage')</option>
                        <option value="SelectCategory">@lang('ui.specific_category')</option>
                    </select>
                </div>

                <div class="form-control">
                    <label class="label"><span class="label-text dark:text-white">شهر اسلایدر</span></label>
                    <select wire:model="cityId"
                            class="w-full h-11 rounded-lg border border-slate-200 bg-white dark:bg-slate-900 dark:border-slate-700 dark:text-white">
                        <option value="">همه شهرها</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                    @error('cityId') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control md:col-span-2" x-show="page === 'SelectCategory'">
                    <label class="label"><span class="label-text dark:text-white">@lang('ui.category')</span></label>
                    <select wire:model="category"
                            wire:loading.attr="disabled"
                            wire:target="category"
                            class="w-full h-11 rounded-lg border border-slate-200 bg-white dark:bg-slate-900 dark:border-slate-700 dark:text-white">
                        <option value="NotSelected">@lang('ui.select')</option>
                        @foreach($mainCategories as $mainCategory)
                            <option
                                value="{{ 'Modules\Listing\App\Models\MainCategory' . '|' . $mainCategory->id }}">{{ $mainCategory->name }}</option>
                            @foreach($mainCategory->categories as $category)
                                <option value="{{ 'Modules\Listing\App\Models\Category' . '|' . $category->id }}">
                                    --- {{ $category->name }}</option>
                                @foreach($category->subCategories as $subCategory)
                                    <option
                                        value="{{ 'Modules\Listing\App\Models\SubCategory' . '|' . $subCategory->id }}">
                                        ------ {{ $subCategory->name }}</option>
                                    @if(\App\Helpers\Configs::get('ChildCategory_module' , 0))
                                        @foreach($subCategory->childCategories as $childCategory)
                                            <option
                                                value="{{ 'Modules\ChildCategory\App\Models\ChildCategory' . '|' . $childCategory->id }}">
                                                -------- {{ $childCategory->name }}</option>
                                        @endforeach
                                    @endif
                                @endforeach
                            @endforeach
                        @endforeach
                    </select>
                </div>

                @if($hasOrderColumn)
                    <div class="form-control">
                        <label class="label"><span class="label-text dark:text-white">ترتیب نمایش</span></label>
                        <input type="number"
                               min="0"
                               wire:model="newOrder"
                               class="w-full h-11 rounded-lg border border-slate-200 bg-white dark:bg-slate-900 dark:border-slate-700 dark:text-white focus:ring-1 focus:ring-sky-500">
                        @error('newOrder') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                @endif

                <div class="form-control md:col-span-2">
                    <label class="label"><span class="label-text dark:text-white">تصویر اسلاید</span></label>
                    <input type="file" wire:model="photo" class="file-input file-input-bordered w-full max-w-xs">
                    @error('photo') <span class="text-rose-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <button wire:click="new()"
                    wire:loading.attr="disabled"
                    wire:target="new,photo"
                    class="mt-4 h-11 w-full md:w-auto px-6 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium disabled:opacity-60">
                @lang('ui.create_slide')
            </button>
        </div>
    </div>

    <div class="container mx-auto mt-6">
        @if(($slides ?? collect())->isNotEmpty())
            <h3 class="mb-3 text-lg font-semibold text-slate-900 dark:text-slate-100">@lang('ui.manage') @lang('ui.slides')</h3>

            <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-slate-700 hidden md:block">
                <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                    <thead class="bg-slate-100 dark:bg-gray-800">
                    <tr>
                        <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.preview')</th>
                        <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.title')</th>
                        <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">صفحه
                        </th>
                        <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.display_on')</th>
                        <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.link')</th>
                        @if($hasOrderColumn)
                            <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">
                                ردیف
                            </th>
                        @endif
                        <th class="px-4 py-3 text-start text-sm font-medium text-slate-700 dark:text-slate-200">@lang('ui.actions')</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @foreach($slides as $slide)
                        <tr wire:key="slide-table-{{ $slide->id }}" class="bg-white dark:bg-slate-900">
                            <td class="px-4 py-3">
                                <button type="button"
                                        @click="previewSrc = '/storage/{{ $slide->src }}'; previewAlt = '{{ addslashes($slide->title ?? '') }}'; previewOpen = true"
                                        class="h-16 w-28 rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700">
                                    <img src="/storage/{{ $slide->src }}" alt="{{ $slide->title }}"
                                         class="h-16 w-28 object-cover">
                                </button>
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-slate-900 dark:text-slate-100">{{ $slide->title ?: '—' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-300">
                                {{ $slide->page == 'home' ? __('ui.home') : __('ui.specific_category') }}
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-300">{{ $slide->device }}</td>
                            <td class="px-4 py-3 text-sm text-blue-600 dark:text-blue-400">
                                @if($slide->url)
                                    <a href="{{ $slide->url }}" target="_blank" class="break-all hover:underline"
                                       dir="ltr">{{ $slide->url }}</a>
                                @else
                                    <span class="text-slate-500">—</span>
                                @endif
                            </td>
                            @if($hasOrderColumn)
                                <td class="px-4 py-3 text-sm text-slate-600 dark:text-slate-300">{{ (int)($slide->order ?? 0) }}</td>
                            @endif
                            <td class="px-4 py-3 text-sm">
                                <div class="flex items-center gap-2">
                                    @if($hasOrderColumn)
                                        <button wire:click="moveUp({{ $slide->id }})"
                                                wire:loading.attr="disabled"
                                                wire:target="moveUp({{ $slide->id }})"
                                                title="Order Up"
                                                class="rounded-md bg-slate-200 px-3 py-2 text-xs text-slate-800 transition hover:bg-slate-300 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700">
                                            <span wire:loading.remove wire:target="moveUp({{ $slide->id }})"
                                                  aria-hidden="true">↑</span>
                                            <span wire:loading wire:target="moveUp({{ $slide->id }})"
                                                  class="inline-flex items-center gap-1">
                                                <span
                                                    class="inline-block size-3 rounded-full border-2 border-current border-r-transparent animate-spin"></span>
                                            </span>
                                        </button>
                                        <button wire:click="moveDown({{ $slide->id }})"
                                                wire:loading.attr="disabled"
                                                wire:target="moveDown({{ $slide->id }})"
                                                title="Order Down"
                                                class="rounded-md bg-slate-200 px-3 py-2 text-xs text-slate-800 transition hover:bg-slate-300 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700">
                                            <span wire:loading.remove wire:target="moveDown({{ $slide->id }})"
                                                  aria-hidden="true">↓</span>
                                            <span wire:loading wire:target="moveDown({{ $slide->id }})"
                                                  class="inline-flex items-center gap-1">
                                                <span
                                                    class="inline-block size-3 rounded-full border-2 border-current border-r-transparent animate-spin"></span>
                                            </span>
                                        </button>
                                    @endif
                                    <button wire:click="delete({{ $slide->id }})"
                                            wire:confirm="@lang('ui.are_you_sure')"
                                            class="rounded-md bg-rose-600 px-3 py-2 text-xs text-white transition hover:bg-rose-700">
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
                @foreach($slides as $slide)
                    <div wire:key="slide-mobile-{{ $slide->id }}"
                         class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-700 dark:bg-slate-900">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                            <div class="w-full sm:w-32">
                                <button type="button"
                                        @click="previewSrc = '/storage/{{ $slide->src }}'; previewAlt = '{{ addslashes($slide->title ?? '') }}'; previewOpen = true"
                                        class="h-24 w-full rounded-lg overflow-hidden border border-slate-200 dark:border-slate-700">
                                    <img src="/storage/{{ $slide->src }}" alt="{{ $slide->title }}"
                                         class="h-24 w-full object-cover">
                                </button>
                            </div>

                            <div class="flex-1">
                                <div class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                    {{ $slide->title ?: '—' }}
                                </div>
                                <div class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                                    {{ $slide->page == 'home' ? __('ui.home') : __('ui.specific_category') }}
                                    - {{ $slide->device }}
                                </div>
                                @if($hasOrderColumn)
                                    <div class="mt-2 text-sm text-slate-600 dark:text-slate-300">
                                        <span class="text-slate-500">Order:</span> {{ (int)($slide->order ?? 0) }}
                                    </div>
                                @endif
                                <div class="mt-2 text-sm text-blue-600 dark:text-blue-400">
                                    @if($slide->url)
                                        <a href="{{ $slide->url }}" target="_blank" class="break-all hover:underline"
                                           dir="ltr">
                                            {{ $slide->url }}
                                        </a>
                                    @else
                                        <span class="text-slate-500">—</span>
                                    @endif
                                </div>
                                <div class="mt-3">
                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                                        @if($hasOrderColumn)
                                            <button wire:click="moveUp({{ $slide->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="moveUp({{ $slide->id }})"
                                                    title="Order Up"
                                                    class="w-full rounded-md bg-slate-200 px-3 py-2 text-sm text-slate-800 transition hover:bg-slate-300 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700 sm:w-auto">
                                                <span wire:loading.remove wire:target="moveUp({{ $slide->id }})"
                                                      aria-hidden="true">↑</span>
                                                <span wire:loading wire:target="moveUp({{ $slide->id }})"
                                                      class="inline-flex items-center gap-1">
                                                    <span
                                                        class="inline-block size-3 rounded-full border-2 border-current border-r-transparent animate-spin"></span>
                                                </span>
                                            </button>
                                            <button wire:click="moveDown({{ $slide->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="moveDown({{ $slide->id }})"
                                                    title="Order Down"
                                                    class="w-full rounded-md bg-slate-200 px-3 py-2 text-sm text-slate-800 transition hover:bg-slate-300 dark:bg-slate-800 dark:text-slate-100 dark:hover:bg-slate-700 sm:w-auto">
                                                <span wire:loading.remove wire:target="moveDown({{ $slide->id }})"
                                                      aria-hidden="true">↓</span>
                                                <span wire:loading wire:target="moveDown({{ $slide->id }})"
                                                      class="inline-flex items-center gap-1">
                                                    <span
                                                        class="inline-block size-3 rounded-full border-2 border-current border-r-transparent animate-spin"></span>
                                                </span>
                                            </button>
                                        @endif
                                        <button wire:click="delete({{ $slide->id }})"
                                                wire:confirm="@lang('ui.are_you_sure')"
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
        @else
            <p class="mt-6 rounded-md border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-600 dark:border-slate-700 dark:text-slate-300">
                @lang('ui.no_result')
            </p>
        @endif
    </div>

    <div x-show="previewOpen"
         x-cloak
         x-transition.opacity
         @keydown.escape.window="previewOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4">
        <div @click.outside="previewOpen = false"
             class="relative w-full max-w-4xl rounded-xl bg-white dark:bg-slate-900 p-3">
            <button type="button"
                    @click="previewOpen = false"
                    class="absolute top-2 right-2 h-9 w-9 rounded-md bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-100">
                ×
            </button>
            <img :src="previewSrc" :alt="previewAlt" class="w-full max-h-[80vh] object-contain rounded-lg">
        </div>
    </div>
</div>
