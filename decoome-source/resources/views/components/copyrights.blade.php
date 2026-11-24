@if(\App\Helpers\Configs::get('copyright_text'))
    <hr class="mt-8 mb-4 dark:border-slate-700 border-slate-300 w-full mx-auto container">
    <div class="copyright_text text-sm p-2 my-4 text-center font-light">
        {{ \App\Helpers\Configs::get('copyright_text' , null) }}
    </div>
@endif
