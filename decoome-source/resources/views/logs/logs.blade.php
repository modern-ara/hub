@extends('layout')
@section('dashboard_content')
    <div class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
        این اطلاعات چرا جمع آوری میشوند ؟
        <br>
        طبق ماده 5 قانون جرایم رایانه ای مصوب سال 1388 و قانون جرایم رایانه ای، قانون تجارت الکترونیک مصوب سال 1382
        وبسایت‌های ایرانی موظف به نگهداری اطلاعات و گزارشات کاربران تا حداقل 6 ماه می‌باشند ! و با توجه به اینکه نوع
        وبسایت نیازمندی می‌باشد و امکان کلاهبرداری و مشکلات قضایی وجود دارد، ذخیره اطلاعات و گزارشات بسیار مهم بوده و
        در صورت بوجود آمدن مشکلات قضایی می‌توانید اطلاعات شخص مورد نظر را در اختیار مقامات قضایی قرار دهید. 
    </div>
    <form>
        <input value="{{ request()->q ?? '' }}" type="text" name="q"
               class="bg-white rounded-xl w-full border-gray-300 py-3 text-center dark:bg-gray-800 border-2 dark:border-gray-500 dark:text-white mb-4 md:mb-6"
               placeholder="شماره موبایل یا آدرس آی پی">
    </form>

    @foreach($logs as $log)
        @if($log->description == 'Login')
            <div class="dark:bg-slate-900 p-2 px-4 rounded-2xl bg-white shadow-md flex flex-col md:flex-row gap-2 items-center align-middle mb-2 font-light text-sm">
                <svg class="w-10 inline-block dark:text-neutral-600 text-neutral-600" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.4"
                              d="M20.9099 11.12C20.9099 16.01 17.3599 20.59 12.5099 21.93C12.1799 22.02 11.8198 22.02 11.4898 21.93C6.63984 20.59 3.08984 16.01 3.08984 11.12V6.73006C3.08984 5.91006 3.70986 4.98007 4.47986 4.67007L10.0498 2.39007C11.2998 1.88007 12.7098 1.88007 13.9598 2.39007L19.5298 4.67007C20.2898 4.98007 20.9199 5.91006 20.9199 6.73006L20.9099 11.12Z"
                              fill="currentColor"></path>
                        <path d="M14.5 10.5C14.5 9.12 13.38 8 12 8C10.62 8 9.5 9.12 9.5 10.5C9.5 11.62 10.24 12.55 11.25 12.87V15.5C11.25 15.91 11.59 16.25 12 16.25C12.41 16.25 12.75 15.91 12.75 15.5V12.87C13.76 12.55 14.5 11.62 14.5 10.5Z"
                              fill="currentColor"></path>
                    </g>
                </svg>
                <span class="text-sm flex-1 ms-2 leading-8">
                            ورود کاربر
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->phone ?? 'Removed User' }}</span> - <span
                            class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->name ?? 'Removed User' }}</span>
                             با آی پی
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">
                                @if(app()->environment() == 'demo')
                                    ***.***.***.****
                                @else
                                    {{ $log->ip }}
                                @endif
                            </span>
                        </span> <span
                        class="text-sm font-light text-blue-600 dark:text-blue-300 ms-auto inline-block ltr"
                        style="direction: ltr">{{ Verta($log->created_at) }}</span>
            </div>
        @endif

        @if($log->description == 'New AD')
            <div class="dark:bg-slate-900 p-2 px-4 rounded-2xl bg-white shadow-md flex flex-col md:flex-row gap-2 items-center align-middle mb-2 font-light text-sm">
                <svg class="w-10 inline-block dark:text-neutral-600 text-neutral-600" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5"
                              d="M12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22Z"
                              fill="currentColor"></path>
                        <path d="M12 8.25C12.4142 8.25 12.75 8.58579 12.75 9V11.25H15C15.4142 11.25 15.75 11.5858 15.75 12C15.75 12.4142 15.4142 12.75 15 12.75H12.75L12.75 15C12.75 15.4142 12.4142 15.75 12 15.75C11.5858 15.75 11.25 15.4142 11.25 15V12.75H9C8.58579 12.75 8.25 12.4142 8.25 12C8.25 11.5858 8.58579 11.25 9 11.25H11.25L11.25 9C11.25 8.58579 11.5858 8.25 12 8.25Z"
                              fill="currentColor"></path>
                    </g>
                </svg>
                <span class="text-sm flex-1 ms-2 leading-8">
                    ثبت آگهی جدید
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->phone ?? 'Removed User' }}</span> - <span
                            class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->name ?? 'Removed User' }}</span>
                             با آی پی
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">
                            @if(app()->environment() == 'demo')
                                    ***.***.***.****
                                @else
                                    {{ $log->ip }}
                                @endif
                            </span>
                        </span>
                <a class="ms-auto bg-blue-100 text-blue-700 py-1 rounded-xl px-2 inline-block text-sm font-light dark:bg-blue-800 dark:text-white"
                   href="{{ route('log' , ['log' => $log]) }}" wire:navigate>جزئیات کامل</a>
                <span class="text-sm font-light text-blue-600 dark:text-blue-300 ms-auto inline-block ltr"
                      style="direction: ltr">{{ Verta($log->created_at) }}</span>
            </div>
        @endif

        @if($log->description == 'Reject AD')
            <div class="dark:bg-slate-900 p-2 px-4 rounded-2xl bg-white shadow-md flex flex-col md:flex-row gap-2 items-center align-middle mb-2 font-light text-sm">
                <svg class="w-10 inline-block dark:text-neutral-600 text-neutral-600" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5"
                              d="M12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22Z"
                              fill="currentColor"></path>
                        <path d="M8.96967 8.96967C9.26256 8.67678 9.73744 8.67678 10.0303 8.96967L12 10.9394L13.9697 8.96969C14.2626 8.6768 14.7374 8.6768 15.0303 8.96969C15.3232 9.26258 15.3232 9.73746 15.0303 10.0303L13.0607 12L15.0303 13.9697C15.3232 14.2625 15.3232 14.7374 15.0303 15.0303C14.7374 15.3232 14.2625 15.3232 13.9696 15.0303L12 13.0607L10.0304 15.0303C9.73746 15.3232 9.26258 15.3232 8.96969 15.0303C8.6768 14.7374 8.6768 14.2626 8.96969 13.9697L10.9394 12L8.96967 10.0303C8.67678 9.73744 8.67678 9.26256 8.96967 8.96967Z"
                              fill="currentColor"></path>
                    </g>
                </svg>
                <span class="text-sm flex-1 ms-2 leading-8">
                    رد آگهی شناسه
                    <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ json_decode($log->json)->ad_id }}</span>
                                        توسط
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->phone ?? 'Removed User' }}</span> - <span
                            class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->name ?? 'Removed User' }}</span>
                             با آی پی
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">
                            @if(app()->environment() == 'demo')
                                    ***.***.***.****
                                @else
                                    {{ $log->ip }}
                                @endif
                            </span>
                        </span>
                <span class="text-sm font-light text-blue-600 dark:text-blue-300 ms-auto inline-block ">{{ Verta($log->created_at) }}</span>
            </div>
        @endif

        @if($log->description == 'Update AD')
            <div class="dark:bg-slate-900 p-2 px-4 rounded-2xl bg-white shadow-md flex flex-col md:flex-row gap-2 items-center align-middle mb-2 font-light text-sm">
                <svg class="w-10 inline-block dark:text-neutral-600 text-neutral-600" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5"
                              d="M3 10C3 6.22876 3 4.34315 4.17157 3.17157C5.34315 2 7.22876 2 11 2H13C16.7712 2 18.6569 2 19.8284 3.17157C21 4.34315 21 6.22876 21 10V14C21 17.7712 21 19.6569 19.8284 20.8284C18.6569 22 16.7712 22 13 22H11C7.22876 22 5.34315 22 4.17157 20.8284C3 19.6569 3 17.7712 3 14V10Z"
                              fill="CurrentColor"></path>
                        <path d="M16.5189 16.5013C16.6939 16.3648 16.8526 16.2061 17.1701 15.8886L21.1275 11.9312C21.2231 11.8356 21.1793 11.6708 21.0515 11.6264C20.5844 11.4644 19.9767 11.1601 19.4083 10.5917C18.8399 10.0233 18.5356 9.41561 18.3736 8.94849C18.3292 8.82066 18.1644 8.77687 18.0688 8.87254L14.1114 12.8299C13.7939 13.1474 13.6352 13.3061 13.4987 13.4811C13.3377 13.6876 13.1996 13.9109 13.087 14.1473C12.9915 14.3476 12.9205 14.5606 12.7786 14.9865L12.5951 15.5368L12.3034 16.4118L12.0299 17.2323C11.9601 17.4419 12.0146 17.6729 12.1708 17.8292C12.3271 17.9854 12.5581 18.0399 12.7677 17.9701L13.5882 17.6966L14.4632 17.4049L15.0135 17.2214L15.0136 17.2214C15.4394 17.0795 15.6524 17.0085 15.8527 16.913C16.0891 16.8004 16.3124 16.6623 16.5189 16.5013Z"
                              fill="#1C274C"></path>
                        <path d="M22.3665 10.6922C23.2112 9.84754 23.2112 8.47812 22.3665 7.63348C21.5219 6.78884 20.1525 6.78884 19.3078 7.63348L19.1806 7.76071C19.0578 7.88348 19.0022 8.05496 19.0329 8.22586C19.0522 8.33336 19.0879 8.49053 19.153 8.67807C19.2831 9.05314 19.5288 9.54549 19.9917 10.0083C20.4545 10.4712 20.9469 10.7169 21.3219 10.847C21.5095 10.9121 21.6666 10.9478 21.7741 10.9671C21.945 10.9978 22.1165 10.9422 22.2393 10.8194L22.3665 10.6922Z"
                              fill="#1C274C"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M7.25 9C7.25 8.58579 7.58579 8.25 8 8.25H14.5C14.9142 8.25 15.25 8.58579 15.25 9C15.25 9.41421 14.9142 9.75 14.5 9.75H8C7.58579 9.75 7.25 9.41421 7.25 9ZM7.25 13C7.25 12.5858 7.58579 12.25 8 12.25H11C11.4142 12.25 11.75 12.5858 11.75 13C11.75 13.4142 11.4142 13.75 11 13.75H8C7.58579 13.75 7.25 13.4142 7.25 13ZM7.25 17C7.25 16.5858 7.58579 16.25 8 16.25H9.5C9.91421 16.25 10.25 16.5858 10.25 17C10.25 17.4142 9.91421 17.75 9.5 17.75H8C7.58579 17.75 7.25 17.4142 7.25 17Z"
                              fill="CurrentColor"></path>
                    </g>
                </svg>
                <span class="text-sm flex-1 ms-2 leading-8">
                    ویرایش آگهی
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->phone ?? 'Removed User' }}</span> - <span
                            class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->name ?? 'Removed User' }}</span>
                             با آی پی
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">
                            @if(app()->environment() == 'demo')
                                    ***.***.***.****
                                @else
                                    {{ $log->ip }}
                                @endif
                            </span>
                        </span>
                <a class="ms-auto bg-blue-100 text-blue-700 py-1 rounded-xl px-2 inline-block text-sm font-light dark:bg-blue-800 dark:text-white"
                   href="{{ route('log' , ['log' => $log]) }}" wire:navigate>جزئیات کامل</a>
                <span class="text-sm font-light text-blue-600 dark:text-blue-300 ms-auto inline-block ltr"
                      style="direction: ltr">{{ Verta($log->created_at) }}</span>
            </div>
        @endif

        @if($log->description == 'Confirm AD')
            <div class="dark:bg-slate-900 p-2 px-4 rounded-2xl bg-white shadow-md flex flex-col md:flex-row gap-2 items-center align-middle mb-2 font-light text-sm">
                <svg class="w-10 inline-block dark:text-neutral-600 text-neutral-600" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.4"
                              d="M16.19 2H7.81C4.17 2 2 4.17 2 7.81V16.18C2 19.83 4.17 22 7.81 22H16.18C19.82 22 21.99 19.83 21.99 16.19V7.81C22 4.17 19.83 2 16.19 2Z"
                              fill="currentColor"></path>
                        <path d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z"
                              fill="currentColor"></path>
                    </g>
                </svg>
                <span class="text-sm flex-1 ms-2 leading-8">
                    تایید آگهی شناسه
                    <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ json_decode($log->json)->ad_id }}</span>
                                        توسط
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->phone ?? 'Removed User' }}</span> - <span
                            class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->name ?? 'Removed User' }}</span>
                             با آی پی
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">
                            @if(app()->environment() == 'demo')
                                    ***.***.***.****
                                @else
                                    {{ $log->ip }}
                                @endif
                            </span>
                        </span>
                <span class="text-sm font-light text-blue-600 dark:text-blue-300 ms-auto inline-block ">{{ Verta($log->created_at) }}</span>
            </div>
        @endif

        @if($log->description == 'Delete AD')
            <div class="dark:bg-slate-900 p-2 px-4 rounded-2xl bg-white shadow-md flex flex-col md:flex-row gap-2 items-center align-middle mb-2 font-light text-sm">
                <svg class="w-10 inline-block dark:text-neutral-600 text-neutral-600" viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path opacity="0.5"
                              d="M3.03414 8.89004C2.5536 5.68645 2.31333 4.08466 3.21098 3.04233C4.10862 2 5.72833 2 8.96776 2H15.0335C18.2729 2 19.8927 2 20.7903 3.04233C21.6879 4.08466 21.4477 5.68646 20.9671 8.89004L19.7671 16.89C19.4015 19.3276 19.2187 20.5464 18.3747 21.2732C17.5308 22 16.2984 22 13.8335 22H10.1678C7.70289 22 6.47046 22 5.62653 21.2732C4.7826 20.5464 4.59978 19.3276 4.23414 16.89L3.03414 8.89004Z"
                              fill="currentColor"></path>
                        <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M3.51725 12.1152L3.22723 10.1817L5.07161 8.13244L3.68916 6.75H2.72952C2.66003 6.18322 2.61535 5.68747 2.60645 5.25H21.3935C21.3846 5.68747 21.3399 6.18322 21.2704 6.75H20.3105L18.928 8.13244L20.7727 10.182L20.4828 12.1148L18.8824 13.8219L20.0513 14.9909L19.7746 16.8355L17.8559 14.9168L15.9791 16.9187L17.3105 18.25H19.556C19.4582 18.8397 19.3611 19.3331 19.242 19.75H4.75791C4.63884 19.3331 4.54177 18.8397 4.44393 18.25H6.68916L8.02051 16.9187L6.14373 14.9168L4.22526 16.8352L3.94856 14.9906L5.11729 13.8219L3.51725 12.1152ZM6.07644 7.01596L5.81048 6.75H6.3158L6.07644 7.01596ZM7.13857 8.07809L8.33385 6.75H9.68916L10.9392 8L8.99982 9.93934L7.13857 8.07809ZM11.9998 6.93934L11.8105 6.75H12.1892L11.9998 6.93934ZM13.0605 8L14.3105 6.75H15.6658L16.8611 8.07809L14.9998 9.93934L13.0605 8ZM17.9232 7.01596L17.6838 6.75H18.1892L17.9232 7.01596ZM16.0605 11L17.8659 9.19457L19.4815 10.9896L17.8211 12.7607L16.0605 11ZM14.9998 12.0607L16.7947 13.8555L14.9179 15.8574L13.0605 14L14.9998 12.0607ZM11.9998 15.0607L13.8915 16.9523L12.6749 18.25H11.3247L10.1082 16.9523L11.9998 15.0607ZM15.1892 18.25H14.731L14.9527 18.0135L15.1892 18.25ZM9.04696 18.0135L9.26865 18.25H8.81048L9.04696 18.0135ZM10.9392 14L9.08172 15.8574L7.20494 13.8555L8.99982 12.0607L10.9392 14ZM7.93916 11L6.1785 12.7607L4.51817 10.9896L6.13373 9.19457L7.93916 11ZM11.9998 12.9393L10.0605 11L11.9998 9.06066L13.9392 11L11.9998 12.9393Z"
                              fill="currentColor"></path>
                    </g>
                </svg>
                <span class="text-sm flex-1 ms-2 leading-8">
                    حذف آگهی
                    <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ json_decode($log->json)->title }}</span>
                                        توسط
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->phone ?? 'Removed User' }}</span> - <span
                            class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">{{ $log->user->name ?? 'Removed User' }}</span>
                             با آی پی
                            <span class="bg-slate-100 dark:bg-slate-700 px-3 py-1 rounded-md">
                            @if(app()->environment() == 'demo')
                                    ***.***.***.****
                                @else
                                    {{ $log->ip }}
                                @endif
                            </span>
                        </span>
                <a class="ms-auto bg-blue-100 text-blue-700 py-1 rounded-xl px-2 inline-block text-sm font-light dark:bg-blue-800 dark:text-white"
                   href="{{ route('log' , ['log' => $log]) }}" wire:navigate>جزئیات کامل</a>
                <span class="text-sm font-light text-blue-600 dark:text-blue-300 ms-auto inline-block ">{{ Verta($log->created_at) }}</span>
            </div>
        @endif



        {{--

        @if($log->description == 'New AD')
            ثبت آگهی
        @endif

        @if($log->description == 'Reject AD')
            رد آگهی
        @endif

        @if($log->description == 'Update AD')
            ویرایش آگهی
        @endif
        --}}
    @endforeach
    {{ $logs->links() }}
