<div class="min-h-screen">
    <div class="max-w-3xl mx-auto space-y-6">
        {{-- Header Section --}}
        <div
            class="relative overflow-hidden bg-blue-500 rounded-2xl ring-1 ring-blue-500/20">
            <div class="absolute inset-0 bg-blue-900/10"></div>
            <div class="relative p-8 text-white">
                <div class="flex items-center gap-4 mb-4">
                    <div class="p-3 bg-white/20 backdrop-blur-sm rounded-xl">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold">@lang('user.my_profile')</h1>
                        <p class="mt-1 text-sm text-blue-100">@lang('user.edit_profile')</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Form Card --}}
        <div
            class="overflow-hidden bg-white border dark:bg-slate-900 rounded-2xl border-slate-200 dark:border-slate-700">
            <div class="p-6 space-y-6">
                {{-- Full Name Field --}}
                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 dark:text-slate-200">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        @lang('user.full_name')
                    </label>
                    @error('fullName')
                    <div
                        class="flex items-center gap-2 p-3 border rounded-lg bg-rose-50 dark:bg-rose-900/20 border-rose-200 dark:border-rose-800">
                        <svg class="flex-shrink-0 w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                  clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm text-rose-600 dark:text-rose-400">{{ $message }}</span>
                    </div>
                    @enderror
                    <div class="relative">
                        <input name="fullName"
                               type="text"
                               wire:model="fullName"
                               placeholder="@lang('user.full_name')"
                               class="w-full px-4 pr-12 transition-all duration-200 border-2 h-14 bg-slate-50 dark:bg-slate-700/50 border-slate-200 dark:border-slate-600 rounded-xl text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-slate-300 dark:hover:border-slate-500">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Profile Photo Field (Conditional) --}}
                @if(\App\Helpers\Configs::get('Listing_module', 0))
                    <div class="space-y-3">
                        <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 dark:text-slate-200">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 7h3l2-3h8l2 3h3v12H3V7z"/>
                                <circle cx="12" cy="13" r="4" stroke-width="2"/>
                            </svg>
                            @lang('ui.upload_photos')
                        </label>
                        @error('photo')
                        <div
                            class="flex items-center gap-2 p-3 border rounded-lg bg-rose-50 dark:bg-rose-900/20 border-rose-200 dark:border-rose-800">
                            <svg class="flex-shrink-0 w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                      clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm text-rose-600 dark:text-rose-400">{{ $message }}</span>
                        </div>
                        @enderror
                        <div x-data="{ showDeleteModal: false }"
                             class="p-4 border border-blue-100 rounded-2xl bg-blue-50/60 dark:bg-blue-900/20 dark:border-blue-800">
                            <div class="grid gap-4 sm:grid-cols-[auto,1fr] sm:items-start">
                                <div class="flex flex-col items-start gap-2">
                                    <div class="relative">
                                        <div
                                            class="flex items-center justify-center w-[150px] h-[150px] max-w-[150px] max-h-[150px] overflow-hidden border-2 rounded-xl bg-white dark:bg-slate-700/50 border-blue-200 dark:border-blue-700 ">
                                            @if($photo)
                                                <img src="{{ $photo->temporaryUrl() }}"
                                                     alt="@lang('user.profile')"
                                                     class="object-cover w-full h-full max-w-full max-h-full">
                                            @elseif(auth()->user()->photo)
                                                <img src="/storage/{{ auth()->user()->photo }}"
                                                     alt="@lang('user.profile')"
                                                     class="object-cover w-full h-full max-w-full max-h-full">
                                            @else
                                                <img src="/storage/photos/default_image.png"
                                                     alt="@lang('user.profile')"
                                                     class="object-cover w-full h-full max-w-full max-h-full">
                                            @endif
                                        </div>
                                        @if($photo || auth()->user()->photo)
                                            <button type="button"
                                                    @click="showDeleteModal = true"
                                                    class="absolute top-2 right-2 inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold rounded-full bg-white/90 text-blue-700 border border-blue-200  hover:bg-blue-100 transition-colors dark:bg-slate-800/80 dark:border-blue-700 dark:text-blue-200 dark:hover:bg-blue-900/30">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-3h4m-6 3h8"/>
                                                </svg>
                                                @if($photo)
                                                    @lang('ui.cancel_upload')
                                                @else
                                                    @lang('ui.delete')
                                                @endif
                                            </button>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-600 dark:text-slate-300">
                                        <div
                                            class="font-semibold text-blue-700 dark:text-blue-300">@lang('ui.preview')</div>
                                    </div>
                                </div>
                                <div class="flex flex-col gap-2">
                                    <label
                                        class="group flex items-center justify-between gap-4 p-4 border-2 border-dashed border-blue-200 dark:border-blue-700 rounded-2xl bg-white/70 dark:bg-slate-800/40 transition-colors hover:border-blue-300 hover:bg-blue-50/70 dark:hover:bg-blue-900/20 cursor-pointer">
                                        <div class="flex items-center gap-3">
                                            <span
                                                class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-200">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v8m0-8l-3 3m3-3l3 3M8 8h8a2 2 0 002-2V5H6v1a2 2 0 002 2z"/>
                                                </svg>
                                            </span>
                                            <div class="text-sm">
                                                <div
                                                    class="font-semibold text-slate-700 dark:text-slate-200">@lang('ui.upload_photos')</div>
                                                <div
                                                    class="text-xs text-slate-500 dark:text-slate-400">@lang('ui.click_here_for_upload')</div>
                                            </div>
                                        </div>
                                        <span
                                            class="px-3 py-1 text-xs font-semibold text-white bg-blue-500 rounded-lg group-hover:bg-blue-700">
                                            انتخاب
                                        </span>
                                        <input type="file" wire:model="photo" class="hidden" accept="image/*">
                                    </label>
                                    <div class="flex items-center justify-between text-xs">
                                        <span wire:loading wire:target="photo"
                                              class="text-slate-500 dark:text-slate-400">@lang('ui.uploading')</span>
                                    </div>
                                </div>
                            </div>
                            @if($photo || auth()->user()->photo)
                                <div x-show="showDeleteModal" style="display: none;"
                                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm"
                                     @click.self="showDeleteModal = false">
                                    <div
                                        class="w-full max-w-md p-6 bg-white rounded-2xl  border border-slate-100 dark:bg-slate-900 dark:border-slate-800">
                                        <div class="flex items-center gap-3 mb-4">
                                            <div
                                                class="flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-200">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                                </svg>
                                            </div>
                                            <div
                                                class="text-sm font-semibold text-slate-700 dark:text-slate-200">@lang('ui.delete')</div>
                                        </div>
                                        <p class="text-sm text-slate-600 dark:text-slate-300">@lang('ui.confirm_delete_item')</p>
                                        <div class="flex items-center justify-end gap-2 mt-6">
                                            <button type="button"
                                                    @click="showDeleteModal = false"
                                                    class="px-4 py-2 text-sm font-semibold text-blue-700 border border-blue-200 rounded-xl hover:bg-blue-100 dark:border-blue-700 dark:text-blue-200 dark:hover:bg-blue-900/20">
                                                @lang('ui.cancel')
                                            </button>
                                            <button type="button"
                                                    @click="showDeleteModal = false; $wire.removePhoto()"
                                                    class="px-4 py-2 text-sm font-semibold text-white bg-blue-500 rounded-xl hover:bg-blue-700">
                                                @lang('ui.delete')
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- National Code Field (Conditional) --}}
                @if(!\App\Helpers\Configs::get('Shahkar_module' , 0))
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 text-sm font-semibold text-slate-700 dark:text-slate-200">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2m-6-4h.01M9 16h.01"/>
                            </svg>
                            @lang('user.national_code')
                        </label>
                        @error('national_code')
                        <div
                            class="flex items-center gap-2 p-3 border rounded-lg bg-rose-50 dark:bg-rose-900/20 border-rose-200 dark:border-rose-800">
                            <svg class="flex-shrink-0 w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                      clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm text-rose-600 dark:text-rose-400">{{ $message }}</span>
                        </div>
                        @enderror
                        <div class="relative">
                            <input name="nationalCode"
                                   type="tel"
                                   maxlength="10"
                                   oninput="if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                                   wire:model="national_code"
                                   placeholder="@lang('user.national_code')"
                                   class="w-full px-4 font-mono text-lg tracking-widest text-center transition-all duration-200 border-2 h-14 bg-slate-50 dark:bg-slate-700/50 border-slate-200 dark:border-slate-600 rounded-xl text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-slate-300 dark:hover:border-slate-500">
                        </div>
                    </div>
                @endif

                {{-- Discount Percentage Field (Conditional) --}}
                @if(\App\Helpers\Configs::get('allow_users_to_set_discount', 0))
                    <div class="space-y-2">
                        @error('discountPercentage')
                        <div
                            class="flex items-center gap-2 p-3 border rounded-lg bg-rose-50 dark:bg-rose-900/20 border-rose-200 dark:border-rose-800">
                            <svg class="flex-shrink-0 w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                      clip-rule="evenodd"/>
                            </svg>
                            <span class="text-sm text-rose-600 dark:text-rose-400">{{ $message }}</span>
                        </div>
                        @enderror

                        <div
                            class="relative p-6 overflow-hidden transition-all duration-300 border-2 border-blue-200  bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800 rounded-2xl hover:">
                            {{-- Decorative Background --}}
                            <div
                                class="absolute top-0 right-0 w-32 h-32 -mt-16 -mr-16 rounded-full bg-blue-200/30 dark:bg-blue-800/20 blur-2xl"></div>
                            <div
                                class="absolute bottom-0 left-0 w-24 h-24 -mb-12 -ml-12 rounded-full bg-blue-200/30 dark:bg-blue-800/20 blur-2xl"></div>

                            <div class="relative">
                                {{-- Header --}}
                                <div class="flex items-center justify-between mb-6">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="p-3  bg-blue-500 rounded-xl">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-slate-800 dark:text-slate-100">@lang('user.max_discount_in_festivals')</h3>
                                            <p class="text-sm text-slate-600 dark:text-slate-400 mt-0.5">@lang('user.set_your_discount_amount')</p>
                                        </div>
                                    </div>
                                    @if($discountPercentage)
                                        <div
                                            class="px-5 py-2.5 bg-blue-500 text-white rounded-full text-sm font-bold  transform hover:scale-105 transition-transform">
                                            {{ number_format($discountPercentage, 1) }}%
                                        </div>
                                    @endif
                                </div>

                                {{-- Input Field with Buttons --}}
                                <div class="relative mb-4">
                                    <div class="flex items-center gap-0">
                                        {{-- Decrement Button --}}
                                        <button type="button"
                                                wire:click="decrementDiscount"
                                                class="relative flex items-center justify-center w-16 h-16 font-bold text-white transition-all duration-200  bg-blue-500 hover:bg-blue-700 rounded-l-xl rounded-r-none rtl:rounded-l-none rtl:rounded-r-xl hover: active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed"
                                                @if(($discountPercentage ?? 0) <= 0) disabled @endif>
                                            <div class="flex flex-col items-center justify-center">
                                                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="3" d="M20 12H4"/>
                                                </svg>
                                                <span class="text-[10px] font-bold leading-none mt-0.5">-5</span>
                                            </div>
                                        </button>

                                        {{-- Input with Icon --}}
                                        <div class="relative flex-1">
                                            {{-- Percentage Icon --}}
                                            <div
                                                class="absolute inset-y-0 z-10 flex items-center pr-4 pointer-events-none right-0 rtl:left-0 rtl:right-auto rtl:pl-4 rtl:pr-0">
                                                <div class="flex items-center gap-1.5">
                                                    <svg class="text-blue-500 w-6 h-6 dark:text-blue-400"
                                                         fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                                                        <path fill-rule="evenodd"
                                                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z"
                                                              clip-rule="evenodd"/>
                                                    </svg>
                                                    <span
                                                        class="text-lg font-bold text-blue-600 dark:text-blue-400">%</span>
                                                </div>
                                            </div>

                                            <input name="discountPercentage"
                                                   type="number"
                                                   min="0"
                                                   max="90"
                                                   step="0.1"
                                                   wire:model.live="discountPercentage"
                                                   placeholder="0"
                                                   class="w-full h-16 pr-20 pl-4 rtl:pl-20 rtl:pr-4 text-xl font-bold text-right transition-all duration-200 bg-white border-2 border-x-0 border-blue-300 shadow-inner dark:bg-slate-800 dark:border-blue-700 text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:ring-4 focus:ring-blue-500/50 focus:border-blue-500 hover:border-blue-400 dark:hover:border-blue-600">
                                        </div>

                                        {{-- Increment Button --}}
                                        <button type="button"
                                                wire:click="incrementDiscount"
                                                class="relative flex items-center justify-center w-16 h-16 font-bold text-white transition-all duration-200  bg-blue-500 hover:bg-blue-700 rounded-l-none rounded-r-xl rtl:rounded-l-xl rtl:rounded-r-none hover: active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed"
                                                @if(($discountPercentage ?? 0) >= 90) disabled @endif>
                                            <div class="flex flex-col items-center justify-center">
                                                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="3" d="M12 4v16m8-8H4"/>
                                                </svg>
                                                <span class="text-[10px] font-bold leading-none mt-0.5">+5</span>
                                            </div>
                                        </button>
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div
                                    class="p-4 mb-4 border border-blue-200 bg-blue-50 dark:bg-blue-900/20 dark:border-blue-800 rounded-xl">
                                    <div class="flex items-start gap-3">
                                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0 mt-0.5"
                                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <p class="text-sm leading-relaxed text-slate-700 dark:text-slate-300">
                                            @lang('user.discount_percentage_description')
                                        </p>
                                    </div>
                                </div>

                                {{-- Info Footer --}}
                                <div
                                    class="flex items-center justify-between pt-4 border-t border-blue-200/50 dark:border-blue-800/50">
                                    <div class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>@lang('user.minimum')</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-400">
                                        <span>@lang('user.maximum')</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Submit Button --}}
                <div class="pt-4">
                    <button wire:click="apply()"
                            wire:loading.class="opacity-75 cursor-not-allowed"
                            wire:loading.attr="disabled"
                            class="group relative w-full h-14 px-8 bg-blue-500 text-white font-semibold rounded-xl  hover: transform hover:scale-[1.02] transition-all duration-300 overflow-hidden hover:bg-blue-700">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            <svg wire:loading.remove wire:target="apply" class="w-5 h-5" fill="none"
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 13l4 4L19 7"/>
                            </svg>
                            <svg wire:loading wire:target="apply" class="w-5 h-5 animate-spin" fill="none"
                                 viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>@lang('ui.apply')</span>
                        </span>
                        <div
                            class="absolute inset-0 transition-opacity duration-300 opacity-0 bg-blue-700 group-hover:opacity-100"></div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
