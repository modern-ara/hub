<div class="bg-white rounded-2xl p-4 dark:bg-gray-900 container mx-auto">
    <div class="flex flex-col gap-2"
         x-data="{shop_id:'{{ auth()->user()->shop()->first()->slug ?? old('shopID') ?? null }}' }">
        <div class="w-full form-control mb-4">
            <label class="label">
                <span class="label-text dark:text-white">@text('ui.shop_name')</span>
            </label>
            <input wire:model="shopName" name="shopName"
                   type="text"
                   placeholder="@text('ui.shop_name')"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                   required
                   autocomplete="off"/>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label">
                <span class="label-text dark:text-white">@text('ui.shopID')</span>
                <span class="text-sm text-neutral-500">
                            بدون فاصله وارد نمایید
                        </span>
            </label>

            <input wire:model="shopID" name="shopID"
                   type="text"
                   placeholder="@text('ui.shopID')"
                   class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                   required
                   autocomplete="off"/>
        </div>

        <div x-show="shop_id !== ''"
             class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white"
             style="direction: ltr">
            @text('ui.your_shopID_will')
            <br>
            https://
            {{ $_SERVER['SERVER_NAME'] }} / store / <span class="font-medium" x-text="shop_id"></span>
        </div>

        <div class="w-full form-control mb-4">
            <label class="label">
                <span class="label-text dark:text-white">@lang('user.biography')</span>
            </label>
            <textarea style="min-height: 150px" wire:model="shopBiography" name="shopBiography"
                      type="text"
                      placeholder="@text('user.biography_is_optional')"
                      class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200"
                      required
                      autocomplete="off"/>{{ auth()->user()->shop()->first()->description ?? old('shopBiography') ?? null }}</textarea>
        </div>
    </div>

    @if($shop)
        <div class="flex flex-col md:flex-row gap-2">
            <button class="text-white w-full rounded-lg py-4 bg-blue-500"
                    wire:click="updateShop()">
                ویرایش فروشگاه
                <svg class="inline-block size-6 ms-2" fill="CurrentColor" height="200px" width="200px" version="1.1"
                     xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24" xml:space="preserve"><g
                        id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <g id="active">
                            <path d="M8.6,20.1l-7.8-8l1.4-1.4l6.4,6.5L21.8,3.9l1.4,1.4L8.6,20.1z"></path>
                        </g>
                    </g></svg>
            </button>

            <a class="text-white w-full rounded-lg py-4 bg-blue-500 text-center"
               href="{{route('view_shop' , ['shop' => $shop->slug])}}" target="_blank">
                مشاهده فروشگاه
                <svg class="inline-block size-6 ms-2" fill="CurrentColor" height="200px" width="200px" version="1.1"
                     xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24" xml:space="preserve"><g
                        id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <g id="active">
                            <path d="M8.6,20.1l-7.8-8l1.4-1.4l6.4,6.5L21.8,3.9l1.4,1.4L8.6,20.1z"></path>
                        </g>
                    </g></svg>
            </a>

        </div>

    @else

        <button class="text-white w-full rounded-lg py-4 bg-blue-500"
                wire:click="createShop()">
            فعال سازی فروشگاه
            <svg class="inline-block size-6 ms-2" fill="CurrentColor" height="200px" width="200px" version="1.1"
                 xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 24 24" xml:space="preserve"><g
                    id="SVGRepo_bgCarrier" stroke-width="0"></g>
                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                <g id="SVGRepo_iconCarrier">
                    <g id="active">
                        <path d="M8.6,20.1l-7.8-8l1.4-1.4l6.4,6.5L21.8,3.9l1.4,1.4L8.6,20.1z"></path>
                    </g>
                </g></svg>
        </button>
    @endif
</div>