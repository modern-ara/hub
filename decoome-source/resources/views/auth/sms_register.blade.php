@extends('layout')
@section('dashboard_content')
    <div
        class=" mt-14 mx-auto block p-6 rounded-2xl dark:bg-slate-900 bg-white max-w-sm animate__slideInDown animate__animated">

        <svg class="w-1/2 mx-auto" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path opacity="0.6"
                  d="M15 2H14C11.1716 2 9.75736 2 8.87868 2.87868C8 3.75736 8 5.17157 8 8V16C8 18.8284 8 20.2426 8.87868 21.1213C9.75736 22 11.1716 22 14 22H15C17.8284 22 19.2426 22 20.1213 21.1213C21 20.2426 21 18.8284 21 16V8C21 5.17157 21 3.75736 20.1213 2.87868C19.2426 2 17.8284 2 15 2Z"
                  fill="#1C274C"/>
            <path opacity="0.4"
                  d="M8 8C8 6.46249 8 5.34287 8.14114 4.5H8C5.64298 4.5 4.46447 4.5 3.73223 5.23223C3 5.96447 3 7.14298 3 9.5V14.5C3 16.857 3 18.0355 3.73223 18.7678C4.46447 19.5 5.64298 19.5 8 19.5H8.14114C8 18.6571 8 17.5375 8 16V12.75V11.25V8Z"
                  fill="#1C274C"/>
            <path fill-rule="evenodd" clip-rule="evenodd"
                  d="M14.5303 11.4697C14.8232 11.7626 14.8232 12.2374 14.5303 12.5303L12.5303 14.5303C12.2374 14.8232 11.7626 14.8232 11.4697 14.5303C11.1768 14.2374 11.1768 13.7626 11.4697 13.4697L12.1893 12.75L5 12.75C4.58579 12.75 4.25 12.4142 4.25 12C4.25 11.5858 4.58579 11.25 5 11.25L12.1893 11.25L11.4697 10.5303C11.1768 10.2374 11.1768 9.76256 11.4697 9.46967C11.7626 9.17678 12.2374 9.17678 12.5303 9.46967L14.5303 11.4697Z"
                  fill="#1C274C"/>
        </svg>

        <hr class="my-3">
        <form method="POST" action="{{ route('users.register' , ['backURL' => request()->get('backURL')]) }}">
            @csrf
            <div class="form-group mb-4">
                <label for="full_name"
                       class=" dark:text-white form-label inline-block mb-2 text-neutral-700">@lang('user.full_name')</label>

                <input id="full_name" name="full_name" value="{{ old('full_name') }}" required autofocus class="block w-full px-3 py-1.5 text-base font-normal text-neutral-700 bg-white bg-clip-padding border border-solid border-gray-300 dark:border-slate-700 rounded transition ease-in-out m-0
          focus:text-neutral-700 focus:bg-white focus:border-blue-600 focus:outline-none text-center tracking-wider dark:bg-slate-900 dark:text-white"
                       placeholder="@lang('user.full_name')">
            </div>

            <div @class([
                        'form-group mb-4',
                        'hidden' => request()->get('ref'),
                        'hidden' => !\App\Helpers\Configs::get('Rewards_module' , 0),
                        'hidden' => 1
                        ])>
                <label for="full_name"
                       class=" dark:text-white form-label inline-block mb-2 text-neutral-700 text-sm">@lang('ui.refer_code')</label>
                <input id="ref" name="ref" value="{{ request()->get('ref') ?? old('ref') }}" class="block w-full px-3 py-1.5 text-neutral-700 bg-white bg-clip-padding border border-solid border-gray-300 dark:border-slate-700 rounded transition ease-in-out m-0
          focus:text-neutral-700 focus:bg-white focus:border-blue-600 focus:outline-none text-center tracking-wider dark:bg-slate-900 dark:text-white text-sm placeholder:text-sm placeholder:opacity-50 font-light"
                       placeholder="@lang('ui.refer_code')">
            </div>

            @error('password')
            <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
            @enderror
            <button type="submit" class="
        px-6
        py-2.5
        bg-blue-500
        dark:bg-blue-800
        text-white
        font-medium
        leading-tight
        uppercase
        rounded-lg
        shadow-md
        w-full
        hover:bg-blue-800 hover:shadow-lg
        focus:bg-blue-800 focus:shadow-lg focus:outline-none focus:ring-0
        active:bg-blue-800 active:shadow-lg
        transition
        duration-150
        ease-in-out">
                @lang('ui.register')
            </button>
        </form>
    </div>
    <script>
        document.querySelector('#side_login').classList.add('bg-slate-200', 'dark:bg-gray-800');
        document.querySelector('#side_login').classList.remove('hover:bg-slate-200', 'dark:hover:bg-gray-800');
        document.querySelector('#side_login svg').classList.remove('text-[#6574b3]');
    </script>
@endsection