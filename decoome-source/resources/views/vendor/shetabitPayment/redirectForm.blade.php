@extends('layout')
@section('dashboard_content')
    <div class="container pt-16 mx-auto">
        <svg class="w-32 animate-spin text-green-500 mx-auto block" viewBox="0 0 24 24" fill="none"
             xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <path d="M12 22C17.5228 22 22 17.5228 22 12H19C19 15.866 15.866 19 12 19V22Z"
                      fill="CurrentColor"></path>
                <path d="M2 12C2 6.47715 6.47715 2 12 2V5C8.13401 5 5 8.13401 5 12H2Z" fill="CurrentColor"></path>
            </g>
        </svg>
        <form class="text-center mt-2" method="{{ $method }}" action="{{ $action }}">
            <p class="mb-8">در حال انتقال به درگاه پرداخت ...</p>
            <p>
                اگر تا
                <span id="countdown">10</span>
                ثانیه دیگر، به درگاه پرداخت هدایت نشدید کلیک کنید
            </p>

            @foreach($inputs as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <button id="submit" type="submit"
                    class="px-3 py-2 me-2 ms-auto text-white w-full bg-blue-500 dark:bg-blue-800 rounded-lg mt-8">ورود
                به درگاه پرداخت
            </button>
        </form>
        <script>
            var seconds = 10;

            function submitForm() {
                setTimeout(function () {
                    document.querySelector('#submit').click();
                }, 4000);
            }

            function countdown() {
                seconds = seconds - 1;
                if (seconds <= 0) {
                } else {
                    document.getElementById("countdown").innerHTML = seconds;
                    window.setTimeout("countdown()", 1000);
                }
            }

            countdown();
            submitForm();
        </script>
    </div>
@endsection