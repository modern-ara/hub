@extends('layout')
@section('dashboard_content')
    <div class=" mt-14 mx-auto block p-6 rounded-2xl dark:bg-slate-900 bg-white max-w-sm animate__slideInDown animate__animated">
        <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-1/2 mx-auto">
            <path d="M19.5 8C20.8807 8 22 6.88071 22 5.5C22 4.11929 20.8807 3 19.5 3C18.1193 3 17 4.11929 17 5.5C17 6.88071 18.1193 8 19.5 8Z"
                  fill=""/>
            <path d="M19.5 8C20.8807 8 22 6.88071 22 5.5C22 4.11929 20.8807 3 19.5 3C18.1193 3 17 4.11929 17 5.5C17 6.88071 18.1193 8 19.5 8Z"
                  fill="#C1C0C5"/>
            <path opacity="0.4"
                  d="M20.72 9.30977C21.35 9.10977 22 9.59978 22 10.2698V15.5098C22 19.0098 20 20.5098 17 20.5098H7C4 20.5098 2 19.0098 2 15.5098V8.50977C2 5.00977 4 3.50977 7 3.50977H14.61C15.26 3.50977 15.7 4.10978 15.58 4.73978C15.46 5.32978 15.48 5.95977 15.66 6.60977C16.03 7.94977 17.12 9.01977 18.46 9.36977C19.25 9.56977 20.02 9.52977 20.72 9.30977Z"
                  fill="#C1C0C5"/>
            <path d="M12.0008 12.8698C11.1608 12.8698 10.3108 12.6098 9.66076 12.0798L6.53075 9.57978C6.21075 9.31978 6.15076 8.84978 6.41076 8.52978C6.67076 8.20978 7.14075 8.14978 7.46075 8.40978L10.5908 10.9098C11.3508 11.5198 12.6407 11.5198 13.4007 10.9098L14.5807 9.96978C14.9007 9.70978 15.3808 9.75977 15.6308 10.0898C15.8908 10.4098 15.8408 10.8898 15.5108 11.1398L14.3307 12.0798C13.6907 12.6098 12.8408 12.8698 12.0008 12.8698Z"
                  fill="#F84F54"/>
        </svg>
        <hr class="my-3">

        @if(app()->environment() == 'demo' || env('APP_ENV') == 'development')
            <div class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                @lang('auth.demo_code_note')
            </div>
        @endif

        <form method="POST" action="{{ route('users.verify' , ['backURL' => request()->get('backURL')]) }}">
            @csrf
            <div class="form-group mb-4">
                <label for="activecode" class=" dark:text-white form-label inline-block mb-2 text-neutral-700">@lang('auth.code_sent_to_mobile')</label>
                <input id="activecode" maxlength="6" type="tel" name="activecode"
                       value="{{ (app()->environment() == 'demo') ? '123456' : old('activecode') }}"
                       required autofocus
                       class="block w-full px-3 py-1.5 text-base font-normal text-neutral-700 bg-white bg-clip-padding border border-solid border-gray-300 dark:border-slate-700 rounded transition ease-in-out m-0
  focus:text-neutral-700 focus:bg-white focus:border-blue-600 focus:outline-none text-center tracking-wider dark:bg-gray-800 dark:text-white"
                       placeholder="@lang('auth.verification_code')">
            </div>

            @error('password')
            <span class="invalid-feedback" role="alert">
  <strong>{{ $message }}</strong>
 </span>
            @enderror
            <button id="submit" type="submit"
                    class="px-6 py-2.5 bg-blue-500 text-white font-medium leading-tight uppercase rounded-lg shadow-md hover:bg-blue-800 hover:shadow-lg focus:bg-blue-800 focus:shadow-lg focus:outline-none focus:ring-0 active:bg-blue-800 active:shadow-lg w-full transition duration-150 ease-in-out">
                @lang('ui.login')
            </button>

            <div>
                <svg id="loading_animation" class="size-6 mt-2 block mx-auto animate-spin hidden opacity-50"
                     version="1.1"
                     xmlns="http://www.w3.org/2000/svg"
                     xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 512 512" xml:space="preserve"
                     fill="CurrentColor" stroke="CurrentColor"><g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <style type="text/css"> .st0 {
                                fill: CurrentColor;
                            } </style>
                        <g>
                            <rect x="233.929" class="st0" width="44.143" height="124.116"></rect>
                            <rect x="233.929" y="387.884" class="st0" width="44.143" height="124.116"></rect>
                            <polygon class="st0"
                                     points="59.376,90.589 147.143,178.349 178.357,147.152 90.59,59.384 "></polygon>
                            <polygon class="st0"
                                     points="333.662,364.858 421.411,452.625 452.626,421.411 364.858,333.652 "></polygon>
                            <rect y="233.937" class="st0" width="124.126" height="44.126"></rect>
                            <rect x="387.875" y="233.937" class="st0" width="124.125" height="44.134"></rect>
                            <rect x="96.816" y="331.082"
                                  transform="matrix(-0.7071 -0.7071 0.7071 -0.7071 -75.0574 755.1976)" class="st0"
                                  width="44.118" height="124.122"></rect>
                            <polygon class="st0"
                                     points="452.626,90.598 421.429,59.384 333.662,147.152 364.875,178.357 "></polygon>
                        </g>
                    </g></svg>
            </div>

            <div class="text-center mx-auto mt-4 text-neutral-500 text-xs">@lang('auth.resend_code_in')<span id="time">02:00</span>
            </div>
        </form>
    </div>

    <script>
        function startTimer(duration, display) {
            var timer = duration, minutes, seconds;
            setInterval(function () {
                minutes = parseInt(timer / 60, 10);
                seconds = parseInt(timer % 60, 10);

                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;

                display.textContent = minutes + ":" + seconds;

                if (--timer < 0) {
                    timer = duration;
                }
            }, 1000);
        }

        window.onload = function () {
            display = document.querySelector('#time');
            startTimer(120, display);
        };
    </script>

    <script>
        document.querySelector('#activecode').onkeyup = function () {
            if (document.querySelector('#activecode').value.length == 6) {
                document.querySelector('#submit').click();
                setTimeout(function (){
                    document.querySelector('#submit').classList.add('hidden');
                    document.querySelector('#loading_animation').classList.remove('hidden');
                },100);
            }
        }
    </script>
@endsection