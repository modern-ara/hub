<div class="container mx-auto">
    <div
        class="mx-auto bg-white dark:bg-gray-900 rounded-xl overflow-hidden dark:text-white border border-gray-200 dark:border-gray-800">

        @if (session()->has('success'))
            <div class="p-4 bg-emerald-500 text-white text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="p-5 sm:p-6 lg:p-7 space-y-5">
            <div class="flex items-center justify-between">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800 dark:text-gray-200">دسته‌بندی‌ها</h2>
                <button wire:click="openCreateModal"
                        class="px-3 py-2 rounded-md bg-blue-500 text-white  transition-colors duration-200 text-sm font-medium">
                    افزودن دسته‌بندی
                </button>
            </div>

            <div
                class="bg-gray-50/60 dark:bg-gray-800/30 rounded-lg p-4 sm:p-5 border border-gray-200 dark:border-gray-700">
                <ul class="space-y-3">
                    @forelse($existingCategories as $cat)
                        <li class="flex justify-between items-center bg-white dark:bg-gray-900 p-3 rounded-lg border border-gray-200 dark:border-slate-700">
                            <span
                                class="text-gray-700 dark:text-gray-300 font-medium text-sm sm:text-base">{{ $cat->name }}</span>
                            <div class="flex items-center space-x-2 space-x-reverse">
                                <button wire:click="exportCategoryJson('{{ $cat->id }}')"
                                        class="px-2.5 py-1 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300  text-xs font-medium">
                                    خروجی JSON
                                </button>
                                <button wire:click="startImportCategory('{{ $cat->id }}')"
                                        class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700  dark:bg-emerald-900/30 dark:text-emerald-300  text-xs font-medium">
                                    ورودی JSON
                                </button>
                                <button wire:click="editCategory('{{ $cat->id }}')"
                                        wire:loading.attr="disabled"
                                        wire:target="editCategory"
                                        class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300 text-xs font-medium">
                                    ویرایش
                                </button>
                                <button wire:click="deleteCategory('{{ $cat->id }}')"
                                        onclick="return confirm('آیا مطمئنید حذف شود؟')"
                                        class="h-8 w-8 inline-flex items-center justify-center rounded-md bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-300 "
                                        title="حذف">
                                    <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4"
                                         xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                        <path d="M10 11V17" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"></path>
                                        <path d="M14 11V17" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"></path>
                                        <path d="M4 7H20" stroke-width="2" stroke-linecap="round"
                                              stroke-linejoin="round"></path>
                                        <path
                                            d="M6 7H12H18V18C18 19.6569 16.6569 21 15 21H9C7.34315 21 6 19.6569 6 18V7Z"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z"
                                              stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </button>
                            </div>
                        </li>
                    @empty
                        <li class="text-gray-500 text-center py-6 dark:text-gray-400 bg-white dark:bg-gray-900 rounded-xl border border-dashed border-gray-300 dark:border-gray-700">
                            هیچ دسته‌بندی‌ای موجود نیست.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    @if($showEditorModal)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm">
            <div class="h-full w-full overflow-y-auto">
                <div class="min-h-full w-full bg-gray-100 dark:bg-gray-950">
                    <div class="container mx-auto w-full px-3 sm:px-6 py-3 sm:py-5">
                        <div
                            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm overflow-hidden">
                            <div
                                class="px-4 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50/80 dark:bg-gray-800/40 sticky top-0 z-10 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $editingId ? 'ویرایش دسته‌بندی' : 'افزودن دسته‌بندی جدید' }}</h3>
                                </div>
                                <button wire:click="closeEditorModal"
                                        class="h-9 px-3 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 text-sm">
                                    بستن
                                </button>
                            </div>
                            <div class="p-4 sm:p-6 space-y-5">

                                <div>
                                    <label class="block mb-2 text-gray-700 dark:text-gray-300 font-medium text-sm">نام
                                        دسته‌بندی</label>
                                    <input type="text"
                                           wire:model.defer="categoryName"
                                           class="w-full border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-50 rounded-xl px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-slate-400/40 text-sm"
                                           placeholder="مثال: خودرو">
                                    @error('categoryName')
                                    <div class="text-rose-500 dark:text-rose-400 text-xs mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="flex items-center justify-end">
                                    <button wire:click="sortBrandsAlphabetically"
                                            wire:loading.attr="disabled"
                                            wire:target="sortBrandsAlphabetically"
                                            class="px-3 h-8 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs">
                                        <span wire:loading.remove wire:target="sortBrandsAlphabetically">مرتب‌سازی برندها A-Z</span>
                                        <span wire:loading.inline wire:target="sortBrandsAlphabetically">در حال مرتب‌سازی...</span>
                                    </button>
                                </div>

                                <div class="space-y-3">
                                    @foreach($brands as $i => $brand)
                                        <div
                                            class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl p-3 sm:p-4">
                                            <div class="mb-3 flex items-center justify-between">
                                                <span
                                                    class="text-xs text-slate-500 dark:text-slate-400">برند #{{ $i + 1 }}</span>
                                            </div>
                                            <div class="flex flex-col lg:flex-row gap-2 lg:items-center mb-3">
                                                <input type="text"
                                                       wire:model.defer="brands.{{ $i }}.brand"
                                                       class="w-full border rounded-lg px-3 py-2 border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-slate-400/40 text-sm"
                                                       placeholder="نام برند">
                                                <div class="flex items-center gap-1">
                                                    <button wire:click="sortBrandModelsAlphabetically({{ $i }})"
                                                            wire:loading.attr="disabled"
                                                            wire:target="sortBrandModelsAlphabetically({{ $i }})"
                                                            class="px-2.5 h-8 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs"
                                                            title="مرتب‌سازی مدل‌ها بر اساس حروف الفبا">
                                                        <span wire:loading.remove wire:target="sortBrandModelsAlphabetically({{ $i }})">مرتب‌سازی A-Z</span>
                                                        <span wire:loading.inline wire:target="sortBrandModelsAlphabetically({{ $i }})">...</span>
                                                    </button>
                                                    <button wire:click="moveBrandUp({{ $i }})"
                                                            class="h-8 w-8 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800  text-xs">
                                                        ▲
                                                    </button>
                                                    <button wire:click="moveBrandDown({{ $i }})"
                                                            class="h-8 w-8 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                                                        ▼
                                                    </button>
                                                    <button wire:click="requestRemoveBrand({{ $i }})"
                                                            class="h-8 w-8 inline-flex items-center justify-center rounded-md bg-rose-50 text-rose-700  dark:bg-rose-900/30 dark:text-rose-300"
                                                            title="حذف برند">
                                                        <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4"
                                                             xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                                            <path d="M10 11V17" stroke-width="2" stroke-linecap="round"
                                                                  stroke-linejoin="round"></path>
                                                            <path d="M14 11V17" stroke-width="2" stroke-linecap="round"
                                                                  stroke-linejoin="round"></path>
                                                            <path d="M4 7H20" stroke-width="2" stroke-linecap="round"
                                                                  stroke-linejoin="round"></path>
                                                            <path
                                                                d="M6 7H12H18V18C18 19.6569 16.6569 21 15 21H9C7.34315 21 6 19.6569 6 18V7Z"
                                                                stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                            <path
                                                                d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z"
                                                                stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="space-y-2">
                                                @foreach($brand['items'] as $j => $m)
                                                    @php
                                                        $children = is_array($m) ? ($m['children'] ?? []) : [];
                                                    @endphp
                                                    <div
                                                        class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-800/80">
                                                        <div class="flex flex-col gap-2 lg:flex-row lg:items-start">
                                                            <div class="flex-1">
                                                                @if(is_array($m))
                                                                    <input type="text"
                                                                           wire:model.defer="brands.{{ $i }}.items.{{ $j }}.name"
                                                                           class="w-full border border-slate-300 dark:border-slate-600 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-slate-400/40 bg-transparent text-sm text-slate-900 dark:text-slate-100"
                                                                           placeholder="نام گزینه سطح دوم">
                                                                @else
                                                                    <input type="text"
                                                                           wire:model.defer="brands.{{ $i }}.items.{{ $j }}"
                                                                           class="w-full border border-slate-300 dark:border-slate-600 rounded-md px-3 py-2 focus:outline-none focus:ring-1 focus:ring-slate-400/40 bg-transparent text-sm text-slate-900 dark:text-slate-100"
                                                                           placeholder="نام گزینه سطح دوم">
                                                                @endif
                                                                <p class="mt-2 text-[11px] text-slate-500 dark:text-slate-400">
                                                                    اگر برای این گزینه زیرمجموعه ثبت نکنید، در فرم قابل انتخاب مستقیم خواهد بود.
                                                                </p>
                                                            </div>
                                                            <div class="flex flex-wrap items-center gap-1">
                                                                <button wire:click="sortModelChildrenAlphabetically({{ $i }}, {{ $j }})"
                                                                        wire:loading.attr="disabled"
                                                                        wire:target="sortModelChildrenAlphabetically({{ $i }}, {{ $j }})"
                                                                        class="px-2.5 h-8 rounded-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs">
                                                                    <span wire:loading.remove wire:target="sortModelChildrenAlphabetically({{ $i }}, {{ $j }})">مرتب‌سازی سطح سوم</span>
                                                                    <span wire:loading.inline wire:target="sortModelChildrenAlphabetically({{ $i }}, {{ $j }})">...</span>
                                                                </button>
                                                                <button wire:click="moveModelUp({{ $i }}, {{ $j }})"
                                                                        class="h-8 w-8 rounded-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700 text-xs">
                                                                    ▲
                                                                </button>
                                                                <button wire:click="moveModelDown({{ $i }}, {{ $j }})"
                                                                        class="h-8 w-8 rounded-md border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-700 text-xs">
                                                                    ▼
                                                                </button>
                                                                <button wire:click="removeModel({{ $i }}, {{ $j }})"
                                                                        class="h-8 w-8 inline-flex items-center justify-center rounded-md bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-300"
                                                                        title="حذف مدل">
                                                                    <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4"
                                                                         xmlns="http://www.w3.org/2000/svg"
                                                                         stroke="currentColor">
                                                                        <path d="M10 11V17" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                        <path d="M14 11V17" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                        <path d="M4 7H20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                        <path d="M6 7H12H18V18C18 19.6569 16.6569 21 15 21H9C7.34315 21 6 19.6569 6 18V7Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                        <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                        </div>

                                                        <div class="mt-3 rounded-xl border border-dashed border-slate-200 p-3 dark:border-slate-700">
                                                            <div class="mb-2 flex items-center justify-between">
                                                                <span class="text-xs font-medium text-slate-600 dark:text-slate-300">زیرمجموعه‌های سطح سوم</span>
                                                                <span class="text-[11px] text-slate-500 dark:text-slate-400">{{ count($children) }} مورد</span>
                                                            </div>

                                                            <div class="space-y-2">
                                                                @foreach($children as $k => $child)
                                                                    <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 p-2 dark:border-slate-700 dark:bg-slate-900/70">
                                                                        <input type="text"
                                                                               wire:model.defer="brands.{{ $i }}.items.{{ $j }}.children.{{ $k }}"
                                                                               class="w-full border border-slate-300 dark:border-slate-600 rounded-md px-2 py-1.5 focus:outline-none focus:ring-1 focus:ring-slate-400/40 bg-transparent text-sm text-slate-900 dark:text-slate-100"
                                                                               placeholder="نام زیرمجموعه سطح سوم">
                                                                        <button wire:click="moveChildUp({{ $i }}, {{ $j }}, {{ $k }})"
                                                                                class="h-8 w-8 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                                                                            ▲
                                                                        </button>
                                                                        <button wire:click="moveChildDown({{ $i }}, {{ $j }}, {{ $k }})"
                                                                                class="h-8 w-8 rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs">
                                                                            ▼
                                                                        </button>
                                                                        <button wire:click="removeChild({{ $i }}, {{ $j }}, {{ $k }})"
                                                                                class="h-8 w-8 inline-flex items-center justify-center rounded-md bg-rose-50 text-rose-700 dark:bg-rose-900/30 dark:text-rose-300"
                                                                                title="حذف زیرمجموعه">
                                                                            <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4"
                                                                                 xmlns="http://www.w3.org/2000/svg"
                                                                                 stroke="currentColor">
                                                                                <path d="M10 11V17" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                                <path d="M14 11V17" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                                <path d="M4 7H20" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                                <path d="M6 7H12H18V18C18 19.6569 16.6569 21 15 21H9C7.34315 21 6 19.6569 6 18V7Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                                <path d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                            </svg>
                                                                        </button>
                                                                    </div>
                                                                @endforeach
                                                            </div>

                                                            <div class="mt-3 flex items-center gap-2">
                                                                <input type="text"
                                                                       wire:model.defer="newChildInputs.{{ $i }}.{{ $j }}"
                                                                       id="new-child-input-{{ $i }}-{{ $j }}"
                                                                       wire:keydown.enter.prevent="addChildToModel({{ $i }}, {{ $j }})"
                                                                       class="flex-1 border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-400/40 text-sm"
                                                                       placeholder="زیرمجموعه جدید سطح سوم">
                                                                <button wire:click="addChildToModel({{ $i }}, {{ $j }})"
                                                                        class="px-4 py-2 rounded-lg bg-slate-900 text-white dark:bg-slate-700 text-sm">
                                                                    افزودن زیرمجموعه
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            <div class="mt-3 flex items-center gap-2">
                                                <input type="text" wire:model.defer="newModelInputs.{{ $i }}"
                                                       id="new-model-input-{{ $i }}"
                                                       wire:keydown.enter.prevent="addModelToBrand({{ $i }})"
                                                       class="flex-1 border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-400/40 text-sm"
                                                       placeholder="مدل جدید">
                                                <button wire:click="addModelToBrand({{ $i }})"
                                                        class="bg-blue-500 text-white px-4 py-2 rounded-lg dark:bg-blue-500 dark:text-white text-sm">
                                                    افزودن مدل
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                    <input type="text" wire:model.defer="brandInput"
                                           id="brand-input"
                                           wire:keydown.enter.prevent="addBrand"
                                           class="flex-1 border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-50 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-400/40 text-sm"
                                           placeholder="برند جدید">
                                    <button wire:click="addBrand"
                                            class="bg-blue-500 text-white px-4 py-2 rounded-lg dark:bg-blue-500 dark:text-white text-sm font-medium">
                                        افزودن برند
                                    </button>
                                </div>
                            </div>

                            <div
                                class="sticky bottom-0 px-4 sm:px-6 py-3 bg-white/98 dark:bg-gray-900/98 border-t border-gray-200 dark:border-gray-800 flex items-center justify-between gap-2">
                                <p class="text-xs text-slate-500 dark:text-slate-400">تغییرات بعد از ذخیره نهایی اعمال
                                    می‌شوند.</p>
                                <div class="flex items-center gap-2">
                                    <button wire:click="closeEditorModal"
                                            class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 text-sm">
                                        انصراف
                                    </button>
                                    <button wire:click="saveCategory"
                                            class="px-5 py-2 rounded-lg bg-blue-500 text-white dark:bg-blue-500 dark:text-white text-sm font-semibold">
                                        {{ $editingId ? 'ذخیره تغییرات' : 'ثبت دسته‌بندی' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($showEditorModal && $pendingRemoveBrandIndex !== null)
        <div class="fixed inset-0 z-[70] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div
                class="w-full max-w-md bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl p-4 sm:p-5">
                <h4 class="text-sm sm:text-base font-semibold text-gray-900 dark:text-gray-100 mb-2">تایید حذف برند</h4>
                <p class="text-xs sm:text-sm text-gray-600 dark:text-gray-300 mb-4">آیا از حذف این برند مطمئن هستید؟</p>
                <div class="flex items-center justify-end gap-2">
                    <button wire:click="cancelRemoveBrand"
                            class="px-3 py-2 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 text-sm">
                        انصراف
                    </button>
                    <button wire:click="confirmRemoveBrand"
                            class="px-3 py-2 rounded-md bg-rose-600 text-white text-sm">حذف برند
                    </button>
                </div>
            </div>
        </div>
    @endif

    <div wire:loading.flex wire:target="editCategory"
         class="fixed inset-0 z-[60] items-center justify-center bg-black/30">
        <div
            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg px-4 py-3 text-sm text-gray-700 dark:text-gray-200 flex items-center gap-2">
            <svg class="animate-spin h-4 w-4 text-blue-600" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            در حال بارگذاری اطلاعات...
        </div>
    </div>

    @if($showImportModal)
        <div class="fixed inset-0 z-50 bg-black/50 backdrop-blur-sm">
            <div class="h-full w-full overflow-y-auto">
                <div class="min-h-full w-full bg-gray-100 dark:bg-gray-950">
                    <div class="mx-auto w-full max-w-3xl px-3 sm:px-6 py-3 sm:py-5">
                        <div
                            class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl shadow-sm overflow-hidden">
                            <div
                                class="px-4 sm:px-6 py-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50/80 dark:bg-gray-800/40 sticky top-0 z-10 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    <h3 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-gray-100">ورود
                                        JSON برای {{ $importTargetName }}</h3>
                                </div>
                                <button wire:click="cancelImportCategory"
                                        class="h-9 px-3 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 text-sm">
                                    بستن
                                </button>
                            </div>
                            <div class="p-4 sm:p-6">
                                <div class="space-y-2">
                                    <input type="file"
                                           wire:model="importJsonFile"
                                           wire:loading.attr="disabled"
                                           wire:target="importJsonFile"
                                           accept=".json,application/json,.txt,text/plain"
                                           class="w-full border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-50 rounded-xl px-3 py-2.5 text-sm">
                                    <div wire:loading.flex wire:target="importJsonFile"
                                         class="items-center gap-2 text-xs text-blue-600 dark:text-blue-400">
                                        <svg class="animate-spin h-3.5 w-3.5" viewBox="0 0 24 24" fill="none">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                    stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                  d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                        در حال آپلود فایل...
                                    </div>
                                    @error('importJsonFile')
                                    <div class="text-rose-500 dark:text-rose-400 text-xs">{{ $message }}</div>
                                    @enderror
                                    <p class="text-xs text-gray-500 dark:text-gray-400">فقط فایل JSON (حداکثر 3MB)
                                        پشتیبانی می‌شود. داده‌ها به‌صورت Merge وارد می‌شوند.</p>
                                </div>
                            </div>
                            <div wire:loading.flex wire:target="importAndMergeJson"
                                 class="absolute inset-0 z-20 items-center justify-center bg-white/70 dark:bg-gray-900/70">
                                <div
                                    class="px-4 py-2 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-sm text-gray-700 dark:text-gray-200 flex items-center gap-2">
                                    <svg class="animate-spin h-4 w-4 text-blue-600" viewBox="0 0 24 24" fill="none">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                              d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                    در حال ادغام اطلاعات...
                                </div>
                            </div>
                            <div
                                class="sticky bottom-0 px-4 sm:px-6 py-3 bg-white/98 dark:bg-gray-900/98 border-t border-gray-200 dark:border-gray-800 flex items-center justify-between gap-2">
                                <p class="text-xs text-slate-500 dark:text-slate-400">قبل از ادغام، فایل صحیح را بررسی
                                    کنید.</p>
                                <div class="flex items-center gap-2">
                                    <button wire:click="cancelImportCategory"
                                            class="px-3 py-2 rounded-md bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300 text-sm">
                                        انصراف
                                    </button>
                                    <button wire:click="importAndMergeJson"
                                            wire:loading.attr="disabled"
                                            wire:target="importJsonFile,importAndMergeJson"
                                            class="px-4 py-2 rounded-md bg-blue-500 text-white dark:bg-blue-500 dark:text-white text-sm">
                                        <span wire:loading.remove wire:target="importAndMergeJson">ادغام و ذخیره</span>
                                        <span wire:loading.inline
                                              wire:target="importAndMergeJson">در حال پردازش...</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@script
<script>
    Livewire.on('download-json', (event) => {
        const payload = Array.isArray(event) ? event[0] : event;
        const json = payload?.json ?? '{}';
        const filename = payload?.filename ?? 'models.json';
        const blob = new Blob([json], {type: 'application/json;charset=utf-8;'});
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(link.href);
    });
</script>
<script>
    Livewire.on('focus-input', (event) => {
        const payload = Array.isArray(event) ? event[0] : event;
        const id = payload?.id;
        if (!id) return;
        requestAnimationFrame(() => {
            const el = document.getElementById(id);
            if (el) el.focus();
        });
    });
</script>
@endscript
