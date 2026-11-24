<div class="mx-auto container bg-white dark:bg-slate-900 p-4 rounded-2xl">
    <h2 class="text-center font-semibold text-lg text-blue-500 mb-4">@lang('wallet.redeem_giftCode')</h2>
    <svg class="size-24 mx-auto" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="#059429">
        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
        <g id="SVGRepo_iconCarrier">
            <path opacity="0.5" d="M22 12H2" stroke="#ee1b1b" stroke-width="1.5" stroke-linecap="round"></path>
            <path opacity="0.5" d="M12 2V22" stroke="#ee1b1b" stroke-width="1.5" stroke-linecap="round"></path>
            <path d="M13 12C13 14.2091 14.7909 16 17 16" stroke="#ee1b1b" stroke-width="1.5"
                  stroke-linecap="round"></path>
            <path d="M11 12C11 14.2091 9.20914 16 7 16" stroke="#ee1b1b" stroke-width="1.5"
                  stroke-linecap="round"></path>
            <path
                d="M12 10.0352C12 8.54529 13.014 7.24659 14.4594 6.88524C16.0631 6.48431 17.5158 7.93697 17.1148 9.5407C16.7535 10.9861 15.4548 12.0001 13.9649 12.0001H12V10.0352Z"
                stroke="#ee1b1b" stroke-width="1.5"></path>
            <path
                d="M12.0001 10.0352C12.0001 8.54529 10.9861 7.24659 9.5407 6.88524C7.93698 6.48431 6.48431 7.93697 6.88524 9.5407C7.24659 10.9861 8.54529 12.0001 10.0352 12.0001H12.0001V10.0352Z"
                stroke="#ee1b1b" stroke-width="1.5"></path>
            <path
                d="M2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2C16.714 2 19.0711 2 20.5355 3.46447C22 4.92893 22 7.28595 22 12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12Z"
                stroke="#ee1b1b" stroke-width="1.5"></path>
        </g>
    </svg>
    <p class="text-center my-4 font-medium text-sm">@lang('wallet.gift_card_message')</p>
    <input required wire:model="giftCode" type="text"
           placeholder="@lang('wallet.giftCode')" maxlength="50"
           oninput="if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);this.value = fixNumbers(this.value)"
           class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200 text-blue-500 text-center font-semibold">

    <button wire:click="redeem()" wire:loading.class="animate-pulse"
            class="group relative z-0 h-12 overflow-hidden overflow-x-hidden rounded-md bg-blue-500 px-8 py-2 text-neutral-50 block mt-4 w-full">
        <span class="relative z-10">
            @lang('ui.apply')
        </span><span class="absolute inset-0 overflow-hidden rounded-md"><span
                class="absolute left-0 aspect-square w-full origin-center translate-x-full rounded-full bg-blue-500 transition-all duration-500 group-hover:-translate-x-0 group-hover:scale-150"></span></span>
    </button>
</div>
