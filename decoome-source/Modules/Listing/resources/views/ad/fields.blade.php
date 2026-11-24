@extends('listing::layouts.master')
@section('dashboard_content')
    <script src="/assets/js/num2persian-min.js?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"></script>

    <script
        type="text/javascript"
        src="/assets/js/jalalidatepicker.min.js"
    ></script>

    <link
        rel="stylesheet"
        href="/assets/css/jalalidatepicker.min.css"
    />

    @if ($errors->any())
        @php
            $id = [];
            $name = [];
        @endphp
        @foreach($fields as $field)
            @php
                $id[] = $field->unique_id;
                $name[] = $field->name;
            @endphp

        @endforeach
        <div
            class="hidden px-2 py-4 mb-4 text-sm text-center text-white bg-rose-500 md:mb-6 rounded-2xl animate__animated animate__backInDown">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="inline stroke-current size-6 " fill="none"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0M3.124 7.5A8.969 8.969 0 015.292 3m13.416 0a8.969 8.969 0 012.168 4.5"/>
            </svg>
            <hr class="my-2">
            <ul>
                @foreach ($errors->all() as $error)
                    <li class="mb-1">{{ str_replace(['today' , 'now'] , [__('validation.attributes.today') , __('validation.attributes.now') ] , str_replace($id , $name , $error)) }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl p-4 dark:bg-gray-900 container mx-auto w-full lg:max-w-[80%] xl:max-w-[40%]">
        @if($referrer_url)
            <div class="mb-6">
                <a href="{{ $referrer_url }}"
                   wire:navigate
                   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-lg shadow-sm">
                    <div class="flex items-center justify-center w-6 h-6 rounded-md bg-slate-100 dark:bg-slate-700">
                        <svg
                            class="w-4 h-4 text-slate-500 dark:text-slate-300 rtl:rotate-180"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2.5"
                                  d="M15 19l-7-7 7-7"/>
                        </svg>
                    </div>
                    <span>@lang('ui.back')</span>
                </a>
            </div>
        @endif

        @php
            $initialFieldValues = [];
            $conditionalLogic = [];

            foreach ($fields as $field) {
                $fieldValue = old($field->unique_id, $details[$field->unique_id] ?? '');

                if (in_array($field->type, ['checkBox', 'feature'], true)) {
                    $fieldValue = ($details[$field->unique_id] ?? old($field->unique_id) ?? null) === 'true' || ($details[$field->unique_id] ?? old($field->unique_id) ?? null) === true;
                } elseif ($field->type === 'multipleSelect') {
                    $fieldValue = $details[$field->unique_id] ?? old($field->unique_id, []);
                    if (is_string($fieldValue)) {
                        $fieldValue = strlen(trim($fieldValue)) ? array_map('trim', explode('|', $fieldValue)) : [];
                    }
                } elseif ($field->type === 'timeRange') {
                    $fieldValue = $details[$field->unique_id] ?? old($field->unique_id) ?? '';
                }

                $initialFieldValues[$field->unique_id] = $fieldValue;

                $logic = is_array($field->conditional_logic)
                    ? $field->conditional_logic
                    : (json_decode($field->conditional_logic ?? '', true) ?: null);

                if (!empty($logic['enabled']) && !empty($logic['rules']) && is_array($logic['rules'])) {
                    $conditionalLogic[$field->unique_id] = $logic;
                }
            }
        @endphp

        <form method="post" class="container mx-auto"
              x-data="listingConditionalFields(@js($initialFieldValues), @js($conditionalLogic))"
              @input="updateFieldFromEvent($event)"
              @change="updateFieldFromEvent($event)"
              @listing-field-updated.window="setValue($event.detail.id, $event.detail.value)">
            @csrf
            @foreach($fields as $field)
                <div class="w-full mb-4 form-control"
                     x-show="shouldShow(@js($field->unique_id))"
                     x-effect="setFieldDisabled($el, @js($field->unique_id))"
                     x-cloak>
                    @if($errors->has($field->unique_id))
                        <div class="p-2 mt-2 text-white rounded-lg bg-rose-500">
                            {{ str_replace($id , $name , $error) }}
                        </div>

                    @endif
                    @switch($field->type)
                        @case('text')
                            @php
                                $placeholder = ($field->help_text && strlen($field->help_text) <= 50) ? $field->help_text : $field->name;
                            @endphp
                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if(str_contains( $field->validations , 'required'))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <input id="{{ $field->unique_id }}" name="{{ $field->unique_id }}"
                                   value="{{ $details[$field->unique_id] ?? old($field->unique_id) ?? null }}" type="text"
                                   placeholder="{{ $placeholder }}"
                                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                                   @if(str_contains( $field->validations , 'required')) required @endif
                                   autocomplete="off"/>
                            @break

                        @case('number')
                            @php
                                $placeholder = ($field->help_text && strlen($field->help_text) <= 50) ? $field->help_text : $field->name;
                            @endphp
                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if(str_contains( $field->validations , 'required'))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <input id="{{ $field->unique_id }}" name="{{ $field->unique_id }}"
                                   value="{{ $details[$field->unique_id] ?? old($field->unique_id) ?? null }}" type="tel"
                                   placeholder="{{ $placeholder }}"
                                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200 ts"
                                   oninput="this.value = fixNumbers(this.value)"
                                   @if(str_contains( $field->validations , 'required')) required @endif
                                   autocomplete="off"/>
                            @break

                        @case('iranMobile')
                        @case('iranLandline')
                            @php
                                $placeholder = ($field->help_text && strlen($field->help_text) <= 50) ? $field->help_text : $field->name;
                            @endphp
                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if(str_contains( $field->validations , 'required'))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <input id="iranMobile" name="{{ $field->unique_id }}"
                                   oninput="if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);this.value = fixNumbers(this.value)"
                                   maxlength="11"
                                   value="{{ $details[$field->unique_id] ?? old($field->unique_id) ?? null }}" type="tel"
                                   placeholder="{{ $placeholder }}"
                                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                                   @if(str_contains( $field->validations , 'required')) required @endif
                                   autocomplete="off"/>
                            @break

                        @case('email')
                            @php
                                $placeholder = ($field->help_text && strlen($field->help_text) <= 50) ? $field->help_text : $field->name;
                            @endphp
                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if(str_contains( $field->validations , 'required'))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <input id="iranMobile" name="{{ $field->unique_id }}"
                                   value="{{ $details[$field->unique_id] ?? old($field->unique_id) ?? null }}" type="email"
                                   placeholder="{{ $placeholder }}"
                                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                                   @if(str_contains( $field->validations , 'required')) required @endif
                                   autocomplete="off"/>
                            @break

                        @case('price')
                            @php
                                $placeholder = ($field->help_text && strlen($field->help_text) <= 50) ? $field->help_text : $field->name;
                            @endphp
                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if(str_contains( $field->validations , 'required'))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <input id="{{ $field->unique_id }}" name="{{ $field->unique_id }}"
                                   value="{{ $details[$field->unique_id] ?? old($field->unique_id) ?? null }}" type="tel"
                                   placeholder="{{ $placeholder }}"
                                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                                   @if(str_contains( $field->validations , 'required')) required @endif
                                   autocomplete="off"/>
                            <div class="mt-2 text-sm text-left text-neutral-500 dark:text-neutral-300"
                                 id="price_label_{{ $field->unique_id }}"></div>

                            <script>
                                document.getElementById('{{ $field->unique_id }}').onkeyup = function () {
                                    if (document.getElementById('{{ $field->unique_id }}').value !== '') {
                                        document.getElementById('price_label_{{ $field->unique_id }}').textContent = (document.getElementById('{{ $field->unique_id }}').value.num2persian()) +
                                            ' تومان';
                                        document.getElementById('price_label_{{ $field->unique_id }}').style.display = 'block';
                                    } else {
                                        document.getElementById('price_label_{{ $field->unique_id }}').style.display = 'none';
                                    }
                                };
                            </script>
                            @break

                        @case('url')
                            @php
                                $placeholder = ($field->help_text && strlen($field->help_text) <= 50) ? $field->help_text : $field->name;
                            @endphp
                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if(str_contains( $field->validations , 'required'))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <input id="{{ $field->unique_id }}" name="{{ $field->unique_id }}"
                                   value="{{ $details[$field->unique_id] ?? old($field->unique_id) ?? null }}" type="url"
                                   style="direction: ltr" placeholder="{{ $placeholder }}"
                                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                                   @if(str_contains( $field->validations , 'required')) required @endif
                                   autocomplete="off"/>
                            @break

                        @case('checkBox')
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <div
                                class="flex flex-row border-2 rounded-lg dark:border-slate-700 border-slate-300 dark:bg-gray-800">
                                <label
                                    class="inline-flex items-center justify-between flex-1 w-full px-2 py-3 cursor-pointer me-auto md:px-4 lg:px-6">
                                    <span
                                        class="text-sm font-medium ms-3 text-neutral-900 dark:text-neutral-300 me-4">{{ $field->name }}</span>
                                    <input name="{{ $field->unique_id }}" id="{{ $field->unique_id }}" type="checkbox"
                                           @if($details[$field->unique_id] ?? null)
                                               checked="checked"
                                           @endif value="true"
                                           class="sr-only peer ms-auto">
                                    <div
                                        class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            @break

                        @case('feature')
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <div
                                class="flex flex-row border-2 rounded-lg dark:border-slate-700 border-slate-300 dark:bg-gray-800">
                                <label
                                    class="inline-flex items-center justify-between flex-1 w-full px-2 py-3 cursor-pointer me-auto md:px-4 lg:px-6">
                                    <span
                                        class="flex flex-row items-center text-sm font-medium align-middle ms-3 text-neutral-900 dark:text-neutral-300 me-4">
                                        @if($field->icon)
                                            {!! str_replace('size-8 mx-auto block my-2 opacity-50' , 'inline size-6 me-2 opacity-70' , $field->icon) !!}
                                        @endif
                                        <span>
                                            {{ $field->name }}
                                        </span>
                                    </span>
                                    <input name="{{ $field->unique_id }}" id="{{ $field->unique_id }}" type="checkbox"
                                           @if(array_key_exists($field->unique_id , $details) && $details[$field->unique_id] == 'true' ?? null) checked="checked"
                                           @endif value="true"
                                           class="sr-only peer ms-auto">
                                    <div
                                        class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            @break

                        @case('select')
                            @php
                                $selectOptions = json_decode($field->answers, true) ?? [];
                                $showSelectSearch = count($selectOptions) > 10;
                                $selectedValue = $details[$field->unique_id] ?? old($field->unique_id) ?? '';
                                $isRequired = str_contains($field->validations, 'required');
                            @endphp
                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if($isRequired)
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <div x-data="{
                                    open: false,
                                    selected: @js($selectedValue),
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
                                <input type="hidden"
                                       id="{{ $field->unique_id }}"
                                       name="{{ $field->unique_id }}"
                                       x-model="selected"
                                       x-effect="$dispatch('listing-field-updated', { id: @js($field->unique_id), value: selected })"
                                       @if($isRequired) required @endif>

                                <button type="button"
                                        @click="openModal()"
                                        class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 border-slate-200 px-3 text-right">
                                    <span x-text="selected ? selected : 'انتخاب کنید'"
                                          :class="selected ? 'text-gray-800 dark:text-white' : 'text-neutral-400 dark:text-neutral-500'"></span>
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
                                                            @click="selected = ''; closeModal()"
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
                                                <div class="flex min-h-full flex-col justify-center space-y-2">
                                                    @foreach($selectOptions as $option)
                                                        <button type="button"
                                                                @click="selected = @js($option); closeModal()"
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
                            @break

                        @case('multipleSelect')
                            @php
                                $rawOptions = $details[$field->unique_id] ?? '';
                                $cleanOptions = [];

                                if (is_string($rawOptions) && strlen(trim($rawOptions)) > 0) {
                                    $cleanOptions = array_map(function($item) {
                                        $item = preg_replace('/[\x{00A0}\x{200C}\x{200B}\x{202F}]/u', ' ', $item);
                                        $item = str_replace('&nbsp;', ' ', $item);
                                        $item = preg_replace('/\s+/u', ' ', $item);
                                        return trim($item);
                                    }, array_map('trim', explode('|', $rawOptions)));
                                }
                            @endphp
                            <div
                                x-data="{
                                                checkboxes: [],
                                                selectAll: false,
                                                init() {
                                                    this.checkboxes = Array.from($el.querySelectorAll('input[name=\'{{ $field->unique_id }}[]\']'));
                                                    this.selectAll = this.checkboxes.every(cb => cb.checked);

                                                    this.checkboxes.forEach(cb => {
                                                        cb.addEventListener('change', () => {
                                                            this.selectAll = this.checkboxes.every(c => c.checked);
                                                        });
                                                    });
                                                },
                                                toggleAll() {
                                                    this.checkboxes.forEach(cb => cb.checked = this.selectAll);
                                                }
                                            }"
                                class="flex flex-col border-2 rounded-lg dark:border-slate-700 border-slate-300 dark:bg-gray-800"
                            >
                                <label class="label">
                                    <span class="my-2 font-medium label-text dark:text-white ms-2">{{ $field->name }}</span>
                                </label>
                                @if($field->help_text)
                                    <div class="mx-2 mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                        {{ $field->help_text }}
                                    </div>
                                @endif
                                <label
                                    class="inline-flex items-center justify-between flex-1 w-full px-2 py-3 cursor-pointer me-auto md:px-4 lg:px-6">
                                    <span class="text-sm ms-3 text-neutral-900 dark:text-neutral-300 me-4">
                                        @lang('ui.select_all')
                                    </span>
                                    <input type="checkbox"
                                           x-model="selectAll"
                                           @change="toggleAll"
                                           class="sr-only peer ms-auto">
                                    <div
                                        class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>


                                @foreach(json_decode($field->answers) as $option)
                                    <hr class="my-1 dark:border-slate-700 border-slate-200 opacity-20 mx-auto w-[95%]">
                                    <label
                                        class="inline-flex items-center justify-between flex-1 w-full px-2 py-3 cursor-pointer me-auto md:px-4 lg:px-6">
                                        <span
                                            class="text-sm ms-3 text-neutral-900 dark:text-neutral-300 me-4">{{ $option }}</span>
                                        <input name="{{ $field->unique_id }}[]" id="{{ $option }}" type="checkbox"
                                               @if(array_key_exists($field->unique_id , $details) && in_array(trim(preg_replace('/[\x{00A0}\x{200C}\x{200B}\x{202F}]/u', ' ', str_replace('&nbsp;', ' ', $option))),$cleanOptions))
                                                   checked
                                               @endif
                                               value="{{ trim($option) }}"
                                               class="sr-only peer ms-auto">
                                        <div
                                            class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                    </label>
                                @endforeach
                            </div>
                            @break

                        @case('timeRange')
                            @php
                                $timeRangeValue = $details[$field->unique_id] ?? old($field->unique_id) ?? '';
                                $timeRangeValue = is_string($timeRangeValue) ? $timeRangeValue : '';
                                $timeParts = array_map('trim', explode('-', $timeRangeValue, 2));
                                $timeFrom = old($field->unique_id . '_from') ?? ($timeParts[0] ?? '');
                                $timeTo = old($field->unique_id . '_to') ?? ($timeParts[1] ?? '');
                            @endphp
                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if(str_contains( $field->validations , 'required'))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <div class="grid grid-cols-1 gap-2 md:grid-cols-2">
                                <div>
                                    <label class="label">
                                        <span class="label-text dark:text-white">@lang('filters.from')</span>
                                    </label>
                                    <input id="{{ $field->unique_id }}_from" name="{{ $field->unique_id }}_from"
                                           value="{{ $timeFrom }}" type="time"
                                           class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                                           @if(str_contains( $field->validations , 'required')) required @endif
                                           autocomplete="off"/>
                                </div>
                                <div>
                                    <label class="label">
                                        <span class="label-text dark:text-white">@lang('filters.to')</span>
                                    </label>
                                    <input id="{{ $field->unique_id }}_to" name="{{ $field->unique_id }}_to"
                                           value="{{ $timeTo }}" type="time"
                                           class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                                           @if(str_contains( $field->validations , 'required')) required @endif
                                           autocomplete="off"/>
                                </div>
                            </div>
                            @break

                        @case('pDateFNow')
                        @case('pDateUNow')
                            @php
                                $placeholder = ($field->help_text && strlen($field->help_text) <= 50) ? $field->help_text : $field->name;
                            @endphp
                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if(str_contains( $field->validations , 'required'))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <input id="{{ $field->unique_id }}" name="{{ $field->unique_id }}"
                                   value="{{ Verta($details[$field->unique_id] ?? old($field->unique_id) ?? now())->format('Y/m/d') ?? null }}"
                                   type="text"
                                   placeholder="{{ $placeholder }}"
                                   class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                                   data-jdp
                                   @if($field->type == 'pDateFNow')
                                       data-jdp-min-date="today"
                                   @else
                                       data-jdp-max-date="today"
                                   @endif
                                   data-jdp-only-date
                                   @if(str_contains( $field->validations , 'required'))
                                       required
                                   @endif
                                   autocomplete="off"/>
                            @break

                        @case('textarea')
                            @php
                                $placeholder = ($field->help_text && strlen($field->help_text) <= 50) ? $field->help_text : $field->name;
                            @endphp
                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if(str_contains( $field->validations , 'required'))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif
                            <textarea id="{{ $field->unique_id }}" name="{{ $field->unique_id }}" style="min-height: 100px"
                                      type="text"
                                      placeholder="{{ $placeholder }}"
                                      @if(str_contains( $field->validations , 'required'))
                                          required
                                      @endif
                                      class="w-full rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xsborder-slate-200">{{ $details[$field->unique_id] ?? old($field->unique_id) ?? null }}</textarea>
                            @break

                        @case('twoSteps')
                            @php
                                $phoneCategory = Illuminate\Support\Facades\DB::table('models')->where('id', $field->list_id)->first();
                                $brands = $phoneCategory ? (json_decode($phoneCategory->models ?? '[]', true) ?? []) : [];

                                // Lists can be stored either directly or inside a models/brands wrapper.
                                // Normalize associative lists here so the field is still rendered when a
                                // third level has been added to the list.
                                if (is_array($brands) && isset($brands['models']) && is_array($brands['models'])) {
                                    $brands = $brands['models'];
                                } elseif (is_array($brands) && isset($brands['brands']) && is_array($brands['brands'])) {
                                    $brands = $brands['brands'];
                                }

                                if (is_array($brands) && !array_is_list($brands)) {
                                    $brands = collect($brands)->map(function ($items, $brand) {
                                        return [
                                            'brand' => (string) $brand,
                                            'items' => is_array($items) ? $items : [],
                                        ];
                                    })->values()->all();
                                }

                                $brands = is_array($brands) ? array_values($brands) : [];
                                $initialValue = $details[$field->unique_id] ?? old($field->unique_id) ?? '';
                            @endphp

                            @if(!$phoneCategory)
                                @break
                            @endif

                            <label class="label">
                                <span class="label-text dark:text-white">{{ $field->name }}
                                    @if(str_contains( $field->validations , 'required'))
                                        <span class="text-rose-500">*</span>
                                    @endif
                                </span>
                            </label>
                            @php
                                $placeholder = ($field->help_text && strlen($field->help_text) <= 50) ? $field->help_text : $field->name;
                            @endphp
                            @if($field->help_text)
                                <div class="mb-2 text-sm text-neutral-500 dark:text-neutral-400 bg-blue-500/20 p-2 rounded-lg">
                                    {{ $field->help_text }}
                                </div>
                            @endif

                            <div x-data="{
                                            open_modal: false,
                                            step: 1,
                                            brands: @js($brands),
                                            brandGroups: [],
                                            brandsInitialized: false,
                                            selected_brand_items: [],
                                            selected_child_items: [],
                                            selected_parent_label: '',
                                            selected_model: @js($initialValue),
                                            searchBrands: '',
                                            searchModels: '',
                                            searchChildren: '',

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

                                            toBrandGroups(source) {
                                                if (!source || typeof source !== 'object') {
                                                    return [];
                                                }

                                                if (Array.isArray(source)) {
                                                    return source.map((entry, index) => {
                                                        if (entry && typeof entry === 'object' && !Array.isArray(entry)) {
                                                            const brandName = String(entry.brand || entry.name || index);
                                                            return {
                                                                brand: brandName,
                                                                items: this.normalizeList(entry.items || entry.models || []).map(item => this.normalizeItem(item))
                                                            };
                                                        }
                                                        return {
                                                            brand: String(entry || index),
                                                            items: []
                                                        };
                                                    });
                                                }

                                                return Object.entries(source).map(([brandName, value]) => {
                                                    if (value && typeof value === 'object' && !Array.isArray(value) && ('items' in value || 'models' in value)) {
                                                        return {
                                                            brand: String(value.brand || brandName),
                                                            items: this.normalizeList(value.items || value.models || []).map(item => this.normalizeItem(item))
                                                        };
                                                    }

                                                    return {
                                                        brand: String(brandName),
                                                        items: this.normalizeList(value).map(item => this.normalizeItem(item))
                                                    };
                                                });
                                            },

                                            initBrands() {
                                                this.brandGroups = this.toBrandGroups(this.brands);
                                                this.brandsInitialized = true;
                                            },

                                            itemHasChildren(item) {
                                                return this.normalizeList(item.children).length > 0;
                                            },

                                            filteredBrands() {
                                                const items = this.brandsInitialized ? this.brandGroups : [];
                                                if (!this.searchBrands) {
                                                    return items;
                                                }
                                                return items.filter(brand => String(brand.brand || '').toLowerCase().includes(this.searchBrands.toLowerCase()));
                                            },

                                            openBrand(brand) {
                                                this.selected_brand_items = this.normalizeList(brand.items).map(item => this.normalizeItem(item));
                                                this.selected_child_items = [];
                                                this.selected_parent_label = '';
                                                this.searchModels = '';
                                                this.searchChildren = '';
                                                this.step = 2;
                                            },

                                            filteredModels() {
                                                const items = this.normalizeList(this.selected_brand_items).map(item => this.normalizeItem(item));
                                                if (!this.searchModels) {
                                                    return items;
                                                }
                                                return items.filter(item => String(item.name || '').toLowerCase().includes(this.searchModels.toLowerCase()));
                                            },

                                            openChildren(item) {
                                                const normalized = this.normalizeItem(item);
                                                this.selected_parent_label = normalized.name;
                                                this.selected_child_items = this.normalizeList(normalized.children);
                                                this.searchChildren = '';
                                                this.step = 3;
                                            },

                                            filteredChildren() {
                                                const items = this.normalizeList(this.selected_child_items);
                                                if (!this.searchChildren) {
                                                    return items;
                                                }
                                                return items.filter(item => String(item).toLowerCase().includes(this.searchChildren.toLowerCase()));
                                            },

                                             chooseItem(item) {
                                                 const normalized = this.normalizeItem(item);
                                                 const children = this.normalizeList(normalized.children);

                                                 // A second-level item with children is only a group.
                                                 // It must open step three and cannot be selected itself.
                                                 if (children.length > 0) {
                                                     this.selected_parent_label = normalized.name;
                                                     this.selected_child_items = children;
                                                     this.searchChildren = '';
                                                     this.step = 3;
                                                     return;
                                                 }

                                                this.selected_model = normalized.name;
                                                this.closeModal();
                                            },

                                            chooseChild(child) {
                                                this.selected_model = String(child || '');
                                                this.closeModal();
                                            },

                                            closeModal() {
                                                this.open_modal = false;
                                                if (typeof window.modalOpen !== 'undefined') {
                                                    window.modalOpen = false;
                                                }
                                                this.step = 1;
                                                this.selected_brand_items = [];
                                                this.selected_child_items = [];
                                                this.selected_parent_label = '';
                                                this.searchBrands = '';
                                                this.searchModels = '';
                                                this.searchChildren = '';
                                            },

                                            searchResults() {
                                                const term = String(this.searchBrands || '').trim().toLowerCase();
                                                if (!term) {
                                                    return [];
                                                }

                                                const results = [];
                                                const groups = this.brandsInitialized ? this.brandGroups : [];
                                                groups.forEach(brand => {
                                                    const brandName = String(brand.brand || '');
                                                    const items = this.normalizeList(brand.items).map(item => this.normalizeItem(item));

                                                    if (brandName.toLowerCase().includes(term)) {
                                                        results.push({ type: 'brand', brand: brandName, items });
                                                    }

                                                    items.forEach(item => {
                                                        const itemText = String(item.name || '');
                                                        if (itemText.toLowerCase().includes(term)) {
                                                            results.push({
                                                                type: this.itemHasChildren(item) ? 'model-group' : 'item',
                                                                brand: brandName,
                                                                item: itemText,
                                                                children: this.normalizeList(item.children)
                                                            });
                                                        }

                                                        this.normalizeList(item.children).forEach(child => {
                                                            const childText = String(child);
                                                            if (childText.toLowerCase().includes(term)) {
                                                                results.push({
                                                                    type: 'child',
                                                                    brand: brandName,
                                                                    parent: itemText,
                                                                    item: childText
                                                                });
                                                            }
                                                        });
                                                    });
                                                });

                                                return results;
                                            }
                                        }"
                                 x-effect="$dispatch('listing-field-updated', { id: @js($field->unique_id), value: selected_model })">

                                <input
                                    id="{{ $field->unique_id }}"
                                    name="{{ $field->unique_id }}"
                                    type="text"
                                    placeholder="{{ $placeholder }}"
                                    aria-label="{{ $field->name }}"
                                    class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200"
                                    x-on:click="open_modal = true; window.modalOpen = true; if (!brandsInitialized) { initBrands(); }"
                                    x-on:keydown="open_modal = true; window.modalOpen = true; if (!brandsInitialized) { initBrands(); }"
                                    x-model="selected_model"
                                    readonly
                                >

                                <div
                                    x-show="open_modal"
                                    x-cloak
                                    class="fixed inset-0 z-[70] flex items-end justify-center p-0 transition-transform duration-300 ease-out sm:items-center sm:p-4"
                                    x-transition:enter="scale-95 sm:translate-y-0 translate-y-full"
                                    x-transition:enter-start="scale-95 sm:translate-y-0 translate-y-full"
                                    x-transition:enter-end="scale-100 sm:translate-y-0 translate-y-0"
                                    x-transition:leave="scale-100 sm:translate-y-0 translate-y-0"
                                    x-transition:leave-start="scale-100 sm:translate-y-0 translate-y-0"
                                    x-transition:leave-end="scale-95 sm:translate-y-0 translate-y-full"
                                >
                                    <div class="absolute inset-0" @click="closeModal()"></div>

                                    <div
                                        class="relative flex w-full h-[90vh] max-w-xl overflow-hidden rounded-t-3xl border border-slate-200 bg-white text-gray-800 shadow-2xl dark:border-slate-700 dark:bg-slate-900 dark:text-gray-100 sm:h-auto sm:max-h-[90vh] sm:rounded-2xl"
                                    >
                                        <div class="flex flex-col w-full h-full overflow-y-auto" style="padding-bottom: calc(env(safe-area-inset-bottom, 0px) + 1.5rem);">
                                            <div class="flex items-center justify-between p-6 pb-4 border-b border-gray-200 dark:border-gray-800">
                                                <h3 class="text-xl font-bold">انتخاب {{ $phoneCategory->name }}</h3>
                                                <button type="button" aria-label="بستن پنجره انتخاب {{ $field->name }}" @click.prevent="closeModal()"
                                                        class="text-gray-500 transition-colors duration-200 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="flex flex-col p-6 h-full">
                                                <div x-show="step === 1" class="flex flex-col min-h-0 space-y-3">
                                                    <input type="text" placeholder="جستجو ..."
                                                           x-model="searchBrands"
                                                           class="w-full px-4 py-3 mb-4 text-gray-800 bg-white border border-slate-300 rounded-lg dark:border-slate-600 dark:bg-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-slate-400/40">

                                                    <div x-show="!(searchBrands && searchBrands.trim() !== '')" class="space-y-3 overflow-y-auto pe-1" style="max-height: calc(90vh - 240px);">
                                                        <template x-for="(brand, brandIndex) in filteredBrands()" :key="'brand-' + brandIndex + '-' + (brand.brand || '')">
                                                            <div @click="openBrand(brand)" class="flex items-center justify-between p-4 transition-all duration-200 border border-slate-200 rounded-lg cursor-pointer dark:border-slate-700 dark:bg-slate-800 bg-white hover:border-slate-400">
                                                                <span class="font-medium" x-text="brand.brand"></span>
                                                                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                                </svg>
                                                            </div>
                                                        </template>
                                                    </div>

                                                    <div x-show="searchBrands && searchBrands.trim() !== ''" class="space-y-3 overflow-y-auto pe-1" style="max-height: calc(90vh - 240px);">
                                                        <template x-for="(result, resultIndex) in searchResults()" :key="'result-' + resultIndex + '-' + (result.type || '') + '-' + (result.brand || '') + '-' + (result.item || '')">
                                                            <div>
                                                                <template x-if="result.type === 'brand'">
                                                                    <div @click="openBrand(result)" class="flex items-center justify-between p-4 transition-all duration-200 border border-slate-200 rounded-lg cursor-pointer dark:border-slate-700 dark:bg-slate-800 bg-white hover:border-slate-400">
                                                                        <span class="font-medium" x-text="result.brand"></span>
                                                                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                                        </svg>
                                                                    </div>
                                                                </template>

                                                                <template x-if="result.type === 'model-group'">
                                                                    <div @click="openChildren({ name: result.item, children: result.children })" class="flex items-center justify-between p-4 transition-all duration-200 border border-slate-200 rounded-lg cursor-pointer dark:border-slate-700 dark:bg-slate-800 bg-white hover:border-slate-400">
                                                                        <div class="flex flex-col">
                                                                            <span class="font-medium" x-text="result.item"></span>
                                                                            <span class="text-xs text-gray-500 dark:text-gray-400" x-text="result.brand"></span>
                                                                        </div>
                                                                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                                        </svg>
                                                                    </div>
                                                                </template>

                                                                <template x-if="result.type === 'item'">
                                                                    <div @click="selected_model = result.item; closeModal()" class="flex items-center justify-between p-4 transition-all duration-200 border border-slate-200 rounded-lg cursor-pointer dark:border-slate-700 dark:bg-slate-800 bg-white hover:border-slate-400">
                                                                        <div class="flex flex-col">
                                                                            <span class="font-medium" x-text="result.item"></span>
                                                                            <span class="text-xs text-gray-500 dark:text-gray-400" x-text="result.brand"></span>
                                                                        </div>
                                                                    </div>
                                                                </template>

                                                                <template x-if="result.type === 'child'">
                                                                    <div @click="selected_model = result.item; closeModal()" class="flex items-center justify-between p-4 transition-all duration-200 border border-slate-200 rounded-lg cursor-pointer dark:border-slate-700 dark:bg-slate-800 bg-white hover:border-slate-400">
                                                                        <div class="flex flex-col">
                                                                            <span class="font-medium" x-text="result.item"></span>
                                                                            <span class="text-xs text-gray-500 dark:text-gray-400" x-text="`${result.brand} / ${result.parent}`"></span>
                                                                        </div>
                                                                    </div>
                                                                </template>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>

                                                <div x-show="step === 2" class="flex flex-col min-h-0 space-y-3">
                                                    <div class="flex items-center mb-4 text-xl font-bold">
                                                        <button type="button" aria-label="بازگشت به انتخاب گروه" @click.prevent="step = 1; searchModels = ''" class="ml-3 text-gray-500 transition-colors duration-200 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                                            <svg class="h-7 w-7 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                                            </svg>
                                                        </button>
                                                        <h4 class="text-xl font-bold">گزینه را انتخاب کنید</h4>
                                                    </div>

                                                    <input type="text" placeholder="جستجو ..."
                                                           x-model="searchModels"
                                                           class="w-full px-4 py-3 mb-4 text-gray-800 bg-white border border-slate-300 rounded-lg dark:border-slate-600 dark:bg-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-slate-400/40">

                                                    <div class="space-y-3 overflow-y-auto pe-1" style="max-height: calc(90vh - 280px);">
                                                        <template x-for="(item, itemIndex) in filteredModels()" :key="'model-' + itemIndex + '-' + String(item.name || '')">
                                                            <div @click="chooseItem(item)" class="flex items-center justify-between p-4 transition-all duration-200 border border-slate-200 rounded-lg cursor-pointer dark:border-slate-700 dark:bg-slate-800 bg-white hover:border-slate-400">
                                                                <span class="font-medium" x-text="item.name"></span>
                                                                <svg x-show="itemHasChildren(item)" class="w-5 h-5 text-gray-500 dark:text-gray-400 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                                </svg>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </div>

                                                <div x-show="step === 3" class="flex flex-col min-h-0 space-y-3">
                                                    <div class="flex items-center mb-4 text-xl font-bold">
                                                        <button type="button" aria-label="بازگشت به انتخاب گزینه" @click.prevent="step = 2; searchChildren = ''" class="ml-3 text-gray-500 transition-colors duration-200 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                                                            <svg class="h-7 w-7 rtl:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                                            </svg>
                                                        </button>
                                                        <h4 class="text-xl font-bold" x-text="selected_parent_label || 'زیرمجموعه را انتخاب کنید'"></h4>
                                                    </div>

                                                    <input type="text" placeholder="جستجو ..."
                                                           x-model="searchChildren"
                                                           class="w-full px-4 py-3 mb-4 text-gray-800 bg-white border border-slate-300 rounded-lg dark:border-slate-600 dark:bg-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-slate-400/40">

                                                    <div class="space-y-3 overflow-y-auto pe-1" style="max-height: calc(90vh - 280px);">
                                                        <template x-for="(child, childIndex) in filteredChildren()" :key="'child-' + childIndex + '-' + String(child || '')">
                                                            <div @click="chooseChild(child)" class="p-4 transition-all duration-200 border border-slate-200 rounded-lg cursor-pointer dark:border-slate-700 dark:bg-slate-800 bg-white hover:border-slate-400" x-text="child"></div>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @break

                        @default
                            {{-- Unsupported field type --}}
                    @endswitch
                </div>
            @endforeach

            <button type="submit"
                    class="w-full px-3 py-2 mt-2 text-white bg-blue-500 rounded-lg me-2 ms-auto dark:bg-blue-800">
                @lang('ui.next_step')
            </button>

        </form>

        <script>
            function listingConditionalFields(initialValues, conditionalLogic) {
                return {
                    values: initialValues || {},
                    logic: conditionalLogic || {},
                    init() {
                        this.$nextTick(() => {
                            this.$root.querySelectorAll('input, select, textarea').forEach((input) => {
                                this.updateFieldFromInput(input);
                            });
                        });
                    },
                    fieldName(name) {
                        if (!name) {
                            return '';
                        }

                        return String(name).replace(/\[\]$/, '').replace(/_(from|to)$/, '');
                    },
                    setValue(id, value) {
                        if (!id) {
                            return;
                        }

                        this.values[id] = value;
                    },
                    updateFieldFromEvent(event) {
                        this.updateFieldFromInput(event.target);
                    },
                    updateFieldFromInput(input) {
                        if (!input || !input.name || input.name === '_token') {
                            return;
                        }

                        const id = this.fieldName(input.name);

                        if (input.name.endsWith('_from') || input.name.endsWith('_to')) {
                            const from = this.$root.querySelector(`[name="${id}_from"]`)?.value || '';
                            const to = this.$root.querySelector(`[name="${id}_to"]`)?.value || '';
                            this.setValue(id, [from, to].filter(Boolean).join(' - '));
                            return;
                        }

                        if (input.type === 'checkbox' && input.name.endsWith('[]')) {
                            this.setValue(id, Array.from(this.$root.querySelectorAll(`[name="${input.name}"]:checked`)).map((item) => item.value));
                            return;
                        }

                        if (input.type === 'checkbox') {
                            this.setValue(id, input.checked ? (input.value || true) : false);
                            return;
                        }

                        this.setValue(id, input.value || '');
                    },
                    isBlank(value) {
                        if (Array.isArray(value)) {
                            return value.length === 0;
                        }

                        return value === null || value === undefined || String(value).trim() === '' || value === false;
                    },
                    compare(rule) {
                        const current = this.values[rule.field];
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
                                return this.isBlank(current);
                            case 'not_empty':
                                return !this.isBlank(current);
                            case 'greater':
                                return Number(normalized) > Number(expected);
                            case 'less':
                                return Number(normalized) < Number(expected);
                            case 'equals':
                            default:
                                return Array.isArray(normalized) ? normalized.includes(expected) : normalized === expected;
                        }
                    },
                    shouldShow(id) {
                        const config = this.logic[id];

                        if (!config || !Array.isArray(config.rules) || config.rules.length === 0) {
                            return true;
                        }

                        const results = config.rules.map((rule) => this.compare(rule));
                        const matched = config.match === 'any' ? results.some(Boolean) : results.every(Boolean);

                        return config.action === 'hide' ? !matched : matched;
                    },
                    setFieldDisabled(element, id) {
                        const disabled = !this.shouldShow(id);
                        element.querySelectorAll('input, select, textarea, button').forEach((input) => {
                            if (input.type !== 'button' && input.type !== 'submit') {
                                input.disabled = disabled;
                            }
                        });
                    },
                };
            }
        </script>

        <script>
            jalaliDatepicker.startWatch({
                minDate: "attr",
                maxDate: "attr",
                time: true,
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const inputs = document.querySelectorAll(".ts");

                inputs.forEach((input) => {
                    if (input.type === "number") {
                        input.type = "text";
                    }

                    function formatInput(el) {
                        let value = el.value.replace(/\D/g, "");
                        if (value) {
                            el.value = Number(value).toLocaleString("en-US");
                        }
                    }

                    input.addEventListener("input", function () {
                        formatInput(this);
                    });

                    input.addEventListener("click", function () {
                        formatInput(this);
                    });

                    input.addEventListener("blur", function () {
                        this.value = this.value.replace(/,/g, "");
                    });
                });
            });

        </script>

    </div>
@endsection
