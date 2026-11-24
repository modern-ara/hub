@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>تنظیمات وب اپ ( PWA )</h2>
        <hr class="my-2">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf
            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">نام کوتاه وب اپ ( نام ویجت در صفحه اصلی )</span></label>
                <input name="pwa_short_name"
                       value="{{ App\Helpers\Configs::get('pwa_short_name' , \App\Helpers\Configs::get('site_name')) }}"
                       type="text"
                       placeholder="pwa_short_name"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>

            <div class="w-full form-control mb-4">
                <label class="label"><span
                            class="dark:text-white label-text">نام کامل وب اپ ( بسته به نوع مروگر ممکن است در صفحه لودینگ یا بخش‌های مختلف نشان داده شود )</span></label>
                <input name="pwa_full_name"
                       value="{{ App\Helpers\Configs::get('pwa_full_name' , \App\Helpers\Configs::get('site_name')) }}"
                       type="text"
                       placeholder="pwa_full_name"
                       class="w-full bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 rounded-lg placeholder:text-xs h-12 border-slate-200">
            </div>


            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection