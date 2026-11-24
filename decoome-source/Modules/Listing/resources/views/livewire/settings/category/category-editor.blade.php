<div>
    @if(\App\Helpers\Configs::get('use_cdn_for_assets' , 0))
        <script
            src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/tinymce.min.js"></script>
        <script src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/langs/fa.js"></script>
        <script src="https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/js/Sortable.min.js"></script>
    @else
        <script
            src="/assets/vendor/tinymce/tinymce.min.js"></script>
        <script src="/assets/vendor/tinymce/langs/fa.js"></script>
        <script src="/assets/js/Sortable.min.js"></script>
    @endif

    <div class="container flex flex-col gap-4 mx-auto" x-data="{ price_status: '{{ $price_status }}'}">
        <div class="w-full p-2 md:p-4 bg-white shadow-sm rounded-2xl dark:bg-slate-900">
            <div class="flex flex-col gap-8">
                <div class="flex flex-wrap items-center gap-3">
                    <div>
                        <h3 class="text-lg font-semibold text-neutral-800 dark:text-neutral-100">
                            @lang('categories.category_title')
                        </h3>
                        <p class="text-sm text-neutral-500 dark:text-neutral-400">
                            @lang('categories.category_title')
                        </p>
                    </div>
                    <span
                        class="px-3 py-1 text-xs rounded-full bg-slate-200 text-neutral-600 dark:bg-slate-800 dark:text-neutral-300 ms-auto"
                        style="font-family: 'tahoma','Roboto','sans-serif'!important;">
                        ID: {{ $category->id }} • Level: {{ $level }}
                    </span>
                </div>

                <div class="grid gap-6">
                    <div
                        class="p-2 space-y-2 border rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/50">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                    @lang('categories.category_title')
                                </label>
                                <input wire:model="name" name="name" value="{{ $category->name }}" type="text"
                                       placeholder="@lang('categories.category_title')"
                                       class="w-full h-12 text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                    @lang('forms.slug_label')
                                </label>
                                <input wire:model="slug" id="slug" name="slug" value="{{ $category->slug }}" type="text"
                                       placeholder="@lang('forms.slug_placeholder')"
                                       class="w-full h-12 text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>
                                <p id="slug-change-alert" style="display: none"
                                   class="text-sm text-rose-500">@lang('forms.seo_warning')
                                    @lang('forms.seo_warning_text')!</p>
                            </div>
                        </div>
                        <script>
                            document.querySelector('#slug').onkeydown = function () {
                                document.querySelector('#slug-change-alert').style.display = 'block';
                            }
                        </script>
                        @if($level == 1)
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                    فعال
                                </label>
                                <select wire:model="visibility"
                                        class="w-full h-12 text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none">
                                    <option value="visible">@lang('ui.show')</option>
                                    <option value="hidden">@lang('ui.hide')</option>
                                </select>
                            </div>
                        @endif

                    </div>

                    <div
                        class="grid gap-4 p-2 border rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/50 md:grid-cols-3">
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                @lang('forms.show_contact_number')
                            </label>
                            <select wire:model="NumberStatus"
                                    class="w-full h-12 text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none">
                                <option value="withNumber">@lang('forms.with_number')</option>
                                <option value="withoutNumber">@lang('forms.without_number')</option>
                                @if($level != 1)
                                    <option
                                        value="follow_parents_categories">@lang('forms.follow_parent_categories')</option>
                                @endif
                            </select>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                @lang('forms.price_input_enabled')
                            </label>
                            <select wire:model="hasPrice"
                                    class="w-full h-12 text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none">
                                @if($level != 1)
                                    <option value="follow_parents">@lang('forms.follow_parent')</option>
                                @endif
                                <option value="1">@lang('forms.yes')</option>
                                <option value="0">@lang('forms.hide_price')</option>
                            </select>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                @lang('forms.ad_registration_fee')
                            </label>
                            <select wire:model="price_status" x-model="price_status"
                                    class="w-full h-12 text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none">
                                <option value="free">@lang('forms.free')</option>
                                <option value="needPayment">@lang('forms.paid')</option>
                                @if($level != 1)
                                    <option value="follow">@lang('forms.follow_parent')</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div x-show="price_status === 'needPayment'"
                         class="grid gap-4 p-2 border rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/50 md:grid-cols-2">
                        <div x-show="price_status === 'needPayment'" class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                @lang('forms.ad_registration_fee_in_category')
                            </label>
                            <input wire:model="price" name="price_label_{{ $category->id }}"
                                   value="{{ $category->price }}"
                                   type="number" id="{{ $category->id }}"
                                   placeholder="@lang('forms.ad_registration_fee_placeholder')"
                                   class="w-full h-12 text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>
                            <div @class(['text-xs text-neutral-500 dark:text-neutral-300' ,
                                           'hidden' => !in_array(\App\Helpers\Configs::get('currency', __('wallet.toman')), ['toman', 'تومان']) ])
                                 id="price_label_{{ $category->id }}"></div>
                        </div>

                        @if($level == 1)
                            <div x-show="price_status === 'needPayment'" class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                    @lang('forms.free_ad_quota')
                                </label>
                                <input wire:model="quota"
                                       value=""
                                       type="number" id=""
                                       placeholder="@lang('forms.annual_free_ad_quota_placeholder')"
                                       class="w-full h-12 text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>
                            </div>
                        @endif
                    </div>

                    @if($this->isLeafCategory())
                        <div class="grid gap-4 p-2 border rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/50 md:grid-cols-2">
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                    @lang('forms.ad_expiry_days')
                                </label>
                                <input wire:model="adExpiryDays"
                                       type="number"
                                       min="0"
                                       placeholder="@lang('forms.ad_expiry_days_placeholder')"
                                       class="w-full h-12 text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>
                                <p class="text-xs text-neutral-500 dark:text-neutral-300">
                                    @lang('forms.ad_expiry_days_hint')
                                </p>
                            </div>
                        </div>
                    @endif

                    <script>
                        document.getElementById('{{ $category->id }}').onkeyup = function () {
                            if (document.getElementById('{{ $category->id }}').value !== '') {
                                document.getElementById('price_label_{{ $category->id }}').textContent = (document.getElementById('{{ $category->id }}').value.num2persian()) +
                                    ' {{ __('ui.currency') }}';
                                document.getElementById('price_label_{{ $category->id }}').style.display = 'block';
                            } else {
                                document.getElementById('price_label_{{ $category->id }}').style.display = 'none';
                            }
                        };
                    </script>

                    @if(\App\Helpers\Configs::get('MainPageCategoriesStyle' , 'svg') == 'image')
                        <div
                            class="grid gap-4 p-2 border rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/50 md:grid-cols-2">
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                    @lang('ads.main_image')
                                </label>
                                <input type="file" wire:model="image"
                                       class="w-full file-input file-input-bordered">
                                @error('image')
                                <span class="text-sm text-rose-500">{{ $message }}</span>
                                @enderror

                                @if($image || $image_link)
                                    <div
                                        class="p-3 bg-white border rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                                        <img
                                            src="{{ $image
                                                ? $image->temporaryUrl()
                                                : (\Illuminate\Support\Str::startsWith($image_link, ['http://', 'https://'])
                                                    ? $image_link
                                                    : \Illuminate\Support\Facades\Storage::url($image_link)) }}"
                                            alt="@lang('ads.main_image')"
                                            class="object-contain mx-auto rounded-lg max-h-36">
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-col justify-between gap-4">
                                @if($image_link)
                                    <button type="button" wire:click="removeImage"
                                            wire:confirm="@lang('ui.are_you_sure')"
                                            class="w-full px-3 py-2 text-white transition-colors rounded-xl bg-rose-500 hover:bg-rose-600">
                                        @lang('ui.delete')
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                            @lang('forms.category_icon')
                        </label>
                        <textarea
                            style="direction: ltr; height: 100px; font-family:'Roboto Thin',serif !important;"
                            class="w-full text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none"
                            wire:model="svg"></textarea>
                        <a href="https://www.svgrepo.com/" target="_blank"
                           class="text-xs text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300">
                            @lang('forms.svgrepo_note')
                        </a>
                    </div>


                    @if(!count($subCats))
                        <div
                            class="p-2 space-y-2 border rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/50">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-neutral-800 dark:text-neutral-100">
                                    @lang('forms.category_features')
                                </span>
                                <span class="text-xs text-neutral-500 dark:text-neutral-300">
                                    @lang('forms.subcategory_note')
                                </span>
                            </div>

                            <div class="grid gap-3 md:grid-cols-2">
                                <label
                                    class="flex items-center justify-between w-full px-4 py-3 bg-white border cursor-pointer rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                                    <span class="text-sm font-medium text-neutral-800 dark:text-neutral-200">
                                        @lang('forms.secure_payment')
                                    </span>
                                    <input name="configs[]" type="checkbox"
                                           wire:model="configs" value="SecurePayment"
                                           class="hidden sr-only peer">
                                    <span
                                        class="inline-flex items-center h-6 px-1 transition-colors duration-200 bg-gray-200 rounded-full w-11 peer-checked:bg-blue-600">
                                        <span
                                            class="inline-flex w-5 h-5 transition-transform duration-200 translate-x-0 bg-white rounded-full peer-checked:translate-x-5"></span>
                                    </span>
                                </label>

                                <label
                                    class="flex items-center justify-between w-full px-4 py-3 bg-white border cursor-pointer rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                                    <span class="text-sm font-medium text-neutral-800 dark:text-neutral-200">
                                        @lang('forms.social_media_links')
                                    </span>
                                    <input name="configs[]" type="checkbox"
                                           wire:model="configs" value="link"
                                           class="hidden sr-only peer">
                                    <span
                                        class="inline-flex items-center h-6 px-1 transition-colors duration-200 bg-gray-200 rounded-full w-11 peer-checked:bg-blue-600">
                                        <span
                                            class="inline-flex w-5 h-5 transition-transform duration-200 translate-x-0 bg-white rounded-full peer-checked:translate-x-5"></span>
                                    </span>
                                </label>

                                @if(is_array($configs) && in_array('SecurePayment' , $configs) && !\App\Helpers\Configs::get('global_multiple_secure_payment' ,0))
                                    <label
                                        class="flex items-center justify-between w-full px-4 py-3 bg-white border cursor-pointer rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                                        <span class="text-sm font-medium text-neutral-800 dark:text-neutral-200">
                                            @lang('forms.multiple_secure_payment')
                                        </span>
                                        <input name="configs[]" type="checkbox"
                                               wire:model="configs" value="MultipleSecurePayment"
                                               class="hidden sr-only peer">
                                        <span
                                            class="inline-flex items-center h-6 px-1 transition-colors duration-200 bg-gray-200 rounded-full w-11 peer-checked:bg-blue-600">
                                            <span
                                                class="inline-flex w-5 h-5 transition-transform duration-200 translate-x-0 bg-white rounded-full peer-checked:translate-x-5"></span>
                                        </span>
                                    </label>
                                @endif

                                @if(\App\Helpers\Configs::get('Pricing_module'))
                                    <label
                                        class="flex items-center justify-between w-full px-4 py-3 bg-white border cursor-pointer rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                                        <span class="text-sm font-medium text-neutral-800 dark:text-neutral-200">
                                            @lang('forms.allow_pricing')
                                        </span>
                                        <input name="configs[]" type="checkbox"
                                               wire:model="configs" value="pricing"
                                               class="hidden sr-only peer">
                                        <span
                                            class="inline-flex items-center h-6 px-1 transition-colors duration-200 bg-gray-200 rounded-full w-11 peer-checked:bg-blue-600">
                                            <span
                                                class="inline-flex w-5 h-5 transition-transform duration-200 translate-x-0 bg-white rounded-full peer-checked:translate-x-5"></span>
                                        </span>
                                    </label>
                                @endif

                                <label
                                    class="flex items-center justify-between w-full px-4 py-3 bg-white border cursor-pointer rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                                        <span class="text-sm font-medium text-neutral-800 dark:text-neutral-200">
                                            @lang('forms.allow_exchange')
                                        </span>
                                    <input name="configs[]" type="checkbox"
                                           wire:model="configs" value="exchangeable"
                                           class="hidden sr-only peer">
                                    <span
                                        class="inline-flex items-center h-6 px-1 transition-colors duration-200 bg-gray-200 rounded-full w-11 peer-checked:bg-blue-600">
                                            <span
                                                class="inline-flex w-5 h-5 transition-transform duration-200 translate-x-0 bg-white rounded-full peer-checked:translate-x-5"></span>
                                        </span>
                                </label>

                                @if(app()->isLocal())
                                    @if(\App\Helpers\Configs::get('AdComment_module'))
                                        <label
                                            class="flex items-center justify-between w-full px-4 py-3 bg-white border cursor-pointer rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                                            <span class="text-sm font-medium text-neutral-800 dark:text-neutral-200">
                                                @lang('forms.comment_enabled')
                                            </span>
                                            <input name="configs[]" type="checkbox"
                                                   wire:model="configs" value="Comment"
                                                   class="hidden sr-only peer">
                                            <span
                                                class="inline-flex items-center h-6 px-1 transition-colors duration-200 bg-gray-200 rounded-full w-11 peer-checked:bg-blue-600">
                                                <span
                                                    class="inline-flex w-5 h-5 transition-transform duration-200 translate-x-0 bg-white rounded-full peer-checked:translate-x-5"></span>
                                            </span>
                                        </label>
                                    @else
                                        <div
                                            class="flex items-center justify-between w-full px-4 py-3 bg-white border rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                                            <span class="text-sm text-neutral-500 dark:text-neutral-300">
                                                @lang('forms.comment_enabled')
                                                <span
                                                    class="text-rose-500">@lang('forms.comment_module_required')</span>
                                            </span>
                                            <span
                                                class="inline-flex items-center h-6 px-1 bg-gray-200 rounded-full w-11 opacity-60">
                                                <span
                                                    class="inline-flex w-5 h-5 translate-x-0 bg-white rounded-full"></span>
                                            </span>
                                        </div>
                                    @endif

                                    @if(\App\Helpers\Configs::get('OpeningHours_module'))
                                        <label
                                            class="flex items-center justify-between w-full px-4 py-3 bg-white border cursor-pointer rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                                            <span class="text-sm font-medium text-neutral-800 dark:text-neutral-200">
                                                @lang('forms.activity_hours_setting')
                                            </span>
                                            <input name="configs[]" type="checkbox"
                                                   wire:model="configs" value="OpeningHours"
                                                   class="hidden sr-only peer">
                                            <span
                                                class="inline-flex items-center h-6 px-1 transition-colors duration-200 bg-gray-200 rounded-full w-11 peer-checked:bg-blue-600">
                                                <span
                                                    class="inline-flex w-5 h-5 transition-transform duration-200 translate-x-0 bg-white rounded-full peer-checked:translate-x-5"></span>
                                            </span>
                                        </label>
                                    @else
                                        <div
                                            class="flex items-center justify-between w-full px-4 py-3 bg-white border rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900">
                                            <span class="text-sm text-neutral-500 dark:text-neutral-300">
                                                @lang('forms.activity_hours_setting')
                                                <span
                                                    class="text-rose-500">@lang('forms.activity_hours_module_required')</span>
                                            </span>
                                            <span
                                                class="inline-flex items-center h-6 px-1 bg-gray-200 rounded-full w-11 opacity-60">
                                                <span
                                                    class="inline-flex w-5 h-5 translate-x-0 bg-white rounded-full"></span>
                                            </span>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endif

                    @if(\App\Helpers\Configs::get('allow_specifying_exclusive_users' , 0))
                        <div
                            class="grid gap-4 p-2 border rounded-2xl border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-900/50 md:grid-cols-2">
                            <div class="flex flex-col gap-2">
                                <label class="text-sm font-medium text-neutral-600 dark:text-neutral-200">
                                    @lang('forms.allowed_users')
                                </label>
                                <textarea style="height: 120px"
                                          class="w-full text-sm rounded-xl bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none"
                                          wire:model="allowed_users"></textarea>
                            </div>
                            <span
                                class="block p-3 text-sm rounded-xl bg-slate-100/60 dark:bg-gray-800/40 text-neutral-500 dark:text-neutral-300">
                                @lang('forms.allowed_users_note')
                            </span>
                        </div>
                    @endif

                    <div class="flex justify-end">
                        <button wire:click="editCategory"
                                class="px-4 py-3 text-sm font-medium text-white bg-blue-500 rounded-xl hover:bg-blue-700 dark:bg-blue-800 dark:hover:bg-blue-700">
                            @lang('ui.edit')
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @if( $level < 3 || ($level != 3 && \App\Helpers\Configs::get('ChildCategory_module') != 1) || ($level == 3 && \App\Helpers\Configs::get('ChildCategory_module') == 1))
            <h2 class="text-lg font-semibold text-center">@lang('forms.subcategories_of') {{ $category->name }}</h2>

            <table
                class="w-full overflow-hidden bg-white border border-slate-200 rounded-2xl dark:bg-slate-900 dark:border-slate-700 max-w-full">
                <thead class="bg-slate-100 dark:bg-slate-800">
                <tr>
                    <th scope="col"
                        class="px-6 py-3 text-sm font-semibold tracking-wide text-right uppercase text-slate-700 dark:text-slate-100">
                        @lang('categories.category_title')
                    </th>
                    <th scope="col"
                        class="px-6 py-3 text-sm font-semibold tracking-wide text-right uppercase text-slate-700 dark:text-slate-100">
                        @lang('forms.row')
                    </th>
                </tr>
                </thead>
                <tbody>
                @foreach($subCats as $sub_cat)
                    <tr class="transition-colors duration-200 border-b border-slate-100 last:border-b-0 hover:bg-slate-50 dark:border-slate-800 dark:hover:bg-slate-800/60">
                        <td class="px-6 py-4 text-sm text-right text-slate-700 whitespace-nowrap dark:text-slate-100">
                            {{ \Illuminate\Support\Str::words($sub_cat->name , 3) }}
                        </td>
                        <td class="px-4 py-4 text-sm text-right text-slate-700 whitespace-nowrap dark:text-slate-100">
                            <div class="flex flex-row items-center justify-end gap-2">
                                <button
                                    class="inline-flex items-center justify-center p-2 transition-colors bg-white border rounded-full border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700 dark:hover:text-blue-400"
                                    type="button" wire:click="order_up({{ $sub_cat->id }})" aria-label="Move up">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path d="M8 8L12 4M12 4L16 8M12 4V16M4 20H20" stroke="CurrentColor"
                                                  stroke-width="2" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </button>
                                <button
                                    class="inline-flex items-center justify-center p-2 transition-colors bg-white border rounded-full border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700 dark:hover:text-blue-400"
                                    type="button" wire:click="order_down({{ $sub_cat->id }})" aria-label="Move down">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path d="M8 16L12 20M12 20L16 16M12 20V8M4 4H20" stroke="CurrentColor"
                                                  stroke-width="2" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </button>
                                <a class="inline-block px-3 py-2 text-sm font-medium text-white transition-colors bg-blue-500 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-blue-800 dark:hover:bg-blue-700"
                                   href="{{route('category_editor', ['category' => $sub_cat , 'level' => $level+ 1])}}">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg"
                                         stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <circle cx="12" cy="12" r="3" stroke="CurrentColor"
                                                    stroke-width="1.5"></circle>
                                            <path
                                                d="M13.7654 2.15224C13.3978 2 12.9319 2 12 2C11.0681 2 10.6022 2 10.2346 2.15224C9.74457 2.35523 9.35522 2.74458 9.15223 3.23463C9.05957 3.45834 9.0233 3.7185 9.00911 4.09799C8.98826 4.65568 8.70226 5.17189 8.21894 5.45093C7.73564 5.72996 7.14559 5.71954 6.65219 5.45876C6.31645 5.2813 6.07301 5.18262 5.83294 5.15102C5.30704 5.08178 4.77518 5.22429 4.35436 5.5472C4.03874 5.78938 3.80577 6.1929 3.33983 6.99993C2.87389 7.80697 2.64092 8.21048 2.58899 8.60491C2.51976 9.1308 2.66227 9.66266 2.98518 10.0835C3.13256 10.2756 3.3397 10.437 3.66119 10.639C4.1338 10.936 4.43789 11.4419 4.43786 12C4.43783 12.5581 4.13375 13.0639 3.66118 13.3608C3.33965 13.5629 3.13248 13.7244 2.98508 13.9165C2.66217 14.3373 2.51966 14.8691 2.5889 15.395C2.64082 15.7894 2.87379 16.193 3.33973 17C3.80568 17.807 4.03865 18.2106 4.35426 18.4527C4.77508 18.7756 5.30694 18.9181 5.83284 18.8489C6.07289 18.8173 6.31632 18.7186 6.65204 18.5412C7.14547 18.2804 7.73556 18.27 8.2189 18.549C8.70224 18.8281 8.98826 19.3443 9.00911 19.9021C9.02331 20.2815 9.05957 20.5417 9.15223 20.7654C9.35522 21.2554 9.74457 21.6448 10.2346 21.8478C10.6022 22 11.0681 22 12 22C12.9319 22 13.3978 22 13.7654 21.8478C14.2554 21.6448 14.6448 21.2554 14.8477 20.7654C14.9404 20.5417 14.9767 20.2815 14.9909 19.902C15.0117 19.3443 15.2977 18.8281 15.781 18.549C16.2643 18.2699 16.8544 18.2804 17.3479 18.5412C17.6836 18.7186 17.927 18.8172 18.167 18.8488C18.6929 18.9181 19.2248 18.7756 19.6456 18.4527C19.9612 18.2105 20.1942 17.807 20.6601 16.9999C21.1261 16.1929 21.3591 15.7894 21.411 15.395C21.4802 14.8691 21.3377 14.3372 21.0148 13.9164C20.8674 13.7243 20.6602 13.5628 20.3387 13.3608C19.8662 13.0639 19.5621 12.558 19.5621 11.9999C19.5621 11.4418 19.8662 10.9361 20.3387 10.6392C20.6603 10.4371 20.8675 10.2757 21.0149 10.0835C21.3378 9.66273 21.4803 9.13087 21.4111 8.60497C21.3592 8.21055 21.1262 7.80703 20.6602 7C20.1943 6.19297 19.9613 5.78945 19.6457 5.54727C19.2249 5.22436 18.693 5.08185 18.1671 5.15109C17.9271 5.18269 17.6837 5.28136 17.3479 5.4588C16.8545 5.71959 16.2644 5.73002 15.7811 5.45096C15.2977 5.17191 15.0117 4.65566 14.9909 4.09794C14.9767 3.71848 14.9404 3.45833 14.8477 3.23463C14.6448 2.74458 14.2554 2.35523 13.7654 2.15224Z"
                                                stroke="CurrentColor" stroke-width="1.5"></path>
                                        </g>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @if($level == 1)
                <a href="{{ route('category_new' , ['main_category' => $category]) }}"
                   class="inline-flex items-center justify-center w-full gap-2 px-4 py-3 mt-4 text-sm font-semibold tracking-wide text-white transition-colors bg-blue-500 shadow-sm rounded-xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-blue-800 dark:hover:bg-blue-700"
                   wire:navigate>
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                    <span>@lang('category.new_subCategory')</span>
                </a>
            @endif

            @if($level == 2)
                <a href="{{ route('subCategory_new' , ['category' => $category]) }}"
                   class="inline-flex items-center justify-center w-full gap-2 px-4 py-3 mt-4 text-sm font-semibold tracking-wide text-white transition-colors bg-blue-500 shadow-sm rounded-xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-blue-800 dark:hover:bg-blue-700"
                   wire:navigate>
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                    <span>@lang('forms.new_category')</span>
                </a>
            @endif

            @if($level == 3 && \App\Helpers\Configs::get('ChildCategory_module'))
                <a href="{{ route('childCategory_new' , ['subCategory' => $category]) }}"
                   class="inline-flex items-center justify-center w-full gap-2 px-4 py-3 mt-4 text-sm font-semibold tracking-wide text-white transition-colors bg-blue-500 shadow-sm rounded-xl hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-blue-800 dark:hover:bg-blue-700"
                   wire:navigate>
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 5V19M5 12H19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                    <span>@lang('forms.new_category')</span>
                </a>
            @endif

        @endif

        <div
            class="w-full p-4 bg-white border shadow-sm dark:bg-slate-900 rounded-2xl border-slate-200 dark:border-slate-800">
            <h2 class="text-lg font-semibold text-slate-700 dark:text-slate-200">@lang('forms.fields')</h2>
            @if($fields->count())
                <div id="sortable-fields"
                     class="flex flex-col gap-3 p-2 my-4 border border-dashed rounded-xl border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/40">
                    @foreach($fields as $field)
                        <div
                            class="flex flex-row items-center p-3 transition bg-white border shadow-sm border-slate-200 dark:border-slate-700 rounded-xl dark:bg-slate-900 hover:border-blue-500"
                            data-field-id="{{ $field->id }}">
                            <!-- Drag handle -->
                            <div
                                class="flex items-center me-3 text-slate-400 drag-handle cursor-grab dark:text-slate-500">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8 6H6V8H8V6ZM10 6H12V8H10V6ZM14 6H16V8H14V6ZM18 6H20V8H18V6ZM8 10H6V12H8V10ZM10 10H12V12H10V10ZM14 10H16V12H14V10ZM18 10H20V12H18V10ZM8 14H6V16H8V14ZM10 14H12V16H10V14ZM14 14H16V16H14V14ZM18 14H20V16H18V14ZM8 18H6V20H8V18ZM10 18H12V20H10V18ZM14 18H16V20H14V18ZM18 18H20V20H18V18Z"
                                        fill="currentColor"/>
                                </svg>
                            </div>
                            <span
                                class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ $field->name }}</span>
                            <div class="flex flex-row gap-2 ms-auto text-slate-500 dark:text-slate-300">
                                <button
                                    class="inline-flex items-center justify-center p-2 transition-colors bg-white border rounded-full border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700 dark:hover:text-blue-400"
                                    type="button" wire:click="field_order_up({{ $field->id }})" aria-label="Move up">
                                    <svg class="inline size-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path d="M8 8L12 4M12 4L16 8M12 4V16M4 20H20" stroke="CurrentColor"
                                                  stroke-width="2" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </button>
                                <button
                                    class="inline-flex items-center justify-center p-2 transition-colors bg-white border rounded-full border-slate-200 text-slate-600 hover:text-blue-600 hover:border-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-slate-900 dark:text-slate-200 dark:border-slate-700 dark:hover:text-blue-400"
                                    type="button" wire:click="field_order_down({{ $field->id }})"
                                    aria-label="Move down">
                                    <svg class="inline size-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path d="M8 16L12 20M12 20L16 16M12 20V8M4 4H20" stroke="CurrentColor"
                                                  stroke-width="2" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                </button>
                            </div>
                            <a href="{{ route('edit_custom_field' , ['field' => $field])  }}"
                               class="inline-flex items-center justify-center p-2 text-blue-600 transition rounded-lg ms-2 hover:bg-blue-50 dark:text-blue-400 dark:hover:bg-blue-900/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
                               wire:navigate>
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <g id="Edit / Edit_Pencil_Line_02">
                                            <path id="Vector"
                                                  d="M4 20.0001H20M4 20.0001V16.0001L14.8686 5.13146L14.8704 5.12976C15.2652 4.73488 15.463 4.53709 15.691 4.46301C15.8919 4.39775 16.1082 4.39775 16.3091 4.46301C16.5369 4.53704 16.7345 4.7346 17.1288 5.12892L18.8686 6.86872C19.2646 7.26474 19.4627 7.46284 19.5369 7.69117C19.6022 7.89201 19.6021 8.10835 19.5369 8.3092C19.4628 8.53736 19.265 8.73516 18.8695 9.13061L18.8686 9.13146L8 20.0001L4 20.0001Z"
                                                  stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                                  stroke-linejoin="round"></path>
                                        </g>
                                    </g>
                                </svg>
                            </a>
                            <svg wire:confirm="@lang('ui.delete')" wire:click="remove_field({{ $field->id }})"
                                 class="inline-block p-2 transition rounded-lg size-7 text-rose-500 ms-2 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-900/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-500"
                                 viewBox="0 0 24 24" version="1.1"
                                 xmlns="http://www.w3.org/2000/svg" fill="currentColor">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier"><title>delete_line</title>
                                    <g id="页面-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <g id="System" transform="translate(-336.000000, 0.000000)" fill-rule="nonzero">
                                            <g id="delete_line" transform="translate(336.000000, 0.000000)">
                                                <path
                                                    d="M24,0 L24,24 L0,24 L0,0 L24,0 Z M12.5934901,23.257841 L12.5819402,23.2595131 L12.5108777,23.2950439 L12.4918791,23.2987469 L12.4918791,23.2987469 L12.4767152,23.2950439 L12.4056548,23.2595131 C12.3958229,23.2563662 12.3870493,23.2590235 12.3821421,23.2649074 L12.3780323,23.275831 L12.360941,23.7031097 L12.3658947,23.7234994 L12.3769048,23.7357139 L12.4804777,23.8096931 L12.4953491,23.8136134 L12.4953491,23.8136134 L12.5071152,23.8096931 L12.6106902,23.7357139 L12.6232938,23.7196733 L12.6232938,23.7196733 L12.6266527,23.7031097 L12.609561,23.275831 C12.6075724,23.2657013 12.6010112,23.2592993 12.5934901,23.257841 L12.5934901,23.257841 Z M12.8583906,23.1452862 L12.8445485,23.1473072 L12.6598443,23.2396597 L12.6498822,23.2499052 L12.6498822,23.2499052 L12.6471943,23.2611114 L12.6650943,23.6906389 L12.6699349,23.7034178 L12.6699349,23.7034178 L12.678386,23.7104931 L12.8793402,23.8032389 C12.8914285,23.8068999 12.9022333,23.8029875 12.9078286,23.7952264 L12.9118235,23.7811639 L12.8776777,23.1665331 C12.8752882,23.1545897 12.8674102,23.1470016 12.8583906,23.1452862 L12.8583906,23.1452862 Z M12.1430473,23.1473072 C12.1332178,23.1423925 12.1221763,23.1452606 12.1156365,23.1525954 L12.1099173,23.1665331 L12.0757714,23.7811639 C12.0751323,23.7926639 12.0828099,23.8018602 12.0926481,23.8045676 L12.108256,23.8032389 L12.3092106,23.7104931 L12.3186497,23.7024347 L12.3186497,23.7024347 L12.3225043,23.6906389 L12.340401,23.2611114 L12.337245,23.2485176 L12.337245,23.2485176 L12.3277531,23.2396597 L12.1430473,23.1473072 Z"
                                                    id="MingCute" fill-rule="nonzero"></path>
                                                <path
                                                    d="M20,5 C20.5523,5 21,5.44772 21,6 C21,6.55228 20.5523,7 20,7 L19.0001,7 L18.9975,7.07129 L18.9975,7.07129 L18.0638,20.1425 C17.9891,21.1891 17.1182,22 16.0689,22 L7.93116,22 C6.88189,22 6.011,21.1891 5.93624,20.1425 L5.00258,7.07129 C5.00088,7.04738 5.00002,7.02361 5,7 L4,7 C3.44772,7 3,6.55228 3,6 C3,5.44772 3.44772,5 4,5 L20,5 Z M16.9975,7 L7.00259,7 L7.93116,20 L16.0689,20 L16.9975,7 Z M14,2 C14.5523,2 15,2.44772 15,3 C15,3.55228 14.5523,4 14,4 L10,4 C9.44772,4 9,3.55228 9,3 C9,2.44772 9.44772,2 10,2 L14,2 Z"
                                                    id="形状" fill="currentColor"></path>
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col text-neutral-500 dark:text-neutral-300">
                    <h2 class="my-8 text-lg font-bold text-center text-neutral-500">@lang('forms.no_fields_exist')</h2>
                    <svg class="inline-block mx-auto size-24" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                                  d="M11.5 21H12.5C16.2712 21 18.1569 21 19.3284 19.8284C20.5 18.6569 20.5 16.7713 20.5 13V6.99805C20.3548 7.00008 20.1509 7.00005 20 7.00002H4C3.84905 7.00005 3.6452 7.00008 3.5 6.99805V13C3.5 16.7713 3.5 18.6569 4.67157 19.8284C5.84315 21 7.72876 21 11.5 21ZM9.07612 11.1173C9 11.3011 9 11.5341 9 12C9 12.4659 9 12.6989 9.07612 12.8827C9.17761 13.1277 9.37229 13.3224 9.61732 13.4239C9.80109 13.5 10.0341 13.5 10.5 13.5H13.5C13.9659 13.5 14.1989 13.5 14.3827 13.4239C14.6277 13.3224 14.8224 13.1277 14.9239 12.8827C15 12.6989 15 12.4659 15 12C15 11.5341 15 11.3011 14.9239 11.1173C14.8224 10.8723 14.6277 10.6776 14.3827 10.5761C14.1989 10.5 13.9659 10.5 13.5 10.5H10.5C10.0341 10.5 9.80109 10.5 9.61732 10.5761C9.37229 10.6776 9.17761 10.8723 9.07612 11.1173Z"
                                  fill="CurrentColor"></path>
                            <g opacity="0.5">
                                <path
                                    d="M2 5C2 4.05719 2 3.58579 2.29289 3.29289C2.58579 3 3.05719 3 4 3H20C20.9428 3 21.4142 3 21.7071 3.29289C22 3.58579 22 4.05719 22 5C22 5.94281 22 6.41421 21.7071 6.70711C21.4142 7 20.9428 7 20 7H4C3.05719 7 2.58579 7 2.29289 6.70711C2 6.41421 2 5.94281 2 5Z"
                                    fill="CurrentColor"></path>
                            </g>
                        </g>
                    </svg>
                </div>
            @endif
            <a href="{{ route('new_custom_field' , ['category' => $category , 'level' => $level]) }}"
               class="block w-full px-3 py-2 mt-2 text-center text-white bg-blue-500 rounded me-2 ms-auto dark:bg-blue-800">@lang('forms.field')
                @lang('forms.new')</a>
        </div>

        <div class="w-full p-2 md:p-4 bg-white dark:bg-slate-900 rounded-2xl" wire:ignore>
            <h2>@lang('forms.category_seo_settings')</h2>
            <hr class="my-2">

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.category_seo_title')</span></label>
                <input wire:model="seo_title" name="name" value="{{ $category->seo_title }}" type="text"
                       placeholder="@lang('forms.category_seo_title_placeholder')"
                       class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>
            </div>

            <div class="w-full mb-4 form-control">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('forms.category_meta_description')</span></label>
                <input wire:model="seo_description" name="name" value="{{ $category->seo_description }}" type="text"
                       placeholder="@lang('forms.category_meta_description_placeholder')"
                       class="w-full h-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-neutral-500 focus:border-none focus:text-base/8"/>
            </div>

            <textarea style="display: none" id="seoContent" wire:model="content">
            </textarea>
            <textarea style="display: none" id="topContent_model" wire:model="topContent">
            </textarea>

            <label class="label"><span
                    class="dark:text-white label-text">@lang('forms.content_above_ads')</span></label>
            <textarea wire:model="topContent" id="topContent">{!! $topContent !!}</textarea>

            <label class="label"><span
                    class="dark:text-white label-text">@lang('forms.content_below_ads')</span></label>

            <textarea wire:model="content" id="my-editor">{!! $content !!}</textarea>

            @if(\App\Helpers\Configs::get('use_cdn_for_assets' , 0))
                <script>
                    tinymce.init({
                        selector: '#my-editor,#topContent',
                        plugins: 'lists link image table code directionality a11ychecker advcode advtable advtemplate autocorrect casechange checklist editimage export footnotes formatpainter inlinecss linkchecker mediaembed mentions mergetags pageembed permanentpen powerpaste tableofcontents template tinymcespellchecker typography',
                        //plugins: 'lists link image table code directionality a11ychecker advcode advtable advtemplate ai autocorrect casechange checklist editimage export footnotes formatpainter inlinecss linkchecker mediaembed mentions mergetags pageembed permanentpen powerpaste tableofcontents template tinycomments tinymcespellchecker typography',
                        external_plugins: {
                            a11ychecker: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/a11ychecker/plugin.min.js',
                            advcode: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/advcode/plugin.min.js',
                            advtable: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/advtable/plugin.min.js',
                            advtemplate: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/advtemplate/plugin.min.js',
                            //ai: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/ai/plugin.min.js',
                            autocorrect: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/autocorrect/plugin.min.js',
                            casechange: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/casechange/plugin.min.js',
                            checklist: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/checklist/plugin.min.js',
                            editimage: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/editimage/plugin.min.js',
                            export: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/export/plugin.min.js',
                            footnotes: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/footnotes/plugin.min.js',
                            formatpainter: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/formatpainter/plugin.min.js',
                            inlinecss: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/inlinecss/plugin.min.js',
                            linkchecker: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/linkchecker/plugin.min.js',
                            mediaembed: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/mediaembed/plugin.min.js',
                            mentions: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/mentions/plugin.min.js',
                            mergetags: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/mergetags/plugin.min.js',
                            pageembed: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/pageembed/plugin.min.js',
                            permanentpen: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/permanentpen/plugin.min.js',
                            powerpaste: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/powerpaste/plugin.min.js',
                            tableofcontents: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/tableofcontents/plugin.min.js',
                            template: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/template/plugin.min.js',
                            //tinycomments: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/tinycomments/plugin.min.js',
                            tinymcespellchecker: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/tinymcespellchecker/plugin.min.js',
                            typography: 'https://cdn.jsdelivr.net/gh/Farzad6058/asanyab_assets/vendor/tinymce/plugins/typography/plugin.min.js'
                        },
                        toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | ltr rtl | link image table media template checklist a11ycheck formatpainter footnotes pageembed permanentpen tableofcontents addcomment showcomments resolve spellchecker typography | code',
                        skin: document.documentElement.classList.contains('dark') ? 'oxide-dark' : 'oxide',
                        content_css: document.documentElement.classList.contains('dark') ? 'dark' : 'default',
                        language: 'fa',
                        directionality: 'rtl',
                        height: 400,

                        link_title: true,
                        target_list: [
                            {title: '@lang('forms.open_in_same_page')', value: ''},
                            {title: '@lang('forms.open_in_new_page')', value: '_blank'}
                        ],
                        link_rel_list: [
                            {title: '@lang('forms.no_rel')', value: ''},
                            {title: 'nofollow', value: 'nofollow'},
                            {title: 'sponsored', value: 'sponsored'},
                            {title: 'ugc', value: 'ugc'}
                        ],

                        relative_urls: false,
                        remove_script_host: false,
                        convert_urls: true,

                        automatic_uploads: true,
                        file_picker_types: 'image',
                        image_title: true,
                        file_picker_callback: (callback, value, meta) => {
                            if (meta.filetype !== 'image') {
                                return;
                            }

                            const input = document.createElement('input');
                            input.type = 'file';
                            input.accept = 'image/*';
                            input.onchange = () => {
                                const file = input.files[0];
                                if (!file) {
                                    return;
                                }

                                const xhr = new XMLHttpRequest();
                                xhr.open('POST', '{{ route("admin.upload.image") }}');
                                xhr.setRequestHeader('X-CSRF-TOKEN', @json(csrf_token()));
                                xhr.onload = () => {
                                    if (xhr.status < 200 || xhr.status >= 300) {
                                        return;
                                    }
                                    const json = JSON.parse(xhr.responseText);
                                    if (json && typeof json.location === 'string') {
                                        callback(json.location, {title: file.name});
                                    }
                                };
                                const formData = new FormData();
                                formData.append('file', file, file.name);
                                xhr.send(formData);
                            };
                            input.click();
                        },
                        images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
                            const token = @json(csrf_token());

                            const xhr = new XMLHttpRequest();
                            xhr.withCredentials = false;
                            xhr.open('POST', '{{ route("admin.upload.image") }}');
                            xhr.setRequestHeader("X-CSRF-TOKEN", token);

                            xhr.upload.onprogress = (e) => {
                                progress(e.loaded / e.total * 100);
                            };

                            xhr.onload = () => {
                                if (xhr.status < 200 || xhr.status >= 300) {
                                    reject('HTTP Error: ' + xhr.status);
                                    return;
                                }

                                const json = JSON.parse(xhr.responseText);
                                if (!json || typeof json.location != 'string') {
                                    reject('Invalid JSON: ' + xhr.responseText);
                                    return;
                                }

                                resolve(json.location);
                            };

                            xhr.onerror = () => {
                                reject('Image upload failed due to a network error or server error.');
                            };

                            const formData = new FormData();
                            formData.append('file', blobInfo.blob(), blobInfo.filename());

                            xhr.send(formData);
                        })
                    });


                </script>
            @else
                <script>
                    tinymce.init({
                        selector: '#my-editor,#topContent',
                        plugins: 'lists link image table code directionality a11ychecker advcode advtable advtemplate autocorrect casechange checklist editimage export footnotes formatpainter inlinecss linkchecker mediaembed mentions mergetags pageembed permanentpen powerpaste tableofcontents template tinymcespellchecker typography',
                        //plugins: 'lists link image table code directionality a11ychecker advcode advtable advtemplate ai autocorrect casechange checklist editimage export footnotes formatpainter inlinecss linkchecker mediaembed mentions mergetags pageembed permanentpen powerpaste tableofcontents template tinycomments tinymcespellchecker typography',
                        external_plugins: {
                            a11ychecker: '/assets/vendor/tinymce/plugins/a11ychecker/plugin.min.js',
                            advcode: '/assets/vendor/tinymce/plugins/advcode/plugin.min.js',
                            advtable: '/assets/vendor/tinymce/plugins/advtable/plugin.min.js',
                            advtemplate: '/assets/vendor/tinymce/plugins/advtemplate/plugin.min.js',
                            //ai: '/assets/vendor/tinymce/plugins/ai/plugin.min.js',
                            autocorrect: '/assets/vendor/tinymce/plugins/autocorrect/plugin.min.js',
                            casechange: '/assets/vendor/tinymce/plugins/casechange/plugin.min.js',
                            checklist: '/assets/vendor/tinymce/plugins/checklist/plugin.min.js',
                            editimage: '/assets/vendor/tinymce/plugins/editimage/plugin.min.js',
                            export: '/assets/vendor/tinymce/plugins/export/plugin.min.js',
                            footnotes: '/assets/vendor/tinymce/plugins/footnotes/plugin.min.js',
                            formatpainter: '/assets/vendor/tinymce/plugins/formatpainter/plugin.min.js',
                            inlinecss: '/assets/vendor/tinymce/plugins/inlinecss/plugin.min.js',
                            linkchecker: '/assets/vendor/tinymce/plugins/linkchecker/plugin.min.js',
                            mediaembed: '/assets/vendor/tinymce/plugins/mediaembed/plugin.min.js',
                            mentions: '/assets/vendor/tinymce/plugins/mentions/plugin.min.js',
                            mergetags: '/assets/vendor/tinymce/plugins/mergetags/plugin.min.js',
                            pageembed: '/assets/vendor/tinymce/plugins/pageembed/plugin.min.js',
                            permanentpen: '/assets/vendor/tinymce/plugins/permanentpen/plugin.min.js',
                            powerpaste: '/assets/vendor/tinymce/plugins/powerpaste/plugin.min.js',
                            tableofcontents: '/assets/vendor/tinymce/plugins/tableofcontents/plugin.min.js',
                            template: '/assets/vendor/tinymce/plugins/template/plugin.min.js',
                            //tinycomments: '/assets/vendor/tinymce/plugins/tinycomments/plugin.min.js',
                            tinymcespellchecker: '/assets/vendor/tinymce/plugins/tinymcespellchecker/plugin.min.js',
                            typography: '/assets/vendor/tinymce/plugins/typography/plugin.min.js'
                        },
                        toolbar: 'undo redo | styles | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | ltr rtl | link image table media template checklist a11ycheck formatpainter footnotes pageembed permanentpen tableofcontents addcomment showcomments resolve spellchecker typography | code',
                        skin: document.documentElement.classList.contains('dark') ? 'oxide-dark' : 'oxide',
                        content_css: document.documentElement.classList.contains('dark') ? 'dark' : 'default',
                        language: 'fa',
                        directionality: 'rtl',
                        height: 400,

                        link_title: true,
                        target_list: [
                            {title: '@lang('forms.open_in_same_page')', value: ''},
                            {title: '@lang('forms.open_in_new_page')', value: '_blank'}
                        ],
                        link_rel_list: [
                            {title: '@lang('forms.no_rel')', value: ''},
                            {title: 'nofollow', value: 'nofollow'},
                            {title: 'sponsored', value: 'sponsored'},
                            {title: 'ugc', value: 'ugc'}
                        ],

                        relative_urls: false,
                        remove_script_host: false,
                        convert_urls: true,

                        automatic_uploads: true,
                        file_picker_types: 'image',
                        image_title: true,
                        file_picker_callback: (callback, value, meta) => {
                            if (meta.filetype !== 'image') {
                                return;
                            }

                            const input = document.createElement('input');
                            input.type = 'file';
                            input.accept = 'image/*';
                            input.onchange = () => {
                                const file = input.files[0];
                                if (!file) {
                                    return;
                                }

                                const xhr = new XMLHttpRequest();
                                xhr.open('POST', '{{ route("admin.upload.image") }}');
                                xhr.setRequestHeader('X-CSRF-TOKEN', @json(csrf_token()));
                                xhr.onload = () => {
                                    if (xhr.status < 200 || xhr.status >= 300) {
                                        return;
                                    }
                                    const json = JSON.parse(xhr.responseText);
                                    if (json && typeof json.location === 'string') {
                                        callback(json.location, {title: file.name});
                                    }
                                };
                                const formData = new FormData();
                                formData.append('file', file, file.name);
                                xhr.send(formData);
                            };
                            input.click();
                        },
                        images_upload_handler: (blobInfo, progress) => new Promise((resolve, reject) => {
                            const token = @json(csrf_token());

                            const xhr = new XMLHttpRequest();
                            xhr.withCredentials = false;
                            xhr.open('POST', '{{ route("admin.upload.image") }}');
                            xhr.setRequestHeader("X-CSRF-TOKEN", token);

                            xhr.upload.onprogress = (e) => {
                                progress(e.loaded / e.total * 100);
                            };

                            xhr.onload = () => {
                                if (xhr.status < 200 || xhr.status >= 300) {
                                    reject('HTTP Error: ' + xhr.status);
                                    return;
                                }

                                const json = JSON.parse(xhr.responseText);
                                if (!json || typeof json.location != 'string') {
                                    reject('Invalid JSON: ' + xhr.responseText);
                                    return;
                                }

                                resolve(json.location);
                            };

                            xhr.onerror = () => {
                                reject('Image upload failed due to a network error or server error.');
                            };

                            const formData = new FormData();
                            formData.append('file', blobInfo.blob(), blobInfo.filename());

                            xhr.send(formData);
                        })
                    });


                </script>
            @endif

            <script>
                function changeContent() {
                    let content = tinymce.get('my-editor').getContent();
                    document.getElementById("seoContent").value = content;
                    document.getElementById("seoContent").dispatchEvent(new Event('input'));

                    let topContent = tinymce.get('topContent').getContent();
                    document.getElementById("topContent_model").value = topContent;
                    document.getElementById("topContent_model").dispatchEvent(new Event('input'));

                }

            </script>

            <style>
                .ql-picker-label svg {
                    margin-right: -20px;
                }

                .tox-promotion-link, .tox-statusbar__branding {
                    display: none !important;
                }

                .tox-sidebar-wrap *, .mce-content-body * {
                    font-family: iransans, iranyekan, IRANYekanX, IRANSansX, serif !important;
                }


                .ql-editor,
                .ql-editor * {
                    text-align: right;
                    direction: rtl;
                }


                .ql-picker-label svg {
                    height: 20px;
                }


            </style>


            <button wire:click="editCategory()" onclick="changeContent()"
                    class="w-full px-3 py-2 mt-2 text-white bg-blue-500 rounded me-2 ms-auto dark:bg-blue-800">
                @lang('ui.edit')
            </button>
        </div>

        @if(\App\Helpers\Configs::get('Tags_module' , 0))
            <div class="w-full bg-white dark:bg-slate-900 p-4 rounded-2xl">
                <div class="flex flex-row items-center">
        <span>
            @lang('ui.keywords') ( @lang('ui.optional') )
    </span>

                </div>

                <div class="relative" x-data="{
                     tagInput: @entangle('tag'),
                    init() {
                        tagInput = tagInput || '';
                        }
                             }">
                    <input type="text"
                           wire:keydown.enter="submitTag"
                           wire:model.live.debounce.100ms="tag"
                           style="margin-top: 2px"
                           autocomplete="off"
                           placeholder="{{ __('ui.type_tag_name') }}"
                           class="w-full h-12 pr-12 text-sm duration-75 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring focus:ring-blue-500 focus:dark:ring-blue-700 placeholder:text-xs border-slate-200 placeholder:text-slate-500 focus:border-none focus:text-base/8">
                    <button wire:click="submitTag"
                            :class="tagInput.trim() === '' ? 'bg-gray-500/70 cursor-not-allowed' : 'bg-blue-500'"
                            :disabled="tagInput.trim() === ''"
                            class="absolute flex items-center justify-center w-8 h-8 text-white transition-colors duration-200 transform -translate-y-1/2 rounded-md end-2 top-1/2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                             xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"></path>
                        </svg>
                    </button>

                    {{-- Suggestions Dropdown --}}
                    @if($suggestedTags)
                        )
                        <div
                            class="absolute z-50 w-full mb-1 overflow-y-auto bg-white border border-gray-200 rounded-lg shadow-lg bottom-full dark:bg-gray-800 dark:border-gray-700 max-h-96"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100">
                            <div class="py-1">
                                <div
                                    class="flex items-center justify-between px-3 py-2 text-xs font-semibold text-gray-500 uppercase border-b border-gray-200 dark:text-gray-400 dark:border-gray-700">
                                    <span>{{ __('ui.suggested_tags') }}</span>
                                    @if(count($selectedTags) > 0)
                                        <button wire:click="addSelectedTags"
                                                type="button"
                                                class="px-3 py-1 text-xs font-medium text-white transition-colors bg-blue-500 rounded-md hover:bg-blue-700">
                                            {{ __('ui.add') }} ({{ count($selectedTags) }})
                                        </button>
                                    @endif
                                </div>
                                @foreach($suggestedTags as $suggestedTag)
                                    <label
                                        class="flex items-start w-full gap-3 px-4 py-3 text-sm transition-colors duration-150 border-b border-gray-100 cursor-pointer hover:bg-blue-50 dark:hover:bg-gray-700 dark:border-gray-700 last:border-0">
                                        {{-- Checkbox --}}
                                        <div class="flex-shrink-0 mt-1">
                                            <input type="checkbox"
                                                   wire:model.live="selectedTags"
                                                   value="{{ $suggestedTag['name'] }}"
                                                   class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded cursor-pointer focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                        </div>

                                        {{-- Tag Icon --}}
                                        <div class="flex-shrink-0 mt-0.5">
                                            <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-500" fill="none"
                                                 stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                            </svg>
                                        </div>

                                        <div class="flex-1 min-w-0">
                                            {{-- Tag Name --}}
                                            <div class="flex items-center gap-2 mb-1">
                                                <span
                                                    class="font-medium text-gray-900 truncate dark:text-white">{{ $suggestedTag['name'] }}</span>
                                                <span
                                                    class="flex-shrink-0 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                        {{ $suggestedTag['ads_count'] }} {{ __('ads.ads') }}
                                    </span>
                                            </div>

                                            {{-- SEO Status Indicators --}}
                                            @if(auth()->user()->is_admin())
                                                <div class="flex items-center gap-2 text-xs">
                                                    {{-- Title Status --}}
                                                    <div
                                                        class="flex items-center gap-1 {{ $suggestedTag['has_title'] ? 'text-green-600 dark:text-green-400' : 'text-gray-400 dark:text-gray-500' }}">
                                                        <svg class="w-3 h-3" fill="currentColor"
                                                             viewBox="0 0 20 20">
                                                            @if($suggestedTag['has_title'])
                                                                <path fill-rule="evenodd"
                                                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                                      clip-rule="evenodd"></path>
                                                            @else
                                                                <path fill-rule="evenodd"
                                                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                                      clip-rule="evenodd"></path>
                                                            @endif
                                                        </svg>
                                                        <span>{{ __('ui.title') }}</span>
                                                    </div>

                                                    {{-- Description Status --}}
                                                    <div
                                                        class="flex items-center gap-1 {{ $suggestedTag['has_description'] ? 'text-green-600 dark:text-green-400' : 'text-gray-400 dark:text-gray-500' }}">
                                                        <svg class="w-3 h-3" fill="currentColor"
                                                             viewBox="0 0 20 20">
                                                            @if($suggestedTag['has_description'])
                                                                <path fill-rule="evenodd"
                                                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                                      clip-rule="evenodd"></path>
                                                            @else
                                                                <path fill-rule="evenodd"
                                                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                                      clip-rule="evenodd"></path>
                                                            @endif
                                                        </svg>
                                                        <span>{{ __('ui.description') }}</span>
                                                    </div>

                                                    {{-- Content Status --}}
                                                    <div
                                                        class="flex items-center gap-1 {{ $suggestedTag['has_content'] ? 'text-green-600 dark:text-green-400' : 'text-gray-400 dark:text-gray-500' }}">
                                                        <svg class="w-3 h-3" fill="currentColor"
                                                             viewBox="0 0 20 20">
                                                            @if($suggestedTag['has_content'])
                                                                <path fill-rule="evenodd"
                                                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                                      clip-rule="evenodd"></path>
                                                            @else
                                                                <path fill-rule="evenodd"
                                                                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                                                      clip-rule="evenodd"></path>
                                                            @endif
                                                        </svg>
                                                        <span>{{ __('ui.content') }}</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                <div class="flex flex-row flex-wrap gap-2 my-2">
                    @foreach($tags as $tag)
                        <button wire:click="removeTag('{{ $tag }}')"
                                class="inline p-1 text-sm rounded-md bg-slate-300 dark:bg-gray-800"
                                wire:confirm="@lang('ui.delete')">
                            # {{ $tag }}
                        </button>
                    @endforeach
                </div>

                <div
                    class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light mt-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    برچسب هایی که اضافه می کنید به صورت خودکار به آگهی های ثبت شده جدید در این دسته بندی الصاق خواهند شد
                    <br>
                    شورت کد ها :
                    <br>
                    <span style="direction: ltr !important;" dir="ltr" class="text-left">
                        %city% - %neighborhood%
                    </span>
                </div>

            </div>
        @endif

        <div class="w-full p-2 bg-white dark:bg-slate-900 rounded-2xl">
            <h2 class="font-semibold text-center text-blue-500">
                @lang('forms.export')
            </h2>
            <button class="w-full p-2 mt-2 text-white bg-blue-500 rounded-lg" wire:click="getNumbers()">
                @lang('forms.export') @lang('forms.export_active_users')
            </button>

            <button class="w-full p-2 mt-2 text-white bg-blue-500 rounded-lg" wire:click="getNumbers('true')">
                @lang('forms.export') @lang('forms.export_all_users')
            </button>

        </div>

        <div class="w-full p-2 bg-white dark:bg-slate-900 rounded-2xl">
            <h2 class="font-semibold text-center text-rose-500">
                @lang('category.delete_category')
                {{ $category->name }}
            </h2>
            <svg class="block mx-auto size-24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                 stroke="CurrentColor">
                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <path
                        d="M6 5H18M9 5V5C10.5769 3.16026 13.4231 3.16026 15 5V5M9 20H15C16.1046 20 17 19.1046 17 18V9C17 8.44772 16.5523 8 16 8H8C7.44772 8 7 8.44772 7 9V18C7 19.1046 7.89543 20 9 20Z"
                        stroke="CurrentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </g>
            </svg>
            <p>
                @lang('forms.delete_category_warning')
            </p>
            <button class="w-full p-2 mt-2 text-white rounded-lg bg-rose-500" wire:click="deleteCategory"
                    wire:confirm.prompt="@lang('ui.confirm_delete_code', ['code' => $delete_key])|{{ $delete_key }}">
                @lang('category.delete_category')
            </button>
        </div>

    </div>

    <!-- Drag and Drop JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function initSortable() {
                const sortableElement = document.getElementById('sortable-fields');
                if (sortableElement && typeof Sortable !== 'undefined') {
                    new Sortable(sortableElement, {
                        handle: '.drag-handle',
                        animation: 100,
                        ghostClass: 'sortable-ghost',
                        onEnd: function (evt) {
                            if (evt.oldIndex !== evt.newIndex) {
                                const fieldIds = Array.from(sortableElement.children).map(item =>
                                    parseInt(item.getAttribute('data-field-id'))
                                );
                                @this.
                                call('updateFieldOrder', fieldIds);
                            }
                        }
                    });
                }
            }

            initSortable();
            document.addEventListener('livewire:navigated', initSortable);
            Livewire.on('fields-updated', initSortable);
        });
    </script>

    <!-- Drag and Drop Styles -->
    <style>
        .sortable-ghost {
            opacity: 0.5;
        }

        .drag-handle:hover {
            cursor: grab;
        }

        .drag-handle:active {
            cursor: grabbing;
        }
    </style>
</div>
