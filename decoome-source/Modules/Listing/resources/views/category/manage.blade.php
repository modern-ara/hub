<div class="min-h-screen bg-white dark:bg-slate-900 p-4 lg:p-6 rounded-2xl">
    <!-- Success/Error Messages -->
    <div x-data="{ show: false, message: '', type: 'success' }"
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform scale-100"
         x-transition:leave-end="opacity-0 transform scale-95"
         class="fixed top-4 right-4 z-50 max-w-sm"
         style="display: none;">
        <div class="bg-white dark:bg-slate-900 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-4">
            <div class="flex items-center gap-3">
                <div x-show="type === 'success'"
                     class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div x-show="type === 'error'" class="w-6 h-6 bg-rose-500 rounded-full flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p x-text="message" class="text-sm font-medium text-gray-800 dark:text-white"></p>
                </div>
                <button @click="show = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-6 lg:mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 lg:gap-0">
                <div class="flex-1">
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 dark:text-white mb-2"></h1>
                        @lang('category.level_1_categories')
                    </h1>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-gray-400">
                        مدیریت و سازماندهی دسته‌بندی‌های اصلی سیستم
                    </p>
                </div>
                <div class="flex-shrink-0">
                    <button wire:click="showCreateForm"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-4 sm:px-6 py-3 rounded-xl font-medium transition-all duration-200 transform hover:scale-105 hover:shadow-lg focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <span class="hidden sm:inline">@lang('category.create_new_category')</span>
                        <span class="sm:hidden">ایجاد دسته‌بندی</span>
                    </button>
                </div>
            </div>
        </div>


        <!-- Categories Grid -->
        <div class="grid gap-2">
            @if($categories->count() > 0)
                @foreach ($categories as $index => $cat)
                    <div
                        class="group bg-white dark:bg-gray-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-200 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-600 overflow-hidden">
                        <div class="p-4 sm:p-6 py-3">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <!-- Category Info -->
                                <div class="flex items-center gap-3 sm:gap-4">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-10 h-10 sm:w-12 sm:h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold text-sm sm:text-lg">
                                            {{ $index + 1 }}
                                        </div>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="text-lg sm:text-xl font-semibold text-gray-800 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors truncate">
                                            {{ $cat->name }}
                                        </h3>
                                        <p class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 mt-1">
                                            دسته‌بندی اصلی
                                        </p>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex items-center justify-between sm:justify-end gap-3">
                                    <!-- Move Controls -->
                                    <div class="flex items-center gap-1 bg-gray-100 dark:bg-gray-700 rounded-lg p-1">
                                        <button
                                            type="button"
                                            wire:click="order_up({{ $cat->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="order_up({{ $cat->id }})"
                                            class="p-1.5 sm:p-2 rounded-md hover:bg-white dark:hover:bg-gray-600 transition-colors group/move focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-50 disabled:cursor-not-allowed"
                                            title="جابجایی به بالا"
                                            aria-label="جابجایی دسته‌بندی {{ $cat->name }} به بالا"
                                            @if($index === 0) disabled aria-disabled="true" @endif>
                                            <svg wire:loading.remove wire:target="order_up({{ $cat->id }})"
                                                 class="w-3 h-3 sm:w-4 sm:h-4 text-gray-600 dark:text-gray-300 group-hover/move:text-blue-600 dark:group-hover/move:text-blue-400 transition-colors"
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                 aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M5 15l7-7 7 7"></path>
                                            </svg>
                                            <svg wire:loading wire:target="order_up({{ $cat->id }})"
                                                 class="w-3 h-3 sm:w-4 sm:h-4 text-blue-600 animate-spin" fill="none"
                                                 stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                        </button>
                                        <div class="w-px h-4 sm:h-6 bg-gray-300 dark:bg-gray-600" aria-hidden="true"></div>
                                        <button
                                            type="button"
                                            wire:click="order_down({{ $cat->id }})"
                                            wire:loading.attr="disabled"
                                            wire:target="order_down({{ $cat->id }})"
                                            class="p-1.5 sm:p-2 rounded-md hover:bg-white dark:hover:bg-gray-600 transition-colors group/move focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-50 disabled:cursor-not-allowed"
                                            title="جابجایی به پایین"
                                            aria-label="جابجایی دسته‌بندی {{ $cat->name }} به پایین"
                                            @if($index === $categories->count() - 1) disabled
                                            aria-disabled="true" @endif>
                                            <svg wire:loading.remove wire:target="order_down({{ $cat->id }})"
                                                 class="w-3 h-3 sm:w-4 sm:h-4 text-gray-600 dark:text-gray-300 group-hover/move:text-blue-600 dark:group-hover/move:text-blue-400 transition-colors"
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                 aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                            <svg wire:loading wire:target="order_down({{ $cat->id }})"
                                                 class="w-3 h-3 sm:w-4 sm:h-4 text-blue-600 animate-spin" fill="none"
                                                 stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <!-- Edit Button -->
                                    <a href="{{ route('category_editor', ['category' => $cat->slug, 'level' => 1]) }}"
                                       class="inline-flex items-center gap-1.5 sm:gap-2 bg-blue-500 hover:bg-blue-700 text-white px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg font-medium transition-all duration-200 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-blue-500/20 text-sm sm:text-base">
                                        <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        <span class="hidden sm:inline">@lang('ui.edit')</span>
                                        <span class="sm:hidden">ویرایش</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Hover Effect Border -->
                        <div
                            class="h-1 bg-gradient-to-r from-blue-500 to-purple-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                    </div>
                @endforeach
            @else
                <!-- Empty State -->
                <div class="text-center py-12 sm:py-16">
                    <div
                        class="mx-auto w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 dark:bg-gray-800 rounded-full flex items-center justify-center mb-4 sm:mb-6">
                        <svg class="w-10 h-10 sm:w-12 sm:h-12 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg sm:text-xl font-semibold text-gray-800 dark:text-white mb-2">
                        هیچ دسته‌بندی وجود ندارد
                    </h3>
                    <p class="text-sm sm:text-base text-gray-600 dark:text-gray-400 mb-4 sm:mb-6 px-4">
                        برای شروع، اولین دسته‌بندی خود را ایجاد کنید
                    </p>
                    <button wire:click="showCreateForm"
                            class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-700 text-white px-4 sm:px-6 py-2.5 sm:py-3 rounded-xl font-medium transition-all duration-200 hover:shadow-lg text-sm sm:text-base">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        @lang('category.create_new_category')
                    </button>
                </div>
            @endif
        </div>

        <!-- Stats Footer -->
        @if($categories->count() > 0)
            <div class="mt-6 sm:mt-8 bg-white dark:bg-gray-800 rounded-2xl p-4 sm:p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center justify-center sm:justify-start gap-4 sm:gap-6">
                        <div class="text-center">
                            <div
                                class="text-xl sm:text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $categories->count() }}</div>
                            <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">تعداد دسته‌بندی‌ها</div>
                        </div>
                        <div class="w-px h-8 sm:h-12 bg-gray-200 dark:bg-gray-700"></div>
                        <div class="text-center">
                            <div
                                class="text-xl sm:text-2xl font-bold text-green-600 dark:text-green-400">{{ $categories->count() }}</div>
                            <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">دسته‌بندی‌های فعال</div>
                        </div>
                    </div>
                    <div class="text-xs sm:text-sm text-gray-500 dark:text-gray-400 text-center sm:text-right">
                        آخرین به‌روزرسانی: {{ now()->format('Y/m/d H:i') }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Create Category Modal -->
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <!-- Background overlay -->
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                     wire:click="hideCreateForm"
                     aria-hidden="true"></div>

                <!-- Modal panel -->
                <div
                    class="inline-block align-bottom bg-white dark:bg-slate-900 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full mx-4 sm:mx-0">
                    <form wire:submit.prevent="createCategory">
                        <div class="bg-white dark:bg-slate-900 px-4 sm:px-6 pt-4 sm:pt-6 pb-4">
                            <div class="flex items-center justify-between mb-4 sm:mb-6">
                                <h3 class="text-lg sm:text-2xl font-bold text-gray-800 dark:text-white" id="modal-title">
                                    ایجاد دسته‌بندی جدید
                                </h3>
                                <button type="button"
                                        wire:click="hideCreateForm"
                                        class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            <div class="space-y-4 sm:space-y-6">
                                <!-- Name Field -->
                                <div>
                                    <label for="name"
                                           class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        نام دسته‌بندی <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text"
                                           id="name"
                                           wire:model="name"
                                           class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base"
                                           placeholder="نام دسته‌بندی را وارد کنید">
                                    @error('name')
                                    <p class="mt-2 text-xs sm:text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Slug Field -->
                                <div>
                                    <label for="slug"
                                           class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        شناسه URL <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text"
                                           id="slug"
                                           wire:model="slug"
                                           class="w-full px-3 sm:px-4 py-2.5 sm:py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-800 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 text-sm sm:text-base"
                                           placeholder="شناسه URL (مثال: category-name)">
                                    @error('slug')
                                    <p class="mt-2 text-xs sm:text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                        شناسه URL باید منحصر به فرد باشد و فقط شامل حروف، اعداد و خط تیره باشد
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 sm:px-6 py-3 sm:py-4 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2 sm:gap-3">
                            <button type="button"
                                    wire:click="hideCreateForm"
                                    class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-xl font-medium hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 text-sm sm:text-base">
                                انصراف
                            </button>
                            <button type="submit"
                                    wire:loading.attr="disabled"
                                    class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-xl font-medium transition-all duration-200 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed text-sm sm:text-base">
                                <span wire:loading.remove wire:target="createCategory">ایجاد دسته‌بندی</span>
                                <span wire:loading wire:target="createCategory" class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    در حال ایجاد...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
