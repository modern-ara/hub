<div class="container pb-6 mx-auto">
    <div wire:loading.class="blur-sm" wire:target="install,installFreeModule">
        <div
            class="p-6 mb-6 bg-white border shadow-sm dark:bg-slate-900 border-slate-200 dark:border-slate-700 rounded-2xl">
            <div class="flex items-center gap-3 mb-4">
                <div class="flex items-center justify-center bg-blue-100 rounded-lg size-10 dark:bg-blue-900/30">
                    <svg class="text-blue-600 size-5 dark:text-blue-400" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="CurrentColor" stroke-width="2"
                              stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 17L12 22L22 17" stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                        <path d="M2 12L12 17L22 12" stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-200">
                    @lang('settings.install_module')
                </h2>
            </div>
            <p class="mb-4 text-sm text-slate-600 dark:text-slate-400">
                @lang('settings.select_module_zip_file')
                <span class="font-medium text-rose-500">
                    @lang('settings.compatible_modules_only')
                </span>
            </p>
            <form class="flex flex-col items-start gap-4 sm:flex-row sm:items-center"
                  wire:submit.prevent="install" enctype="multipart/form-data">
                <input type="file" wire:model="module_file"
                       class="h-10 w-full bg-white file-input file-input-bordered sm:max-w-md border-slate-300 dark:border-slate-600 dark:bg-slate-800">
                <button type="submit" wire:loading.class="animate-pulse" wire:loading.attr="disabled"
                        wire:target="module_file"
                        class="inline-flex items-center justify-center h-10 w-full gap-2 px-5 text-sm font-semibold text-white transition-all duration-200 bg-blue-500 shadow-md rounded-xl hover:bg-blue-600 hover:shadow-lg active:scale-95 sm:w-auto">
                    @lang('ui.install')
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 15V3M12 15L8 11M12 15L16 11" stroke="CurrentColor" stroke-width="2"
                              stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M2 17L2 19C2 20.1046 2.89543 21 4 21L20 21C21.1046 21 22 20.1046 22 19V17"
                              stroke="CurrentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>
            </form>
        </div>

        <div class="mb-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="flex-1 h-px bg-slate-200 dark:bg-slate-700"></div>
                <h3 class="px-3 text-base font-medium text-slate-800 dark:text-slate-200">
                    @lang('settings.installed_modules')
                </h3>
                <div class="flex-1 h-px bg-slate-200 dark:bg-slate-700"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-2" wire:loading.class="blur-sm"
             wire:target="install,enableModule,disableModule">
            @foreach($modules as $module)
                @if($module['hidden'] != 'true')
                    <div
                        class="flex flex-col gap-4 p-5 transition-shadow duration-200 bg-white border shadow-sm dark:bg-slate-900 border-slate-200 dark:border-slate-700 rounded-xl md:flex-row md:items-center hover:shadow-md">
                        <div class="flex items-center flex-1 min-w-0 gap-4">
                            <div
                                class="flex items-center justify-center flex-shrink-0 size-14 bg-slate-100 dark:bg-slate-800 rounded-xl">
                                <div class="size-10 text-blue-500">{!! $module['icon'] !!}</div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-base font-medium text-slate-800 dark:text-slate-200">
                                    {{ $module['persian_name'] ?? $module['name'] }}
                                </div>
                                <div class="text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                                    Version {{ $module['version'] }}
                                </div>
                            </div>
                        </div>
                        @if(\Nwidart\Modules\Facades\Module::isEnabled($module['name']))
                            @if($module['canDisable'] || app()->islocal() || $_SERVER['SERVER_NAME'] == 'laravel.ir')
                                <div class="flex flex-wrap items-center gap-2 md:ms-auto">
                                    <button
                                        class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white transition-all duration-200 bg-slate-600 rounded-lg shadow-sm hover:bg-slate-700 hover:shadow-md active:scale-95"
                                        wire:click="temporaryDisable('{{ $module['name'] }}')">
                                        @lang('settings.temporary_disable')
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M5.163 3.819C5 4.139 5 4.559 5 5.4v13.2c0 .84 0 1.26.163 1.581a1.5 1.5 0 0 0 .656.655c.32.164.74.164 1.581.164h.2c.84 0 1.26 0 1.581-.163a1.5 1.5 0 0 0 .656-.656c.163-.32.163-.74.163-1.581V5.4c0-.84 0-1.26-.163-1.581a1.5 1.5 0 0 0-.656-.656C8.861 3 8.441 3 7.6 3h-.2c-.84 0-1.26 0-1.581.163a1.5 1.5 0 0 0-.656.656zm9 0C14 4.139 14 4.559 14 5.4v13.2c0 .84 0 1.26.164 1.581a1.5 1.5 0 0 0 .655.655c.32.164.74.164 1.581.164h.2c.84 0 1.26 0 1.581-.163a1.5 1.5 0 0 0 .655-.656c.164-.32.164-.74.164-1.581V5.4c0-.84 0-1.26-.163-1.581a1.5 1.5 0 0 0-.656-.656C17.861 3 17.441 3 16.6 3h-.2c-.84 0-1.26 0-1.581.163a1.5 1.5 0 0 0-.655.656z"
                                                      fill="CurrentColor"></path>
                                            </g>
                                        </svg>
                                    </button>

                                    <button
                                        class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white transition-all duration-200 shadow-sm bg-rose-500 rounded-lg hover:bg-rose-600 hover:shadow-md active:scale-95"
                                        wire:click="disableModule('{{ $module['name'] }}')"
                                        wire:confirm.prompt="@lang('settings.confirm_disable_and_delete', ['code' => $delete_key])|{{ $delete_key  }}"
                                    >
                                        @lang('settings.delete_with_data')
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg" stroke="CurrentColor">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                               stroke-linejoin="round"></g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path d="M10 11V17" stroke="CurrentColor" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M14 11V17" stroke="CurrentColor" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M4 7H20" stroke="CurrentColor" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path
                                                    d="M6 7H12H18V18C18 19.6569 16.6569 21 15 21H9C7.34315 21 6 19.6569 6 18V7Z"
                                                    stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                                <path
                                                    d="M9 5C9 3.89543 9.89543 3 11 3H13C14.1046 3 15 3.89543 15 5V7H9V5Z"
                                                    stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                            </g>
                                        </svg>
                                    </button>

                                    <span
                                        class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-green-600 dark:text-green-400 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                                        <span class="relative flex size-2">
                                            <span
                                                class="absolute inline-flex bg-green-400 rounded-full opacity-75 size-full animate-ping"></span>
                                            <span class="relative inline-flex bg-green-500 rounded-full size-2"></span>
                                        </span>
                                        @lang('ui.active')
                                    </span>
                                </div>
                            @endif
                        @else
                            <div class="flex flex-wrap items-center gap-2 md:ms-auto">
                                <button
                                    class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-medium text-white transition-all duration-200 bg-blue-500 rounded-lg shadow-sm hover:bg-blue-600 hover:shadow-md active:scale-95"
                                    wire:click="enableModule('{{ $module['name'] }}')">
                                    @lang('ui.activate')
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M10.5 13C10.5 13.5523 10.9477 14 11.5 14H12.5C13.0523 14 13.5 13.5523 13.5 13V3C13.5 2.44772 13.0523 2 12.5 2H11.5C10.9477 2 10.5 2.44772 10.5 3V13Z"
                                                fill="CurrentColor"></path>
                                            <path
                                                d="M5.97584 7.81301C6.31036 7.37356 6.31677 6.74398 5.92623 6.35348L5.21909 5.6464C4.82855 5.2559 4.19112 5.25312 3.8398 5.67926C2.37973 7.4503 1.5 9.71165 1.5 12.1764C1.5 17.9058 6.22915 22.4999 12 22.4999C17.7709 22.4999 22.5 17.9058 22.5 12.1764C22.5 9.71165 21.6203 7.4503 20.1602 5.67926C19.8089 5.25312 19.1715 5.2559 18.7809 5.6464L18.0738 6.35348C17.6832 6.74398 17.6896 7.37356 18.0242 7.81301C18.9539 9.03438 19.5 10.5437 19.5 12.1764C19.5 16.1932 16.1703 19.4999 12 19.4999C7.82973 19.4999 4.5 16.1932 4.5 12.1764C4.5 10.5437 5.04606 9.03438 5.97584 7.81301Z"
                                                fill="CurrentColor"></path>
                                        </g>
                                    </svg>
                                </button>
                                <span
                                    class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-medium text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 rounded-lg">
                                    <span class="rounded-full size-2 bg-slate-400 dark:bg-slate-500"></span>
                                    @lang('ui.inactive')
                                </span>
                            </div>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>
    </div>

    @if(!\App\Helpers\Configs::get('agency_mode') && app()->environment() != 'demo')
        <div class="mt-8 rounded-3xl border border-slate-200 bg-white p-2.5 dark:border-slate-800 dark:bg-slate-900"
             wire:loading.class="blur-sm" wire:target="installFreeModule">
            <div
                class="flex items-center justify-center gap-2 rounded-2xl bg-orange-500 px-4 py-5 text-center text-xl font-bold text-white">
                <svg class="size-6 text-orange-100" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 2L13.59 6.41L18 8L13.59 9.59L12 14L10.41 9.59L6 8L10.41 6.41L12 2Z"
                        fill="CurrentColor"/>
                    <path
                        d="M19 13L19.795 15.205L22 16L19.795 16.795L19 19L18.205 16.795L16 16L18.205 15.205L19 13Z"
                        fill="CurrentColor"/>
                </svg>
                <h3>
                    @lang('settings.suggested_modules')
                </h3>
            </div>

            <div class="mt-3 grid grid-cols-1 gap-3">
                @foreach($free_modules as $freeModule => $freeModuleLabelKey)
                    @php($installed = \Nwidart\Modules\Facades\Module::find($freeModule))
                    <div
                        class="flex flex-col gap-4 rounded-2xl border p-4 md:flex-row md:items-center dark:bg-slate-800 bg-slate-50 dark:border-slate-700 shadow-sm dark:text-white">
                        <div class="flex items-center flex-1 min-w-0 gap-4">
                            <div
                                class="inline-flex items-center justify-center shrink-0 overflow-hidden size-11 text-orange-500 dark:text-orange-400">
                                @if($freeModule === 'AdComment')
                                    <svg class="size-10 mx-auto" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                         fill="none">
                                        <path
                                            d="M1.5,5.3v9.54a3.82,3.82,0,0,0,3.82,3.82H7.23v2.86L13,18.66h5.73a3.82,3.82,0,0,0,3.82-3.82V5.3a3.82,3.82,0,0,0-3.82-3.82H5.32A3.82,3.82,0,0,0,1.5,5.3Z"
                                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </svg>
                                @elseif($freeModule === 'Blog')
                                    <svg class="size-10 mx-auto" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 512 512"
                                         fill="currentColor">
                                        <path
                                            d="M421.073 221.719c-.578 11.719-9.469 26.188-23.797 40.094v183.25c-.016 4.719-1.875 8.719-5.016 11.844-3.156 3.063-7.25 4.875-12.063 4.906H81.558c-4.781-.031-8.891-1.844-12.047-4.906-3.141-3.125-4.984-7.125-5-11.844V152.219c.016-4.703 1.859-8.719 5-11.844 3.156-3.063 7.266-4.875 12.047-4.906h158.609c12.828-16.844 27.781-34.094 44.719-49.906.078-.094.141-.188.219-.281H81.558c-18.75-.016-35.984 7.531-48.25 19.594-12.328 12.063-20.016 28.938-20 47.344v292.844c-.016 18.406 7.672 35.313 20 47.344C45.573 504.469 62.808 512 81.558 512h298.641c18.781 0 36.016-7.531 48.281-19.594 12.297-12.031 20-28.938 19.984-47.344V203.469c0 0-.125-.156-.328-.313-7.766 6.657-16.813 13-27.063 18.563z"></path>
                                        <path
                                            d="M498.058 0s-15.688 23.438-118.156 58.109C275.417 93.469 211.104 237.313 211.104 237.313c-15.484 29.469-76.688 151.906-76.688 151.906-16.859 31.625 14.031 50.313 32.156 17.656 34.734-62.688 57.156-119.969 109.969-121.594 77.047-2.375 129.734-69.656 113.156-66.531-21.813 9.5-69.906.719-41.578-3.656 68-5.453 109.906-56.563 96.25-60.031-24.109 9.281-46.594.469-51-2.188C513.386 138.281 498.058 0 498.058 0z"></path>
                                    </svg>
                                @elseif($freeModule === 'OpeningHours')
                                    <svg class="size-10 mx-auto" viewBox="0 0 512 512"
                                         xmlns="http://www.w3.org/2000/svg"
                                         fill="currentColor">
                                        <path
                                            d="M512 175.233l-36.406 5.116C443.735 82.736 352.107 12.165 243.855 12.149C109.161 12.165.008 121.311 0 255.996c.008 134.693 109.161 243.847 243.855 243.855 7.171 0 14.309-.308 21.374-.926l-4.913-56.562h-.008c-5.4.463-10.882.699-16.453.699-51.755-.017-98.328-20.887-132.282-54.784-33.896-33.954-54.776-80.536-54.783-132.282.008-51.747 20.887-98.329 54.783-132.274 33.954-33.897 80.527-54.767 132.282-54.784 51.746.017 98.328 20.887 132.273 54.784 18.24 18.264 32.532 40.28 42.01 64.7l-31.104 4.376 80.244 117.251 17.93-54.053h2.485c0-2.193-.26-4.321-.324-6.506L512 175.233z"></path>
                                        <path
                                            d="M398.964 360.577c-3.054 4.532-6.334 8.941-9.794 13.237l44.146 35.708c4.466-5.522 8.713-11.231 12.718-17.168l-47.053-31.777h-.017z"></path>
                                        <path
                                            d="M318.243 427.688c-9.079 3.939-18.54 7.171-28.294 9.648l13.936 55.06c12.758-3.232 25.11-7.471 36.966-12.62l-22.608-52.08v-.008z"></path>
                                        <path
                                            d="M344.652 413.59l30.665 47.809c10.995-7.041 21.374-14.951 31.054-23.616l-37.86-42.319c-7.447 6.651-15.413 12.726-23.859 18.126z"></path>
                                        <path
                                            d="M215.854 252.35c8.998-10.248 14.447-20.895 14.447-34.49 0-23.022-16.518-40.58-43.699-40.58-27.408 0-43.309 17.144-44.771 36.804-.219 1.259.431 2.307 1.681 2.518l22.99 3.751c1.478.211 2.299-.414 2.299-1.672 1.25-10.875 7.13-16.73 16.737-16.73 9.834 0 15.478 6.912 15.478 16.315 0 7.31-2.931 13.375-8.356 19.669l-49.984 59.38c-.845 1.048-1.064 1.665-1.064 2.924v19.449c0 1.259.844 2.087 2.095 2.087h84.498c1.251 0 2.096-.828 2.096-2.087V298.98c0-1.242-.845-2.079-2.096-2.079h-49.773v-.422l37.422-44.129z"></path>
                                        <path
                                            d="M354.99 301.075c1.235 0 2.072-.836 2.072-2.096v-21.106c0-1.258-.837-2.103-2.072-2.103h-9.412l-1.259-1.259v-30.73c0-1.25-.837-2.095-2.095-2.095h-24.249c-1.259 0-2.104.844-2.104 2.095v30.73l-1.251 1.259h-26.125v-.626l42.636-93.472c.422-1.259 0-2.104-1.446-2.104h-26.58c-1.454 0-2.29.422-2.907 1.682l-42.668 93.894-.414 2.517v21.318c0 1.259.836 2.096 2.096 2.096h55.408l1.251 1.258v17.354c0 1.259.845 2.087 2.104 2.087h24.249c1.258 0 2.095-.828 2.095-2.087v-17.354l1.259-1.258h9.412z"></path>
                                    </svg>
                                @elseif($freeModule === 'Pricing')
                                    <svg class="size-10 mx-auto" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path
                                                d="M7 14H12.5M7 10H17M10 19H6.2C5.0799 19 4.51984 19 4.09202 18.782C3.71569 18.5903 3.40973 18.2843 3.21799 17.908C3 17.4802 3 16.9201 3 15.8V8.2C3 7.07989 3 6.51984 3.21799 6.09202C3.40973 5.71569 3.71569 5.40973 4.09202 5.21799C4.51984 5 5.0799 5 6.2 5H17.8C18.9201 5 19.4802 5 19.908 5.21799C20.2843 5.40973 20.5903 5.71569 20.782 6.09202C21 6.51984 21 7.0799 21 8.2V8.5M14 20L16.025 19.595C16.2015 19.5597 16.2898 19.542 16.3721 19.5097C16.4452 19.4811 16.5147 19.4439 16.579 19.399C16.6516 19.3484 16.7152 19.2848 16.8426 19.1574L21 15C21.5523 14.4477 21.5523 13.5523 21 13C20.4477 12.4477 19.5523 12.4477 19 13L14.8426 17.1574C14.7152 17.2848 14.6516 17.3484 14.601 17.421C14.5561 17.4853 14.5189 17.5548 14.4903 17.6279C14.458 17.7102 14.4403 17.7985 14.405 17.975L14 20Z"
                                                stroke="CurrentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </g>
                                    </svg>
                                @elseif($freeModule === 'Tickets')
                                    <svg class="size-10 mx-auto" fill="CurrentColor" viewBox="0 0 1069 1069"
                                         style="fill-rule:evenodd;clip-rule:evenodd;stroke-linejoin:round;stroke-miterlimit:2;"
                                         version="1.1" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"
                                    ><g
                                            id="SVGRepo_bgCurrentColorarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCurrentColorarrier" stroke-linecap="round"
                                           stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCurrentColorarrier">
                                            <rect height="1066.67" id="Headset" style="fill:none;" width="1066.67"
                                                  x="1.411" y="1.589"></rect>
                                            <g>
                                                <path
                                                    d="M863.764,641.673c0,-25.549 -10.149,-50.052 -28.215,-68.118c-18.066,-18.066 -42.569,-28.216 -68.118,-28.216l-0.108,0c-25.549,0 -50.052,10.15 -68.118,28.216c-18.066,18.066 -28.215,42.569 -28.215,68.118c-0,43.071 -0,99.334 -0,142.404c-0,25.549 10.149,50.052 28.215,68.118c18.066,18.066 42.569,28.216 68.118,28.216l0.108,-0c25.549,-0 50.052,-10.15 68.118,-28.216c18.066,-18.066 28.215,-42.569 28.215,-68.118l-0,-142.404Zm-465.265,0c0.001,-25.549 -10.149,-50.052 -28.215,-68.118c-18.066,-18.066 -42.568,-28.216 -68.118,-28.216l-0.108,0c-25.549,0 -50.052,10.15 -68.118,28.216c-18.066,18.066 -28.215,42.569 -28.215,68.118c0,43.071 0,99.334 0,142.404c0,25.549 10.149,50.052 28.215,68.118c18.066,18.066 42.569,28.216 68.118,28.216l0.108,-0c25.55,-0 50.052,-10.15 68.118,-28.216c18.066,-18.066 28.216,-42.569 28.215,-68.118l0,-142.404Zm402.765,-0l-0,142.404c-0,8.973 -3.565,17.579 -9.91,23.924c-6.344,6.345 -14.949,9.909 -23.922,9.91c-0.003,-0 -0.109,-0 -0.109,-0c-8.974,-0.001 -17.579,-3.565 -23.924,-9.91c-6.345,-6.345 -9.909,-14.951 -9.909,-23.924l-0,-142.404c-0,-8.973 3.564,-17.579 9.909,-23.924c6.345,-6.345 14.95,-9.909 23.923,-9.91c0.003,0 0.108,0 0.108,0c8.975,0.001 17.58,3.565 23.924,9.91c6.345,6.345 9.91,14.951 9.91,23.924Zm-465.265,-0l0,142.404c0,8.973 -3.564,17.579 -9.909,23.924c-6.345,6.345 -14.95,9.909 -23.922,9.91c-0.004,-0 -0.109,-0 -0.109,-0c-8.975,-0.001 -17.58,-3.565 -23.924,-9.91c-6.345,-6.345 -9.91,-14.951 -9.91,-23.924l0,-142.404c0,-8.973 3.565,-17.579 9.91,-23.924c6.344,-6.345 14.949,-9.909 23.922,-9.91c0.004,0 0.109,0 0.109,0c8.974,0.001 17.579,3.565 23.924,9.91c6.345,6.345 9.909,14.951 9.909,23.924Z"
                                                    style="fill-opacity:0.5;"></path>
                                                <path
                                                    d="M946.603,714.727l-0,-221.472c-0.001,-201.353 -163.23,-364.582 -364.584,-364.582c-31.371,-0 -63.178,-0 -94.549,-0c-201.354,-0 -364.583,163.229 -364.583,364.582c-0,117.75 -0,221.472 -0,221.472c-0,17.248 14.002,31.25 31.25,31.25c17.247,0 31.25,-14.002 31.25,-31.25l-0,-221.47c0.001,-166.838 135.248,-302.084 302.083,-302.084c31.371,-0 63.178,-0 94.549,-0c166.836,-0 302.082,135.246 302.084,302.081c-0,0.003 -0,221.473 -0,221.473c-0,17.248 14.002,31.25 31.25,31.25c17.247,0 31.25,-14.002 31.25,-31.25Zm-504.911,-430.501l167.495,-0c17.247,-0 31.25,-14.003 31.25,-31.25c-0,-17.248 -14.003,-31.25 -31.25,-31.25l-167.495,-0c-17.248,-0 -31.25,14.002 -31.25,31.25c-0,17.247 14.002,31.25 31.25,31.25Z"></path>
                                            </g>
                                        </g></svg>
                                @else
                                    <svg class="size-10 mx-auto" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.4"
                                              d="M4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12C20 16.4183 16.4183 20 12 20C7.58172 20 4 16.4183 4 12Z"
                                              fill="CurrentColor"></path>
                                        <path d="M8 12L10.8 14.8L16 9.6" stroke="CurrentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-base font-medium text-slate-900 dark:text-white">
                                    {{ __($freeModuleLabelKey) }}
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 md:ms-auto">
                            @if($installed)
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                @lang('ui.installed')
                                <span
                                    class="inline-flex size-5 items-center justify-center rounded-full bg-emerald-400 text-emerald-900">
                                    <svg class="size-3" viewBox="0 0 20 20" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 10.2L8.1 13.2L15 6.8" stroke="CurrentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </span>
                            @else
                                <span
                                    class="inline-flex px-3 py-1.5 text-xs font-semibold text-emerald-700 rounded-lg bg-emerald-100/90 border border-emerald-200 dark:bg-emerald-900/30 dark:border-emerald-800 dark:text-emerald-300">
                                رایگان
                            </span>
                                <button
                                    class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-orange-500 px-3 py-1.5 text-xs font-medium text-white transition-all duration-200 hover:bg-orange-600 active:scale-95"
                                    wire:click="installFreeModule('{{ $freeModule }}')"
                                    wire:loading.attr="disabled"
                                    wire:target="installFreeModule">
                                    @lang('ui.install')
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach

                @foreach($paid_modules as $paidModule => $paidModuleConfig)
                    @php($installed = \Nwidart\Modules\Facades\Module::find($paidModule))
                    <div
                        class="flex flex-col gap-4 rounded-2xl border p-4 md:flex-row md:items-center dark:bg-slate-800 bg-slate-50 dark:border-slate-700 shadow-sm dark:text-white">
                        <div class="flex items-center flex-1 min-w-0 gap-4">
                            <div
                                class="inline-flex items-center justify-center shrink-0 overflow-hidden size-11 text-orange-500 dark:text-orange-400">
                                @if($paidModule === 'Shahkar')
                                    <svg class="size-10" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8.38 12L10.79 14.42L15.62 9.57996" stroke="currentColor"
                                              stroke-width="1.5" stroke-linecap="round"
                                              stroke-linejoin="round"></path>
                                        <path
                                            d="M10.75 2.44995C11.44 1.85995 12.57 1.85995 13.27 2.44995L14.85 3.80995C15.15 4.06995 15.71 4.27995 16.11 4.27995H17.81C18.87 4.27995 19.74 5.14995 19.74 6.20995V7.90995C19.74 8.29995 19.95 8.86995 20.21 9.16995L21.57 10.7499C22.16 11.4399 22.16 12.5699 21.57 13.2699L20.21 14.8499C19.95 15.1499 19.74 15.7099 19.74 16.1099V17.8099C19.74 18.8699 18.87 19.7399 17.81 19.7399H16.11C15.72 19.7399 15.15 19.9499 14.85 20.2099L13.27 21.5699C12.58 22.1599 11.45 22.1599 10.75 21.5699L9.17 20.2099C8.87 19.9499 8.31 19.7399 7.91 19.7399H6.18C5.12 19.7399 4.25 18.8699 4.25 17.8099V16.0999C4.25 15.7099 4.04 15.1499 3.79 14.8499L2.44 13.2599C1.86 12.5699 1.86 11.4499 2.44 10.7599L3.79 9.16995C4.04 8.86995 4.25 8.30995 4.25 7.91995V6.19995C4.25 5.13995 5.12 4.26995 6.18 4.26995H7.91C8.3 4.26995 8.87 4.05995 9.17 3.79995L10.75 2.44995Z"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                    </svg>
                                @elseif($paidModule === 'Rewards')
                                    <svg class="size-9" viewBox="0 0 54.558 54.559" xmlns="http://www.w3.org/2000/svg"
                                         fill="currentColor">
                                        <path
                                            d="M27.28,3.911c-8.024,0-14.553,6.528-14.553,14.552s6.528,14.553,14.553,14.553c8.024,0,14.552-6.529,14.552-14.553 S35.304,3.911,27.28,3.911z M27.28,31.016c-6.921,0-12.553-5.631-12.553-12.553c0-6.921,5.631-12.552,12.553-12.552 c6.921,0,12.552,5.631,12.552,12.552C39.832,25.384,34.201,31.016,27.28,31.016z"></path>
                                        <path
                                            d="M27.28,7.704c-0.552,0-1,0.448-1,1c0,0.552,0.448,1,1,1c4.83,0,8.758,3.929,8.758,8.759c0,0.552,0.448,1,1,1s1-0.448,1-1 C38.038,12.53,33.212,7.704,27.28,7.704z"></path>
                                        <path
                                            d="M45.743,18.463C45.743,8.282,37.46,0,27.28,0C17.1,0,8.816,8.282,8.816,18.463c0,5.947,2.847,11.471,7.647,14.946 l-5.877,15.06c-0.124,0.317-0.078,0.676,0.122,0.95c0.2,0.276,0.534,0.437,0.865,0.412l6.676-0.366l4.663,4.791 c0.19,0.196,0.45,0.303,0.717,0.303c0.066,0,0.132-0.006,0.199-0.02c0.333-0.066,0.609-0.3,0.733-0.615l2.719-6.968L30,53.924 c0.123,0.315,0.399,0.549,0.732,0.615c0.066,0.014,0.133,0.02,0.199,0.02c0.267,0,0.525-0.106,0.717-0.303l4.663-4.791 l6.676,0.366c0.022,0.001,0.045,0.003,0.065,0.001c0.549,0.008,1.01-0.443,1.01-1c0-0.197-0.057-0.381-0.156-0.537l-5.811-14.886 C42.896,29.934,45.743,24.41,45.743,18.463z M23.262,51.747l-3.897-4.004c-0.189-0.194-0.448-0.304-0.717-0.304 c-0.018,0-0.037,0-0.055,0.002l-5.579,0.306l5.163-13.228c0.019,0.011,0.039,0.02,0.058,0.029 c0.225,0.127,0.457,0.239,0.686,0.355c0.184,0.095,0.365,0.195,0.552,0.283c0.082,0.039,0.167,0.07,0.249,0.106 c1.544,0.698,3.171,1.181,4.85,1.429c0.008,0.002,0.016,0.004,0.024,0.004c0.365,0.053,0.734,0.09,1.104,0.121 c0.096,0.008,0.191,0.021,0.288,0.027c0.294,0.02,0.59,0.025,0.886,0.032c0.136,0.003,0.271,0.015,0.406,0.015 c0.041,0,0.082-0.006,0.123-0.006c0.513-0.005,1.027-0.027,1.545-0.077c0.039-0.003,0.077-0.003,0.115-0.007 c0.006,0,0.013,0,0.021-0.001l-2.735,7.004c0,0,0,0.001,0,0.002L23.262,51.747z M35.966,47.441 c-0.285-0.012-0.57,0.095-0.771,0.302l-3.896,4.004l-2.944-7.543l3.021-7.741c0.34-0.076,0.674-0.171,1.006-0.268 c0.08-0.021,0.159-0.038,0.237-0.062c0.513-0.154,1.017-0.334,1.513-0.533c0.139-0.056,0.272-0.119,0.409-0.176 c0.366-0.158,0.728-0.326,1.083-0.507c0.152-0.078,0.305-0.155,0.454-0.237c0.101-0.055,0.206-0.103,0.306-0.16l5.164,13.229 L35.966,47.441z M36.328,32.208c-1.798,1.187-3.775,1.996-5.881,2.406c-1.632,0.317-3.257,0.389-4.839,0.229 c-2.636-0.264-5.15-1.166-7.378-2.637c-4.643-3.062-7.415-8.201-7.415-13.746c0-9.078,7.385-16.463,16.463-16.463 s16.463,7.385,16.463,16.463C43.743,24.007,40.97,29.146,36.328,32.208z"></path>
                                    </svg>
                                @elseif($paidModule === 'Tags')
                                    <svg class="size-9" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                              d="M4 5C4 4.44772 4.44772 4 5 4H11.1716C11.4368 4 11.6911 4.10536 11.8787 4.29289L19.8787 12.2929C20.2692 12.6834 20.2692 13.3166 19.8787 13.7071L13.7071 19.8787C13.3166 20.2692 12.6834 20.2692 12.2929 19.8787L4.29289 11.8787C4.10536 11.6911 4 11.4368 4 11.1716V5ZM5 2C3.34315 2 2 3.34315 2 5L2 11.1716C2 11.9672 2.31607 12.7303 2.87868 13.2929L10.8787 21.2929C12.0503 22.4645 13.9497 22.4645 15.1213 21.2929L21.2929 15.1213C22.4645 13.9497 22.4645 12.0503 21.2929 10.8787L13.2929 2.87868C12.7303 2.31607 11.9672 2 11.1716 2H5ZM8 10C9.10457 10 10 9.10457 10 8C10 6.89543 9.10457 6 8 6C6.89543 6 6 6.89543 6 8C6 9.10457 6.89543 10 8 10Z"
                                              fill="currentColor"></path>
                                    </svg>
                                @else
                                    <svg class="size-10" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.4"
                                              d="M4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12C20 16.4183 16.4183 20 12 20C7.58172 20 4 16.4183 4 12Z"
                                              fill="CurrentColor"></path>
                                        <path
                                            d="M9.5 10.5C9.5 9.11929 10.6193 8 12 8C13.3807 8 14.5 9.11929 14.5 10.5C14.5 11.3328 14.0952 12.0711 13.4738 12.5256C13.1989 12.7268 13 13.0289 13 13.3695V14"
                                            stroke="CurrentColor" stroke-width="1.8" stroke-linecap="round"
                                            stroke-linejoin="round"></path>
                                        <circle cx="12" cy="16.5" r="1" fill="CurrentColor"></circle>
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="text-base font-medium text-slate-900 dark:text-white">
                                    @lang($paidModuleConfig['description'])
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 md:ms-auto">
                            @if($installed)
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300">
                                @lang('ui.installed')
                                <span
                                    class="inline-flex size-5 items-center justify-center rounded-full bg-emerald-400 text-emerald-900">
                                    <svg class="size-3" viewBox="0 0 20 20" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M5 10.2L8.1 13.2L15 6.8" stroke="CurrentColor" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </span>
                            @else
                                <span
                                    class="inline-flex items-center gap-2 rounded-lg bg-rose-100 px-3 py-1.5 text-xs font-medium text-rose-700 dark:bg-rose-900/40 dark:text-rose-300">
                                @lang('ui.not_installed')
                            </span>
                                <a class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-orange-500 px-3 py-1.5 text-xs font-medium text-white transition-all duration-200 hover:bg-orange-600 active:scale-95"
                                   href="{{ $paidModuleConfig['buy_url'] }}" target="_blank">
                                    @lang('ui.view_details')
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