@endsection

{{--

                             @if($notification->subject == 'login' || $notification->subject == 'security' )
                                <svg class="w-10 inline-block dark:text-neutral-600 text-neutral-600" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path opacity="0.4" d="M20.9099 11.12C20.9099 16.01 17.3599 20.59 12.5099 21.93C12.1799 22.02 11.8198 22.02 11.4898 21.93C6.63984 20.59 3.08984 16.01 3.08984 11.12V6.73006C3.08984 5.91006 3.70986 4.98007 4.47986 4.67007L10.0498 2.39007C11.2998 1.88007 12.7098 1.88007 13.9598 2.39007L19.5298 4.67007C20.2898 4.98007 20.9199 5.91006 20.9199 6.73006L20.9099 11.12Z" fill="currentColor"></path> <path d="M14.5 10.5C14.5 9.12 13.38 8 12 8C10.62 8 9.5 9.12 9.5 10.5C9.5 11.62 10.24 12.55 11.25 12.87V15.5C11.25 15.91 11.59 16.25 12 16.25C12.41 16.25 12.75 15.91 12.75 15.5V12.87C13.76 12.55 14.5 11.62 14.5 10.5Z" fill="currentColor"></path> </g></svg>
                            @endif
                            @if($notification->subject == 'confirm_ad')
                                <svg class="w-10 inline-block dark:text-neutral-600 text-neutral-600" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path opacity="0.4" d="M16.19 2H7.81C4.17 2 2 4.17 2 7.81V16.18C2 19.83 4.17 22 7.81 22H16.18C19.82 22 21.99 19.83 21.99 16.19V7.81C22 4.17 19.83 2 16.19 2Z" fill="#0b932d"></path> <path d="M10.5795 15.5801C10.3795 15.5801 10.1895 15.5001 10.0495 15.3601L7.21945 12.5301C6.92945 12.2401 6.92945 11.7601 7.21945 11.4701C7.50945 11.1801 7.98945 11.1801 8.27945 11.4701L10.5795 13.7701L15.7195 8.6301C16.0095 8.3401 16.4895 8.3401 16.7795 8.6301C17.0695 8.9201 17.0695 9.4001 16.7795 9.6901L11.1095 15.3601C10.9695 15.5001 10.7795 15.5801 10.5795 15.5801Z" fill="#0b932d"></path> </g></svg>
                            @endif
                            @if($notification->subject == 'reject_ad')
                                <svg class="w-10 inline-block dark:text-neutral-600 text-neutral-600" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path opacity="0.5" d="M12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22Z" fill="currentColor"></path> <path d="M8.96967 8.96967C9.26256 8.67678 9.73744 8.67678 10.0303 8.96967L12 10.9394L13.9697 8.96969C14.2626 8.6768 14.7374 8.6768 15.0303 8.96969C15.3232 9.26258 15.3232 9.73746 15.0303 10.0303L13.0607 12L15.0303 13.9697C15.3232 14.2625 15.3232 14.7374 15.0303 15.0303C14.7374 15.3232 14.2625 15.3232 13.9696 15.0303L12 13.0607L10.0304 15.0303C9.73746 15.3232 9.26258 15.3232 8.96969 15.0303C8.6768 14.7374 8.6768 14.2626 8.96969 13.9697L10.9394 12L8.96967 10.0303C8.67678 9.73744 8.67678 9.26256 8.96967 8.96967Z" fill="currentColor"></path> </g></svg>
                            @endif
                            <span class="text-sm flex-1 ms-2">{{ $notification->data }}</span> <span class="text-sm font-light text-blue-600 dark:text-blue-300 ms-auto inline-block">{{ Verta($notification->created_at)->formatDifference() }}</span>

 --}}