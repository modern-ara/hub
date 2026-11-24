@extends('layout')
@section('dashboard_content')
    <div
        class="bg-white p-5 dark:bg-slate-900 dark:text-white rounded-2xl text-center animate__fadeInDown animate__animated animate__faster container mx-auto">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
             class="w-28 h-28 block mx-auto text-neutral-400">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"></path>
        </svg>
        <hr>
        <div class=" text-danger m-3 font-medium">
            @lang('auth.logout_confirmation_message', ['phone' => request()->user()->phone])
            <br>
            @lang('auth.sms_verification_required') @lang('ui.are_you_sure')
        </div>
        <div class="dark:text-white">
            <form class=" " action="{{ route('logout') }}" method="POST">
                @csrf
                <button
                    class=" mt-2 dark:bg-rose-800 py-3 rounded-lg px-16 text-center text-white bg-rose-500 animate__flash animate__animated animate__delay-1s">
                    @lang('auth.confirm_logout')
                </button>
            </form>
        </div>
    </div>
@endsection
