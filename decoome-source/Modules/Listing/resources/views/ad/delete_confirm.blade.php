@extends('layout')
@section('dashboard_content')

    <script>
        document.querySelector('#side_adslist').classList.add('bg-slate-200', 'dark:bg-gray-800');
        document.querySelector('#side_adslist').classList.remove('hover:bg-slate-200', 'dark:hover:bg-gray-800');
        document.querySelector('#side_adslist svg').classList.remove('text-[#6574b3]');
    </script>

    <div class="bg-white p-5 dark:bg-gray-900 w-full rounded-2xl dark:text-white text-center container mx-auto">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="#F84F54"
             class="w-32 h-32 block mx-auto text-neutral-400">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M12 9v3.75m0-10.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286zm0 13.036h.008v.008H12v-.008z"/>
        </svg>
        <div class=" text-dange m-3">
            پس از تایید شما آگهی حذف خواهد گردید
            <br>
            آیا از حذف آگهی " <span class="text-rose-500 font-bold">{{ $ad->title }}</span> " اطمینان کافی دارید ؟
        </div>
        <form method="POST">
            @csrf
            <input type="submit" value="@lang('ads.delete_ad')" class=" text-white bg-rose-500 dark:bg-rose-800 p-3 px-5 rounded">
        </form>
    </div>
@endsection