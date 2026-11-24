<div class="space-y-6"
     x-data="imageManager()"
     x-init="init()">
    <!-- VenoBox CDN -->
    @push('scripts')
        <script src="/assets/js/venobox.min.js"></script>
    @endpush

    @php
        $imageUrl = static function (?string $path): string {
            $path = ltrim(str_replace('\\', '/', (string) $path), '/');

            if (\App\Helpers\Configs::get('use_ftp', 0)) {
                $baseUrl = rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/');

                if ($baseUrl !== '') {
                    return $baseUrl . '/storage/' . $path;
                }
            }

            $diskName = config('filesystems.default');
            $driver = (string) config("filesystems.disks.{$diskName}.driver", '');

            if (in_array($driver, ['s3', 'sftp'], true)) {
                try {
                    return \Illuminate\Support\Facades\Storage::disk($diskName)->url($path);
                } catch (\Exception $exception) {
                }
            }

            return url('/storage/' . $path);
        };
    @endphp

        <!-- Header Section -->
    <div class="flex items-center justify-end">
        <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700 dark:bg-slate-800 dark:text-slate-200">
            {{ count($images) }} / {{ $max_images_count }}
        </span>
    </div>

    <!-- Livewire Image Upload -->
    <div class="relative">
        <div class="flex items-center gap-2 mb-3">
            <svg class="size-5 text-slate-600 dark:text-slate-400" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" aria-hidden="true">
                <path d="M12 4v16m8-8H4" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round"/>
            </svg>
            <span class="text-sm font-medium text-slate-700 dark:text-slate-300">@lang('adManagement.add_new_image')</span>
        </div>

        <label
            class="flex min-h-[180px] cursor-pointer flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 p-8 text-center transition-all duration-300 hover:border-blue-400 hover:bg-blue-50 dark:border-slate-600 dark:bg-slate-800 dark:hover:border-blue-500 dark:hover:bg-blue-900/10"
            x-bind:class="{'pointer-events-none opacity-60': uploading}"
            x-on:dragover.prevent
            x-on:drop.prevent="handleImageSelection($event.dataTransfer.files)">
            <input type="file"
                   class="sr-only"
                   multiple
                   accept=".jpg,.jpeg,.png,.webp,.gif,.bmp,.avif,image/jpeg,image/png,image/webp,image/gif,image/bmp,image/avif"
                   x-ref="imageInput"
                   x-on:change="handleImageSelection($event.target.files)"
                   aria-label="@lang('adManagement.add_new_image')">

            <svg class="transition-colors duration-300 size-16 text-slate-400 dark:text-slate-500 hover:text-blue-500 dark:hover:text-blue-400"
                 viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                 stroke="currentColor" aria-hidden="true">
                <path
                    d="M12.5 3H7.8C6.11984 3 5.27976 3 4.63803 3.32698C4.07354 3.6146 3.6146 4.07354 3.32698 4.63803C3 5.27976 3 6.11984 3 7.8V16.2C3 17.8802 3 18.7202 3.32698 19.362C3.6146 19.9265 4.07354 20.3854 4.63803 20.673C5.27976 21 6.11984 21 7.8 21H17C17.93 21 18.395 21 18.7765 20.8978C19.8117 20.6204 20.6204 19.8117 20.8978 18.7765C21 18.395 21 17.93 21 17M19 8V2M16 5H22M10.5 8.5C10.5 9.60457 9.60457 10.5 8.5 10.5C7.39543 10.5 6.5 9.60457 6.5 8.5C6.5 7.39543 7.39543 6.5 8.5 6.5C9.60457 6.5 10.5 7.39543 10.5 8.5ZM14.99 11.9181L6.53115 19.608C6.05536 20.0406 5.81747 20.2568 5.79643 20.4442C5.77819 20.6066 5.84045 20.7676 5.96319 20.8755C6.10478 21 6.42628 21 7.06929 21H16.456C17.8951 21 18.6147 21 19.1799 20.7582C19.8894 20.4547 20.4547 19.8894 20.7582 19.1799C21 18.6147 21 17.8951 21 16.456C21 15.9717 21 15.7296 20.9471 15.5042C20.8805 15.2208 20.753 14.9554 20.5733 14.7264C20.4303 14.5442 20.2412 14.3929 19.8631 14.0905L17.0658 11.8527C16.6874 11.5499 16.4982 11.3985 16.2898 11.3451C16.1061 11.298 15.9129 11.3041 15.7325 11.3627C15.5279 11.4291 15.3486 11.5921 14.99 11.9181Z"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round"></path>
            </svg>

            <div>
                <p class="text-sm font-medium transition-colors text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400"
                   x-text="uploading ? '{{ __('ads.uploading') }}' : '{{ __('adManagement.click_or_drag_image') }}'"></p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">JPG, PNG, WEBP</p>
            </div>

            <div class="w-full max-w-xs" x-show="uploading" x-cloak>
                <div class="h-2 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                    <div class="h-full rounded-full bg-blue-600 transition-all duration-200"
                         x-bind:style="`width: ${uploadProgress}%`"></div>
                </div>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400" x-text="`${uploadProgress}%`"></p>
            </div>
        </label>

        @error('uploadedImages.*')
        <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Images Grid -->
    @if(count($images) > 0)
        <!-- Desktop Grid Layout -->
        <div id="sortable-images"
             class="hidden gap-4 sm:grid sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6">
            @foreach ($images as $image)
                <div
                    class="relative overflow-hidden transition-all duration-300 bg-white border border-gray-200 shadow-sm cursor-move image-item image-fade-in group dark:bg-gray-800 rounded-xl dark:border-gray-700 hover:shadow-lg hover:scale-105"
                    data-image-id="{{ $image->id }}"
                    data-order="{{ $image->order ?? $loop->index }}"
                    wire:key="desktop-image-{{ $image->id }}"
                    draggable="false">

                    <!-- Image Container -->
                    <div class="relative transition-all duration-300 aspect-square"
                         wire:loading.class="blur-sm animate-pulse opacity-60"
                         wire:target="moveImageUp, moveImageDown, setAsMainImage">
                        <!-- Order Badge -->
                        <div
                            class="absolute flex items-center justify-center w-6 h-6 text-xs font-bold text-gray-700 rounded-full top-2 right-2 bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm dark:text-gray-300 order-badge"
                            aria-label="ترتیب تصویر: {{ $loop->index + 1 }}">
                            {{ $loop->index + 1 }}
                        </div>

                        @if($loop->first)
                            <!-- Main/Featured Image Badge -->
                            <div
                                class="absolute top-2 left-2 px-2 py-0.5 bg-slate-600/80 backdrop-blur-md text-white text-[8px] font-light rounded-full shadow-md z-10"
                                title="تصویر اصلی"
                                aria-label="این تصویر به عنوان تصویر اصلی آگهی نمایش داده می‌شود">
                                تصویر اصلی
                            </div>
                        @endif

                        <!-- Main Image -->
                        <a target="_blank" class="block w-full h-full ad-image" data-gall="gallery01"
                           href="{{ $imageUrl($image->path) }}"
                           aria-label="مشاهده تصویر {{ $loop->index + 1 }} در اندازه کامل">
                            <img alt="تصویر {{ $loop->index + 1 }} از آگهی {{ $ad->title }}"
                                 class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-110"
                                 src="{{ $imageUrl($image->path) }}"
                                 loading="lazy">
                        </a>

                        <!-- Overlay Actions -->
                        <div
                            class="absolute inset-0 flex items-center justify-center transition-all duration-300 bg-black/0 group-hover:bg-black/20">
                            <div
                                class="flex space-x-2 transition-all duration-300 opacity-30 group-hover:opacity-100 rtl:space-x-reverse">

                                @if(! $loop->first)
                                    <!-- Set Main Image Button -->
                                    <button
                                        class="p-2.5 bg-emerald-600/90 backdrop-blur-sm text-white rounded-lg hover:bg-emerald-700 transition-colors duration-200"
                                        type="button"
                                        wire:click="setAsMainImage({{ $image->id }})"
                                        aria-label="تنظیم تصویر {{ $loop->index + 1 }} به عنوان تصویر اصلی"
                                        title="تنظیم به عنوان تصویر اصلی">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path
                                                    d="M15.9894 4.9502L16.52 4.42014L16.52 4.42014L15.9894 4.9502ZM19.0717 8.03562L18.5411 8.56568L18.5411 8.56568L19.0717 8.03562ZM8.73845 19.429L8.20785 19.9591L8.73845 19.429ZM4.62176 15.3081L5.15236 14.7781L4.62176 15.3081ZM17.567 14.9943L17.3032 14.2922L17.567 14.9943ZM15.6499 15.7146L15.9137 16.4167L15.6499 15.7146ZM8.33227 8.38177L7.62805 8.12375H7.62805L8.33227 8.38177ZM9.02673 6.48636L9.73095 6.74438L9.02673 6.48636ZM5.84512 10.6735L6.04445 11.3965H6.04445L5.84512 10.6735ZM7.30174 10.1351L6.86354 9.52646L6.86354 9.52646L7.30174 10.1351ZM7.6759 9.79038L8.24673 10.2768H8.24673L7.6759 9.79038ZM14.2511 16.3805L14.7421 16.9475L14.7421 16.9475L14.2511 16.3805ZM13.3807 18.2012L12.6575 18.0022V18.0022L13.3807 18.2012ZM13.917 16.7466L13.3076 16.3094L13.3076 16.3094L13.917 16.7466ZM2.71854 12.7552L1.96855 12.76V12.76L2.71854 12.7552ZM2.93053 11.9521L2.28061 11.5778H2.28061L2.93053 11.9521ZM11.3053 21.3431L11.3064 20.5931H11.3064L11.3053 21.3431ZM12.0933 21.1347L11.7216 20.4833L11.7216 20.4833L12.0933 21.1347ZM11.6973 2.03606L11.8589 2.76845L11.6973 2.03606ZM15.4588 5.48026L18.5411 8.56568L19.6023 7.50556L16.52 4.42014L15.4588 5.48026ZM9.26905 18.8989L5.15236 14.7781L4.09116 15.8382L8.20785 19.9591L9.26905 18.8989ZM17.3032 14.2922L15.3861 15.0125L15.9137 16.4167L17.8308 15.6964L17.3032 14.2922ZM9.03649 8.63979L9.73095 6.74438L8.32251 6.22834L7.62805 8.12375L9.03649 8.63979ZM6.04445 11.3965C6.75591 11.2003 7.29726 11.0625 7.73995 10.7438L6.86354 9.52646C6.6906 9.65097 6.46608 9.72428 5.64578 9.95044L6.04445 11.3965ZM7.62805 8.12375C7.3351 8.92332 7.24345 9.14153 7.10507 9.30391L8.24673 10.2768C8.60048 9.86175 8.78237 9.33337 9.03649 8.63979L7.62805 8.12375ZM7.73995 10.7438C7.92704 10.6091 8.09719 10.4523 8.24673 10.2768L7.10507 9.30391C7.03377 9.38757 6.95268 9.46229 6.86354 9.52646L7.73995 10.7438ZM15.3861 15.0125C14.697 15.2714 14.1717 15.4571 13.7601 15.8135L14.7421 16.9475C14.9029 16.8082 15.1193 16.7152 15.9137 16.4167L15.3861 15.0125ZM14.1038 18.4001C14.3291 17.5813 14.4022 17.3569 14.5263 17.1838L13.3076 16.3094C12.9903 16.7517 12.853 17.2919 12.6575 18.0022L14.1038 18.4001ZM13.7601 15.8135C13.5904 15.9605 13.4385 16.1269 13.3076 16.3094L14.5263 17.1838C14.5888 17.0968 14.6612 17.0175 14.7421 16.9475L13.7601 15.8135ZM5.15236 14.7781C4.50623 14.1313 4.06806 13.691 3.78374 13.3338C3.49842 12.9753 3.46896 12.8201 3.46852 12.7505L1.96855 12.76C1.97223 13.3422 2.26135 13.8297 2.6101 14.2679C2.95984 14.7073 3.47123 15.2176 4.09116 15.8382L5.15236 14.7781ZM5.64578 9.95044C4.80056 10.1835 4.10403 10.3743 3.58304 10.5835C3.06349 10.792 2.57124 11.0732 2.28061 11.5778L3.58045 12.3264C3.61507 12.2663 3.717 12.146 4.14187 11.9755C4.56531 11.8055 5.16345 11.6394 6.04445 11.3965L5.64578 9.95044ZM3.46852 12.7505C3.46758 12.6016 3.50623 12.4553 3.58045 12.3264L2.28061 11.5778C2.07362 11.9372 1.96593 12.3452 1.96855 12.76L3.46852 12.7505ZM8.20785 19.9591C8.83172 20.5836 9.34472 21.0987 9.78654 21.4506C10.2271 21.8015 10.718 22.0922 11.3042 22.0931L11.3064 20.5931C11.237 20.593 11.0815 20.5644 10.7211 20.2773C10.3619 19.9912 9.91931 19.5499 9.26905 18.8989L8.20785 19.9591ZM12.6575 18.0022C12.4133 18.8897 12.2463 19.4924 12.0752 19.9188C11.9034 20.3467 11.7822 20.4487 11.7216 20.4833L12.4651 21.7861C12.9741 21.4956 13.2573 21.0004 13.4672 20.4775C13.6777 19.9532 13.8695 19.2516 14.1038 18.4001L12.6575 18.0022ZM11.3042 22.0931C11.7113 22.0937 12.1115 21.9879 12.4651 21.7861L11.7216 20.4833C11.5951 20.5555 11.452 20.5933 11.3064 20.5931L11.3042 22.0931ZM18.5411 8.56568C19.6046 9.63022 20.3403 10.3695 20.7918 10.9788C21.2353 11.5774 21.2864 11.8959 21.2322 12.1464L22.6983 12.4634C22.8882 11.5854 22.5383 10.8162 21.997 10.0857C21.4636 9.36592 20.6306 8.53486 19.6023 7.50556L18.5411 8.56568ZM17.8308 15.6964C19.1922 15.1849 20.2941 14.773 21.0771 14.3384C21.8719 13.8973 22.5084 13.3416 22.6983 12.4634L21.2322 12.1464C21.178 12.3968 21.0002 12.6655 20.3492 13.0268C19.6865 13.3946 18.7113 13.7632 17.3032 14.2922L17.8308 15.6964ZM16.52 4.42014C15.4841 3.3832 14.6481 2.54353 13.9246 2.00638C13.1909 1.46165 12.4175 1.10912 11.5357 1.30367L11.8589 2.76845C12.1086 2.71335 12.4278 2.7633 13.0305 3.21075C13.6434 3.66579 14.3877 4.40801 15.4588 5.48026L16.52 4.42014ZM9.73095 6.74438C10.2526 5.32075 10.6162 4.33403 10.9813 3.66315C11.3403 3.00338 11.6091 2.82357 11.8589 2.76845L11.5357 1.30367C10.6541 1.49819 10.1006 2.14332 9.6637 2.94618C9.23286 3.73793 8.82695 4.85154 8.32251 6.22834L9.73095 6.74438Z"
                                                    fill="CurrentColor"></path>
                                                <path opacity="0.5"
                                                      d="M1.4694 21.4697C1.17666 21.7627 1.1769 22.2376 1.46994 22.5304C1.76298 22.8231 2.23786 22.8229 2.5306 22.5298L1.4694 21.4697ZM7.18383 17.8719C7.47657 17.5788 7.47633 17.1039 7.18329 16.8112C6.89024 16.5185 6.41537 16.5187 6.12263 16.8117L7.18383 17.8719ZM2.5306 22.5298L7.18383 17.8719L6.12263 16.8117L1.4694 21.4697L2.5306 22.5298Z"
                                                      fill="CurrentColor"></path>
                                            </g>
                                        </svg>
                                    </button>
                                @endif

                                <!-- Delete Button -->
                                <button
                                    class="relative p-2.5 bg-rose-500/90 backdrop-blur-sm text-white rounded-lg hover:bg-rose-600 transition-colors duration-200 disabled:cursor-wait disabled:opacity-70"
                                    type="button"
                                    onclick="return confirm('آیا از حذف این تصویر اطمینان دارید؟')"
                                    wire:click="deleteImage({{ $image->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="deleteImage({{ $image->id }})"
                                    aria-label="حذف تصویر {{ $loop->index + 1 }}"
                                    title="حذف تصویر">
                                    <svg class="w-5 h-5"
                                         wire:loading.class="opacity-0"
                                         wire:target="deleteImage({{ $image->id }})"
                                         fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    <svg class="absolute inset-0 hidden w-5 h-5 m-auto animate-spin"
                                         wire:loading.class.remove="hidden"
                                         wire:target="deleteImage({{ $image->id }})"
                                         viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-90" fill="currentColor"
                                              d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                </button>

                                <!-- Move Right Button (Moves to left position in RTL, so icon should point left) -->
                                @if($loop->index > 0)
                                    <button
                                        class="p-2.5 bg-gray-500/30 backdrop-blur-md text-white rounded-lg hover:bg-slate-600 transition-all duration-300 ease-in-out"
                                        type="button"
                                        wire:click="moveImageUp({{ $image->id }})"
                                        aria-label="انتقال تصویر به راست"
                                        title="انتقال به راست">
                                        <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                    </button>
                                @endif

                                <!-- Move Left Button (Moves to right position in RTL, so icon should point right) -->
                                @if($loop->index < count($images) - 1)
                                    <button
                                        class="p-2.5 bg-gray-500/30 backdrop-blur-md text-white rounded-lg hover:bg-slate-600 transition-all duration-300 ease-in-out"
                                        type="button"
                                        wire:click="moveImageDown({{ $image->id }})"
                                        aria-label="انتقال تصویر به چپ"
                                        title="انتقال به چپ">
                                        <svg class="w-5 h-5 rtl:rotate-180" fill="none" stroke="currentColor"
                                             viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Image Info -->
                    <div class="p-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-500 truncate dark:text-gray-400">
                                تصویر {{ $loop->index + 1 }}
                            </span>
                            <div class="flex items-center flex-shrink-0 space-x-1 rtl:space-x-reverse">
                                <div class="w-2 h-2 rounded-full bg-slate-400"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Mobile Single Column Layout -->
        <div id="mobile-images"
             class="space-y-4 sm:hidden">
            @foreach ($images as $image)
                <div
                    class="overflow-hidden transition-all duration-300 ease-out bg-white border border-gray-200 shadow-lg image-fade-in dark:bg-gray-800 rounded-2xl dark:border-gray-700 hover:shadow-xl hover:-translate-y-1 backdrop-blur-sm"
                    data-image-id="{{ $image->id }}"
                    data-order="{{ $image->order ?? $loop->index }}"
                    wire:key="mobile-image-{{ $image->id }}"
                    wire:loading.class="blur-sm animate-pulse opacity-60"
                    wire:target="moveImageUp, moveImageDown, setAsMainImage">

                    <div class="flex items-stretch min-h-[100px]">
                        <!-- Left Side - Beautiful Control Buttons -->
                        <div
                            class="flex flex-col justify-center p-3 space-y-2 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800">
                            @if(! $loop->first)
                                <!-- Set Main Image Button -->
                                <button
                                    class="relative w-10 h-10 text-white transition-all duration-300 transform rounded-lg shadow-lg group bg-emerald-600 hover:bg-emerald-700 hover:shadow-xl hover:scale-105 active:scale-95"
                                    type="button"
                                    wire:click="setAsMainImage({{ $image->id }})"
                                    aria-label="تنظیم تصویر {{ $loop->index + 1 }} به عنوان تصویر اصلی"
                                    title="تنظیم به عنوان تصویر اصلی">
                                    <div
                                        class="absolute inset-0 transition-opacity duration-300 bg-white rounded-lg opacity-0 group-hover:opacity-20"></div>
                                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M15.9894 4.9502L16.52 4.42014L16.52 4.42014L15.9894 4.9502ZM19.0717 8.03562L18.5411 8.56568L18.5411 8.56568L19.0717 8.03562ZM8.73845 19.429L8.20785 19.9591L8.73845 19.429ZM4.62176 15.3081L5.15236 14.7781L4.62176 15.3081ZM17.567 14.9943L17.3032 14.2922L17.567 14.9943ZM15.6499 15.7146L15.9137 16.4167L15.6499 15.7146ZM8.33227 8.38177L7.62805 8.12375H7.62805L8.33227 8.38177ZM9.02673 6.48636L9.73095 6.74438L9.02673 6.48636ZM5.84512 10.6735L6.04445 11.3965H6.04445L5.84512 10.6735ZM7.30174 10.1351L6.86354 9.52646L6.86354 9.52646L7.30174 10.1351ZM7.6759 9.79038L8.24673 10.2768H8.24673L7.6759 9.79038ZM14.2511 16.3805L14.7421 16.9475L14.7421 16.9475L14.2511 16.3805ZM13.3807 18.2012L12.6575 18.0022V18.0022L13.3807 18.2012ZM13.917 16.7466L13.3076 16.3094L13.3076 16.3094L13.917 16.7466ZM2.71854 12.7552L1.96855 12.76V12.76L2.71854 12.7552ZM2.93053 11.9521L2.28061 11.5778H2.28061L2.93053 11.9521ZM11.3053 21.3431L11.3064 20.5931H11.3064L11.3053 21.3431ZM12.0933 21.1347L11.7216 20.4833L11.7216 20.4833L12.0933 21.1347ZM11.6973 2.03606L11.8589 2.76845L11.6973 2.03606ZM15.4588 5.48026L18.5411 8.56568L19.6023 7.50556L16.52 4.42014L15.4588 5.48026ZM9.26905 18.8989L5.15236 14.7781L4.09116 15.8382L8.20785 19.9591L9.26905 18.8989ZM17.3032 14.2922L15.3861 15.0125L15.9137 16.4167L17.8308 15.6964L17.3032 14.2922ZM9.03649 8.63979L9.73095 6.74438L8.32251 6.22834L7.62805 8.12375L9.03649 8.63979ZM6.04445 11.3965C6.75591 11.2003 7.29726 11.0625 7.73995 10.7438L6.86354 9.52646C6.6906 9.65097 6.46608 9.72428 5.64578 9.95044L6.04445 11.3965ZM7.62805 8.12375C7.3351 8.92332 7.24345 9.14153 7.10507 9.30391L8.24673 10.2768C8.60048 9.86175 8.78237 9.33337 9.03649 8.63979L7.62805 8.12375ZM7.73995 10.7438C7.92704 10.6091 8.09719 10.4523 8.24673 10.2768L7.10507 9.30391C7.03377 9.38757 6.95268 9.46229 6.86354 9.52646L7.73995 10.7438ZM15.3861 15.0125C14.697 15.2714 14.1717 15.4571 13.7601 15.8135L14.7421 16.9475C14.9029 16.8082 15.1193 16.7152 15.9137 16.4167L15.3861 15.0125ZM14.1038 18.4001C14.3291 17.5813 14.4022 17.3569 14.5263 17.1838L13.3076 16.3094C12.9903 16.7517 12.853 17.2919 12.6575 18.0022L14.1038 18.4001ZM13.7601 15.8135C13.5904 15.9605 13.4385 16.1269 13.3076 16.3094L14.5263 17.1838C14.5888 17.0968 14.6612 17.0175 14.7421 16.9475L13.7601 15.8135ZM5.15236 14.7781C4.50623 14.1313 4.06806 13.691 3.78374 13.3338C3.49842 12.9753 3.46896 12.8201 3.46852 12.7505L1.96855 12.76C1.97223 13.3422 2.26135 13.8297 2.6101 14.2679C2.95984 14.7073 3.47123 15.2176 4.09116 15.8382L5.15236 14.7781ZM5.64578 9.95044C4.80056 10.1835 4.10403 10.3743 3.58304 10.5835C3.06349 10.792 2.57124 11.0732 2.28061 11.5778L3.58045 12.3264C3.61507 12.2663 3.717 12.146 4.14187 11.9755C4.56531 11.8055 5.16345 11.6394 6.04445 11.3965L5.64578 9.95044ZM3.46852 12.7505C3.46758 12.6016 3.50623 12.4553 3.58045 12.3264L2.28061 11.5778C2.07362 11.9372 1.96593 12.3452 1.96855 12.76L3.46852 12.7505ZM8.20785 19.9591C8.83172 20.5836 9.34472 21.0987 9.78654 21.4506C10.2271 21.8015 10.718 22.0922 11.3042 22.0931L11.3064 20.5931C11.237 20.593 11.0815 20.5644 10.7211 20.2773C10.3619 19.9912 9.91931 19.5499 9.26905 18.8989L8.20785 19.9591ZM12.6575 18.0022C12.4133 18.8897 12.2463 19.4924 12.0752 19.9188C11.9034 20.3467 11.7822 20.4487 11.7216 20.4833L12.4651 21.7861C12.9741 21.4956 13.2573 21.0004 13.4672 20.4775C13.6777 19.9532 13.8695 19.2516 14.1038 18.4001L12.6575 18.0022ZM11.3042 22.0931C11.7113 22.0937 12.1115 21.9879 12.4651 21.7861L11.7216 20.4833C11.5951 20.5555 11.452 20.5933 11.3064 20.5931L11.3042 22.0931ZM18.5411 8.56568C19.6046 9.63022 20.3403 10.3695 20.7918 10.9788C21.2353 11.5774 21.2864 11.8959 21.2322 12.1464L22.6983 12.4634C22.8882 11.5854 22.5383 10.8162 21.997 10.0857C21.4636 9.36592 20.6306 8.53486 19.6023 7.50556L18.5411 8.56568ZM17.8308 15.6964C19.1922 15.1849 20.2941 14.773 21.0771 14.3384C21.8719 13.8973 22.5084 13.3416 22.6983 12.4634L21.2322 12.1464C21.178 12.3968 21.0002 12.6655 20.3492 13.0268C19.6865 13.3946 18.7113 13.7632 17.3032 14.2922L17.8308 15.6964ZM16.52 4.42014C15.4841 3.3832 14.6481 2.54353 13.9246 2.00638C13.1909 1.46165 12.4175 1.10912 11.5357 1.30367L11.8589 2.76845C12.1086 2.71335 12.4278 2.7633 13.0305 3.21075C13.6434 3.66579 14.3877 4.40801 15.4588 5.48026L16.52 4.42014ZM9.73095 6.74438C10.2526 5.32075 10.6162 4.33403 10.9813 3.66315C11.3403 3.00338 11.6091 2.82357 11.8589 2.76845L11.5357 1.30367C10.6541 1.49819 10.1006 2.14332 9.6637 2.94618C9.23286 3.73793 8.82695 4.85154 8.32251 6.22834L9.73095 6.74438Z"
                                                fill="CurrentColor"></path>
                                            <path opacity="0.5"
                                                  d="M1.4694 21.4697C1.17666 21.7627 1.1769 22.2376 1.46994 22.5304C1.76298 22.8231 2.23786 22.8229 2.5306 22.5298L1.4694 21.4697ZM7.18383 17.8719C7.47657 17.5788 7.47633 17.1039 7.18329 16.8112C6.89024 16.5185 6.41537 16.5187 6.12263 16.8117L7.18383 17.8719ZM2.5306 22.5298L7.18383 17.8719L6.12263 16.8117L1.4694 21.4697L2.5306 22.5298Z"
                                                  fill="CurrentColor"></path>
                                        </g>
                                    </svg>
                                    <svg class="relative z-10 w-4 h-4 mx-auto" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                              d="M5 3v18m0-18h12l-2 5 2 5H5"></path>
                                    </svg>
                                </button>
                            @endif

                            <!-- Delete Button -->
                            <button
                                class="relative w-10 h-10 text-white transition-all duration-300 transform rounded-lg shadow-lg group bg-gradient-to-br from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 hover:shadow-xl hover:scale-105 active:scale-95 disabled:cursor-wait disabled:opacity-70"
                                type="button"
                                onclick="return confirm('آیا از حذف این تصویر اطمینان دارید؟')"
                                wire:click="deleteImage({{ $image->id }})"
                                wire:loading.attr="disabled"
                                wire:target="deleteImage({{ $image->id }})"
                                aria-label="حذف تصویر {{ $loop->index + 1 }}"
                                title="حذف تصویر">
                                <div
                                    class="absolute inset-0 transition-opacity duration-300 bg-white rounded-lg opacity-0 group-hover:opacity-20"></div>
                                <svg class="relative z-10 w-4 h-4 mx-auto"
                                     wire:loading.class="opacity-0"
                                     wire:target="deleteImage({{ $image->id }})"
                                     fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                <svg class="absolute inset-0 z-10 hidden w-5 h-5 m-auto animate-spin"
                                     wire:loading.class.remove="hidden"
                                     wire:target="deleteImage({{ $image->id }})"
                                     viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                            stroke-width="4"></circle>
                                    <path class="opacity-90" fill="currentColor"
                                          d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                            </button>

                            <!-- Move Up Button -->
                            @if($loop->index > 0)
                                <button
                                    class="relative w-10 h-10 text-white transition-all duration-300 ease-in-out transform rounded-lg shadow-lg bg-slate-500/70 backdrop-blur-md opacity-30 group hover:bg-slate-600 hover:opacity-100 hover:shadow-xl hover:scale-105 active:scale-95"
                                    type="button"
                                    wire:click="moveImageUp({{ $image->id }})"
                                    aria-label="انتقال تصویر به بالا"
                                    title="انتقال به بالا">
                                    <div
                                        class="absolute inset-0 transition-opacity duration-300 bg-white rounded-lg opacity-0 group-hover:opacity-20"></div>
                                    <svg class="relative z-10 w-4 h-4 mx-auto" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                              d="M5 15l7-7 7 7"></path>
                                    </svg>
                                </button>
                            @else
                                <div
                                    class="flex items-center justify-center w-10 h-10 transition-all duration-300 ease-in-out rounded-lg opacity-30 bg-slate-500/70 backdrop-blur-md">
                                    <svg class="w-4 h-4 text-slate-200 dark:text-slate-300" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M5 15l7-7 7 7"></path>
                                    </svg>
                                </div>
                            @endif

                            <!-- Move Down Button -->
                            @if($loop->index < count($images) - 1)
                                <button
                                    class="relative w-10 h-10 text-white transition-all duration-300 ease-in-out transform rounded-lg shadow-lg bg-slate-500/70 backdrop-blur-md opacity-30 group hover:bg-slate-600 hover:opacity-100 hover:shadow-xl hover:scale-105 active:scale-95"
                                    type="button"
                                    wire:click="moveImageDown({{ $image->id }})"
                                    aria-label="انتقال تصویر به پایین"
                                    title="انتقال به پایین">
                                    <div
                                        class="absolute inset-0 transition-opacity duration-300 bg-white rounded-lg opacity-0 group-hover:opacity-20"></div>
                                    <svg class="relative z-10 w-4 h-4 mx-auto" fill="none" stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                              d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            @else
                                <div
                                    class="flex items-center justify-center w-10 h-10 transition-all duration-300 ease-in-out rounded-lg opacity-30 bg-slate-500/70 backdrop-blur-md">
                                    <svg class="w-4 h-4 text-slate-200 dark:text-slate-300" fill="none"
                                         stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <!-- Right Side - Large Image and Info -->
                        <div class="flex items-center flex-1 p-3">
                            <div class="flex items-center w-full space-x-3 rtl:space-x-reverse">
                                <!-- Order Badge -->
                                <div class="flex-shrink-0">
                                    <div
                                        class="flex items-center justify-center w-8 h-8 text-sm font-bold text-white rounded-full shadow-lg bg-gradient-to-br from-indigo-500 to-purple-600">
                                        {{ $loop->index + 1 }}
                                    </div>
                                </div>

                                <!-- Image Info -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="text-base font-semibold text-gray-800 truncate dark:text-white">
                                                تصویر {{ $loop->index + 1 }}
                                            </span>
                                            @if($loop->first)
                                                <!-- Featured Badge for Mobile -->
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 bg-slate-600/80 backdrop-blur-md text-white text-[8px] font-light rounded-full shadow-md whitespace-nowrap"
                                                    title="تصویر اصلی">
                                                    تصویر اصلی
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex items-center flex-shrink-0 space-x-1 rtl:space-x-reverse">
                                            <div class="w-2 h-2 bg-gray-400 rounded-full animate-pulse"></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Large Image Thumbnail -->
                                <div class="flex-shrink-0">
                                    <a target="_blank" class="block ad-image-mobile group" data-gall="gallery01-mobile"
                                       href="{{ $imageUrl($image->path) }}"
                                       aria-label="مشاهده تصویر {{ $loop->index + 1 }} در اندازه کامل">
                                        <div
                                            class="relative overflow-hidden transition-all duration-300 rounded-lg shadow-lg group-hover:shadow-xl">
                                            <img alt="تصویر {{ $loop->index + 1 }} از آگهی {{ $ad->title }}"
                                                 class="object-cover w-20 h-20 transition-transform duration-300 group-hover:scale-110"
                                                 src="{{ $imageUrl($image->path) }}"
                                                 loading="lazy">
                                            <div
                                                class="absolute inset-0 transition-all duration-300 bg-black bg-opacity-0 group-hover:bg-opacity-20 rounded-xl"></div>
                                            <!-- Zoom Icon -->
                                            <div
                                                class="absolute top-2 right-2 bg-white bg-opacity-90 rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                <svg class="w-3 h-3 text-gray-600" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <script>
        function imageManager() {
            return {
                imagesContainer: null,
                uploading: false,
                uploadProgress: 0,
                maxImageWidth: {{ (int) \App\Helpers\Configs::get('optimize_images_width', 1200) }},
                jpegQuality: 0.82,

                init() {
                    this.$nextTick(() => {
                        this.imagesContainer = document.getElementById('sortable-images');

                        if (this.imagesContainer) {
                            console.log('Images container found:', this.imagesContainer);
                            console.log('Number of image items:', this.imagesContainer.querySelectorAll('.image-item').length);

                            // Initialize VenoBox
                            this.initializeVenoBox();

                            // Set up Livewire event listeners
                            this.setupLivewireListeners();
                        }
                    });
                },

                async handleImageSelection(fileList) {
                    const files = Array.from(fileList || []).filter(file => file && file.type.startsWith('image/'));
                    if (!files.length || this.uploading) {
                        return;
                    }

                    const currentCount = this.getCurrentImageCount();
                    const maxCount = {{ (int) $max_images_count }};
                    const remainingSlots = Math.max(0, maxCount - currentCount);

                    if (remainingSlots < 1) {
                        alert("@lang('ads.ad_max_images_count_is' , ['count' => $max_images_count])");
                        this.clearInput();
                        return;
                    }

                    this.uploading = true;
                    this.uploadProgress = 5;

                    try {
                        const selectedFiles = files.slice(0, remainingSlots);
                        const compressedFiles = [];

                        for (const file of selectedFiles) {
                            compressedFiles.push(await this.compressImageFile(file));
                        }

                        this.$wire.uploadMultiple(
                            'uploadedImages',
                            compressedFiles,
                            () => {
                                this.uploadProgress = 100;
                                this.$wire.saveUploadedImages()
                                    .then((saved) => {
                                        this.uploading = false;
                                        this.uploadProgress = 0;
                                        this.clearInput();
                                        if (saved === false) {
                                            alert('{{ __('ads.error_uploading_image') }}');
                                        }
                                    })
                                    .catch(() => {
                                        this.uploading = false;
                                        this.uploadProgress = 0;
                                        this.clearInput();
                                        alert('{{ __('ads.error_uploading_image') }}');
                                    });
                            },
                            () => {
                                this.uploading = false;
                                this.uploadProgress = 0;
                                this.clearInput();
                                alert('{{ __('ads.error_uploading_image') }}');
                            },
                            (event) => {
                                this.uploadProgress = event.detail.progress;
                            }
                        );
                    } catch (error) {
                        this.uploading = false;
                        this.uploadProgress = 0;
                        this.clearInput();
                        alert('{{ __('ads.error_uploading_image') }}');
                    }
                },

                getCurrentImageCount() {
                    return new Set(
                        Array.from(document.querySelectorAll('[data-image-id]'))
                            .map((element) => element.dataset.imageId)
                            .filter(Boolean)
                    ).size;
                },

                async compressImageFile(file) {
                    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                        return file;
                    }

                    const image = await this.loadImage(file);
                    const scale = Math.min(1, this.maxImageWidth / image.width);
                    const width = Math.round(image.width * scale);
                    const height = Math.round(image.height * scale);

                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;

                    const context = canvas.getContext('2d', {alpha: false});
                    context.drawImage(image, 0, 0, width, height);

                    const blob = await new Promise(resolve => {
                        canvas.toBlob(resolve, 'image/jpeg', this.jpegQuality);
                    });

                    if (!blob || blob.size >= file.size) {
                        return file;
                    }

                    return new File([blob], this.normalizedImageName(file.name), {
                        type: 'image/jpeg',
                        lastModified: Date.now()
                    });
                },

                loadImage(file) {
                    return new Promise((resolve, reject) => {
                        const image = new Image();
                        image.onload = () => {
                            URL.revokeObjectURL(image.src);
                            resolve(image);
                        };
                        image.onerror = reject;
                        image.src = URL.createObjectURL(file);
                    });
                },

                normalizedImageName(name) {
                    return name.replace(/\.[^.]+$/, '') + '.jpg';
                },

                clearInput() {
                    if (this.$refs.imageInput) {
                        this.$refs.imageInput.value = '';
                    }
                },

                initializeVenoBox() {
                    // Remove existing VenoBox instances
                    document.querySelectorAll('.ad-image, .ad-image-mobile').forEach(function (element) {
                        if (element.venobox) {
                            try {
                                element.venobox.destroy();
                            } catch (e) {
                                console.log('VenoBox destroy error:', e);
                            }
                        }
                    });

                    // Clear any existing VenoBox data
                    document.querySelectorAll('.ad-image, .ad-image-mobile').forEach(function (element) {
                        element.removeAttribute('data-venobox');
                        element.classList.remove('venobox');
                    });

                    // Create new VenoBox instances for desktop and mobile
                    try {
                        // Desktop gallery
                        new VenoBox({
                            selector: '.ad-image',
                            numeration: true,
                            infinigall: true,
                            maxWidth: '90%',
                            share: false,
                            spinner: 'wander'
                        });

                        // Mobile gallery
                        new VenoBox({
                            selector: '.ad-image-mobile',
                            numeration: true,
                            infinigall: true,
                            maxWidth: '95%',
                            share: false,
                            spinner: 'wander'
                        });

                        console.log('VenoBox initialized successfully for both desktop and mobile');
                    } catch (e) {
                        console.log('VenoBox initialization error:', e);
                    }
                },

                setupLivewireListeners() {
                    // Listen for Livewire events
                    Livewire.on('imageDeleted', () => {
                        // Reinitialize after deletion
                        setTimeout(() => {
                            this.initializeVenoBox();
                        }, 100);
                    });

                    Livewire.on('imageOrderUpdated', () => {
                        // Order updated silently
                    });

                    // Reinitialize on Livewire updates
                    Livewire.hook('morph.updated', ({el, component}) => {
                        if (el.id === 'sortable-images') {
                            setTimeout(() => {
                                this.initializeVenoBox();
                            }, 100);
                        }
                    });
                }
            }
        }

        // Make initializeVenoBox globally available
        window.initializeVenoBox = function () {
            const manager = Alpine.$data(document.querySelector('[x-data="imageManager()"]'));
            if (manager) {
                manager.initializeVenoBox();
            }
        };
    </script>

    <style>
        /* Button Styles */
        .move-button {
            transition: all 0.2s ease;
        }

        .move-button:hover {
            transform: scale(1.1);
        }

        .move-button:active {
            transform: scale(0.95);
        }

        /* Image Item Animations */
        .image-fade-in {
            animation: imageFadeIn 0.35s ease-out both;
        }

        @keyframes imageFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .image-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform;
            position: relative;
            cursor: pointer;
        }

        .image-item:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }


        /* Loading States */
        .image-item.loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .image-item.loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            z-index: 10;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }


        /* Responsive Grid Improvements */
        @media (max-width: 640px) {
            .image-item {
                transform: none !important;
            }

            .image-item:hover {
                transform: translateY(-2px) !important;
            }

            .image-item.selected {
                transform: scale(1.01) !important;
            }

            /* Mobile-specific adjustments */
            .drag-handle {
                padding: 0.5rem;
            }

            .drag-handle svg {
                width: 0.875rem;
                height: 0.875rem;
            }

            .order-badge {
                width: 1.25rem;
                height: 1.25rem;
                font-size: 0.625rem;
            }

            /* Reduce spacing on mobile */
            .space-y-6 > * + * {
                margin-top: 1rem;
            }

            /* Mobile delete button always visible */
            .image-item .opacity-100 {
                opacity: 1 !important;
            }

            /* Mobile delete button styling */
            .image-item button {
                padding: 0.75rem !important;
                min-width: 2.5rem;
                min-height: 2.5rem;
            }

            .image-item button svg {
                width: 1.25rem !important;
                height: 1.25rem !important;
            }
        }

        @media (max-width: 480px) {
            /* Extra small screens */
            .image-item {
                border-radius: 0.5rem;
            }

            .drag-handle {
                top: 0.25rem;
                left: 0.25rem;
                padding: 0.25rem;
            }

            .order-badge {
                top: 0.25rem;
                right: 0.25rem;
                width: 1rem;
                height: 1rem;
                font-size: 0.5rem;
            }

            /* Extra small delete button styling */
            .image-item button {
                padding: 0.5rem !important;
                min-width: 2rem;
                min-height: 2rem;
            }

            .image-item button svg {
                width: 1rem !important;
                height: 1rem !important;
            }
        }

        /* Dark Mode Enhancements */
        .dark .move-button {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        /* Smooth Transitions for All Interactive Elements */
        .image-item * {
            transition: all 0.2s ease;
        }

        /* Focus states */
        .image-item:focus-within {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }

        /* Container positioning */
        #sortable-images {
            position: relative;
        }

        #sortable-images .image-item {
            position: relative;
            display: block;
        }

        /* Custom Scrollbar for Better UX */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        .dark ::-webkit-scrollbar-track {
            background: #374151;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #6b7280;
        }

        .dark ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
    </style>

</div>
