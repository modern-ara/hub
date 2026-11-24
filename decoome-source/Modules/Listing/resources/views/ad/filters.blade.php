@if(count($fields ?? []) || isset($sortBy))
    @php
        $activeFilterCount = !empty($filters)
            ? count(array_filter($filters, fn($v) => $v !== null && $v !== '' && $v !== []))
            : 0;
        $filterConditionalValues = [];
        $filterConditionalLogic = [];

        foreach (($fields ?? []) as $field) {
            $filterConditionalValues[$field->unique_id] = $filters[$field->unique_id] ?? '';

            $rawConditionalLogic = $field->conditional_logic ?? null;
            $logic = is_array($rawConditionalLogic)
                ? $rawConditionalLogic
                : (json_decode($rawConditionalLogic ?? '', true) ?: null);

            if (!empty($logic['enabled']) && !empty($logic['rules']) && is_array($logic['rules'])) {
                $filterConditionalLogic[$field->unique_id] = $logic;
            }
        }
    @endphp
    <script>
        window.listingFilterConditionalFields = function (initialValues, conditionalLogic) {
            return {
                filterValues: initialValues || {},
                filterLogic: conditionalLogic || {},
                filterFieldName(name) {
                    return String(name || '').replace(/^filters\./, '').replace(/\[\]$/, '').replace(/_(min|max|from|to)$/, '');
                },
                updateFilterFromEvent(event) {
                    const input = event.target;
                    if (!input) {
                        return;
                    }

                    const binding = input.name
                        || input.getAttribute('wire:model')
                        || input.getAttribute('wire:model.live')
                        || input.getAttribute('wire:model.defer')
                        || input.getAttribute('wire:model.blur')
                        || '';

                    if (!binding) {
                        return;
                    }

                    const id = this.filterFieldName(binding);

                    if (input.type === 'checkbox' && binding.endsWith('[]')) {
                        this.filterValues[id] = Array.from(this.$root.querySelectorAll(`[name="${binding}"]:checked`)).map((item) => item.value);
                        return;
                    }

                    if (input.type === 'checkbox') {
                        this.filterValues[id] = input.checked ? (input.value || true) : false;
                        return;
                    }

                    this.filterValues[id] = input.value || '';
                },
                filterBlank(value) {
                    return Array.isArray(value) ? value.length === 0 : value === null || value === undefined || value === false || String(value).trim() === '';
                },
                filterCompare(rule) {
                    const current = this.filterValues[rule.field];
                    const expected = String(rule.value ?? '').trim();
                    const normalized = Array.isArray(current)
                        ? current.map((item) => String(item).trim())
                        : String(current ?? '').trim();

                    switch (rule.operator) {
                        case 'not_equals':
                            return Array.isArray(normalized) ? !normalized.includes(expected) : normalized !== expected;
                        case 'contains':
                            return Array.isArray(normalized) ? normalized.includes(expected) : normalized.includes(expected);
                        case 'empty':
                            return this.filterBlank(current);
                        case 'not_empty':
                            return !this.filterBlank(current);
                        case 'greater':
                            return Number(normalized) > Number(expected);
                        case 'less':
                            return Number(normalized) < Number(expected);
                        case 'equals':
                        default:
                            return Array.isArray(normalized) ? normalized.includes(expected) : normalized === expected;
                    }
                },
                shouldShowFilter(id) {
                    const config = this.filterLogic[id];
                    if (!config || !Array.isArray(config.rules) || config.rules.length === 0) {
                        return true;
                    }

                    const results = config.rules.map((rule) => this.filterCompare(rule));
                    const matched = config.match === 'any' ? results.some(Boolean) : results.every(Boolean);

                    return config.action === 'hide' ? !matched : matched;
                },
                setFilterDisabled(element, id) {
                    const disabled = !this.shouldShowFilter(id);
                    element.querySelectorAll('input, select, textarea, button').forEach((input) => {
                        if (input.type !== 'button' && input.type !== 'submit') {
                            input.disabled = disabled;
                        }
                    });
                },
            };
        }
    </script>
    <div class="mb-0 md:mb-6 text-sm">
        <div
            class="mb-6 relative overflow-visible border-0 bg-transparent shadow-none ring-0 md:overflow-hidden md:rounded-2xl md:border md:border-slate-200 md:bg-white md:shadow-sm md:ring-1 md:ring-slate-100/80 dark:md:border-gray-700 dark:md:bg-slate-900 dark:md:ring-slate-800/60">

            <div class="relative z-10 p-0 md:p-5"
                 x-data="{ openFilters: false, focusedField: null, mobileChromeLocks: { filters: false, twoSteps: false, neighborhoods: false }, ...listingFilterConditionalFields(@js($filterConditionalValues), @js($filterConditionalLogic)) }"
                 @input="updateFilterFromEvent($event)"
                 @change="updateFilterFromEvent($event)"
                 x-init="mobileChromeLocks.filters = openFilters; ShowMobileBottomBar = window.innerWidth < 768 ? !(mobileChromeLocks.filters || mobileChromeLocks.twoSteps || mobileChromeLocks.neighborhoods) : true; ShowMobileTopBar = window.innerWidth < 768 ? !(mobileChromeLocks.filters || mobileChromeLocks.twoSteps || mobileChromeLocks.neighborhoods) : true"
                 x-effect="mobileChromeLocks.filters = openFilters; ShowMobileBottomBar = window.innerWidth < 768 ? !(mobileChromeLocks.filters || mobileChromeLocks.twoSteps || mobileChromeLocks.neighborhoods) : true; ShowMobileTopBar = window.innerWidth < 768 ? !(mobileChromeLocks.filters || mobileChromeLocks.twoSteps || mobileChromeLocks.neighborhoods) : true"
                 @filters-two-steps-modal.window="mobileChromeLocks.twoSteps = !!($event.detail && $event.detail.open); ShowMobileBottomBar = window.innerWidth < 768 ? !(mobileChromeLocks.filters || mobileChromeLocks.twoSteps || mobileChromeLocks.neighborhoods) : true; ShowMobileTopBar = window.innerWidth < 768 ? !(mobileChromeLocks.filters || mobileChromeLocks.twoSteps || mobileChromeLocks.neighborhoods) : true"
                 @filters-neighborhoods-modal.window="mobileChromeLocks.neighborhoods = !!($event.detail && $event.detail.open); ShowMobileBottomBar = window.innerWidth < 768 ? !(mobileChromeLocks.filters || mobileChromeLocks.twoSteps || mobileChromeLocks.neighborhoods) : true; ShowMobileTopBar = window.innerWidth < 768 ? !(mobileChromeLocks.filters || mobileChromeLocks.twoSteps || mobileChromeLocks.neighborhoods) : true"
                 @resize.window="ShowMobileBottomBar = window.innerWidth < 768 ? !(mobileChromeLocks.filters || mobileChromeLocks.twoSteps || mobileChromeLocks.neighborhoods) : true; ShowMobileTopBar = window.innerWidth < 768 ? !(mobileChromeLocks.filters || mobileChromeLocks.twoSteps || mobileChromeLocks.neighborhoods) : true">
                <div class="hidden md:flex flex-col gap-4 mb-4 md:flex-row md:items-center md:justify-between">
                    <div class="space-y-1">
                        <h3 class="font-normal tracking-tight text-gray-900 dark:text-white">
                            @lang('filters.title')
                        </h3>
                        <p class="text-gray-500 dark:text-gray-400">
                            @lang('filters.subtitle')
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div
                            class="inline-flex h-12 items-center gap-3 rounded-2xl border border-slate-300 bg-slate-100/80 px-4 shadow-sm dark:border-slate-700 dark:bg-slate-800/70">
                            <span
                                class="whitespace-nowrap font-normal text-slate-700 dark:text-slate-100 text-sm">مرتب‌سازی:</span>
                            <select wire:model.live="sortBy"
                                    class="h-9 min-w-[148px] rounded-xl border border-slate-300 bg-white px-3 font-medium text-slate-700 shadow-inner outline-none transition focus:border-slate-400 focus:ring-2 focus:ring-slate-300/70 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-slate-500 dark:focus:ring-slate-600/50 md:text-sm">
                                <option value="newest">جدیدترین</option>
                                <option value="oldest">قدیمی‌ترین</option>
                                @if(\App\Helpers\Configs::get('allow_like', 1))
                                    <option value="likes_desc">بیشترین لایک</option>
                                @endif
                                @if(\App\Helpers\Configs::get('VIPADS_module', 0))
                                    <option value="tier_popular">محبوب‌ترین</option>
                                @endif
                                @if($archiveHasPrice ?? false)
                                    <option value="price_desc">گران‌ترین</option>
                                    <option value="price_asc">ارزان‌ترین</option>
                                @endif
                            </select>
                        </div>
                        @if($activeFilterCount > 0)
                            <span
                                class="inline-flex h-12 items-center rounded-2xl border border-slate-300 bg-slate-100/80 px-4 font-normal text-slate-700 shadow-sm dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-100">
                                @lang('filters.active_count', ['count' => $activeFilterCount])
                            </span>
                        @endif
                        <button type="button"
                                @click="focusedField = null; openFilters = !openFilters"
                                :aria-expanded="openFilters"
                                class="hidden h-12 md:inline-flex items-center gap-2 rounded-2xl border border-slate-300 bg-slate-100/80 px-4 font-normal text-slate-700 shadow-sm transition hover:border-slate-400 hover:bg-slate-200/80 focus:outline-none focus:ring-2 focus:ring-slate-300/70 dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-100 dark:hover:border-slate-600 dark:hover:bg-slate-700/80 dark:focus:ring-slate-600/50">
                            <svg class="size-4 transition duration-200" :class="openFilters ? 'rotate-180' : ''"
                                 viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2"
                                      stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span
                                x-text="openFilters ? @js(__('filters.close_filters')) : @js(__('filters.show_filters'))"></span>
                        </button>
                        <button wire:click="clearFilters"
                                class="inline-flex h-12 items-center justify-center rounded-2xl border border-slate-300 bg-slate-100/80 px-4 font-normal text-slate-700 shadow-sm transition hover:border-slate-400 hover:bg-slate-200/80 focus:outline-none focus:ring-2 focus:ring-slate-300/70 dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-100 dark:hover:border-slate-600 dark:hover:bg-slate-700/80 dark:focus:ring-slate-600/50">
                            @lang('filters.clear')
                        </button>
                        <button type="button"
                                @click="openFilters = true"
                                class="inline-flex md:hidden items-center justify-center gap-2 rounded-2xl border border-slate-300 bg-slate-800 px-4 py-2 font-normal text-white shadow-sm transition hover:border-slate-700 hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-400/60 dark:border-slate-600 dark:bg-slate-200 dark:text-slate-900 dark:hover:bg-slate-300 dark:focus:ring-slate-500/40">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="2"
                                      stroke-linecap="round"/>
                            </svg>
                            <span>@lang('filters.show_filters')</span>
                        </button>
                    </div>
                </div>

                <div
                    class="sticky top-0 z-[10010] border-b border-slate-200 bg-transparent px-2 py-1.5 md:static md:z-auto md:border-0 md:bg-transparent md:px-0 md:py-0 dark:border-slate-700">
                    <div
                        class="flex items-center justify-start gap-1.5 overflow-x-auto whitespace-nowrap rtl:justify-start [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden md:hidden">
                        <div>
                            <select wire:model.live="sortBy"
                                    class="h-8 min-w-[112px] rounded-full border border-slate-300 bg-white ps-2.5 pe-6 font-medium leading-none text-slate-600 focus:outline-none dark:border-slate-600 dark:bg-slate-900 dark:text-slate-300 text-[12px]">
                                <option value="newest">جدیدترین</option>
                                <option value="oldest">قدیمی‌ترین</option>
                                @if(\App\Helpers\Configs::get('allow_like', 1))
                                    <option value="likes_desc">پربازدیدترین</option>
                                @endif
                                @if(\App\Helpers\Configs::get('VIPADS_module', 0))
                                    <option value="tier_popular">محبوب‌ترین</option>
                                @endif
                                @if($archiveHasPrice ?? false)
                                    <option value="price_desc">گران‌ترین</option>
                                    <option value="price_asc">ارزان‌ترین</option>
                                @endif
                            </select>
                        </div>
                        <button type="button"
                                @click="focusedField = null; openFilters = true"
                                class="inline-flex h-8 items-center gap-1.5 rounded-full border border-slate-300 bg-white px-2.5 font-medium text-slate-600 dark:border-slate-600 dark:bg-slate-900 dark:text-slate-300">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 6h16M7 12h10M10 18h4" stroke="currentColor" stroke-width="2"
                                      stroke-linecap="round"/>
                            </svg>
                            <span>فیلتر</span>
                            @if($activeFilterCount > 0)
                                <span
                                    class="inline-flex h-4.5 min-w-4.5 items-center justify-center rounded-full bg-slate-700 px-1 text-[8px] font-normal leading-none text-white dark:bg-slate-200 dark:text-slate-900">
                                    {{ $activeFilterCount }}
                                </span>
                            @endif
                        </button>
                        @if($activeFilterCount > 0)
                            @foreach($filters as $key => $value)
                                @if($loop->index < 3 && $value !== null && $value !== '' && $value !== [])
                                    @php
                                        $fieldId = str_replace(['_min', '_max', '_from', '_to'], '', $key);
                                        $fieldDefinition = $fields->firstWhere('unique_id', $fieldId);
                                        $fieldName = $fieldDefinition?->name ?? $key;
                                        if ($fieldId === 'neighborhoods' && is_array($value) && isset($neighborhoodFilterOptions) && is_array($neighborhoodFilterOptions) && !empty($neighborhoodFilterOptions)) {
                                            $nameMap = collect($neighborhoodFilterOptions)->mapWithKeys(fn($opt) => [(string)($opt['id'] ?? '') => (string)($opt['name'] ?? '')])->toArray();
                                            $names = array_values(array_filter(array_map(fn($id) => $nameMap[(string)$id] ?? null, $value)));
                                            if (!empty($names)) {
                                                $fieldName = ($fieldDefinition?->name ?? __('ui.neighborhoods')) . ' (' . count($names) . ')';
                                            }
                                        }
                                    @endphp
                                    <span
                                        wire:key="mobile-active-filter-{{ $key }}"
                                        wire:loading.class="pointer-events-none opacity-70 animate-pulse"
                                        wire:target="filters.{{ $key }}"
                                        class="inline-flex h-8 shrink-0 items-center gap-1 max-w-[12rem] rounded-full border border-slate-300 bg-white px-1.5 font-medium text-slate-600 transition dark:border-slate-600 dark:bg-slate-900 dark:text-slate-300">
                                        <button type="button"
                                                @click="focusedField = @js($fieldId); openFilters = true"
                                                class="truncate rounded-full px-1.5 text-slate-600 dark:text-slate-300">
                                            {{ $fieldName }}
                                        </button>
                                        <button type="button"
                                                wire:click="$set('filters.{{ $key }}', '')"
                                                wire:loading.attr="disabled"
                                                wire:target="filters.{{ $key }}"
                                                class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300"
                                                aria-label="حذف فیلتر">
                                            <span wire:loading.remove wire:target="filters.{{ $key }}">×</span>
                                            <svg wire:loading wire:target="filters.{{ $key }}"
                                                 class="size-3 animate-spin text-slate-500 dark:text-slate-300"
                                                 viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                                 aria-hidden="true">
                                                <path d="M12 3a9 9 0 1 0 9 9" stroke="currentColor" stroke-width="2"
                                                      stroke-linecap="round"/>
                                            </svg>
                                        </button>
                                    </span>
                                @endif
                            @endforeach
                        @endif
                    </div>

                    <div x-show="openFilters" x-cloak x-transition.opacity.duration.200ms
                         @click="openFilters = false; focusedField = null"
                         class="fixed inset-0 z-[9998] bg-slate-900/45 backdrop-blur-[1px] md:hidden"></div>

                    <div x-show="openFilters" x-cloak
                         x-transition:enter="transform transition ease-out duration-300"
                         x-transition:enter-start="translate-y-full opacity-0"
                         x-transition:enter-end="translate-y-0 opacity-100"
                         x-transition:leave="transform transition ease-in duration-200"
                         x-transition:leave-start="translate-y-0 opacity-100"
                         x-transition:leave-end="translate-y-full opacity-0"
                         style="z-index: 10000; --mobile-bar-height: calc({{ \App\Helpers\Configs::get('showMobileBar_label' , 1) ? '3.5rem' : '3rem' }} + env(safe-area-inset-bottom));"
                         class="fixed inset-0 z-[10000] h-[100dvh] w-screen border-0 bg-white p-4 pt-3 pb-[calc(env(safe-area-inset-bottom)+6.5rem)] shadow-2xl overflow-y-auto overscroll-contain md:static md:z-auto md:mt-4 md:h-auto md:w-full md:max-h-none md:rounded-2xl md:border md:border-slate-200 md:bg-slate-50/70 md:p-4 md:pt-4 md:pb-4 md:shadow-none md:overflow-visible dark:border-slate-700 dark:bg-slate-900 dark:md:bg-slate-900/50">
                        <div class="w-full">
                            <div
                                class="mx-auto mb-2 h-1.5 w-14 rounded-full bg-slate-300/80 dark:bg-slate-600 md:hidden"></div>
                        </div>
                        <div class="mb-3 flex items-center justify-between md:hidden">
                            <div>
                                <p class="font-normal text-gray-900 dark:text-white">@lang('filters.title')</p>
                                <p class="text-gray-500 dark:text-gray-400">@lang('filters.subtitle')</p>
                            </div>
                            <button type="button"
                                    @click="openFilters = false; focusedField = null"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-blue-200 bg-white text-blue-700 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200">
                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <!-- Filters Grid -->
                        @php
                            $excludedTypes = [
                                'textarea', 'iranMobile', 'iranLandline', 'email', 'url',
                                'multipleSelect', 'persianDate', 'pDateUNow'
                            ];
                            $orderedFields = collect($fields ?? [])
                                ->reject(function ($field) use ($excludedTypes) {
                                    return in_array($field->type, $excludedTypes, true);
                                })
                                ->sortBy(function ($field) {
                                    $fieldOrder = data_get($field, 'order');

                                    return [
                                        $fieldOrder === null ? PHP_INT_MAX : (int) $fieldOrder,
                                        data_get($field, 'id') === null ? PHP_INT_MAX : (int) data_get($field, 'id'),
                                    ];
                                })
                                ->values();
                        @endphp
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            @foreach($orderedFields as $field)
                                <div x-show="shouldShowFilter(@js($field->unique_id)) && (!focusedField || focusedField === @js($field->unique_id))"
                                     x-effect="setFilterDisabled($el, @js($field->unique_id))"
                                     x-cloak
                                     class="relative p-3 border border-slate-200 rounded-xl bg-slate-50 shadow-sm transition duration-200 hover:shadow-md hover:border-slate-300 dark:bg-slate-800/90 dark:border-slate-700 dark:hover:border-blue-500/40">
                                    @if($field->type != 'checkBox' && $field->type != 'feature')
                                        <label
                                            class="block mb-2 font-normal text-gray-700 dark:text-gray-300 flex items-center gap-1.5">
                                            @if($field->icon)
                                                <span class="inline-flex items-center">{!! $field->icon !!}</span>
                                            @endif
                                            {{ $field->name }}
                                        </label>
                                    @endif

                                    @if($field->type == 'select')
                                        @php
                                            $selectOptions = json_decode($field->answers, true) ?? [];
                                            $showSelectSearch = count($selectOptions) > 10;
                                            $selectFilterKey = 'filters.' . $field->unique_id;
                                        @endphp
                                        <div x-data="{
                                                open: false,
                                                selected: @entangle('filters.' . $field->unique_id).live,
                                                search: '',
                                                scrollY: 0,
                                                lockScroll() {
                                                    this.scrollY = window.scrollY || window.pageYOffset || 0;
                                                    document.documentElement.classList.add('overflow-hidden');
                                                    document.body.classList.add('overflow-hidden');
                                                    document.body.style.position = 'fixed';
                                                    document.body.style.top = `-${this.scrollY}px`;
                                                    document.body.style.left = '0';
                                                    document.body.style.right = '0';
                                                    document.body.style.width = '100%';
                                                },
                                                unlockScroll() {
                                                    document.documentElement.classList.remove('overflow-hidden');
                                                    document.body.classList.remove('overflow-hidden');
                                                    document.body.style.position = '';
                                                    document.body.style.top = '';
                                                    document.body.style.left = '';
                                                    document.body.style.right = '';
                                                    document.body.style.width = '';
                                                    window.scrollTo(0, this.scrollY || 0);
                                                },
                                                openModal() {
                                                    this.open = true;
                                                    this.lockScroll();
                                                },
                                                closeModal() {
                                                    this.open = false;
                                                    this.unlockScroll();
                                                }
                                            }"
                                             class="relative">
                                            <button type="button"
                                                    @click="openModal()"
                                                    class="w-full px-2.5 py-2 text-right text-gray-800 bg-white border border-gray-300 rounded-md dark:bg-gray-800 dark:text-white dark:border-gray-600">
                                                <span x-text="selected ? selected : @js(__('filters.all'))"></span>
                                            </button>

                                            <template x-teleport="body">
                                                <div x-show="open" x-cloak class="fixed inset-0 z-[10100]">
                                                    <div class="absolute inset-0 bg-slate-900/45 backdrop-blur-md"
                                                         @click="closeModal()"></div>
                                                    <div
                                                        class="absolute inset-0 flex h-[100dvh] flex-col border border-slate-200 bg-white p-5 shadow-2xl dark:border-slate-700 dark:bg-slate-900 md:inset-x-auto md:inset-y-auto md:left-1/2 md:top-1/2 md:h-auto md:max-h-[90vh] md:w-[38rem] md:max-w-[94vw] md:-translate-x-1/2 md:-translate-y-1/2 md:overflow-hidden md:rounded-2xl">
                                                        <div
                                                            class="mx-auto mb-3 h-1.5 w-14 rounded-full bg-slate-300/80 dark:bg-slate-600"></div>
                                                        <div class="mb-4 flex items-center justify-between gap-3">
                                                            <p class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ $field->name }}</p>
                                                            <div class="flex items-center gap-2">
                                                                <button type="button"
                                                                        @click="selected = ''; if ($wire) { $wire.set(@js($selectFilterKey), ''); } closeModal()"
                                                                        class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 transition hover:bg-rose-100 dark:border-rose-800/70 dark:bg-rose-900/30 dark:text-rose-300 dark:hover:bg-rose-900/40">
                                                                    حذف
                                                                </button>
                                                                <button type="button"
                                                                        @click="closeModal()"
                                                                        class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-300 bg-white text-slate-600 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                                                                        aria-label="بستن">
                                                                    <svg class="h-4 w-4" fill="none"
                                                                         stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round"
                                                                              stroke-linejoin="round" stroke-width="2"
                                                                              d="M6 18L18 6M6 6l12 12"></path>
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                        </div>
                                                        @if($showSelectSearch)
                                                            <input type="text"
                                                                   x-model="search"
                                                                   placeholder="جستجو..."
                                                                   class="mb-3 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-700 outline-none focus:border-blue-400 focus:ring-2 focus:ring-blue-200/70 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:focus:border-blue-500 dark:focus:ring-blue-900/50">
                                                        @endif
                                                        <div class="flex-1 overflow-y-auto">
                                                            <div
                                                                class="flex min-h-full flex-col justify-center space-y-2">
                                                                @foreach($selectOptions as $option)
                                                                    <button type="button"
                                                                            @click="selected = @js($option); if ($wire) { $wire.set(@js($selectFilterKey), @js($option)); } closeModal()"
                                                                            x-show="!search || @js(mb_strtolower((string) $option)) .includes(search.toLowerCase())"
                                                                            class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm text-slate-700 dark:border-slate-700 dark:text-slate-200">
                                                                        {{ $option }}
                                                                    </button>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>

                                    @elseif($field->type == 'text')
                                        <input type="text"
                                               wire:model.live.debounce.500ms="filters.{{ $field->unique_id }}"
                                               placeholder="@lang('filters.search_placeholder')"
                                               class="w-full px-2.5 py-1.5 text-gray-800 bg-white border border-gray-300 rounded-md dark:bg-gray-800 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">

                                    @elseif($field->type == 'price' || $field->type == 'number')
                                        @php
                                            $minValue = null;
                                            $maxValue = null;

                                            // Parse validations to extract min/max
                                            $validations = $field->validations;
                                            if (is_string($validations)) {
                                                // Try to decode as JSON first
                                                $decoded = json_decode($validations, true);
                                                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                                    $validations = $decoded;
                                                } else {
                                                    // If not JSON, treat as pipe-separated string
                                                    $validations = explode('|', $validations);
                                                }
                                            }

                                            if (is_array($validations)) {
                                                foreach ($validations as $rule) {
                                                    if (is_string($rule)) {
                                                        if (str_starts_with($rule, 'min:')) {
                                                            $minValue = str_replace('min:', '', $rule);
                                                        } elseif (str_starts_with($rule, 'max:')) {
                                                            $maxValue = str_replace('max:', '', $rule);
                                                        }
                                                    }
                                                }
                                            }
                                        @endphp
                                        <div class="grid grid-cols-2 gap-1.5">
                                            <div
                                                x-data="thousandsInput(@js(data_get($filters ?? [], $field->unique_id . '_min', '')))"
                                                x-init="init()">
                                                <input type="text"
                                                       inputmode="numeric"
                                                       x-model="display"
                                                       wire:model.live.debounce.500ms="filters.{{ $field->unique_id }}_min"
                                                       @input="onInput($event)"
                                                       placeholder="@lang('filters.from')"
                                                       @if($minValue !== null) min="{{ $minValue }}" @endif
                                                       @if($maxValue !== null) max="{{ $maxValue }}" @endif
                                                       class="w-full px-2 py-1.5 text-gray-800 bg-white border border-gray-300 rounded-md dark:bg-gray-800 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                            <div
                                                x-data="thousandsInput(@js(data_get($filters ?? [], $field->unique_id . '_max', '')))"
                                                x-init="init()">
                                                <input type="text"
                                                       inputmode="numeric"
                                                       x-model="display"
                                                       wire:model.live.debounce.500ms="filters.{{ $field->unique_id }}_max"
                                                       @input="onInput($event)"
                                                       placeholder="@lang('filters.to')"
                                                       @if($minValue !== null) min="{{ $minValue }}" @endif
                                                       @if($maxValue !== null) max="{{ $maxValue }}" @endif
                                                       class="w-full px-2 py-1.5 text-gray-900 bg-white border border-gray-300 rounded-md dark:bg-gray-800 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                            </div>
                                        </div>
                                        @if($minValue !== null || $maxValue !== null)
                                            <p class="mt-1 text-gray-500 dark:text-gray-400">
                                                @if($minValue !== null && $maxValue !== null)
                                                    @lang('filters.valid_range', ['min' => number_format($minValue), 'max' => number_format($maxValue)])
                                                @elseif($minValue !== null)
                                                    @lang('filters.min_label', ['min' => number_format($minValue)])
                                                @elseif($maxValue !== null)
                                                    @lang('filters.max_label', ['max' => number_format($maxValue)])
                                                @endif
                                            </p>
                                        @endif

                                    @elseif($field->type == 'timeRange')
                                        <div class="grid grid-cols-2 gap-1.5">
                                            <input type="time"
                                                   wire:model.live.debounce.500ms="filters.{{ $field->unique_id }}_from"
                                                   placeholder="@lang('filters.from')"
                                                   class="w-full px-2 py-1.5 text-gray-800 bg-white border border-gray-300 rounded-md dark:bg-gray-800 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                            <input type="time"
                                                   wire:model.live.debounce.500ms="filters.{{ $field->unique_id }}_to"
                                                   placeholder="@lang('filters.to')"
                                                   class="w-full px-2 py-1.5 text-gray-900 bg-white border border-gray-300 rounded-md dark:bg-gray-800 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                        </div>

                                    @elseif($field->type == 'checkBox' || $field->type == 'feature')
                                        <label class="flex items-center gap-2 cursor-pointer group">
                                            <input type="checkbox"
                                                   wire:model.live="filters.{{ $field->unique_id }}"
                                                   class="w-4 h-4 text-blue-500 bg-white border-gray-300 rounded cursor-pointer focus:ring-blue-500 focus:ring-2 dark:bg-gray-800 dark:border-gray-600">
                                            @if($field->icon)
                                                <span
                                                    class="inline-flex items-center text-gray-600 dark:text-gray-400">{!! $field->icon !!}</span>
                                            @endif
                                            <span
                                                class="font-normal text-gray-700 dark:text-gray-300">{{ $field->name }}</span>
                                        </label>

                                    @elseif($field->type == 'twoSteps')
                                        @php
                                            $modelEntry = $field->list_id
                                                ? \Illuminate\Support\Facades\DB::table('models')->where('id', $field->list_id)->first()
                                                : null;
                                            $groupedOptions = [];
                                            if ($modelEntry) {
                                                $decoded = json_decode($modelEntry->models ?? '[]', true);

                                                if (is_array($decoded) && isset($decoded['models']) && is_array($decoded['models'])) {
                                                    $decoded = $decoded['models'];
                                                } elseif (is_array($decoded) && isset($decoded['brands']) && is_array($decoded['brands'])) {
                                                    $decoded = $decoded['brands'];
                                                }

                                                if (is_array($decoded) && !array_is_list($decoded)) {
                                                    $decoded = collect($decoded)->map(fn ($items, $brand) => [
                                                        'brand' => (string) $brand,
                                                        'items' => is_array($items) ? $items : [],
                                                    ])->values()->all();
                                                }

                                                $normalizeItem = function ($item) use (&$normalizeItem) {
                                                    if (!is_array($item)) {
                                                        return trim((string) $item);
                                                    }

                                                    $name = trim((string) ($item['name'] ?? $item['label'] ?? ''));
                                                    $children = $item['children'] ?? $item['items'] ?? $item['models'] ?? [];
                                                    $children = is_array($children)
                                                        ? array_values(array_filter(array_map($normalizeItem, $children), static fn ($child) => $child !== ''))
                                                        : [];

                                                    return $children
                                                        ? ['name' => $name, 'children' => $children]
                                                        : $name;
                                                };

                                                if (is_array($decoded)) {
                                                    foreach ($decoded as $group) {
                                                        if (is_array($group) && !empty($group['brand']) && !empty($group['items']) && is_array($group['items'])) {
                                                            $groupedOptions[] = [
                                                                'brand' => $group['brand'],
                                                                'items' => array_values(array_filter(array_map($normalizeItem, $group['items']), static fn ($item) => $item !== ''))
                                                            ];
                                                        }
                                                    }
                                                }
                                            }
                                            if (empty($groupedOptions) && $field->answers) {
                                                $groupedOptions[] = [
                                                    'brand' => __('forms.select_options'),
                                                    'items' => json_decode($field->answers, true) ?? []
                                                ];
                                            }
                                        @endphp
                                        @if(!empty($groupedOptions))
                                            <div
                                                x-data="twoStepsModal({ groups: @js($groupedOptions), entangled: @entangle('filters.' . $field->unique_id).live, filterKey: @js('filters.' . $field->unique_id) })"
                                                x-init="
                                            $nextTick(() => {
                                                if (typeof Alpine !== 'undefined' && typeof window.registerTwoStepsModal === 'function' && !Alpine.data('twoStepsModal')) {
                                                    window.registerTwoStepsModal();
                                                }
                                            });
                                        "
                                                class="relative"
                                            >
                                                <button type="button"
                                                        @click="openModal()"
                                                        class="w-full px-3 py-2 text-right bg-white border border-gray-300 rounded-md dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                                    <span x-text="badgeLabel()"></span>
                                                </button>

                                                <template x-teleport="body">
                                                    <div x-show="state.open" x-cloak x-transition
                                                         class="fixed inset-0 z-[10100] flex items-center justify-center p-0 md:p-4">
                                                        <div
                                                            class="absolute inset-0 dark:bg-slate-900/50 bg-slate-900/25 rtl:rounded-tr-2xl ltr:rounded-tl-2xl backdrop-blur-sm"
                                                            @click="closeModal()"></div>

                                                        <div
                                                            class="relative flex w-full h-[100dvh] overflow-hidden border border-blue-300 bg-white text-gray-800 shadow-2xl dark:border-blue-500/50 dark:bg-slate-900 dark:text-gray-100 md:h-[90vh] md:max-h-[90vh] md:max-w-4xl md:rounded-2xl">
                                                            <div
                                                                class="flex min-h-0 flex-col w-full overflow-hidden">
                                                                <div
                                                                    class="flex items-center justify-between p-4 pb-3 border-b border-gray-200 dark:border-gray-800">
                                                                    <div>
                                                                        <h3 class="text-sm font-normal">
                                                                            @lang('filters.select_title', ['name' => $field->name])</h3>
                                                                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                                                            @lang('filters.select_hint')</p>
                                                                    </div>
                                                                    <button @click.prevent="closeModal()"
                                                                            class="text-gray-500 dark:text-gray-400">
                                                                        <svg class="w-6 h-6" fill="none"
                                                                             viewBox="0 0 24 24"
                                                                             stroke="currentColor">
                                                                            <path stroke-linecap="round"
                                                                                  stroke-linejoin="round"
                                                                                  stroke-width="2"
                                                                                  d="M6 18L18 6M6 6l12 12"/>
                                                                        </svg>
                                                                    </button>
                                                                </div>

                                                                <div class="px-4 pt-3 pb-2 border-b border-gray-200 dark:border-gray-800">
                                                                    <div class="min-w-0 overflow-x-auto [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                                                                        <div class="inline-flex min-w-full items-center gap-1.5 whitespace-nowrap">
                                                                            <template x-if="state.selected.length === 0">
                                                                                <span class="text-xs text-gray-500 dark:text-gray-400">@lang('filters.none_selected')</span>
                                                                            </template>
                                                                            <template x-for="item in state.selected" :key="item">
                                                                                <button type="button"
                                                                                        @click="toggle(item)"
                                                                                        class="inline-flex max-w-[200px] items-center gap-1 rounded-md border border-blue-200 bg-white px-1.5 py-0.5 text-xs text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 dark:border-blue-700 dark:bg-blue-950/20 dark:text-blue-300 dark:focus:ring-blue-700"
                                                                                        :aria-label="`حذف ${item}`">
                                                                                    <span class="order-2 shrink-0" aria-hidden="true">×</span>
                                                                                    <span class="order-1 truncate" x-text="item"></span>
                                                                                </button>
                                                                            </template>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="flex-1 p-4 min-h-0 flex flex-col">
                                                                    <template x-if="state.step === 1">
                                                                        <div
                                                                            class="flex flex-col min-h-0 h-full space-y-3">
                                                                            <input type="text"
                                                                                   placeholder="@lang('filters.search_brand')"
                                                                                   x-model="state.searchBrand"
                                                                                   class="w-full px-3 py-2 text-sm bg-white border border-blue-300 rounded-lg dark:border-blue-500/50 dark:bg-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">

                                                                            <template
                                                                                x-if="state.searchBrand && state.searchBrand.trim() !== ''">
                                                                                <div
                                                                                    class="flex flex-col min-h-0 space-y-2 flex-1">
                                                                                    <template
                                                                                        x-if="searchResultItems().length > 0">
                                                                                        <div
                                                                                            class="flex justify-end">
                                                                                            <button type="button"
                                                                                                    class="px-2.5 py-1 text-xs font-normal text-white bg-blue-500 rounded-md"
                                                                                                    @click="toggleSelectAllSearchResults()"
                                                                                                    x-text="areAllSearchResultsSelected() ? 'لغو انتخاب همه' : @js(__('filters.select_all'))">
                                                                                            </button>
                                                                                        </div>
                                                                                    </template>
                                                                                    <template
                                                                                        x-if="searchResults().length === 0">
                                                                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                                                                            @lang('filters.no_brands')</p>
                                                                                    </template>
                                                                                    <div
                                                                                        x-ref="searchResultsList"
                                                                                        class="flex-1 min-h-0 overflow-y-auto pe-1 space-y-2 scrollbar-hide font-medium"
                                                                                        style="max-height: calc(100vh - 300px);">
                                                                                        <template
                                                                                            x-for="result in searchResults()"
                                                                                            :key="result.type + '-' + result.brand + '-' + (result.item || '')">
                                                                                            <div>
                                                                                                <template
                                                                                                    x-if="result.type === 'brand'">
                                                                                                    <div
                                                                                                        @click="openStepTwoByIndex(result.index)"
                                                                                                        class="flex items-center justify-between px-4 py-3 border border-blue-200 rounded-lg cursor-pointer dark:border-blue-500/40 dark:bg-gray-800 bg-white/90">
                                                                                            <span class="font-medium"
                                                                                                  x-text="result.brand"></span>
                                                                                                        <svg
                                                                                                            class="w-4 h-4 text-gray-400 rtl:rotate-180"
                                                                                                            fill="none"
                                                                                                            viewBox="0 0 24 24"
                                                                                                            stroke="currentColor">
                                                                                                            <path
                                                                                                                stroke-linecap="round"
                                                                                                                stroke-linejoin="round"
                                                                                                                stroke-width="2"
                                                                                                                d="M9 5l7 7-7 7"/>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                </template>
                                                                                                <template
                                                                                                    x-if="result.type === 'model_group'">
                                                                                                    <div
                                                                                                        @click="openStepThree({ name: result.item, children: result.children })"
                                                                                                        class="flex items-center justify-between px-4 py-3 border border-blue-200 rounded-lg cursor-pointer dark:border-blue-500/40 dark:bg-gray-800 bg-white/90">
                                                                                                        <div class="flex flex-col">
                                                                                                            <span class="font-medium" x-text="result.item"></span>
                                                                                                            <span class="text-xs text-gray-500 dark:text-gray-400" x-text="result.brand"></span>
                                                                                                        </div>
                                                                                                        <svg
                                                                                                            class="w-4 h-4 text-gray-400 rtl:rotate-180"
                                                                                                            fill="none"
                                                                                                            viewBox="0 0 24 24"
                                                                                                            stroke="currentColor">
                                                                                                            <path
                                                                                                                stroke-linecap="round"
                                                                                                                stroke-linejoin="round"
                                                                                                                stroke-width="2"
                                                                                                                d="M9 5l7 7-7 7"/>
                                                                                                        </svg>
                                                                                                    </div>
                                                                                                </template>
                                                                                                <template
                                                                                                    x-if="result.type === 'item'">
                                                                                                    <label
                                                                                                        class="flex items-center justify-between px-3 py-2 border border-blue-200 rounded-lg cursor-pointer dark:border-blue-500/40 text-sm">
                                                                                                        <div
                                                                                                            class="flex flex-col">
                                                                                                        <span
                                                                                                            x-text="result.item"></span>
                                                                                                            <span
                                                                                                                class="text-xs text-gray-500 dark:text-gray-400"
                                                                                                                x-text="result.brand"></span>
                                                                                                        </div>
                                                                                                        <input
                                                                                                            type="checkbox"
                                                                                                            class="w-4 h-4 text-blue-500 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 dark:border-slate-600 dark:bg-slate-800 dark:checked:bg-blue-500 dark:checked:border-blue-500"
                                                                                                            :checked="isChecked(result.item)"
                                                                                                            @change="toggle(result.item)">
                                                                                                    </label>
                                                                                                </template>
                                                                                                <template
                                                                                                    x-if="result.type === 'child'">
                                                                                                    <label
                                                                                                        class="flex items-center justify-between px-3 py-2 border border-blue-200 rounded-lg cursor-pointer dark:border-blue-500/40 text-sm">
                                                                                                        <div class="flex flex-col">
                                                                                                            <span x-text="result.item"></span>
                                                                                                            <span class="text-xs text-gray-500 dark:text-gray-400" x-text="`${result.brand} / ${result.parent}`"></span>
                                                                                                        </div>
                                                                                                        <input
                                                                                                            type="checkbox"
                                                                                                            class="w-4 h-4 text-blue-500 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 dark:border-slate-600 dark:bg-slate-800 dark:checked:bg-blue-500 dark:checked:border-blue-500"
                                                                                                            :checked="isChecked(result.item)"
                                                                                                            @change="toggle(result.item)">
                                                                                                    </label>
                                                                                                </template>
                                                                                            </div>
                                                                                        </template>
                                                                                    </div>
                                                                                </div>
                                                                            </template>

                                                                            <template
                                                                                x-if="!state.searchBrand || state.searchBrand.trim() === ''">
                                                                                <div
                                                                                    class="flex flex-col min-h-0 space-y-2 flex-1">
                                                                                    <template
                                                                                        x-if="filteredGroups().length === 0">
                                                                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                                                                            @lang('filters.no_brands')</p>
                                                                                    </template>
                                                                                    <div
                                                                                        x-ref="brandList"
                                                                                        class="flex-1 min-h-0 overflow-y-auto pe-1 space-y-2 scrollbar-hide font-medium"
                                                                                        style="max-height: calc(100vh - 300px);">
                                                                                        <template
                                                                                            x-for="(group, index) in filteredGroups()"
                                                                                            :key="group.brand">
                                                                                            <div
                                                                                                @click="openStepTwo(index)"
                                                                                                class="flex items-center justify-between px-3 py-2 border border-blue-200 rounded-lg cursor-pointer dark:border-blue-500/40 dark:bg-gray-800 bg-white/90 text-sm">
                                                                                    <span class="font-medium"
                                                                                          x-text="group.brand"></span>
                                                                                                <svg
                                                                                                    class="w-4 h-4 text-gray-400 rtl:rotate-180"
                                                                                                    fill="none"
                                                                                                    viewBox="0 0 24 24"
                                                                                                    stroke="currentColor">
                                                                                                    <path
                                                                                                        stroke-linecap="round"
                                                                                                        stroke-linejoin="round"
                                                                                                        stroke-width="2"
                                                                                                        d="M9 5l7 7-7 7"/>
                                                                                                </svg>
                                                                                            </div>
                                                                                        </template>
                                                                                    </div>
                                                                                </div>
                                                                            </template>
                                                                        </div>
                                                                    </template>

                                                                    <template x-if="state.step === 2">
                                                                        <div
                                                                            class="flex flex-col min-h-0 h-full space-y-3">
                                                                            <div
                                                                                class="flex items-center justify-between">
                                                                                <div
                                                                                    class="flex items-center gap-2">
                                                                                    <button @click="goBack()"
                                                                                            class="p-2 text-gray-500 dark:text-gray-400">
                                                                                        <svg
                                                                                            class="w-5 h-5 rtl:rotate-180"
                                                                                            fill="none"
                                                                                            viewBox="0 0 24 24"
                                                                                            stroke="currentColor">
                                                                                            <path
                                                                                                stroke-linecap="round"
                                                                                                stroke-linejoin="round"
                                                                                                stroke-width="2"
                                                                                                d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                                                                        </svg>
                                                                                    </button>
                                                                                    <h4 class="text-sm font-normal text-gray-700 dark:text-gray-200"
                                                                                        x-text="currentGroupName()"></h4>
                                                                                </div>
                                                                                <button type="button"
                                                                                        x-show="currentLeafItems().length > 0"
                                                                                        class="px-2.5 py-1 text-xs text-blue-600 bg-blue-50 rounded-md dark:bg-blue-900/40 dark:text-blue-300"
                                                                                        @click="toggleSelectAllCurrent()"
                                                                                        x-text="areAllCurrentSelected() ? 'لغو انتخاب همه' : @js(__('filters.select_all'))">
                                                                                </button>
                                                                            </div>

                                                                            <input type="text"
                                                                                   placeholder="@lang('filters.search_item')"
                                                                                   x-model="state.searchItem"
                                                                                   class="w-full px-3 py-2 text-sm bg-white border border-blue-300 rounded-lg dark:border-blue-500/50 dark:bg-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">

                                                                            <template
                                                                                x-if="currentItems().length === 0">
                                                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                                                    @lang('filters.no_items')</p>
                                                                            </template>

                                                                            <div
                                                                                x-ref="itemList"
                                                                                class="flex-1 min-h-0 gap-2 relative flex flex-col gap-1.5 overflow-y-auto scrollbar-hide font-medium"
                                                                                style="max-height: calc(100vh - 300px);">
                                                                                <template
                                                                                    x-for="item in currentItems()"
                                                                                    :key="item.name">
                                                                                    <div>
                                                                                        <template x-if="itemHasChildren(item)">
                                                                                            <div
                                                                                                @click="openStepThree(item)"
                                                                                                class="flex items-center justify-between px-3 py-2 border border-blue-200 rounded-lg cursor-pointer dark:border-blue-500/40 text-sm">
                                                                                                <span x-text="item.name"></span>
                                                                                                <svg
                                                                                                    class="w-4 h-4 text-gray-400 rtl:rotate-180"
                                                                                                    fill="none"
                                                                                                    viewBox="0 0 24 24"
                                                                                                    stroke="currentColor">
                                                                                                    <path
                                                                                                        stroke-linecap="round"
                                                                                                        stroke-linejoin="round"
                                                                                                        stroke-width="2"
                                                                                                        d="M9 5l7 7-7 7"/>
                                                                                                </svg>
                                                                                            </div>
                                                                                        </template>
                                                                                        <template x-if="!itemHasChildren(item)">
                                                                                            <label
                                                                                                class="flex items-center justify-between px-3 py-2 border border-blue-200 rounded-lg cursor-pointer dark:border-blue-500/40 text-sm">
                                                                                                <span x-text="item.name"></span>
                                                                                                <input type="checkbox"
                                                                                                       class="w-4 h-4 text-blue-500 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 dark:border-slate-600 dark:bg-slate-800 dark:checked:bg-blue-500 dark:checked:border-blue-500"
                                                                                                       :checked="isChecked(item.name)"
                                                                                                       @change="toggle(item.name)">
                                                                                            </label>
                                                                                        </template>
                                                                                    </div>
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                    </template>

                                                                    <template x-if="state.step === 3">
                                                                        <div class="flex flex-col min-h-0 h-full space-y-3">
                                                                            <div class="flex items-center justify-between">
                                                                                <div class="flex items-center gap-2">
                                                                                    <button @click="goBack()"
                                                                                            class="p-2 text-gray-500 dark:text-gray-400">
                                                                                        <svg
                                                                                            class="w-5 h-5 rtl:rotate-180"
                                                                                            fill="none"
                                                                                            viewBox="0 0 24 24"
                                                                                            stroke="currentColor">
                                                                                            <path
                                                                                                stroke-linecap="round"
                                                                                                stroke-linejoin="round"
                                                                                                stroke-width="2"
                                                                                                d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                                                                        </svg>
                                                                                    </button>
                                                                                    <h4 class="text-sm font-normal text-gray-700 dark:text-gray-200"
                                                                                        x-text="state.activeParentLabel"></h4>
                                                                                </div>
                                                                                <button type="button"
                                                                                        x-show="currentChildren().length > 0"
                                                                                        class="px-2.5 py-1 text-xs text-blue-600 bg-blue-50 rounded-md dark:bg-blue-900/40 dark:text-blue-300"
                                                                                        @click="toggleSelectAllChildren()"
                                                                                        x-text="areAllChildrenSelected() ? 'لغو انتخاب همه' : @js(__('filters.select_all'))">
                                                                                </button>
                                                                            </div>

                                                                            <input type="text"
                                                                                   placeholder="@lang('filters.search_item')"
                                                                                   x-model="state.searchChild"
                                                                                   class="w-full px-3 py-2 text-sm bg-white border border-blue-300 rounded-lg dark:border-blue-500/50 dark:bg-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">

                                                                            <template x-if="currentChildren().length === 0">
                                                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                                                    @lang('filters.no_items')</p>
                                                                            </template>

                                                                            <div x-ref="childList" class="flex-1 min-h-0 gap-2 relative flex flex-col gap-1.5 overflow-y-auto scrollbar-hide font-medium"
                                                                                 style="max-height: calc(100vh - 300px);">
                                                                                <template x-for="item in currentChildren()" :key="item">
                                                                                    <label
                                                                                        class="flex items-center justify-between px-3 py-2 border border-blue-200 rounded-lg cursor-pointer dark:border-blue-500/40 text-sm">
                                                                                        <span x-text="item"></span>
                                                                                        <input type="checkbox"
                                                                                               class="w-4 h-4 text-blue-500 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 dark:border-slate-600 dark:bg-slate-800 dark:checked:bg-blue-500 dark:checked:border-blue-500"
                                                                                               :checked="isChecked(item)"
                                                                                               @change="toggle(item)">
                                                                                    </label>
                                                                                </template>
                                                                            </div>
                                                                        </div>
                                                                    </template>
                                                                </div>

                                                                <div
                                                                    class="flex flex-col gap-2 px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-slate-800">
                                                                    <div
                                                                        class="flex items-center justify-end gap-2 shrink-0">
                                                                        <button type="button"
                                                                                class="shrink-0 px-3 py-1.5 text-sm text-gray-600 whitespace-nowrap bg-gray-200 rounded-md dark:bg-gray-700 dark:text-gray-200"
                                                                                @click="clearSelection()">
                                                                            @lang('filters.clear')
                                                                        </button>
                                                                        <button type="button"
                                                                                class="shrink-0 px-4 py-1.5 text-sm text-white whitespace-nowrap bg-blue-500 rounded-md"
                                                                                @click="closeModal()">
                                                                            @lang('filters.confirm')
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        @endif
                                    @elseif($field->type == 'multiple_select')
                                        <select wire:model.live="filters.{{ $field->unique_id }}"
                                                multiple
                                                size="3"
                                                class="w-full px-2.5 py-1.5 text-gray-900 bg-white border border-gray-300 rounded-md dark:bg-gray-800 dark:text-white dark:border-gray-600 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                            @foreach(json_decode($field->answers) as $option)
                                                <option value="{{ $option }}">{{ $option }}</option>
                                            @endforeach
                                        </select>
                                    @elseif($field->type == 'neighborhood')
                                        @php
                                            $options = $neighborhoodFilterOptions ?? [];
                                        @endphp
                                        @if(!empty($options))
                                            <div
                                                x-data="neighborhoodsModal({ options: @js($options), entangled: @entangle('filters.neighborhoods').live, filterKey: @js('filters.neighborhoods'), title: @js($field->name) })"
                                                x-init="
                                                    $nextTick(() => {
                                                        if (typeof Alpine !== 'undefined' && typeof window.registerNeighborhoodsModal === 'function' && !Alpine.data('neighborhoodsModal')) {
                                                            window.registerNeighborhoodsModal();
                                                        }
                                                    });
                                                "
                                                class="relative"
                                            >
                                                <button type="button"
                                                        @click="openModal()"
                                                        class="w-full px-3 py-2 text-right bg-white border border-gray-300 rounded-md dark:bg-gray-800 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                                                    <span x-text="badgeLabel()"></span>
                                                </button>

                                                <template x-teleport="body">
                                                    <div x-show="state.open" x-cloak x-transition
                                                         class="fixed inset-0 z-[10100] flex items-center justify-center p-0 md:p-4">
                                                        <div
                                                            class="absolute inset-0 dark:bg-slate-900/50 bg-slate-900/25 rtl:rounded-tr-2xl ltr:rounded-tl-2xl backdrop-blur-sm"
                                                            @click="closeModal(true)"></div>

                                                        <div
                                                            class="relative flex w-full h-[100dvh] overflow-hidden border border-blue-300 bg-white text-gray-800 shadow-2xl dark:border-blue-500/50 dark:bg-slate-900 dark:text-gray-100 md:h-auto md:max-h-[90vh] md:max-w-2xl md:rounded-2xl">
                                                            <div class="flex min-h-0 flex-col w-full overflow-hidden">
                                                                <div
                                                                    class="flex items-center justify-between p-4 pb-3 border-b border-gray-200 dark:border-gray-800">
                                                                    <div>
                                                                        <h3 class="text-sm font-normal" x-text="title"></h3>
                                                                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                                                            انتخاب چند محله امکان‌پذیر است.
                                                                        </p>
                                                                    </div>
                                                                    <button @click.prevent="closeModal(true)"
                                                                            class="text-gray-500 transition-colors duration-200 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
                                                                            aria-label="بستن">
                                                                        <svg class="w-6 h-6" fill="none"
                                                                             viewBox="0 0 24 24"
                                                                             stroke="currentColor">
                                                                            <path stroke-linecap="round"
                                                                                  stroke-linejoin="round" stroke-width="2"
                                                                                  d="M6 18L18 6M6 6l12 12"/>
                                                                        </svg>
                                                                    </button>
                                                                </div>

                                                                <div class="px-4 pt-3 pb-3 border-b border-gray-200 dark:border-gray-800">
                                                                    <input type="text"
                                                                           placeholder="جستجو در محله‌ها..."
                                                                           x-model="state.search"
                                                                           class="w-full px-3 py-2 text-sm bg-white border border-blue-300 rounded-lg dark:border-blue-500/50 dark:bg-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                                    <div class="mt-2 flex items-center justify-between gap-2">
                                                                        <button type="button"
                                                                                class="px-2.5 py-1 text-xs text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-md dark:bg-blue-900/40 dark:text-blue-300"
                                                                                @click="toggleSelectAllVisible()"
                                                                                x-text="areAllVisibleSelected() ? 'لغو انتخاب همه' : 'انتخاب همه'">
                                                                        </button>
                                                                        <button type="button"
                                                                                class="px-2.5 py-1 text-xs text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-md dark:bg-rose-900/30 dark:text-rose-300"
                                                                                @click="clearSelection()">
                                                                            حذف
                                                                        </button>
                                                                    </div>
                                                                </div>

                                                                <div class="flex-1 p-4 min-h-0 overflow-y-auto">
                                                                    <template x-if="filteredOptions().length === 0">
                                                                        <p class="text-xs text-gray-500 dark:text-gray-400">موردی یافت نشد.</p>
                                                                    </template>
                                                                    <div class="flex flex-col gap-2">
                                                                        <template x-for="opt in filteredOptions()" :key="opt.id">
                                                                            <label
                                                                                class="flex items-start justify-between gap-3 px-3 py-2 transition border border-blue-200 rounded-lg cursor-pointer hover:border-blue-500 dark:border-blue-500/40 dark:hover:border-blue-400 text-sm">
                                                                                <div class="min-w-0 flex-1">
                                                                                    <div class="font-semibold text-slate-800 dark:text-slate-100 truncate" x-text="opt.name"></div>
                                                                                    <template x-if="opt.description && String(opt.description).trim() !== ''">
                                                                                        <div class="mt-0.5 text-[11px] leading-5 text-slate-500 dark:text-slate-400 line-clamp-2"
                                                                                             x-text="opt.description"></div>
                                                                                    </template>
                                                                                </div>
                                                                                <input type="checkbox"
                                                                                       class="mt-0.5 w-4 h-4 shrink-0 text-blue-500 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 dark:border-slate-600 dark:bg-slate-800 dark:checked:bg-blue-500 dark:checked:border-blue-500"
                                                                                       :checked="isChecked(opt.id)"
                                                                                       @change="toggle(opt.id)">
                                                                            </label>
                                                                        </template>
                                                                    </div>
                                                                </div>

                                                                <div
                                                                    class="flex flex-col gap-2 px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-slate-800">
                                                                    <div class="flex items-center justify-end gap-2 shrink-0">
                                                                        <button type="button"
                                                                                class="shrink-0 px-3 py-1.5 text-sm text-gray-600 whitespace-nowrap bg-gray-200 rounded-md hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                                                                @click="closeModal(true)">
                                                                            انصراف
                                                                        </button>
                                                                        <button type="button"
                                                                                class="shrink-0 px-4 py-1.5 text-sm text-white whitespace-nowrap bg-blue-500 rounded-md hover:bg-blue-600"
                                                                                @click="closeModal(false)">
                                                                            تایید
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div
                            class="fixed inset-x-0 bottom-0 z-[10020] border-t border-blue-200 bg-blue-50/95 px-4 py-2 backdrop-blur md:hidden dark:border-slate-700 dark:bg-slate-900/95">
                            <div class="flex items-center gap-2">
                                <button type="button"
                                        @click="if ($wire && typeof $wire.applyFilters === 'function') { $wire.applyFilters(); } focusedField = null; openFilters = false"
                                        class="inline-flex flex-1 items-center justify-center rounded-xl bg-blue-500 px-4 py-2.5 font-normal text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300/70">
                                    اعمال فیلترها
                                </button>
                                <button type="button"
                                        @click="$wire.clearFilters(); focusedField = null; openFilters = false"
                                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 font-normal text-slate-700 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-200 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                    حذف همه
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- Active Filters Tags -->
                    @if($activeFilterCount > 0)
                        <div
                            class="hidden md:block pt-3 mt-4 px-3 pb-3 border-t border-gray-200 rounded-xl bg-white shadow-sm dark:bg-slate-900 dark:border-gray-700">
                            <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="font-medium text-gray-600 dark:text-gray-400">@lang('filters.active_filters_label')</span>
                                @foreach($filters as $key => $value)
                                    @if($value !== null && $value !== '' && $value !== [])
                                        @php
                                            $fieldId = str_replace(['_min', '_max', '_from', '_to'], '', $key);
                                            $fieldDefinition = $fields->firstWhere('unique_id', $fieldId);
                                            $fieldName = $fieldDefinition?->name ?? $key;
                                            $fieldType = $fieldDefinition?->type;
                                            $displayValue = is_array($value) ? implode(__('filters.separator'), $value) : $value;
                                            if ($fieldId === 'neighborhoods' && is_array($value) && isset($neighborhoodFilterOptions) && is_array($neighborhoodFilterOptions) && !empty($neighborhoodFilterOptions)) {
                                                $nameMap = collect($neighborhoodFilterOptions)->mapWithKeys(fn($opt) => [(string)($opt['id'] ?? '') => (string)($opt['name'] ?? '')])->toArray();
                                                $names = array_values(array_filter(array_map(fn($id) => $nameMap[(string)$id] ?? null, $value)));
                                                if (!empty($names)) {
                                                    $displayValue = implode(__('filters.separator'), $names);
                                                }
                                            }
                                            $isNumericLike = static function ($input) {
                                                if (is_int($input) || is_float($input)) {
                                                    return true;
                                                }
                                                if (!is_string($input)) {
                                                    return false;
                                                }
                                                $normalized = str_replace([',', ' '], '', trim($input));
                                                return $normalized !== '' && is_numeric($normalized);
                                            };
                                            $formatNumeric = static function ($input) {
                                                if (is_int($input) || is_float($input)) {
                                                    return number_format((float) $input);
                                                }
                                                if (!is_string($input)) {
                                                    return $input;
                                                }
                                                $normalized = str_replace([',', ' '], '', trim($input));
                                                if ($normalized === '' || !is_numeric($normalized)) {
                                                    return $input;
                                                }
                                                return number_format((float) $normalized);
                                            };
                                            if ($fieldType === 'twoSteps' && is_array($value) && count($value) > 3) {
                                                $displayValue = count($value) . ' انتخاب';
                                            }
                                            if ($isNumericLike($displayValue)) {
                                                $displayValue = $formatNumeric($displayValue);
                                            }
                                            if(str_ends_with($key, '_min')) {
                                                $displayValue = __('filters.from_value', ['value' => $displayValue]);
                                            } elseif(str_ends_with($key, '_max')) {
                                                $displayValue = __('filters.to_value', ['value' => $displayValue]);
                                            } elseif(str_ends_with($key, '_from')) {
                                                $displayValue = __('filters.from_value', ['value' => $displayValue]);
                                            } elseif(str_ends_with($key, '_to')) {
                                                $displayValue = __('filters.to_value', ['value' => $displayValue]);
                                            }
                                            $showCheck = in_array($fieldType, ['checkBox', 'feature'], true)
                                                && in_array($value, [true, 'true', 1, '1'], true);
                                        @endphp
                                        <span
                                            wire:key="desktop-active-filter-{{ $key }}"
                                            wire:loading.class="pointer-events-none opacity-70 animate-pulse"
                                            wire:target="filters.{{ $key }}"
                                            class="inline-flex items-center gap-1 rounded-lg border border-slate-300 bg-slate-100 px-2 py-1 font-normal text-slate-700 transition dark:border-slate-700 dark:bg-slate-800/70 dark:text-slate-200">
                                    <span>{{ $fieldName }}:</span>
                                    @if($showCheck)
                                                <svg class="size-3 text-slate-600 dark:text-slate-300"
                                                     viewBox="0 0 24 24"
                                                     fill="none" stroke="currentColor" stroke-width="2"
                                                     stroke-linecap="round"
                                                     stroke-linejoin="round">
                                            <path d="M5 13l4 4L19 7"></path>
                                        </svg>
                                            @else
                                                <span>{{ $displayValue }}</span>
                                            @endif
                                    <button wire:click="$set('filters.{{ $key }}', '')"
                                            wire:loading.attr="disabled"
                                            wire:target="filters.{{ $key }}"
                                            class="inline-flex size-4 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-200 hover:text-slate-700 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-slate-100">
                                        <svg wire:loading.remove wire:target="filters.{{ $key }}"
                                             class="size-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        <svg wire:loading wire:target="filters.{{ $key }}"
                                             class="size-3 animate-spin" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M12 3a9 9 0 1 0 9 9" stroke="currentColor" stroke-width="2"
                                                  stroke-linecap="round"/>
                                        </svg>
                                    </button>
                                </span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @once
            @push('scripts')
                <script>
                    window.thousandsInput = function (initialValue = '') {
                        return {
                            display: '',
                            raw: '',
                            initialValue,
                            init() {
                                const cleaned = this.clean(this.initialValue);
                                this.raw = cleaned;
                                this.display = this.format(cleaned);
                            },
                            clean(value) {
                                const normalized = String(value ?? '').replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
                                    .replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d));
                                return normalized.replace(/[^\d]/g, '');
                            },
                            format(value) {
                                if (!value) {
                                    return '';
                                }
                                return Number(value).toLocaleString('en-US');
                            },
                            onInput(event) {
                                const cleaned = this.clean(event.target.value);
                                this.raw = cleaned;
                                this.display = this.format(cleaned);
                                event.target.value = this.display;
                            }
                        };
                    };

                    window.registerTwoStepsModal = function () {
                        if (typeof Alpine === 'undefined') {
                            return;
                        }

                        if (Alpine.data('twoStepsModal')) {
                            return; // Already registered
                        }

                        Alpine.data('twoStepsModal', ({groups = [], entangled = [], filterKey = null}) => ({
                            entangled,
                            filterKey,
                            scrollY: 0,
                            wheelHandler: null,
                            state: {
                                open: false,
                                step: 1,
                                groups: Array.isArray(groups) ? groups : [],
                                selected: entangled,
                                showAllSelected: false,
                                activeIndex: 0,
                                searchBrand: '',
                                searchItem: '',
                                searchChild: '',
                                activeParentLabel: '',
                                activeParentChildren: []
                            },
                            init() {
                                if (!Array.isArray(this.state.selected)) {
                                    this.state.selected = this.state.selected ? [this.state.selected] : [];
                                }
                                this.ensureActiveIndex();
                                if (window.modalOpen === undefined) {
                                    window.modalOpen = false;
                                }
                                if (typeof Livewire !== 'undefined') {
                                    Livewire.hook('message.processed', () => {
                                        if (!window.modalOpen) {
                                            this.state.open = false;
                                        }
                                    });
                                }
                            },
                            lockPageScroll() {
                                this.scrollY = window.scrollY || window.pageYOffset || 0;
                                document.documentElement.classList.add('overflow-hidden');
                                document.body.classList.add('overflow-hidden');
                                document.body.style.position = 'fixed';
                                document.body.style.top = `-${this.scrollY}px`;
                                document.body.style.left = '0';
                                document.body.style.right = '0';
                                document.body.style.width = '100%';
                            },
                            unlockPageScroll() {
                                document.documentElement.classList.remove('overflow-hidden');
                                document.body.classList.remove('overflow-hidden');
                                document.body.style.position = '';
                                document.body.style.top = '';
                                document.body.style.left = '';
                                document.body.style.right = '';
                                document.body.style.width = '';
                                window.scrollTo(0, this.scrollY || 0);
                            },
                            getPreferredScrollContainer() {
                                if (this.state.step === 3 && this.$refs.childList) {
                                    return this.$refs.childList;
                                }
                                if (this.state.step === 2 && this.$refs.itemList) {
                                    return this.$refs.itemList;
                                }
                                const hasSearch = String(this.state.searchBrand || '').trim() !== '';
                                if (hasSearch && this.$refs.searchResultsList) {
                                    return this.$refs.searchResultsList;
                                }
                                return this.$refs.brandList || null;
                            },
                            bindGlobalWheelRedirect() {
                                this.unbindGlobalWheelRedirect();
                                this.wheelHandler = (event) => {
                                    if (!this.state.open) {
                                        return;
                                    }
                                    const scrollEl = this.getPreferredScrollContainer();
                                    if (!scrollEl) {
                                        return;
                                    }
                                    event.preventDefault();
                                    scrollEl.scrollTop += event.deltaY;
                                };
                                window.addEventListener('wheel', this.wheelHandler, {passive: false});
                            },
                            unbindGlobalWheelRedirect() {
                                if (this.wheelHandler) {
                                    window.removeEventListener('wheel', this.wheelHandler);
                                    this.wheelHandler = null;
                                }
                            },
                            openModal() {
                                this.state.open = true;
                                this.state.step = 1;
                                this.state.showAllSelected = false;
                                this.state.searchBrand = '';
                                this.state.searchItem = '';
                                this.ensureActiveIndex();
                                this.lockPageScroll();
                                this.bindGlobalWheelRedirect();
                                window.modalOpen = true;
                                this.$dispatch('filters-two-steps-modal', {open: true});
                            },
                            closeModal() {
                                this.syncFilter();
                                this.state.open = false;
                                this.unbindGlobalWheelRedirect();
                                this.unlockPageScroll();
                                window.modalOpen = false;
                                this.$dispatch('filters-two-steps-modal', {open: false});
                            },
                            syncFilter() {
                                if (typeof this.$wire === 'undefined' || !this.filterKey) {
                                    return;
                                }
                                const selected = Array.isArray(this.state.selected) ? [...this.state.selected] : [];
                                this.$wire.set(this.filterKey, selected);
                                if (typeof this.$wire.applyFilters === 'function') {
                                    this.$wire.applyFilters();
                                }
                            },
                            normalizeList(list) {
                                if (Array.isArray(list)) {
                                    return list;
                                }
                                if (list && typeof list === 'object') {
                                    return Object.values(list);
                                }
                                return [];
                            },
                            normalizeItem(item) {
                                if (item && typeof item === 'object' && !Array.isArray(item)) {
                                    return {
                                        name: String(item.name || item.label || ''),
                                         children: this.normalizeList(item.children || item.items || item.models || [])
                                    };
                                }

                                return {
                                    name: String(item || ''),
                                    children: []
                                };
                            },
                            normalizedGroups() {
                                return this.normalizeList(this.state.groups).map(group => ({
                                    ...group,
                                    brand: String(group.brand || ''),
                                    items: this.normalizeList(group.items).map(item => this.normalizeItem(item))
                                }));
                            },
                            itemHasChildren(item) {
                                return this.normalizeList(item.children).length > 0;
                            },
                            filteredGroups() {
                                const list = this.normalizedGroups();
                                const term = String(this.state.searchBrand || '').trim().toLowerCase();
                                if (!term) {
                                    return list;
                                }
                                return list.filter(group => String(group.brand || '').toLowerCase().includes(term));
                            },
                            searchResults() {
                                const term = String(this.state.searchBrand || '').trim().toLowerCase();
                                if (!term) {
                                    return [];
                                }
                                const results = [];
                                this.normalizedGroups().forEach((group, index) => {
                                    const brandName = String(group.brand || '');
                                    const brandNameLower = brandName.toLowerCase();
                                    const items = this.normalizeList(group.items).map(item => this.normalizeItem(item));
                                    if (brandNameLower.includes(term)) {
                                        results.push({type: 'brand', brand: brandName, index});
                                    }
                                    items.forEach(item => {
                                        const itemText = String(item.name || '');
                                        if (itemText.toLowerCase().includes(term)) {
                                            results.push({
                                                type: this.itemHasChildren(item) ? 'model_group' : 'item',
                                                brand: brandName,
                                                item: itemText,
                                                children: this.normalizeList(item.children),
                                                index
                                            });
                                        }
                                        this.normalizeList(item.children).forEach(child => {
                                            const childText = String(child);
                                            if (childText.toLowerCase().includes(term)) {
                                                results.push({
                                                    type: 'child',
                                                    brand: brandName,
                                                    parent: itemText,
                                                    item: childText,
                                                    index
                                                });
                                            }
                                        });
                                    });
                                });
                                return results;
                            },
                            searchResultItems() {
                                const seen = new Set();
                                const items = [];
                                this.searchResults().forEach(result => {
                                    if (result.type !== 'item' && result.type !== 'child') {
                                        return;
                                    }
                                    const itemText = String(result.item || '');
                                    if (!itemText || seen.has(itemText)) {
                                        return;
                                    }
                                    seen.add(itemText);
                                    items.push(itemText);
                                });
                                return items;
                            },
                            selectAllSearchResults() {
                                this.searchResultItems().forEach(item => {
                                    if (!this.isChecked(item)) {
                                        this.state.selected.push(item);
                                    }
                                });
                            },
                            deselectAllSearchResults() {
                                const searchItems = new Set(this.searchResultItems());
                                this.state.selected = this.state.selected.filter(item => !searchItems.has(item));
                            },
                            areAllSearchResultsSelected() {
                                const items = this.searchResultItems();
                                return items.length > 0 && items.every(item => this.isChecked(item));
                            },
                            toggleSelectAllSearchResults() {
                                if (this.areAllSearchResultsSelected()) {
                                    this.deselectAllSearchResults();
                                } else {
                                    this.selectAllSearchResults();
                                }
                            },
                            ensureActiveIndex() {
                                const list = this.filteredGroups();
                                if (list.length === 0) {
                                    this.state.activeIndex = 0;
                                } else if (this.state.activeIndex >= list.length) {
                                    this.state.activeIndex = 0;
                                }
                            },
                            openStepTwo(index) {
                                const list = this.filteredGroups();
                                if (list.length === 0) {
                                    return;
                                }
                                if (index >= list.length) {
                                    index = 0;
                                }
                                this.state.activeIndex = index;
                                this.state.searchItem = '';
                                this.state.searchChild = '';
                                this.state.activeParentLabel = '';
                                this.state.activeParentChildren = [];
                                this.state.step = 2;
                            },
                            openStepTwoByIndex(index) {
                                const list = this.normalizedGroups();
                                if (list.length === 0) {
                                    return;
                                }
                                if (index >= list.length) {
                                    index = 0;
                                }
                                this.state.activeIndex = index;
                                this.state.searchItem = '';
                                this.state.searchChild = '';
                                this.state.searchBrand = '';
                                this.state.activeParentLabel = '';
                                this.state.activeParentChildren = [];
                                this.state.step = 2;
                            },
                            openStepThree(item) {
                                const normalized = this.normalizeItem(item);
                                this.state.activeParentLabel = normalized.name;
                                this.state.activeParentChildren = this.normalizeList(normalized.children);
                                this.state.searchChild = '';
                                this.state.step = 3;
                            },
                            goBack() {
                                if (this.state.step === 3) {
                                    this.state.step = 2;
                                    this.state.searchChild = '';
                                    this.state.activeParentLabel = '';
                                    this.state.activeParentChildren = [];
                                    return;
                                }
                                this.state.step = 1;
                            },
                            currentGroup() {
                                const list = this.filteredGroups();
                                if (list.length === 0) {
                                    return null;
                                }
                                this.ensureActiveIndex();
                                return list[this.state.activeIndex] || null;
                            },
                            currentGroupName() {
                                const group = this.currentGroup();
                                return group ? group.brand : '';
                            },
                            currentItems() {
                                const group = this.currentGroup();
                                if (!group) {
                                    return [];
                                }
                                const items = this.normalizeList(group.items).map(item => this.normalizeItem(item));
                                if (!this.state.searchItem) {
                                    return items;
                                }
                                return items.filter(item => String(item.name || '').toLowerCase().includes(this.state.searchItem.toLowerCase()));
                            },
                            currentLeafItems() {
                                return this.currentItems().filter(item => !this.itemHasChildren(item));
                            },
                            currentChildren() {
                                const items = this.normalizeList(this.state.activeParentChildren)
                                    .map(item => this.normalizeItem(item).name)
                                    .filter(Boolean);
                                if (!this.state.searchChild) {
                                    return items;
                                }
                                return items.filter(item => String(item).toLowerCase().includes(this.state.searchChild.toLowerCase()));
                            },
                            toggle(item) {
                                if (this.isChecked(item)) {
                                    this.state.selected = this.state.selected.filter(value => value !== item);
                                } else {
                                    this.state.selected = [...this.state.selected, item];
                                }
                            },
                            selectAllCurrent() {
                                this.currentLeafItems().forEach(item => {
                                    if (!this.isChecked(item.name)) {
                                        this.state.selected.push(item.name);
                                    }
                                });
                            },
                            deselectAllCurrent() {
                                const currentItemsSet = new Set(this.currentLeafItems().map(item => item.name));
                                this.state.selected = this.state.selected.filter(item => !currentItemsSet.has(item));
                            },
                            areAllCurrentSelected() {
                                const items = this.currentLeafItems();
                                return items.length > 0 && items.every(item => this.isChecked(item.name));
                            },
                            toggleSelectAllCurrent() {
                                if (this.areAllCurrentSelected()) {
                                    this.deselectAllCurrent();
                                } else {
                                    this.selectAllCurrent();
                                }
                            },
                            selectAllChildren() {
                                this.currentChildren().forEach(item => {
                                    if (!this.isChecked(item)) {
                                        this.state.selected.push(item);
                                    }
                                });
                            },
                            deselectAllChildren() {
                                const currentItemsSet = new Set(this.currentChildren());
                                this.state.selected = this.state.selected.filter(item => !currentItemsSet.has(item));
                            },
                            areAllChildrenSelected() {
                                const items = this.currentChildren();
                                return items.length > 0 && items.every(item => this.isChecked(item));
                            },
                            toggleSelectAllChildren() {
                                if (this.areAllChildrenSelected()) {
                                    this.deselectAllChildren();
                                } else {
                                    this.selectAllChildren();
                                }
                            },
                            isChecked(item) {
                                return this.state.selected.includes(item);
                            },
                            clearSelection() {
                                this.state.selected = [];
                                this.state.showAllSelected = false;
                                this.syncFilter();
                            },
                            badgeLabel() {
                                if (this.state.selected.length === 0) {
                                    return @js(__('filters.choose'));
                                }
                                if (this.state.selected.length <= 2) {
                                    return this.state.selected.join(@js(__('filters.separator')));
                                }
                                const moreTemplate = @js(__('filters.and_more', ['count' => ':count']));
                                return `${this.state.selected.slice(0, 2).join(@js(__('filters.separator')))} ${moreTemplate.replace(':count', this.state.selected.length - 2)}`;
                            }
                        }));
                    }

                    // Register on alpine:init for initial page load
                    document.addEventListener('alpine:init', window.registerTwoStepsModal);

                    // Register immediately if Alpine is already available (for wire:navigate)
                    if (typeof Alpine !== 'undefined' && !Alpine.data('twoStepsModal')) {
                        window.registerTwoStepsModal();
                    }

                    window.registerNeighborhoodsModal = function () {
                        if (typeof Alpine === 'undefined') {
                            return;
                        }

                        if (Alpine.data('neighborhoodsModal')) {
                            return;
                        }

                        Alpine.data('neighborhoodsModal', ({options = [], entangled = [], filterKey = null, title = ''}) => ({
                            entangled,
                            filterKey,
                            title,
                            scrollY: 0,
                            initialSelected: [],
                            state: {
                                open: false,
                                options: Array.isArray(options) ? options : [],
                                selected: entangled,
                                search: '',
                            },
                            init() {
                                if (!Array.isArray(this.state.selected)) {
                                    this.state.selected = this.state.selected ? [this.state.selected] : [];
                                }
                                this.initialSelected = Array.isArray(this.state.selected) ? [...this.state.selected] : [];
                                if (window.modalOpen === undefined) {
                                    window.modalOpen = false;
                                }
                            },
                            lockPageScroll() {
                                this.scrollY = window.scrollY || window.pageYOffset || 0;
                                document.documentElement.classList.add('overflow-hidden');
                                document.body.classList.add('overflow-hidden');
                                document.body.style.position = 'fixed';
                                document.body.style.top = `-${this.scrollY}px`;
                                document.body.style.left = '0';
                                document.body.style.right = '0';
                                document.body.style.width = '100%';
                            },
                            unlockPageScroll() {
                                document.documentElement.classList.remove('overflow-hidden');
                                document.body.classList.remove('overflow-hidden');
                                document.body.style.position = '';
                                document.body.style.top = '';
                                document.body.style.left = '';
                                document.body.style.right = '';
                                document.body.style.width = '';
                                window.scrollTo(0, this.scrollY || 0);
                            },
                            openModal() {
                                this.state.open = true;
                                this.state.search = '';
                                this.initialSelected = Array.isArray(this.state.selected) ? [...this.state.selected] : [];
                                if (!Array.isArray(this.state.selected)) {
                                    this.state.selected = [];
                                }
                                this.lockPageScroll();
                                window.modalOpen = true;
                                this.$dispatch('filters-neighborhoods-modal', {open: true});
                            },
                            closeModal(isCancel = false) {
                                if (!isCancel) {
                                    this.syncFilter();
                                } else {
                                    this.state.selected = Array.isArray(this.initialSelected) ? [...this.initialSelected] : [];
                                }
                                this.state.open = false;
                                this.unlockPageScroll();
                                window.modalOpen = false;
                                this.$dispatch('filters-neighborhoods-modal', {open: false});
                            },
                            syncFilter() {
                                if (typeof this.$wire === 'undefined' || !this.filterKey) {
                                    return;
                                }
                                const selected = Array.isArray(this.state.selected) ? [...this.state.selected] : [];
                                this.$wire.set(this.filterKey, selected);
                                if (typeof this.$wire.applyFilters === 'function') {
                                    this.$wire.applyFilters();
                                }
                            },
                            normalizedSearch() {
                                return String(this.state.search || '').trim().toLowerCase();
                            },
                            filteredOptions() {
                                const term = this.normalizedSearch();
                                if (!term) {
                                    return this.state.options;
                                }
                                return this.state.options
                                    .map(opt => {
                                        const name = String(opt.name || '').toLowerCase();
                                        const description = String(opt.description || '').toLowerCase();
                                        const nameMatchIndex = name.indexOf(term);
                                        const descMatchIndex = description.indexOf(term);

                                        const matches = nameMatchIndex !== -1 || descMatchIndex !== -1;
                                        if (!matches) {
                                            return null;
                                        }

                                        return {
                                            ...opt,
                                            __rank: nameMatchIndex !== -1 ? 0 : 1,
                                            __pos: nameMatchIndex !== -1 ? nameMatchIndex : descMatchIndex,
                                        };
                                    })
                                    .filter(Boolean)
                                    .sort((a, b) => {
                                        if (a.__rank !== b.__rank) {
                                            return a.__rank - b.__rank;
                                        }
                                        if (a.__pos !== b.__pos) {
                                            return a.__pos - b.__pos;
                                        }
                                        return String(a.name || '').localeCompare(String(b.name || ''), 'fa');
                                    })
                                    .map(({__rank, __pos, ...opt}) => opt);
                            },
                            toggle(id) {
                                const strId = String(id);
                                if (this.isChecked(strId)) {
                                    this.state.selected = this.state.selected.filter(value => String(value) !== strId);
                                } else {
                                    this.state.selected = [...this.state.selected, strId];
                                }
                            },
                            isChecked(id) {
                                const strId = String(id);
                                return Array.isArray(this.state.selected) && this.state.selected.some(v => String(v) === strId);
                            },
                            clearSelection() {
                                this.state.selected = [];
                            },
                            visibleIds() {
                                return this.filteredOptions().map(opt => String(opt.id));
                            },
                            areAllVisibleSelected() {
                                const ids = this.visibleIds();
                                if (ids.length === 0) {
                                    return false;
                                }
                                return ids.every(id => this.isChecked(id));
                            },
                            toggleSelectAllVisible() {
                                const ids = this.visibleIds();
                                if (ids.length === 0) {
                                    return;
                                }
                                if (this.areAllVisibleSelected()) {
                                    this.state.selected = this.state.selected.filter(id => !ids.includes(String(id)));
                                } else {
                                    const set = new Set((this.state.selected || []).map(v => String(v)));
                                    ids.forEach(id => set.add(String(id)));
                                    this.state.selected = Array.from(set);
                                }
                            },
                            badgeLabel() {
                                const selectedIds = Array.isArray(this.state.selected) ? this.state.selected.map(v => String(v)) : [];
                                if (selectedIds.length === 0) {
                                    return @js(__('filters.choose'));
                                }
                                const nameMap = new Map((this.state.options || []).map(o => [String(o.id), String(o.name)]));
                                const names = selectedIds.map(id => nameMap.get(String(id)) || id).filter(Boolean);
                                if (names.length <= 2) {
                                    return names.join(@js(__('filters.separator')));
                                }
                                const moreTemplate = @js(__('filters.and_more', ['count' => ':count']));
                                return `${names.slice(0, 2).join(@js(__('filters.separator')))} ${moreTemplate.replace(':count', names.length - 2)}`;
                            },
                        }));
                    };

                    document.addEventListener('alpine:init', window.registerNeighborhoodsModal);
                    if (typeof Alpine !== 'undefined' && !Alpine.data('neighborhoodsModal')) {
                        window.registerNeighborhoodsModal();
                    }
                </script>
    @endpush
    @endonce
