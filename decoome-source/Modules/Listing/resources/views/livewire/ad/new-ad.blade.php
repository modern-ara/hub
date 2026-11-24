<div x-data="newAdPage()" x-init="initPage()">

    @push('scripts')
        <script src="/assets/js/num2persian-min.js?v={{\App\Helpers\Configs::get('ASSETS_VERSION')}}"></script>
    @endpush

    @if ($errors->any())
        <div
            class="px-2 py-4 mb-4 text-sm text-center text-white bg-rose-500 md:mb-6 rounded-2xl animate__animated animate__backInDown">
            <ul>
                @foreach ($errors->all() as $error)
                    <li class="mb-1">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="w-full sm:p-0 rounded-2xl mb-14 md:mb-2" wire:loading.class="blur-sm">
        <div class="container flex-1 block p-4 mx-auto bg-white dark:bg-slate-900 rounded-2xl">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('ad.create') }}"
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

            @if(\App\Helpers\Configs::get('new_ad_guide'))
                <div
                    class="p-2 text-sm text-blue-500 border border-blue-500 border-solid rounded-lg bg-blue-50 bordered dark:bg-blue-800 dark:text-white">
                    <p>
                        {!! \App\Helpers\Configs::get('new_ad_guide') !!}
                    </p>
                </div>
            @endif
            <!-- Category Selection Section -->
            <div class="flex flex-col items-end justify-center gap-2 mb-2 align-middle md:flex-row">
                <!-- Main Category -->
                @if(count($categories))
                    <div
                        class="w-full form-control mb-2 @if($errors->has('category')) text-rose-500 font-medium @endif">
                        <label class="pb-2 label">
                            <span
                                class="flex items-center gap-2 font-semibold label-text text-slate-700 dark:text-slate-200">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                @lang('categories.select_category')
                                @if($errors->has('category'))
                                    <span class="text-xs text-rose-500">*</span>
                                @endif
                            </span>
                        </label>
                        <div class="relative">
                            <select wire:model="category" wire:change="getSubCategories" id="main_category"
                                    name="category_id"
                                    class="w-full pl-4 pr-4 text-sm font-medium transition-all duration-200 border-2 shadow-sm appearance-none cursor-pointer h-14 rounded-xl bg-slate-50 dark:bg-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-slate-300 dark:hover:border-slate-600">
                                <option value="notSelected" selected>
                                    @lang('ui.select')
                                </option>
                                @foreach ($categories as $category)
                                    @if(!auth()->check() || !$category->allowed_users || $category->allowed_users == '[]'  ||  str_contains($category->allowed_users , auth()->user()->phone))
                                        <option {{ old('category_id')==$category->id ? 'selected' : '' }}
                                                value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        @if($errors->has('category'))
                            <p class="flex items-center gap-1 mt-2 text-sm text-rose-500">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                          clip-rule="evenodd"></path>
                                </svg>
                                {{ $errors->first('category') }}
                            </p>
                        @endif
                    </div>
                @endif

                <!-- Sub Category -->
                @if(count($subCategories))
                    <div @if(\App\Helpers\Configs::get('ChildCategory_module' , 0)) wire:change="getChildCategories"
                         @endif class="w-full form-control mb-2 @if($errors->has('subCategory')) text-rose-500 font-medium @endif">
                        <div class="relative">
                            <select id="subcategory" name="subCategory_id" wire:change="refresh()"
                                    wire:model="subCategory"
                                    class="w-full pl-4 pr-4 text-sm font-medium transition-all duration-200 border-2 shadow-sm appearance-none cursor-pointer h-14 rounded-xl bg-slate-50 dark:bg-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-slate-300 dark:hover:border-slate-600">
                                <option value="notSelected" selected>@lang('forms.select_option')</option>
                                @foreach ($subCategories as $subcategory)
                                    @if(!auth()->check() || !$subcategory->allowed_users || $subcategory->allowed_users == '[]' || str_contains($subcategory->allowed_users , auth()->user()->phone))
                                        <option {{ old('category_id')==$subcategory->id ? 'selected' : '' }}
                                                value="{{ $subcategory->id }}">{{ $subcategory->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        @if($errors->has('subCategory'))
                            <p class="flex items-center gap-1 mt-2 text-sm text-rose-500">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                          clip-rule="evenodd"></path>
                                </svg>
                                {{ $errors->first('subCategory') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Child Category -->
            @if(count($ChildCategories) && \App\Helpers\Configs::get('ChildCategory_module' , 0))
                <div
                    class="w-full form-control mb-2 @if($errors->has('childCategory')) text-rose-500 font-medium @endif">
                    <div class="relative">
                        <select wire:change="refresh()"
                                wire:model="ChildCategory"
                                class="w-full pl-4 pr-12 text-sm font-medium transition-all duration-200 border-2 shadow-sm appearance-none cursor-pointer h-14 rounded-xl bg-slate-50 dark:bg-slate-800 dark:text-slate-100 border-slate-200 dark:border-slate-700 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 hover:border-slate-300 dark:hover:border-slate-600">
                            <option value="notSelected" selected>@lang('forms.select_option')</option>
                            @foreach ($ChildCategories as $childCategory)
                                <option {{ old('category_id')==$childCategory->id ? 'selected' : '' }}
                                        value="{{ $childCategory->id }}">{{ $childCategory->name }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                    @if($errors->has('childCategory'))
                        <p class="flex items-center gap-1 mt-2 text-sm text-rose-500">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                      clip-rule="evenodd"></path>
                            </svg>
                            {{ $errors->first('childCategory') }}
                        </p>
                    @endif
                </div>
            @endif

            @if(\App\Helpers\Configs::get('VIPADS_module' , 0))
                @include('vipads::livewire.partials.vipads-plan-selector')
            @endif

            <!-- Cost/Quota Information Cards -->
            @if($showCost && !\App\Helpers\Configs::get('VIPADS_module' , 0))
                <div class="space-y-3">
                    @if($cost)
                        @if($quota)
                            <!-- Free Quota Card -->
                            <div
                                class="submit_cost rounded-2xl border border-blue-200/80 dark:border-blue-800/70 bg-blue-50/70 dark:bg-blue-900/15 p-3 transition-all duration-200">
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="flex items-center justify-center w-8 h-8 rounded-lg bg-white dark:bg-slate-900 border border-blue-200/80 dark:border-blue-800/70">
                                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-300" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="text-sm font-semibold leading-6 text-slate-800 dark:text-slate-100">
                                            @lang('ads.your_free_quota_in_this_category_is', ['quota' => $quota])
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Paid Cost Card -->
                            <div
                                class="relative p-3 overflow-hidden transition-all duration-200 border rounded-lg shadow-sm border-slate-200 dark:border-slate-700 submit_cost bg-slate-50 dark:bg-slate-800/50 hover:shadow-md">
                                <div class="flex items-center gap-3">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="flex items-center justify-center w-8 h-8 bg-blue-500 rounded-lg dark:bg-blue-600">
                                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm text-slate-700 dark:text-slate-300">
                                            @lang('ads.submit_cost_in_this_category_is' , ['cost' => number_format($cost) ])
                                            <span
                                                class="font-semibold text-slate-900 dark:text-slate-100">{{ \App\Helpers\Configs::getCurrency() }}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @else
                        <!-- Free Submit Card -->
                        <div
                            class="relative p-3 overflow-hidden transition-all duration-200 border rounded-lg shadow-sm border-slate-200 dark:border-slate-700 submit_cost bg-slate-50 dark:bg-slate-800/50 hover:shadow-md">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0">
                                    <div
                                        class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-500 dark:bg-blue-600">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-slate-700 dark:text-slate-300">
                                        @text('ads.submit_cost_in_this_category_is_free')
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div
                            class="h-px my-4 bg-gradient-to-r from-transparent via-slate-300 dark:via-slate-600 to-transparent"></div>
                    @endif
                </div>
            @endif

            <div>
                <div class="w-full mb-6 mt-2 @if($errors->has('title')) text-rose-500 font-medium @endif">
                    <label class="label"><span
                            class="dark:text-white label-text">@text('ads.ad_title')</span></label>
                    <input wire:model="title" id="title" x-ref="titleInput" name="title" value="{{ old('title') }}"
                           type="text"
                           placeholder="@lang('ads.enter_ad_title' , ['max' => \App\Helpers\Configs::get('max_ad_title_validation' ,70)])"
                           class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>
                    <div class="mt-1 text-sm text-left text-rose-500 dark:text-white" id="title_validation"></div>
                </div>

                <div
                    class="flex flex-col items-stretch gap-2 mb-2 md:flex-row md:flex-wrap md:items-stretch">
                    <div
                        class="@if(\App\Helpers\Configs::get('allow_link_for_all_ads' , 1) || in_array('link' , $configs)) w-full basis-full mb-4 @else hidden @endif">
                        <div x-data="socialInput()"
                             x-init="init()"
                             data-social-input="true"
                             class="relative flex flex-col w-full h-full rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-800/60 p-4 shadow-sm @if($errors->has('link')) border-rose-300 dark:border-rose-600 @endif">
                            <div class="flex items-center justify-between gap-4 mb-3">
                                <span
                                    class="flex items-center justify-center w-9 h-9 rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M13.828 10.172a4 4 0 010 5.656l-2 2a4 4 0 01-5.656-5.656l1-1M10.172 13.828a4 4 0 010-5.656l2-2a4 4 0 115.656 5.656l-1 1"/>
                                    </svg>
                                </span>
                                <div class="w-full">
                                    <div
                                        class="text-sm font-semibold text-slate-700 dark:text-slate-200">@lang('forms.social_link_label')</div>
                                </div>
                            </div>

                            <input
                                type="text"
                                readonly
                                wire:model="link"
                                data-social-input-field="true"
                                x-model="displayValue"
                                @click="openModal()"
                                placeholder="@lang('forms.social_link_placeholder')"
                                class="w-full h-12 mb-auto text-sm text-left duration-75 rounded-lg cursor-pointer bg-white dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                                aria-haspopup="dialog"
                                aria-expanded="false"
                            />

                            @if($errors->has('link'))
                                <p class="flex items-center gap-1 mt-2 text-sm text-rose-500">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                              clip-rule="evenodd"></path>
                                    </svg>
                                    {{ $errors->first('link') }}
                                </p>
                            @endif


                            <input type="hidden" name="social_full_url" x-model="finalUrl">
                            <input type="hidden" name="social_service" x-model="selectedService">

                            <!-- Overlay Background -->
                            <div
                                x-show="open && initialized"
                                x-transition:enter="ease-out duration-300"
                                x-transition:enter-start="opacity-0"
                                x-transition:enter-end="opacity-100"
                                x-transition:leave="ease-in duration-200"
                                x-transition:leave-start="opacity-100"
                                x-transition:leave-end="opacity-0"
                                x-cloak
                                wire:ignore
                                @click="closeModal()"
                                @keydown.escape.window="closeModal()"
                                class="fixed inset-0 z-50 bg-slate-900/45 backdrop-blur-sm"
                            ></div>

                            <!-- Modal Content -->
                            <div
                                x-show="open && initialized"
                                x-transition:enter="ease-out duration-300"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="ease-in duration-200"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                x-cloak
                                wire:ignore
                                @click.away="closeModal()"
                                @keydown.escape.window="closeModal()"
                                class="fixed inset-0 z-50 flex items-center justify-center p-4 pointer-events-none"
                            >
                                <div
                                    @click.stop
                                    class="w-full max-w-xl overflow-hidden bg-white border shadow-2xl pointer-events-auto rounded-2xl border-slate-100 ring-1 ring-slate-200/70 dark:border-slate-700 dark:bg-slate-900 dark:ring-slate-700"
                                    role="dialog"
                                    aria-modal="true"
                                >
                                    <div
                                        class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-700">
                                        <div>
                                            <p class="text-xs font-semibold tracking-widest text-blue-500 uppercase dark:text-blue-400">
                                                @lang('forms.social_link_label')
                                            </p>
                                            <h3 class="text-lg font-semibold text-slate-800 dark:text-white">
                                                @lang('forms.select_social_network_title')
                                            </h3>
                                        </div>
                                        <button
                                            type="button"
                                            @click="closeModal()"
                                            class="inline-flex items-center gap-2 rounded-full border border-transparent px-3 py-1.5 text-sm font-medium text-slate-500 transition hover:border-slate-200 hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus:ring focus:ring-blue-200 dark:text-slate-300 dark:hover:border-slate-600 dark:hover:bg-slate-800 dark:hover:text-white dark:focus:ring-blue-500/40"
                                        >
                                            <span>@lang('forms.close_button')</span>
                                        </button>
                                    </div>

                                    <div class="px-6 py-5 space-y-6">
                                        <div
                                            class="px-4 py-3 text-sm border rounded-xl border-slate-100 bg-slate-50/80 text-slate-600 dark:border-slate-700 dark:bg-slate-900/60 dark:text-slate-300">
                                            <div
                                                class="font-medium text-slate-700 dark:text-slate-100">@lang('forms.social_network_step_title')</div>
                                            <p class="mt-1 leading-6 text-slate-500 dark:text-slate-400">@lang('forms.social_network_step_hint')</p>
                                        </div>

                                        <template x-if="currentStep === 1">
                                            <div x-cloak>
                                                <div
                                                    class="grid grid-cols-1 gap-3 overflow-y-auto max-h-72 pe-1 sm:grid-cols-2 pt-1">
                                                    <template x-for="service in getAllServices()"
                                                              :key="service.key">
                                                        <button
                                                            type="button"
                                                            @click="chooseService(service.key)"
                                                            :class="{'border-blue-500 ring-1 ring-blue-200': selectedService === service.key}"
                                                            class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-white px-3 py-2 text-start text-sm shadow-sm transition hover:-translate-y-[1px] hover:border-blue-300 hover:shadow-md hover:shadow-blue-100 focus:outline-none focus:ring focus:ring-blue-200 dark:border-slate-700 dark:bg-slate-800/70 dark:hover:border-blue-500/40 dark:hover:shadow-blue-900/40 dark:focus:ring-blue-500/40"
                                                        >
                                                            <div
                                                                class="flex items-center justify-center w-10 h-10 text-sm font-medium rounded-full"
                                                                :class="service.bgColor"
                                                                :style="service.bgStyle"
                                                            >
                                                                <template x-if="service.svg">
                                                                    <div x-html="service.svg" class="w-5 h-5"></div>
                                                                </template>
                                                                <template x-if="!service.svg">
                                                                    <span x-text="service.emoji || ''"></span>
                                                                </template>
                                                            </div>
                                                            <div class="text-start">
                                                                <div class="font-medium"
                                                                     x-text="service.label"></div>
                                                                <template x-if="service.description">
                                                                    <div class="mt-0.5 text-xs text-slate-500"
                                                                         x-text="service.description"></div>
                                                                </template>
                                                            </div>
                                                        </button>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>

                                        <template x-if="currentStep === 2">
                                            <div x-cloak>
                                                <div
                                                    class="flex items-center justify-between px-4 py-3 bg-white border shadow-sm rounded-xl border-slate-100 dark:border-slate-700 dark:bg-slate-900/60">
                                                    <div class="flex items-center gap-3">
                                                        <div
                                                            class="flex items-center justify-center w-10 h-10 text-sm font-medium rounded-full bg-slate-100 dark:bg-slate-800/80"
                                                            :class="getSelectedService()?.bgColor"
                                                            :style="getSelectedService()?.bgStyle"
                                                        >
                                                            <template x-if="getSelectedService()?.svg">
                                                                <div x-html="getSelectedService().svg"
                                                                     class="w-5 h-5"></div>
                                                            </template>
                                                            <template x-if="!getSelectedService()?.svg">
                                                                    <span
                                                                        x-text="getSelectedService()?.emoji || ''"></span>
                                                            </template>
                                                        </div>
                                                        <div class="text-start">
                                                            <div
                                                                class="text-sm font-medium text-slate-700 dark:text-slate-200"
                                                                x-text="getServiceLabel()"></div>
                                                            <template x-if="getSelectedService()?.base">
                                                                <div class="text-xs text-slate-500"
                                                                     x-text="getSelectedService().base"></div>
                                                            </template>
                                                        </div>
                                                    </div>
                                                    <button
                                                        type="button"
                                                        @click="goBackToServices()"
                                                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-800 focus:outline-none focus:ring focus:ring-blue-200 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white dark:focus:ring-blue-500/40"
                                                    >
                                                        @lang('forms.social_step_change_network')
                                                    </button>
                                                </div>

                                                <div class="mt-5 space-y-2">
                                                    <h4 class="text-base font-semibold text-slate-700 dark:text-slate-200">
                                                        @lang('forms.social_input_step_title')
                                                    </h4>
                                                    <p class="text-sm leading-6 text-slate-500 dark:text-slate-400">
                                                        @lang('forms.social_input_step_hint')
                                                    </p>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    <div class="px-6 pb-6" x-show="currentStep === 2" x-cloak>
                                        <template x-if="selectedService && selectedService !== 'other'">
                                            <div>
                                                <label
                                                    class="block mb-1 text-sm text-slate-500">@lang('forms.id_only')</label>
                                                <input
                                                    type="text"
                                                    x-model="inputId"
                                                    placeholder="@lang('forms.id_only')"
                                                    style="direction: ltr !important;"
                                                    class="w-full px-3 py-2 border rounded-md dark:bg-slate-700 text-start"
                                                />
                                                <p class="mt-1 text-xs text-gray-500">@lang('forms.complete_address_will_be_generated')
                                                    :
                                                    <span class="font-mono" x-text="preview"></span></p>
                                            </div>
                                        </template>

                                        <template x-if="selectedService === 'other'">
                                            <div>
                                                <label
                                                    class="block mb-1 text-sm text-slate-500">@lang('forms.complete_address_example')</label>
                                                <input
                                                    type="text"
                                                    x-model="inputId"
                                                    placeholder="@lang('forms.complete_address_placeholder')"
                                                    style="direction: ltr !important;"
                                                    class="w-full px-3 py-2 border rounded-md dark:bg-slate-700 text-start"
                                                />
                                                <p class="mt-1 text-xs text-gray-500">@lang('forms.protocol_will_be_added')</p>
                                            </div>
                                        </template>
                                    </div>

                                    <!-- Preview + Actions -->
                                    <div
                                        class="flex items-center justify-between px-6 py-4 border-t border-slate-100 dark:border-slate-700"
                                        x-show="currentStep === 2" x-cloak>
                                        <div class="text-sm text-slate-500 dark:text-slate-400">
                                            @lang('forms.preview_label'): <span class="font-mono"
                                                                                x-text="preview || '---'"></span>
                                        </div>
                                        <div class="flex gap-2">
                                            <button
                                                type="button"
                                                @click="closeModal()"
                                                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium transition border rounded-full border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-800 focus:outline-none focus:ring focus:ring-blue-200 dark:border-slate-600 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white dark:focus:ring-blue-500/40"
                                            >
                                                @lang('ui.cancel')
                                            </button>
                                            <button
                                                type="button"
                                                @click="confirm()"
                                                class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-white transition bg-blue-500 rounded-full shadow-sm hover:bg-blue-500 focus:outline-none focus:ring focus:ring-blue-300 dark:bg-blue-500 dark:hover:bg-blue-400 dark:focus:ring-blue-500/40"
                                            >
                                                @lang('ui.confirm')
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        function socialInput() {
                            return {
                                open: false,
                                initialized: true,
                                locale: '{{ app()->getLocale() }}',
                                allServices: {
                                    instagram: {
                                        label: '@lang("forms.instagram_label")',
                                        base: 'https://instagram.com/',
                                        bgColor: 'text-white',
                                        bgStyle: 'background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%)',
                                        svg: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
            <path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9A5.5 5.5 0 0 1 16.5 22h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2zm0 2A3.5 3.5 0 0 0 4 7.5v9A3.5 3.5 0 0 0 7.5 20h9a3.5 3.5 0 0 0 3.5-3.5v-9A3.5 3.5 0 0 0 16.5 4h-9zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.25-.75a1.25 1.25 0 1 1-2.5 0 1.25 1.25 0 0 1 2.5 0z"/>
         </svg>`
                                    },
                                    telegram: {
                                        label: '@lang("forms.telegram_label")',
                                        base: 'https://t.me/',
                                        bgColor: 'bg-blue-500 text-white',
                                        svg: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
            <path d="M9.036 15.604l-.398 5.601c.57 0 .817-.243 1.112-.533l2.665-2.549 5.525 4.039c1.013.558 1.736.264 1.995-.934l3.618-16.92c.32-1.49-.539-2.073-1.538-1.714L1.148 9.662c-1.443.558-1.421 1.358-.245 1.718l5.565 1.739 12.927-8.153c.609-.372 1.164-.167.707.205"/>
         </svg>`
                                    },
                                    x: {
                                        label: '@lang("forms.x_twitter_label")',
                                        base: 'https://x.com/',
                                        bgColor: 'bg-black text-white',
                                        svg: `<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
            <path d="M18.244 2H21l-6.68 7.65L22 22h-6.828l-5.35-7.094L4.828 22H2l7.242-8.3L2 2h6.828l4.926 6.515L18.244 2zM17.172 20h1.807L8.828 4H7.02l10.152 16z"/>
         </svg>`
                                    },
                                    bale: {
                                        label: '@lang("forms.bale_label")',
                                        base: 'https://ble.ir/',
                                        bgColor: 'bg-[#00ab80] text-white',
                                        svg: `<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
            <path d="M12 2C6.48 2 2 6.03 2 11c0 2.8 1.5 5.3 3.86 6.94L5 22l4.58-2.3c.76.2 1.57.3 2.42.3 5.52 0 10-4.03 10-9s-4.48-9-10-9z"/>
         </svg>`
                                    },
                                    eitaa: {
                                        label: '@lang("forms.eitaa_label")',
                                        base: 'https://eitaa.com/',
                                        bgColor: 'bg-orange-500 text-white',
                                        svg: `<svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="m5.968 23.942a6.624 6.624 0 0 1 -2.332-.83c-1.62-.929-2.829-2.593-3.217-4.426-.151-.717-.17-1.623-.15-7.207.019-6.009.005-5.699.291-6.689.142-.493.537-1.34.823-1.767 1.055-1.57 2.607-2.578 4.53-2.943.384-.073.94-.08 6.056-.08 6.251 0 6.045-.009 7.066.314a6.807 6.807 0 0 1 4.314 4.184c.33.937.346 1.087.369 3.555l.02 2.23-.391.268c-.558.381-1.29 1.06-2.316 2.15-1.182 1.256-2.376 2.42-2.982 2.907-1.309 1.051-2.508 1.651-3.726 1.864-.634.11-1.682.067-2.302-.095-.553-.144-.517-.168-.726.464a6.355 6.355 0 0 0 -.318 1.546l-.031.407-.146-.03c-1.215-.241-2.419-1.285-2.884-2.5a3.583 3.583 0 0 1 -.26-1.219l-.016-.34-.309-.284c-.644-.59-1.063-1.312-1.195-2.061-.212-1.193.34-2.542 1.538-3.756 1.264-1.283 3.127-2.29 4.953-2.68.658-.14 1.818-.177 2.403-.075 1.138.198 2.067.773 2.645 1.639.182.271.195.31.177.555a.812.812 0 0 1 -.183.493c-.465.651-1.848 1.348-3.336 1.68-2.625.585-4.294-.142-4.033-1.759.026-.163.04-.304.031-.313-.032-.032-.293.104-.575.3-.479.334-.903.984-1.05 1.607-.036.156-.05.406-.034.65.02.331.053.454.192.736.092.186.275.45.408.589l.24.251-.096.122a4.845 4.845 0 0 0 -.677 1.217 3.635 3.635 0 0 0 -.105 1.815c.103.461.421 1.095.739 1.468.242.285.797.764.886.764.024 0 .044-.048.044-.106.001-.23.184-.973.326-1.327.423-1.058 1.351-1.96 2.82-2.74.245-.13.952-.47 1.572-.757 1.36-.63 2.103-1.015 2.511-1.305 1.176-.833 1.903-2.065 2.14-3.625.086-.57.086-1.634 0-2.207-.368-2.438-2.195-4.096-4.818-4.37-2.925-.307-6.648 1.953-8.942 5.427-1.116 1.69-1.87 3.565-2.187 5.443-.123.728-.169 2.08-.093 2.75.193 1.704.822 3.078 1.903 4.156a6.531 6.531 0 0 0 1.87 1.313c2.368 1.13 4.99 1.155 7.295.071.996-.469 1.974-1.196 3.023-2.25 1.02-1.025 1.71-1.88 3.592-4.458 1.04-1.423 1.864-2.368 2.272-2.605l.15-.086-.019 3.091c-.018 2.993-.022 3.107-.123 3.561-.6 2.678-2.54 4.636-5.195 5.242l-.468.107-5.775.01c-4.734.008-5.85-.002-6.19-.056z"/>
         </svg>`
                                    },
                                    rubika: {
                                        label: '@lang("forms.rubika_label")',
                                        base: 'https://l.rubika.ir/',
                                        bgColor: 'text-white',
                                        bgStyle: 'background-color: #1d8fcb',
                                        svg: `<svg class="w-5 h-5 fill-current" viewBox="0 0 495.37 543.04">
                                        <path d="M246.07,0h1.76c.48,42.73-.25,128.44-.25,128.44-40.86-22.92-82-45.3-122.84-68.29q40.13-22.81,80.32-45.51c12.69-7.16,26.33-13.31,41-14.64Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M247.73,0h3C266.62,1.43,281,9,294.67,16.68Q332.91,38.25,371.05,60c-41,22.73-82.45,45.82-123.51,68.48-.35-42.73.63-85.77.15-128.5Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M124.77,60.11,247.61,128.4,123.92,200.66s-.06-45.85.08-68.71C123.89,108.21,124.77,60.11,124.77,60.11Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M371.19,60l.35.19c-.1,42.59,0,85.18,0,127.77-.07,4.17-.11,12.77-.11,12.77L247.62,128.45S330.2,82.76,371.23,60Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M371.44,60.21c27.28,15.51,54.37,31.36,81.47,47.17,13.11,7.36,27,15.52,34.16,29.39-38.38,21.25-115.68,64-115.68,64s-.06-8.61,0-12.78q0-63.89,0-127.77Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M46.5,105c25.65-15,78.19-44.88,78.19-44.88L124,200.66S47,158.21,8.71,137C17.05,122.13,32.11,113.12,46.5,105Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M0,193C.11,174.17-.23,154.15,8.66,137,47,158.21,123.92,200.66,123.92,200.66,82.55,224.58,41.38,248.86,0,272.81,0,246.21,0,219.62,0,193Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M487.07,136.77c7.54,14.1,8.64,30.5,8.22,46.19v90.11L371.41,200.76S448.69,158,487.07,136.77Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M0,272.81c41.35-24,82.52-48.23,123.89-72.15q-.06,70.29,0,140.56c-6.35-2.65-12.13-6.43-18.19-9.64C70.5,312.21,35.38,292.39,0,273.21v-.4Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M371.39,200.76s123.88,72.14,123.88,72.31c-41.17,22.82-123.87,68.6-123.87,68.6h0c.46-18.26-.13-36.46,0-54.73V200.76Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M0,273.21c35.36,19.21,70.43,39,105.7,58.4,6.06,3.21,11.84,7,18.19,9.64l.07.31Q67,374.79,10,408.05C6,402,4,394.86,2.53,387.8.14,376,0,364,0,352v-78.8Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M495.27,273.07c.06,27.65,0,55.3,0,82.95.4,17.73-.12,36.62-9.57,52.25-34.2-20-114.33-66.6-114.33-66.6S454.1,295.89,495.27,273.07Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M10,408Q67,374.72,124,341.53c-.25,46.83.08,93.67-.16,140.49q-40.35-22.75-80.49-45.86C30.82,428.76,18,420.53,10,408Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M124,341.53c41.28,22.78,82.33,45.76,123.6,68.54-41.2,24-123.7,72-123.76,71.95.24-46.82-.09-93.66.16-140.49Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M371.2,341.76l.2-.09c.12,46.84-.25,93.69.19,140.53l-.31.15c-32.66-19.51-65.71-38.4-98.52-57.68-8.26-4.7-25.18-14.6-25.18-14.6S330,364.21,371.2,341.76Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M371.4,341.67h0c3.65,2.49,80.13,46.62,114.33,66.6-4.86,8.3-12.56,14.39-20.32,19.84-12.52,8.42-25.88,15.47-38.9,23.05-18.31,10.35-36.5,20.91-54.92,31-.44-46.84-.07-93.69-.19-140.53Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M247.58,410.07V543c-10.25-1.51-21.42-3.87-30.5-9.08C186,516.66,154.81,499.5,123.82,482,165,458,206.38,434.12,247.58,410.07Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M247.58,410.07s16.92,9.9,25.18,14.6c32.81,19.28,65.86,38.17,98.52,57.68q-47.79,26.44-95.57,53A62.47,62.47,0,0,1,249.84,543h-2.26Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M602.83,233.66" fill="CurrentColor"/>
         </svg>`
                                    },
                                    rubino: {
                                        label: '@lang("forms.rubino_label")',
                                        base: 'https://r.rubika.ir/',
                                        bgColor: 'text-white',
                                        bgStyle: 'background-color: #e6007e',
                                        svg: `<svg class="w-5 h-5 fill-current" viewBox="0 0 495.37 543.04">
                                        <path d="M246.07,0h1.76c.48,42.73-.25,128.44-.25,128.44-40.86-22.92-82-45.3-122.84-68.29q40.13-22.81,80.32-45.51c12.69-7.16,26.33-13.31,41-14.64Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M247.73,0h3C266.62,1.43,281,9,294.67,16.68Q332.91,38.25,371.05,60c-41,22.73-82.45,45.82-123.51,68.48-.35-42.73.63-85.77.15-128.5Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M124.77,60.11,247.61,128.4,123.92,200.66s-.06-45.85.08-68.71C123.89,108.21,124.77,60.11,124.77,60.11Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M371.19,60l.35.19c-.1,42.59,0,85.18,0,127.77-.07,4.17-.11,12.77-.11,12.77L247.62,128.45S330.2,82.76,371.23,60Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M371.44,60.21c27.28,15.51,54.37,31.36,81.47,47.17,13.11,7.36,27,15.52,34.16,29.39-38.38,21.25-115.68,64-115.68,64s-.06-8.61,0-12.78q0-63.89,0-127.77Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M46.5,105c25.65-15,78.19-44.88,78.19-44.88L124,200.66S47,158.21,8.71,137C17.05,122.13,32.11,113.12,46.5,105Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M0,193C.11,174.17-.23,154.15,8.66,137,47,158.21,123.92,200.66,123.92,200.66,82.55,224.58,41.38,248.86,0,272.81,0,246.21,0,219.62,0,193Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M487.07,136.77c7.54,14.1,8.64,30.5,8.22,46.19v90.11L371.41,200.76S448.69,158,487.07,136.77Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M0,272.81c41.35-24,82.52-48.23,123.89-72.15q-.06,70.29,0,140.56c-6.35-2.65-12.13-6.43-18.19-9.64C70.5,312.21,35.38,292.39,0,273.21v-.4Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M371.39,200.76s123.88,72.14,123.88,72.31c-41.17,22.82-123.87,68.6-123.87,68.6h0c.46-18.26-.13-36.46,0-54.73V200.76Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M0,273.21c35.36,19.21,70.43,39,105.7,58.4,6.06,3.21,11.84,7,18.19,9.64l.07.31Q67,374.79,10,408.05C6,402,4,394.86,2.53,387.8.14,376,0,364,0,352v-78.8Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M495.27,273.07c.06,27.65,0,55.3,0,82.95.4,17.73-.12,36.62-9.57,52.25-34.2-20-114.33-66.6-114.33-66.6S454.1,295.89,495.27,273.07Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M10,408Q67,374.72,124,341.53c-.25,46.83.08,93.67-.16,140.49q-40.35-22.75-80.49-45.86C30.82,428.76,18,420.53,10,408Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M124,341.53c41.28,22.78,82.33,45.76,123.6,68.54-41.2,24-123.7,72-123.76,71.95.24-46.82-.09-93.66.16-140.49Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M371.2,341.76l.2-.09c.12,46.84-.25,93.69.19,140.53l-.31.15c-32.66-19.51-65.71-38.4-98.52-57.68-8.26-4.7-25.18-14.6-25.18-14.6S330,364.21,371.2,341.76Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M371.4,341.67h0c3.65,2.49,80.13,46.62,114.33,66.6-4.86,8.3-12.56,14.39-20.32,19.84-12.52,8.42-25.88,15.47-38.9,23.05-18.31,10.35-36.5,20.91-54.92,31-.44-46.84-.07-93.69-.19-140.53Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M247.58,410.07V543c-10.25-1.51-21.42-3.87-30.5-9.08C186,516.66,154.81,499.5,123.82,482,165,458,206.38,434.12,247.58,410.07Z" opacity="0.5" fill="CurrentColor"/>
                                        <path d="M247.58,410.07s16.92,9.9,25.18,14.6c32.81,19.28,65.86,38.17,98.52,57.68q-47.79,26.44-95.57,53A62.47,62.47,0,0,1,249.84,543h-2.26Z" opacity="0.7" fill="CurrentColor"/>
                                        <path d="M602.83,233.66" fill="CurrentColor"/>
         </svg>`
                                    },
                                    splus: {
                                        label: '@lang("forms.splus_label")',
                                        base: 'https://splus.ir/',
                                        bgColor: 'text-white',
                                        bgStyle: 'background-color: #056eb7',
                                        svg: `<svg class="w-5 h-5 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 977.48 1000">
                                        <g id="File">
                                            <g>
                                                <path stroke="currentColor" stroke-width="3" d="M781.85,1000H768.5l-5.16-2.68c-19.45-10.12-38.68-20.64-57.91-31.17-13.83-7.58-27.68-15.15-41.59-22.57-84.85,32.86-180.36,41.17-270.3,23.33A487.32,487.32,0,0,1,5.3,564C-.25,529.33-1.86,491.78.51,452.43c2.51-27.77,5.6-48.52,10.09-68a445.54,445.54,0,0,1,24.82-80.1,441.92,441.92,0,0,1,36.93-72.61C91,201,114.82,170.86,143,142.44c15.14-14.74,27-25.29,38.92-34.5C253.8,49.46,344.81,12,437.74,2.72l3.36-.31c5.7-.54,11.42-1,17.07-2L462.32,0l56.07.24c7,1,14.11,1.82,21.18,2.63,15.68,1.82,31.9,3.69,48.25,7.54a429.23,429.23,0,0,1,68.11,19.38c21.59,7.39,44.44,17.8,71.21,32.49A491.07,491.07,0,0,1,868.22,181.09a491.73,491.73,0,0,1,57,88.35,455.74,455.74,0,0,1,31.62,80.21,457.7,457.7,0,0,1,17.07,84.17A482.63,482.63,0,0,1,971.22,562a466.52,466.52,0,0,1-33.56,117.85c-28,66.13-71.79,126.49-127,175,0,5.27.1,10.53.16,15.81.34,32.52.69,66.14-1,99.44l-.23,4.75-2.05,4.29a90.5,90.5,0,0,1-5,8.76l-7,11.18ZM666.39,891.1l9.9,5.2c17.44,9.15,34.72,18.61,52,28.08,11.59,6.34,23.2,12.7,34.84,19,.55-24.06.29-48.39.05-72.12-.09-9-.19-18-.24-27L762.88,833l8.56-7.19c53.53-44.94,95.87-101.9,122.45-164.7A420.54,420.54,0,0,0,924.13,555l0-.25A435.82,435.82,0,0,0,926.57,439a412.2,412.2,0,0,0-15.4-75.85,410.25,410.25,0,0,0-28.5-72.33A441.95,441.95,0,0,0,704,103.91c-24.12-13.23-44.6-22.59-64.24-29.33a388.73,388.73,0,0,0-62-17.64c-14.49-3.39-28.66-5-43.66-6.76-6.91-.8-13.83-1.61-20.73-2.56h-49c-6.48,1.05-12.73,1.63-18.79,2.2l-3.16.29c-83.66,8.34-165.68,42.12-230.86,95.11-10.83,8.42-21.49,17.88-35,31-25.24,25.47-46.76,52.66-63.66,80.52A397.1,397.1,0,0,0,79.5,322.34,400.24,400.24,0,0,0,57.1,394.7C53,412.42,50.24,431.2,48,456c-2.11,35.17-.67,69.22,4.34,100.52A440.86,440.86,0,0,0,402.69,920.18c84.63,16.76,174.58,8,253.39-24.79Z" transform="translate(0.55)"/>
                                                <path stroke="currentColor" stroke-width="3" d="M430.51,806c-64.32,0-128.64-20.89-180.14-60.46l-3-2.5c-19.35-16.3-41.29-34.76-55.39-60l-36.62-65.56L223.07,650c10.88,5,81.14,24.5,128.92-10.23a108.76,108.76,0,0,0,37.89-62.5c4.3-20.72,2.32-44.37-6-72.55-2.73-10.15-5.72-19.63-8.71-29.1-5.1-16.22-10.38-33-13.83-50.64q-7.39-43.9.49-84a219.06,219.06,0,0,1,47.24-97.34c51.76-63.77,169-70.72,174-71l49.28-2.63-28.61,40.21c-17,24-32.24,58.64-27.69,71.8,7.24,21.84,20.81,41.6,33.14,58.09,6.42,9.1,12.7,17.44,19,25.78,10.23,13.6,20.81,27.65,30.35,42.68,15.5,26.21,26.5,50.53,34,75,10.6,37.8,13.68,73.74,9.35,107.4a224.33,224.33,0,0,1-26.19,80.19c-33,56.07-90.12,100-157.07,121.17A287.07,287.07,0,0,1,430.51,806ZM279.14,707.59l1.08.91c62.29,47.83,148.4,62.81,223.94,38.49,56-17.71,103.39-53.9,130.14-99.33A176.38,176.38,0,0,0,654.65,585c3.53-27.39.9-57-7.79-88-6.25-20.25-15.78-41.23-29-63.54-8.11-12.77-17.67-25.47-27.78-38.91-6.6-8.75-13.18-17.51-19.48-26.46-14.21-19-30.42-42.75-39.71-70.79-7.55-21.86-.71-48.24,8.92-70.37-33.54,7.41-73.57,21.67-93.9,46.88l-.42.5a171.07,171.07,0,0,0-37,76.09c-4.05,20.74-4.18,43-.31,66,2.82,14.41,7.47,29.2,12.4,44.87,3.19,10.11,6.36,20.23,9.12,30.47,10.44,35.33,12.72,66.56,6.82,94.93-6.89,35-27.21,68.19-55.71,90.92C348.52,701.11,311.52,708.08,279.14,707.59Z" transform="translate(0.55)"/>
                                            </g>
                                        </g>
         </svg>`
                                    },
                                    youtube: {
                                        label: '@lang("forms.youtube_label")',
                                        base: 'https://youtube.com/',
                                        bgColor: 'bg-rose-500 text-white',
                                        svg: `<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
            <path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.2 3.5 12 3.5 12 3.5s-7.2 0-9.4.6a3 3 0 0 0-2.1 2.1C0 8.4 0 12 0 12s0 3.6.5 5.8a3 3 0 0 0 2.1 2.1c2.2.6 9.4.6 9.4.6s7.2 0 9.4-.6a3 3 0 0 0 2.1-2.1c.5-2.2.5-5.8.5-5.8s0-3.6-.5-5.8zM9.5 15.5v-7l6 3.5-6 3.5z"/>
         </svg>`
                                    },
                                    whatsapp: {
                                        label: '@lang("forms.whatsapp_label")',
                                        base: 'https://wa.me/',
                                        bgColor: 'bg-blue-500 text-white',
                                        svg: `<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
         </svg>`
                                    },
                                    facebook: {
                                        label: '@lang("forms.facebook_label")',
                                        base: 'https://facebook.com/',
                                        bgColor: 'bg-blue-600 text-white',
                                        svg: `<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
         </svg>`
                                    },
                                    tiktok: {
                                        label: '@lang("forms.tiktok_label")',
                                        base: 'https://tiktok.com/@',
                                        bgColor: 'bg-black text-white',
                                        svg: `<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
            <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
         </svg>`
                                    },
                                    linkedin: {
                                        label: '@lang("forms.linkedin_label")',
                                        base: 'https://linkedin.com/in/',
                                        bgColor: 'bg-blue-700 text-white',
                                        svg: `<svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5" viewBox="0 0 24 24">
            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
         </svg>`
                                    },
                                    snapchat: {
                                        label: '@lang("forms.snapchat_label")',
                                        base: 'https://snapchat.com/add/',
                                        bgColor: 'bg-yellow-400 text-white',
                                        svg: `<svg viewBox="0 0 192 192" xmlns="http://www.w3.org/2000/svg" fill="none" class="w-5 h-5">
            <path stroke="currentColor" stroke-linejoin="round" stroke-width="12" d="M95.918 22.002c-11.963-.087-24.145 4.54-32.031 13.717-6.995 7.405-9.636 17.901-9.284 27.868-.03 5.119.032 10.237.05 15.355-4.901-1.217-9.873-4.624-15.063-2.937-4.422 1.313-6.267 7.088-3.596 10.791 2.876 3.761 7.346 5.907 11.08 8.71 1.837 1.5 4.313 2.571 5.68 4.499-.001 4.62-2.425 8.897-4.722 12.786-5.597 8.802-14.342 15.531-23.705 20.18-2.39 1.035-4.59 4.144-2.473 6.499 3.862 3.622 9.327 4.778 14.195 6.486 2.047.64 5.078 1.34 4.886 4.084.335 2.923 2.205 6.066 5.492 6.078 7.873.91 16.289.522 23.345 4.741 6.917 4.006 14.037 8.473 22.255 8.96 8.188.767 16.623-.888 23.642-5.255 5.23-2.884 10.328-6.477 16.456-7.061 5.155-1.206 10.702-.151 15.685-2.072 3.193-1.367 2.762-5.244 4.104-7.808 2.532-1.747 5.77-1.948 8.59-3.102 3.687-1.47 8.335-2.599 10.268-6.413 1.148-3.038-2.312-4.698-4.453-5.88-11.38-5.874-21.631-14.921-26.121-27.191-.496-1.936-2.279-4.834.084-6.255 4.953-4.176 11.413-6.575 15.514-11.715 3.103-3.884.941-10.55-4.141-11.322-4.928-.78-9.525 1.893-14.152 3.127-.404-8.53.502-17.232-.776-25.746-2.429-13.808-13.514-25.157-26.813-29.124-4.521-1.401-9.266-2.037-13.996-2Z"/>
         </svg>`
                                    },
                                    wechat: {
                                        label: '@lang("forms.wechat_label")',
                                        base: 'https://weixin.qq.com/',
                                        bgColor: 'bg-blue-600 text-white',
                                        svg: `<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5">
            <path d="M9.23,15.79H9.14a8.74,8.74,0,0,1-3-.54l-.81.54v-.9A6.58,6.58,0,0,1,1.5,9.11c0-3.69,3.42-6.68,7.64-6.68s7.63,3,7.63,6.68v.07"/>
            <path d="M22.5,14.84a5.5,5.5,0,0,1-2.86,4.69v1L18.76,20a7.63,7.63,0,0,1-2.94.58c-3.7,0-6.68-2.57-6.68-5.73s3-5.73,6.68-5.73S22.5,11.68,22.5,14.84Z"/>
            <circle cx="6.27" cy="7.2" r="0.95"/>
            <circle cx="12" cy="7.2" r="0.95"/>
            <circle cx="12.95" cy="13.89" r="0.95"/>
            <circle cx="18.68" cy="13.89" r="0.95"/>
         </svg>`
                                    },
                                    other: {
                                        label: '@lang("forms.other_link")',
                                        base: '',
                                        bgColor: 'bg-gray-500 text-white',
                                        svg: '',
                                        emoji: '🌐',
                                        description: '@lang("forms.enter_complete_link")',
                                    },
                                },
                                services: {},
                                categories: [],
                                currentStep: 1,
                                selectedService: null,
                                inputId: '',
                                finalUrl: '',
                                displayValue: '',
                                preview: '',

                                init() {
                                    // Reset modal state
                                    this.open = false;
                                    this.currentStep = 1;
                                    this.selectedService = null;
                                    this.inputId = '';
                                    this.preview = '';
                                    this.initialized = true;

                                    // Load enabled networks
                                    const enabledNetworks = @json($this->getEnabledSocialNetworks());
                                    this.services = this.filterServices(enabledNetworks);
                                    this.buildCategories();

                                    // Sync with Livewire on init
                                    this.syncWithWire();

                                    // Listen for Livewire navigation events
                                    const handleNavigate = () => {
                                        setTimeout(() => {
                                            this.syncWithWire();
                                            if (!this.initialized) {
                                                this.initialized = true;
                                            }
                                        }, 150);
                                    };

                                    document.addEventListener('livewire:navigated', handleNavigate);
                                    document.addEventListener('livewire:load', handleNavigate);

                                    // Watch for $wire changes using Alpine's built-in reactivity
                                    this.$watch('$wire.link', (newValue) => {
                                        if (newValue !== undefined && newValue !== null && newValue !== this.displayValue) {
                                            this.displayValue = newValue;
                                            this.finalUrl = newValue;
                                        }
                                    });
                                },

                                syncWithWire() {
                                    this.$nextTick(() => {
                                        // Ensure modal is closed
                                        this.open = false;

                                        // Use Alpine's $wire binding which is automatically available
                                        if (this.$wire && this.$wire.link !== undefined) {
                                            const linkValue = this.$wire.link;
                                            if (linkValue !== null && linkValue !== '') {
                                                this.displayValue = linkValue;
                                                this.finalUrl = linkValue;
                                            }
                                        }
                                    });
                                },

                                filterServices(enabledNetworks) {
                                    if (!Array.isArray(enabledNetworks) || enabledNetworks.length === 0) {
                                        return {...this.allServices};
                                    }

                                    const filtered = {};
                                    enabledNetworks.forEach(key => {
                                        if (this.allServices[key]) {
                                            filtered[key] = this.allServices[key];
                                        }
                                    });

                                    if (!filtered.other && this.allServices.other) {
                                        filtered.other = this.allServices.other;
                                    }

                                    return filtered;
                                },

                                buildCategories() {
                                    this.categories = [];
                                },

                                isGlobalSocial(key) {
                                    return key !== 'other' && key !== 'wechat' && !this.isIranianSocial(key);
                                },

                                isIranianSocial(key) {
                                    const iranianSocials = ['bale', 'eitaa', 'rubika', 'rubino', 'splus'];
                                    return iranianSocials.includes(key);
                                },

                                getAllServices() {
                                    return Object.keys(this.services)
                                        .map(key => {
                                            const svc = this.services[key] || this.allServices[key];
                                            return svc ? {key, ...svc} : null;
                                        })
                                        .filter(Boolean);
                                },

                                chooseService(key) {
                                    this.selectedService = key;
                                    this.currentStep = 2;
                                    this.inputId = '';
                                    this.preview = '';
                                    this.updatePreview();
                                    this.$nextTick(() => {
                                        const input = this.$root.querySelector('input[x-model="inputId"]');
                                        if (input) input.focus();
                                    });
                                },

                                goBackToServices() {
                                    this.currentStep = 1;
                                    this.selectedService = null;
                                    this.inputId = '';
                                    this.preview = '';
                                    this.$nextTick(() => {
                                        const firstButton = this.$root.querySelector('button[type="button"]');
                                        if (firstButton) firstButton.focus({preventScroll: true});
                                    });
                                },

                                openModal() {
                                    // Ensure component is initialized before opening
                                    if (!this.initialized) {
                                        this.initialized = true;
                                    }
                                    this.open = true;
                                    this.currentStep = 1;
                                    this.selectedService = null;
                                    this.inputId = '';
                                    this.preview = '';
                                },

                                closeModal() {
                                    this.open = false;
                                    this.currentStep = 1;
                                    this.selectedService = null;
                                    this.inputId = '';
                                    this.preview = '';
                                },

                                resetModal() {
                                    // Reset modal state when wire:navigate is triggered
                                    this.open = false;
                                    this.currentStep = 1;
                                    this.selectedService = null;
                                    this.inputId = '';
                                    this.preview = '';
                                    // Sync with Livewire after reset
                                    this.syncWithWire();
                                },

                                getSelectedService() {
                                    if (!this.selectedService) {
                                        return null;
                                    }
                                    return this.services[this.selectedService] || this.allServices[this.selectedService] || null;
                                },

                                getServiceLabel() {
                                    const svc = this.getSelectedService();
                                    return svc ? svc.label : '';
                                },

                                sanitizeIdentifier(value) {
                                    return String(value ?? '')
                                        .trim()
                                        .replace(/\u200c/g, '')
                                        .replace(/\s+/g, '')
                                        .replace(/^\/+|\/+$/g, '');
                                },

                                isDirectLink(value) {
                                    const val = String(value ?? '').trim();
                                    if (!val) {
                                        return false;
                                    }

                                    return /^[a-zA-Z0-9.+-]+:\/\//.test(val)
                                        || val.startsWith('//')
                                        || /[a-zA-Z0-9-]+\.[a-zA-Z]{2,}/.test(val);
                                },

                                updatePreview() {
                                    if (!this.selectedService) {
                                        this.preview = '';
                                        return;
                                    }

                                    if (this.selectedService === 'other') {
                                        if (!this.inputId) {
                                            this.preview = '';
                                            return;
                                        }
                                        // Check if the entered link is valid or not
                                        const normalizedUrl = this.normalizeUrl(this.inputId);
                                        if (!normalizedUrl) {
                                            this.preview = '';
                                            return;
                                        }
                                        this.preview = normalizedUrl;
                                        return;
                                    }

                                    const svc = this.services[this.selectedService] || this.allServices[this.selectedService];
                                    if (!svc) {
                                        this.preview = '';
                                        return;
                                    }

                                    if (this.isDirectLink(this.inputId)) {
                                        this.preview = String(this.inputId ?? '').trim();
                                        return;
                                    }

                                    const cleanId = this.sanitizeIdentifier(this.inputId);
                                    if (cleanId !== this.inputId) {
                                        this.inputId = cleanId;
                                    }

                                    if (!cleanId) {
                                        this.preview = svc.base;
                                    } else {
                                        this.preview = svc.base + encodeURIComponent(cleanId);
                                    }
                                },

                                normalizeUrl(input) {
                                    let val = String(input || '').trim();
                                    if (!val) return '';

                                    // If link is complete (includes protocol)
                                    if (/^[a-zA-Z0-9.+-]+:\/\//.test(val)) return val;

                                    // If starts with //
                                    if (val.startsWith('//')) return 'https:' + val;

                                    // If includes domain (has at least one dot)
                                    if (val.includes('.')) {
                                        return 'https://' + val;
                                    }

                                    // If only plain text (like username without domain)
                                    return '';
                                },

                                confirm() {
                                    this.updatePreview();

                                    // If no service is selected or ID is not entered and it's not a direct site link
                                    if (!this.selectedService || (!this.inputId && this.selectedService !== 'other')) {
                                        alert('@lang('forms.enter_valid_id_or_link')');
                                        return;
                                    }

                                    // If "other" service is selected but link is not entered
                                    if (this.selectedService === 'other' && !this.inputId) {
                                        alert('@lang('forms.enter_valid_id_or_link')');
                                        return;
                                    }

                                    // If specific service is selected but ID is not entered
                                    if (this.selectedService !== 'other' && !this.inputId) {
                                        alert('@lang('forms.enter_valid_id_or_link')');
                                        return;
                                    }

                                    // If preview is empty (link is not valid)
                                    if (!this.preview) {
                                        alert('@lang('forms.enter_valid_id_or_link')');
                                        return;
                                    }

                                    this.finalUrl = this.preview;
                                    this.displayValue = this.finalUrl;

                                    // Update Livewire property using Alpine's $wire binding
                                    // This is the standard way that works with all Livewire versions
                                    if (this.$wire) {
                                        // Use $wire.set() which is the standard Livewire method
                                        this.$wire.set('link', this.finalUrl);
                                    }

                                    this.open = false;
                                },

                                $watch: {
                                    inputId() {
                                        this.updatePreview();
                                    }
                                }
                            }
                        }
                    </script>

                    <div class="w-full basis-full">
                        @include('listing::livewire.ad.partials.price-section', ['autoCheckNoPriceWhenEmpty' => false])
                    </div>
                </div>

                @if(\App\Helpers\Configs::get('enable_upload_video_from_aparat' , 0))
                    @if(app()->getLocale() == 'fa')
                        <div
                            class="w-full form-control mb-4 @if($errors->has('video')) text-rose-500 font-medium @endif">
                            <label class="label"><span class="flex-row align-middle dark:text-white label-text">
                            <svg class="inline size-4" fill="CurrentColor" viewBox="0 0 24 24" role="img"
                                 xmlns="http://www.w3.org/2000/svg"><g
                                    id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier"
                                                                                   stroke-linecap="round"
                                                                                   stroke-linejoin="round"></g><g
                                    id="SVGRepo_iconCarrier"><path
                                        d="M12.001 1.594c-9.27-.003-13.913 11.203-7.36 17.758a10.403 10.403 0 0 0 17.76-7.355c0-5.744-4.655-10.401-10.4-10.403zM6.11 6.783c.501-2.598 3.893-3.294 5.376-1.103 1.483 2.19-.422 5.082-3.02 4.582A2.97 2.97 0 0 1 6.11 6.783zm4.322 8.988c-.504 2.597-3.897 3.288-5.377 1.096-1.48-2.192.427-5.08 3.025-4.579a2.97 2.97 0 0 1 2.352 3.483zm1.26-2.405c-1.152-.223-1.462-1.727-.491-2.387.97-.66 2.256.18 2.04 1.334a1.32 1.32 0 0 1-1.548 1.053zm6.198 3.838c-.501 2.598-3.893 3.293-5.376 1.103-1.484-2.191.421-5.082 3.02-4.583a2.97 2.97 0 0 1 2.356 3.48zm-1.967-5.502c-2.598-.501-3.293-3.896-1.102-5.38 2.19-1.483 5.081.422 4.582 3.02a2.97 2.97 0 0 1-3.48 2.36zM13.59 23.264l2.264.61a3.715 3.715 0 0 0 4.543-2.636l.64-2.402a11.383 11.383 0 0 1-7.448 4.428zm7.643-19.665L18.87 2.97a11.376 11.376 0 0 1 4.354 7.62l.65-2.459A3.715 3.715 0 0 0 21.231 3.6zM.672 13.809l-.541 2.04a3.715 3.715 0 0 0 2.636 4.543l2.107.562a11.38 11.38 0 0 1-4.203-7.145zM10.357.702 8.15.126a3.715 3.715 0 0 0-4.547 2.637l-.551 2.082A11.376 11.376 0 0 1 10.358.702z"></path></g></svg>
                            @lang('ui.video')
                        </span></label>
                            <span
                                class="block p-2 my-2 text-sm font-light rounded-lg bg-slate-100/30 dark:bg-gray-800/30 text-neutral-500 hover:text-neutral-950 dark:hover:text-white">@lang('forms.video_guide')</span>
                            <input style="direction: ltr !important;" wire:model="video" id="video" name="video"
                                   wire:change="checkVideo"
                                   value="{{ old('video') }}" type="text"
                                   placeholder="@lang('forms.video_link_placeholder')"
                                   class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>
                        </div>

                        @if($valid_video)
                            <div class="p-1 mb-4 rounded-2xl bg-gray-50 dark:bg-gray-800 dark:border-slate-700">
                                <video controls
                                       class="mx-auto rounded-2xl block xl:max-w-[50%] lg:max-w-[60%] md:max-w-[80%] w-full max-h-[300px] md:max-h-[500px] lg:max-h-[600px]">
                                    <source src="{{ $video_url }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        @endif
                    @endif
                @endif

                <div
                    class="w-full form-control @if($errors->has('description')) text-rose-500 font-medium @endif @if(\App\Helpers\Configs::get('require_ad_description') == 'hidden') hidden @endif">
                    <label class="label"><span class="dark:text-white label-text">
                            <svg class="inline size-4" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g
                                    id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g
                                    id="SVGRepo_iconCarrier"><path fill-rule="evenodd" clip-rule="evenodd"
                                                                   d="M19.186 2.09c.521.25 1.136.612 1.625 1.101.49.49.852 1.104 1.1 1.625.313.654.11 1.408-.401 1.92l-7.214 7.213c-.31.31-.688.541-1.105.675l-4.222 1.353a.75.75 0 0 1-.943-.944l1.353-4.221a2.75 2.75 0 0 1 .674-1.105l7.214-7.214c.512-.512 1.266-.714 1.92-.402zm.211 2.516a3.608 3.608 0 0 0-.828-.586l-6.994 6.994a1.002 1.002 0 0 0-.178.241L9.9 14.102l2.846-1.496c.09-.047.171-.107.242-.178l6.994-6.994a3.61 3.61 0 0 0-.586-.828zM4.999 5.5A.5.5 0 0 1 5.47 5l5.53.005a1 1 0 0 0 0-2L5.5 3A2.5 2.5 0 0 0 3 5.5v12.577c0 .76.082 1.185.319 1.627.224.419.558.754.977.978.442.236.866.318 1.627.318h12.154c.76 0 1.185-.082 1.627-.318.42-.224.754-.559.978-.978.236-.442.318-.866.318-1.627V13a1 1 0 1 0-2 0v5.077c0 .459-.021.571-.082.684a.364.364 0 0 1-.157.157c-.113.06-.225.082-.684.082H5.923c-.459 0-.57-.022-.684-.082a.363.363 0 0 1-.157-.157c-.06-.113-.082-.225-.082-.684V5.5z"
                                                                   fill="CurrentColor"></path></g></svg>
                            @text('ads.ad_description')
                        </span></label>
                    <textarea wire:model="description" style="min-height: 190px"
                              id="description"
                              name="description"
                              class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"
                              placeholder="@lang('ads.enter_ad_description')">{{ old('description') }}</textarea>
                </div>

                @if(\App\Helpers\Configs::get('Chat_feature', \App\Helpers\Configs::get('chat_feature', 1)))
                    <div class="flex flex-col w-full gap-3 mt-3 md:flex-row" data-contact-methods="true">
                        <div
                            class="relative flex-1 overflow-hidden transition-all duration-200 bg-white border rounded-lg shadow-sm dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:shadow-md">
                            <label class="flex items-center justify-between w-full px-4 py-3 cursor-pointer md:px-6">
                                <div class="flex items-center flex-1 gap-3">
                                    <div
                                        class="flex items-center justify-center text-blue-600 rounded-lg w-9 h-9 bg-blue-50 dark:bg-blue-900/20 dark:text-blue-400">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M3 5.5C3 14.0604 9.93959 21 18.5 21C18.8862 21 19.2691 20.9859 19.6483 20.9581C20.0834 20.9262 20.3009 20.9103 20.499 20.7963C20.663 20.7019 20.8185 20.5345 20.9007 20.364C21 20.1582 21 19.9181 21 19.438V16.6207C21 16.2169 21 16.015 20.9335 15.842C20.8749 15.6891 20.7795 15.553 20.6559 15.4456C20.516 15.324 20.3262 15.255 19.9468 15.117L16.74 13.9509C16.2985 13.7904 16.0777 13.7101 15.8683 13.7237C15.6836 13.7357 15.5059 13.7988 15.3549 13.9058C15.1837 14.0271 15.0629 14.2285 14.8212 14.6314L14 16C11.3501 14.7999 9.2019 12.6489 8 10L9.36863 9.17882C9.77145 8.93713 9.97286 8.81628 10.0942 8.64506C10.2012 8.49408 10.2643 8.31637 10.2763 8.1317C10.2899 7.92227 10.2096 7.70153 10.0491 7.26005L8.88299 4.05321C8.745 3.67376 8.67601 3.48403 8.55442 3.3441C8.44701 3.22049 8.31089 3.12515 8.15802 3.06645C7.98496 3 7.78308 3 7.37932 3H4.56201C4.08188 3 3.84181 3 3.63598 3.09925C3.4655 3.18146 3.29814 3.33701 3.2037 3.50103C3.08968 3.69907 3.07375 3.91662 3.04189 4.35173C3.01413 4.73086 3 5.11378 3 5.5Z"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                            </g>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                        @lang('forms.show_contact_number')
                                    </span>
                                </div>
                                <input id="contact-toggle-phone" data-contact-toggle="phone" name="show_phone"
                                       type="checkbox" wire:model="show_phone" value="1"
                                       class="sr-only peer">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 rounded-full dark:bg-gray-700 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 transition-colors duration-200 peer-checked:bg-blue-600 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600"></div>
                            </label>
                        </div>
                        <div
                            class="relative flex-1 overflow-hidden transition-all duration-200 bg-white border rounded-lg shadow-sm dark:bg-slate-800 border-slate-200 dark:border-slate-700 hover:shadow-md">
                            <label class="flex items-center justify-between w-full px-4 py-3 cursor-pointer md:px-6">
                                <div class="flex items-center flex-1 gap-3">
                                    <div
                                        class="flex items-center justify-center text-blue-600 rounded-lg w-9 h-9 bg-blue-50 dark:bg-blue-900/20 dark:text-blue-400">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M13.0867 21.3877L13.7321 21.7697L13.0867 21.3877ZM13.6288 20.4718L12.9833 20.0898L13.6288 20.4718ZM10.3712 20.4718L9.72579 20.8539H9.72579L10.3712 20.4718ZM10.9133 21.3877L11.5587 21.0057L10.9133 21.3877ZM2.3806 15.9134L3.07351 15.6264V15.6264L2.3806 15.9134ZM7.78958 18.9915L7.77666 19.7413L7.78958 18.9915ZM5.08658 18.6194L4.79957 19.3123H4.79957L5.08658 18.6194ZM21.6194 15.9134L22.3123 16.2004V16.2004L21.6194 15.9134ZM16.2104 18.9915L16.1975 18.2416L16.2104 18.9915ZM18.9134 18.6194L19.2004 19.3123H19.2004L18.9134 18.6194ZM19.6125 2.7368L19.2206 3.37628L19.6125 2.7368ZM21.2632 4.38751L21.9027 3.99563V3.99563L21.2632 4.38751ZM4.38751 2.7368L3.99563 2.09732V2.09732L4.38751 2.7368ZM2.7368 4.38751L2.09732 3.99563H2.09732L2.7368 4.38751ZM9.40279 19.2098L9.77986 18.5615L9.77986 18.5615L9.40279 19.2098ZM13.7321 21.7697L14.2742 20.8539L12.9833 20.0898L12.4412 21.0057L13.7321 21.7697ZM9.72579 20.8539L10.2679 21.7697L11.5587 21.0057L11.0166 20.0898L9.72579 20.8539ZM12.4412 21.0057C12.2485 21.3313 11.7515 21.3313 11.5587 21.0057L10.2679 21.7697C11.0415 23.0767 12.9585 23.0767 13.7321 21.7697L12.4412 21.0057ZM10.5 2.75H13.5V1.25H10.5V2.75ZM21.25 10.5V11.5H22.75V10.5H21.25ZM2.75 11.5V10.5H1.25V11.5H2.75ZM1.25 11.5C1.25 12.6546 1.24959 13.5581 1.29931 14.2868C1.3495 15.0223 1.45323 15.6344 1.68769 16.2004L3.07351 15.6264C2.92737 15.2736 2.84081 14.8438 2.79584 14.1847C2.75041 13.5189 2.75 12.6751 2.75 11.5H1.25ZM7.8025 18.2416C6.54706 18.2199 5.88923 18.1401 5.37359 17.9265L4.79957 19.3123C5.60454 19.6457 6.52138 19.7197 7.77666 19.7413L7.8025 18.2416ZM1.68769 16.2004C2.27128 17.6093 3.39066 18.7287 4.79957 19.3123L5.3736 17.9265C4.33223 17.4951 3.50486 16.6678 3.07351 15.6264L1.68769 16.2004ZM21.25 11.5C21.25 12.6751 21.2496 13.5189 21.2042 14.1847C21.1592 14.8438 21.0726 15.2736 20.9265 15.6264L22.3123 16.2004C22.5468 15.6344 22.6505 15.0223 22.7007 14.2868C22.7504 13.5581 22.75 12.6546 22.75 11.5H21.25ZM16.2233 19.7413C17.4786 19.7197 18.3955 19.6457 19.2004 19.3123L18.6264 17.9265C18.1108 18.1401 17.4529 18.2199 16.1975 18.2416L16.2233 19.7413ZM20.9265 15.6264C20.4951 16.6678 19.6678 17.4951 18.6264 17.9265L19.2004 19.3123C20.6093 18.7287 21.7287 17.6093 22.3123 16.2004L20.9265 15.6264ZM13.5 2.75C15.1512 2.75 16.337 2.75079 17.2619 2.83873C18.1757 2.92561 18.7571 3.09223 19.2206 3.37628L20.0044 2.09732C19.2655 1.64457 18.4274 1.44279 17.4039 1.34547C16.3915 1.24921 15.1222 1.25 13.5 1.25V2.75ZM22.75 10.5C22.75 8.87781 22.7508 7.6085 22.6545 6.59611C22.5572 5.57256 22.3554 4.73445 21.9027 3.99563L20.6237 4.77938C20.9078 5.24291 21.0744 5.82434 21.1613 6.73809C21.2492 7.663 21.25 8.84876 21.25 10.5H22.75ZM19.2206 3.37628C19.7925 3.72672 20.2733 4.20752 20.6237 4.77938L21.9027 3.99563C21.4286 3.22194 20.7781 2.57144 20.0044 2.09732L19.2206 3.37628ZM10.5 1.25C8.87781 1.25 7.6085 1.24921 6.59611 1.34547C5.57256 1.44279 4.73445 1.64457 3.99563 2.09732L4.77938 3.37628C5.24291 3.09223 5.82434 2.92561 6.73809 2.83873C7.663 2.75079 8.84876 2.75 10.5 2.75V1.25ZM2.75 10.5C2.75 8.84876 2.75079 7.663 2.83873 6.73809C2.92561 5.82434 3.09223 5.24291 3.37628 4.77938L2.09732 3.99563C1.64457 4.73445 1.44279 5.57256 1.34547 6.59611C1.24921 7.6085 1.25 8.87781 1.25 10.5H2.75ZM3.99563 2.09732C3.22194 2.57144 2.57144 3.22194 2.09732 3.99563L3.37628 4.77938C3.72672 4.20752 4.20752 3.72672 4.77938 3.37628L3.99563 2.09732ZM11.0166 20.0898C10.8136 19.7468 10.6354 19.4441 10.4621 19.2063C10.2795 18.9559 10.0702 18.7304 9.77986 18.5615L9.02572 19.8582C9.07313 19.8857 9.13772 19.936 9.24985 20.0898C9.37122 20.2564 9.50835 20.4865 9.72579 20.8539L11.0166 20.0898ZM7.77666 19.7413C8.21575 19.7489 8.49387 19.7545 8.70588 19.7779C8.90399 19.7999 8.98078 19.832 9.02572 19.8582L9.77986 18.5615C9.4871 18.3912 9.18246 18.3215 8.87097 18.287C8.57339 18.2541 8.21375 18.2487 7.8025 18.2416L7.77666 19.7413ZM14.2742 20.8539C14.4916 20.4865 14.6287 20.2564 14.7501 20.0898C14.8622 19.936 14.9268 19.8857 14.9742 19.8582L14.2201 18.5615C13.9298 18.7304 13.7204 18.9559 13.5379 19.2063C13.3646 19.4441 13.1864 19.7468 12.9833 20.0898L14.2742 20.8539ZM16.1975 18.2416C15.7862 18.2487 15.4266 18.2541 15.129 18.287C14.8175 18.3215 14.5129 18.3912 14.2201 18.5615L14.9742 19.8582C15.0192 19.832 15.096 19.7999 15.2941 19.7779C15.5061 19.7545 15.7842 19.7489 16.2233 19.7413L16.1975 18.2416Z"
                                                    fill="CurrentColor"></path>
                                                <path d="M8 9H16" stroke="CurrentColor" stroke-width="1.5"
                                                      stroke-linecap="round"></path>
                                                <path d="M8 12.5H13.5" stroke="CurrentColor" stroke-width="1.5"
                                                      stroke-linecap="round"></path>
                                            </g>
                                        </svg>
                                    </div>
                                    <span class="text-sm font-medium text-slate-900 dark:text-slate-100">
                                        @lang('forms.show_chat')
                                    </span>
                                </div>
                                <input id="contact-toggle-chat" data-contact-toggle="chat" name="show_chat"
                                       type="checkbox" wire:model="show_chat" value="1"
                                       class="sr-only peer">
                                <div
                                    class="relative w-11 h-6 bg-gray-200 rounded-full dark:bg-gray-700 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 transition-colors duration-200 peer-checked:bg-blue-600 peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600"></div>
                            </label>
                        </div>
                    </div>
                @endif

                @if(auth()->user()->is_admin() || auth()->user()->role == 'marketer')
                    <hr class="w-full mx-auto mt-2 text-sm border-2 border-red-500 opacity-50">
                    <div x-data="{ admin_menu: $persist(false) }"
                         class="mt-2 overflow-hidden font-medium bg-white border rounded-lg shadow-sm dark:bg-slate-800 border-slate-200 dark:border-slate-700">
                        <button @click="admin_menu = !admin_menu" type="button"
                                class="flex items-center justify-between w-full px-4 py-3 text-right transition-all duration-200 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-700/40">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex items-center justify-center w-8 h-8 text-rose-600 rounded-lg bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400">
                                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                  d="M10.65 3L9.93163 3.53449L9.32754 5.54812L7.47651 4.55141L6.5906 4.68143L4.68141 6.59062L4.55139 7.47652L5.5481 9.32755L3.53449 9.93163L3 10.65V13.35L3.53449 14.0684L5.54811 14.6725L4.55142 16.5235L4.68144 17.4094L6.59063 19.3186L7.47653 19.4486L9.32754 18.4519L9.93163 20.4655L10.65 21H13.35L14.0684 20.4655L14.6725 18.4519L16.5235 19.4486L17.4094 19.3185L19.3186 17.4094L19.4486 16.5235L18.4519 14.6724L20.4655 14.0684L21 13.35V10.65L20.4655 9.93163L18.4519 9.32754L19.4486 7.47654L19.3186 6.59063L17.4094 4.68144L16.5235 4.55142L14.6725 5.54812L14.0684 3.53449L13.35 3H10.65ZM10.4692 6.96284L11.208 4.5H12.792L13.5308 6.96284L13.8753 7.0946C13.9654 7.12908 14.0543 7.16597 14.142 7.2052L14.4789 7.35598L16.7433 6.13668L17.8633 7.25671L16.644 9.52111L16.7948 9.85803C16.834 9.9457 16.8709 10.0346 16.9054 10.1247L17.0372 10.4692L19.5 11.208V12.792L17.0372 13.5308L16.9054 13.8753C16.8709 13.9654 16.834 14.0543 16.7948 14.1419L16.644 14.4789L17.8633 16.7433L16.7433 17.8633L14.4789 16.644L14.142 16.7948C14.0543 16.834 13.9654 16.8709 13.8753 16.9054L13.5308 17.0372L12.792 19.5H11.208L10.4692 17.0372L10.1247 16.9054C10.0346 16.8709 9.94569 16.834 9.85803 16.7948L9.52111 16.644L7.25671 17.8633L6.13668 16.7433L7.35597 14.4789L7.2052 14.142C7.16597 14.0543 7.12908 13.9654 7.0946 13.8753L6.96284 13.5308L4.5 12.792L4.5 11.208L6.96284 10.4692L7.0946 10.1247C7.12907 10.0346 7.16596 9.94571 7.20519 9.85805L7.35596 9.52113L6.13666 7.2567L7.25668 6.13667L9.5211 7.35598L9.85803 7.2052C9.9457 7.16597 10.0346 7.12908 10.1247 7.0946L10.4692 6.96284ZM14.25 12C14.25 13.2426 13.2426 14.25 12 14.25C10.7574 14.25 9.75 13.2426 9.75 12C9.75 10.7574 10.7574 9.75 12 9.75C13.2426 9.75 14.25 10.7574 14.25 12ZM15.75 12C15.75 14.0711 14.0711 15.75 12 15.75C9.92893 15.75 8.25 14.0711 8.25 12C8.25 9.92893 9.92893 8.25 12 8.25C14.0711 8.25 15.75 9.92893 15.75 12Z"
                                                  fill="CurrentColor"></path>
                                        </g>
                                    </svg>
                                </div>
                                <div class="flex flex-col text-right">
                                    <span class="text-sm font-semibold text-rose-500">
                                        @lang('settings.admin_tools')
                                    </span>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">
                                        @lang('settings.this_settings_only_for_admins')
                                    </span>
                                </div>
                            </div>
                            <svg class="w-5 h-5 transition-transform duration-200 text-slate-400"
                                 :class="{ 'rotate-180': admin_menu }" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="admin_menu"
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 transform -translate-y-2"
                             x-transition:enter-end="opacity-100 transform translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 transform translate-y-0"
                             x-transition:leave-end="opacity-0 transform -translate-y-2"
                             class="border-t border-slate-200 dark:border-slate-700 bg-slate-50/80 dark:bg-slate-800/60">
                            <div class="p-4 space-y-4">
                                <div class="w-full form-control">
                                    <label class="label">
                                        <span class="label-text">@lang('forms.ad_type_label')</span>
                                    </label>
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <label for="ad_type_normal" class="relative block cursor-pointer">
                                            <input wire:model="ad_type" id="ad_type_normal" name="ad_type" type="radio"
                                                   value="normal" class="sr-only peer">
                                            <div
                                                class="flex items-center w-full px-3 py-3 border rounded-lg bg-white dark:bg-slate-700 border-slate-300 dark:border-slate-600 transition-all duration-200 pe-12 peer-checked:border-blue-500 peer-checked:ring-2 peer-checked:ring-blue-200 dark:peer-checked:ring-blue-900/40">
                                                <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                                                    @lang('forms.normal_ad')
                                                </span>
                                            </div>
                                            <span
                                                class="absolute top-1/2 end-3 -translate-y-1/2 pointer-events-none flex items-center justify-center w-5 h-5 border rounded-full border-slate-400 dark:border-slate-500 transition-colors duration-200 peer-checked:border-blue-500 peer-checked:bg-blue-500 after:content-[''] after:w-2 after:h-2 after:bg-white after:rounded-full after:opacity-0 peer-checked:after:opacity-100"></span>
                                        </label>

                                        <label for="ad_type_permanent" class="relative block cursor-pointer">
                                            <input wire:model="ad_type" id="ad_type_permanent" name="ad_type"
                                                   type="radio" value="permanent" class="sr-only peer">
                                            <div
                                                class="flex items-center w-full px-3 py-3 border rounded-lg bg-white dark:bg-slate-700 border-slate-300 dark:border-slate-600 transition-all duration-200 pe-12 peer-checked:border-blue-500 peer-checked:ring-2 peer-checked:ring-blue-200 dark:peer-checked:ring-blue-900/40">
                                                <span class="text-sm font-medium text-slate-700 dark:text-slate-200">
                                                    @lang('forms.permanent_ad')
                                                </span>
                                            </div>
                                            <span
                                                class="absolute top-1/2 end-3 -translate-y-1/2 pointer-events-none flex items-center justify-center w-5 h-5 border rounded-full border-slate-400 dark:border-slate-500 transition-colors duration-200 peer-checked:border-blue-500 peer-checked:bg-blue-500 after:content-[''] after:w-2 after:h-2 after:bg-white after:rounded-full after:opacity-0 peer-checked:after:opacity-100"></span>
                                        </label>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-3 lg:flex-row">
                                    <div class="w-full form-control">
                                        <label class="label"><span
                                                class="dark:text-white label-text ">@lang('forms.mobile_number_label')</span></label>
                                        <input wire:model.live.debounce.3000ms="phone" id="phone" name="phone"
                                               value="{{ old('phone') ?? auth()->user()->phone }}"
                                               type="tel"
                                               maxlength="11" placeholder="@lang('forms.mobile_number_placeholder')"
                                               class="w-full h-12 text-sm duration-75 rounded-lg bg-white dark:bg-slate-700 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border border-slate-300 dark:border-slate-600 placeholder:text-neutral-500 focus:text-base/8"
                                               autocomplete="off"/>
                                        @if(!$phone_user_exists)
                                            <label class="label mt-2"><span
                                                    class="dark:text-white label-text ">نام کاربر جدید</span></label>
                                            <input wire:model.live.debounce.400ms="new_user_name" id="new_user_name"
                                                   name="new_user_name"
                                                   type="text"
                                                   placeholder="نام کاربر را وارد کنید"
                                                   class="w-full h-12 text-sm duration-75 rounded-lg bg-white dark:bg-slate-700 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border border-slate-300 dark:border-slate-600 placeholder:text-neutral-500 focus:text-base/8"
                                                   autocomplete="off"/>
                                            @error('new_user_name')
                                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                                            @enderror
                                        @endif
                                    </div>
                                    <div class="w-full form-control">
                                        <label class="label"><span
                                                class="dark:text-white label-text ">@lang('forms.slug_label')</span></label>
                                        <input wire:model="slug" id="phone" name="phone"
                                               value=""
                                               type="text"
                                               placeholder="@lang('forms.slug_placeholder')"
                                               class="w-full h-12 text-sm rounded-lg bg-white dark:bg-slate-700 dark:text-white focus:ring focus:ring-blue-500 placeholder:text-xs border border-slate-300 dark:border-slate-600 placeholder:text-neutral-500"
                                               autocomplete="off"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            @endif

            <button wire:click="submit" wire:loading.attr="disabled" wire:target="submit" onclick="window.scrollTo(0, 0)"
                    class="relative inline-flex items-center justify-center w-full h-12 px-6 mt-4 overflow-hidden font-medium duration-500 bg-blue-500 rounded-md dark:bg-blue-800 group text-neutral-200 hover:bg-blue-400 hover:dark:bg-blue-500 disabled:cursor-not-allowed disabled:opacity-70">
                <div wire:loading.remove wire:target="submit" class="translate-x-0 opacity-100 transition group-hover:-translate-x-[150%] group-hover:opacity-0">
                    @lang('forms.next_step_button')
                </div>
                <div wire:loading.remove wire:target="submit"
                    class="absolute translate-x-[150%] opacity-0 transition group-hover:translate-x-0 group-hover:opacity-100">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                         stroke="CurrentColor">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M6 12H18M6 12L11 7M6 12L11 17" stroke="CurrentColor" stroke-width="2"
                                  stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                </div>
                <div wire:loading.flex wire:target="submit" class="absolute inset-0 items-center justify-center gap-2">
                    <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-90" d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                    </svg>
                    <span>در حال بارگذاری...</span>
                </div>
            </button>

        </div>
    </div>

    <script>
        function normalizeDigits(input) {
            const persianDigits = '@lang("forms.persian_digits")';
            const arabicDigits = '@lang("forms.arabic_digits")';

            return input.replace(/[۰-۹]/g, d => persianDigits.indexOf(d))
                .replace(/[٠-٩]/g, d => arabicDigits.indexOf(d));
        }

        function formatNumber(num) {
            num = num.toString();
            num = num.replace(/,/g, "");
            return num.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }

        function priceChanged() {
            let rawInput = document.getElementById('price').value;
            let normalized = normalizeDigits(rawInput).replace(/,/g, '');

            if (rawInput !== '') {
                document.getElementById('price_label').textContent = (normalized.num2persian()) + ' @lang("forms.toman_currency")';
                document.getElementById('price').value = formatNumber(normalized);
                document.getElementById('price_label').style.display = 'block';
            } else {
                document.getElementById('price_label').style.display = 'none';
            }
        }
    </script>

    <script>
        function newAdPage() {
            const titleMinMessage = @json(__('forms.title_minimum_validation'));
            const titleMaxMessage = @json(__('forms.title_maximum_validation'));

            return {
                initPage() {
                    window.scrollTo(0, 0);
                    this.highlightNav();
                    this.registerTitleHandlers();
                },

                highlightNav() {
                    const navItem = document.querySelector('#side_new');
                    if (!navItem) {
                        return;
                    }

                    navItem.classList.add('bg-slate-200', 'dark:bg-gray-800');
                    navItem.classList.remove('hover:bg-slate-200', 'dark:hover:bg-gray-800');

                    const navIcon = navItem.querySelector('svg');
                    if (navIcon) {
                        navIcon.classList.remove('text-[#6574b3]');
                    }
                },

                registerTitleHandlers() {
                    const input = this.$refs.titleInput;
                    if (!input || input.dataset.listenersBound === 'true') {
                        return;
                    }

                    const description = document.getElementById('description');
                    const validation = document.getElementById('title_validation');

                    const adjustDescriptionHeight = () => {
                        if (description) {
                            description.style.height = '170px';
                        }
                    };

                    const handleTitleChange = () => {
                        if (!validation) {
                            return;
                        }
                        validation.textContent = input.value.length < 10 ? titleMinMessage : '';
                    };

                    const handleTitleKeyup = () => {
                        if (!validation) {
                            return;
                        }
                        validation.textContent = input.value.length > 70 ? titleMaxMessage : '';
                    };

                    input.addEventListener('keyup', adjustDescriptionHeight, {once: true});
                    input.addEventListener('change', handleTitleChange);
                    input.addEventListener('keyup', handleTitleKeyup);

                    input.dataset.listenersBound = 'true';

                    handleTitleChange();
                    handleTitleKeyup();
                }
            };
        }
    </script>

    <script>
        function persianPrice(number) {
            if (number) {
                return number.num2persian() + ' {{ \App\Helpers\Configs::getCurrency() }}'
            } else {
                return '@lang("forms.no_price_negotiable_text")';
            }
        }
    </script>

    <script>
        (function () {
            if (window.__socialInputHandlerSetup) return;
            window.__socialInputHandlerSetup = true;

            function handleSocialInputClick(e) {
                const input = e.target.closest('[data-social-input-field="true"]');
                if (!input) return;

                const container = input.closest('[data-social-input="true"]');
                if (!container) return;

                try {
                    const component = Alpine.$data(container);
                    if (component && typeof component.openModal === 'function') {
                        e.preventDefault();
                        e.stopPropagation();
                        component.openModal();
                    }
                } catch (err) {
                    console.error('Error opening modal:', err);
                }
            }

            document.addEventListener('click', handleSocialInputClick, true);
        })();
    </script>

    <script>
        (function () {
            if (window.__contactMethodTogglesSetup) return;
            window.__contactMethodTogglesSetup = true;
            const isAdminUser = @json(auth()->check() && auth()->user()->is_admin());

            function getLivewireComponent(element) {
                if (!window.Livewire || typeof window.Livewire.find !== 'function') {
                    return null;
                }

                const root = element?.closest('[wire\\:id]') || document.querySelector('[wire\\:id]');
                if (!root) {
                    return null;
                }

                const componentId = root.getAttribute('wire:id');
                if (!componentId) {
                    return null;
                }

                return window.Livewire.find(componentId);
            }

            function syncTogglesToBackend(phoneToggle, chatToggle, contextElement) {
                const component = getLivewireComponent(contextElement || phoneToggle || chatToggle);
                if (!component || typeof component.set !== 'function') {
                    return;
                }

                component.set('show_phone', !!phoneToggle.checked);
                component.set('show_chat', !!chatToggle.checked);
            }

            function getContactToggles(container) {
                const scope = container || document;
                const phoneToggle = scope.querySelector('[data-contact-toggle="phone"]');
                const chatToggle = scope.querySelector('[data-contact-toggle="chat"]');

                if (!phoneToggle || !chatToggle) {
                    return null;
                }

                return {phoneToggle, chatToggle};
            }

            function enforceAtLeastOneToggle(activeToggle, container) {
                if (isAdminUser) {
                    return;
                }

                const toggles = getContactToggles(container);
                if (!toggles) {
                    return;
                }

                const {phoneToggle, chatToggle} = toggles;
                let corrected = false;

                if (!phoneToggle.checked && !chatToggle.checked) {
                    if (activeToggle?.dataset?.contactToggle === 'phone') {
                        chatToggle.checked = true;
                    } else {
                        phoneToggle.checked = true;
                    }
                    corrected = true;
                }

                if (corrected) {
                    syncTogglesToBackend(phoneToggle, chatToggle, activeToggle || container);
                }
            }

            function handleToggleChange(event) {
                const target = event.target;
                if (!(target instanceof HTMLInputElement) || !target.matches('[data-contact-toggle]')) {
                    return;
                }

                const container = target.closest('[data-contact-methods="true"]');
                enforceAtLeastOneToggle(target, container);
            }

            function enforceInitialState() {
                document.querySelectorAll('[data-contact-methods="true"]').forEach((container) => {
                    enforceAtLeastOneToggle(null, container);
                });
            }

            document.addEventListener('change', handleToggleChange, true);
            document.addEventListener('DOMContentLoaded', enforceInitialState);
            document.addEventListener('livewire:load', enforceInitialState);
            document.addEventListener('livewire:navigated', enforceInitialState);
            document.addEventListener('livewire:initialized', enforceInitialState);
            enforceInitialState();
        })();
    </script>


</div>
