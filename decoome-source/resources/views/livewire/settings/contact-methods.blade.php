<div>
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <div class="flex-row flex gap-4 items-center">
            <a href="{{ route('tools.index') }}"
               class="inline-block bg-slate-100 p-2 rounded-full dark:bg-gray-800 text-neutral-500"
               wire:navigate>
                <svg class="size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path d="M5 12H19M19 12L13 6M19 12L13 18" stroke="CurrentColor" stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"></path>
                    </g>
                </svg>
            </a>
            <h2>@lang('ui.contact_methods')</h2>
        </div>
        <hr class="my-4 border-slate-500">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf

            <div class="w-full form-control mb-4">
                <label class="label"><span class="dark:text-white label-text">@lang('ui.whatsapp')</span></label>
                <select id="contactMethod_whatsapp" name="contactMethod_whatsapp"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('contactMethod_whatsapp' , '0') == '0') selected
                            @endif value="0">
                        @lang('ui.inactive')
                    </option>
                    <option @if(\App\Helpers\Configs::get('contactMethod_whatsapp' , '0') == '1') selected
                            @endif value="1">
                        @lang('ui.active')
                    </option>

                </select>
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                        class="dark:text-white label-text">@lang('ui.whatsapp_default_message')</span></label>
                <input id="whatsapp_message" name="whatsapp_message"
                       value="{{ \App\Helpers\Configs::get('whatsapp_message', __('messages.Hello,_I_called_about_the_ad_you_posted'))}}"
                       type="text"
                       class="w-full bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                       autocomplete="off">
            </div>

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
</div>
