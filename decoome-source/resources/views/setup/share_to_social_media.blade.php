@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <h2>
            انتشار آگهی در شبکه های اجتماعی
        </h2>
        <hr class="my-2">
        <form enctype="multipart/form-data" action="{{ route('update_configs') }}" method="post"
              x-data="{
                  share_ad_in_social_networls: @js((string) (\App\Helpers\Configs::get('share_ad_in_social_networls', '0') ?? '0')),
                  share_in_bale: @js((string) (\App\Helpers\Configs::get('share_in_bale', '0') ?? '0')),
                  share_in_eitaa: @js((string) (\App\Helpers\Configs::get('share_in_eitaa', '0') ?? '0')),
                  share_in_rubika: @js((string) (\App\Helpers\Configs::get('share_in_rubika', '0') ?? '0')),
                  share_in_telegram: @js((string) (\App\Helpers\Configs::get('share_in_telegram', '0') ?? '0')),
                  telegram_cloudflare_worker_enabled: @js((string) (\App\Helpers\Configs::get('telegram_cloudflare_worker_enabled', '0') ?? '0')),
                  share_in_splus: @js((string) (\App\Helpers\Configs::get('share_in_splus', '0') ?? '0')),
                  include_phone_number_in_social_media_text: @js((string) (\App\Helpers\Configs::get('include_phone_number_in_social_media_text', '0') ?? '0'))
              }">
            @csrf
            <div
                class="flex flex-col md:flex-row gap-2 md:gap-4 mb-4">
                <div class="w-full form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">انتشار  آگهی ها در شبکه های اجتماعی</span></label>
                    <select name="share_ad_in_social_networls"
                            x-model="share_ad_in_social_networls"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(!\App\Helpers\Configs::get('share_ad_in_social_networls' , '0')) selected
                                @endif value="0">
                            غیر
                            فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('share_ad_in_social_networls' , '0')) selected
                                @endif value="1">
                            فعال
                        </option>
                    </select>
                </div>

                <div class="w-full form-control">
                    <label class="label"><span
                            class="dark:text-white label-text">انتشار خودکار آگهی ها پس از انتشار در شبکه های اجتماعی</span></label>
                    <select name="auto_share_ad_in_social_networls"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(!\App\Helpers\Configs::get('auto_share_ad_in_social_networls' , '0')) selected
                                @endif value="0">
                            غیر
                            فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('auto_share_ad_in_social_networls' , '0')) selected
                                @endif value="1">
                            فعال
                        </option>
                    </select>
                </div>


            </div>
            <div x-show="share_ad_in_social_networls == '1'">
                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">انتشار آگهی ها در بله</span></label>
                    <select name="share_in_bale"
                            x-model="share_in_bale"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('share_in_bale' , false) == false) selected
                                @endif value="0">
                            غیر
                            فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('share_in_bale' , false) != false) selected
                                @endif value="1">
                            فعال
                        </option>
                    </select>
                </div>

                <div x-show="share_in_bale == '1'"
                     class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                    توضیحات : از طریق ربات @botfather یک ربات ایجاد کنید و ربات ایجاد شده را در کانال خود عضو کرده و
                    مدیر کنید.
                    <br>
                    توجه : با توجه به محدودیت های پیام رسان بله ، امکان دکمه شیشه ای برای آگهی های دارای بیش از یک تصویر
                    وجود ندارد
                    و لینک آگهی بجای دکمه شیشه ای در آگهی
                    های دارای چند تصویر درج خواهد شد.
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_bale == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            توکن ربات بله
                        </span></label>
                    <input name="bale_bot_api_key"
                           value="{{ \App\Helpers\Configs::get('bale_bot_api_key' , '#')}}" type="text"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_bale == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            آی دی کانال بله بدون @
                        </span></label>
                    <input name="bale_channel_id"
                           value="{{ \App\Helpers\Configs::get('bale_channel_id' , '#')}}" type="text"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                </div>

                <hr class="my-6 border-0 h-px bg-slate-400 dark:bg-slate-500">

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">انتشار آگهی ها در ایتا</span></label>
                    <select name="share_in_eitaa"
                            x-model="share_in_eitaa"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('share_in_eitaa' , false) == false) selected
                                @endif value="0">
                            غیر
                            فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('share_in_eitaa' , false) != false) selected
                                @endif value="1">
                            فعال
                        </option>
                    </select>
                </div>

                <div x-show="share_in_eitaa == '1'"
                     class="bg-slate-100/30 dark:bg-gray-800/30 p-3 rounded-lg text-sm font-light my-2 block text-neutral-600 dark:text-slate-300">
                    <p class="font-medium text-neutral-800 dark:text-white">آموزش راه‌اندازی اتصال به ایتا</p>
                    <ol class="list-decimal list-inside mt-2 space-y-1">
                        <li>ابتدا یک کانال در ایتا ایجاد کنید.</li>
                        <li>به سایت <a href="https://eitaayar.ir/" target="_blank" rel="noopener noreferrer"
                                       class="text-blue-600 hover:underline dark:text-blue-400">ایتا‌یار</a> مراجعه
                            کنید.
                        </li>
                        <li>از منوی سمت راست، گزینه «برنامه‌ها» و سپس «ایجاد برنامه جدید» را انتخاب کنید.</li>
                        <li>اطلاعات موردنیاز را تکمیل کرده و برنامه را ایجاد کنید.</li>
                        <li>در منوی سمت راست API را انتخاب کنید و توکن نمایش داده شده را کپی کنید.</li>
                        <li>دوباره از منوی سمت راست سایت، گزینه «کانال‌ها» را انتخاب کرده و کانال ایجادشده را اضافه
                            کنید.
                        </li>
                        <li>وارد بخش مدیریت کانال و سپس فهرست اعضا شوید، شناسه <span dir="ltr">sender</span> را جست‌وجو
                            کرده و آن را به کانال اضافه کنید؛ سپس دسترسی‌های موردنیاز را برای آن فعال کنید.
                        </li>
                    </ol>
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_eitaa == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            توکن ربات ایتا
                        </span></label>
                    <input name="eitaa_bot_api_key"
                           value="{{ \App\Helpers\Configs::get('eitaa_bot_api_key' , '#')}}" type="text"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_eitaa == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            آی دی کانال ایتا بدون @
                        </span></label>
                    <input name="eitaa_channel_id"
                           value="{{ \App\Helpers\Configs::get('eitaa_channel_id' , '#')}}" type="text"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                </div>

                <hr class="my-6 border-0 h-px bg-slate-400 dark:bg-slate-500">

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">انتشار آگهی ها در روبیکا</span></label>
                    <select name="share_in_rubika"
                            x-model="share_in_rubika"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('share_in_rubika' , false) == false) selected
                                @endif value="0">
                            غیر
                            فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('share_in_rubika' , false) != false) selected
                                @endif value="1">
                            فعال
                        </option>
                    </select>
                </div>

                <div x-show="share_in_rubika == '1'"
                     class="bg-slate-100/30 dark:bg-gray-800/30 p-3 rounded-lg text-sm font-light my-2 block text-neutral-600 dark:text-slate-300">
                    <p class="font-medium text-neutral-800 dark:text-white">آموزش راه‌اندازی اتصال به روبیکا</p>
                    <ol class="list-decimal list-inside mt-2 space-y-1">
                        <li>در روبیکا شناسه <span dir="ltr">BotFather</span> را جست‌وجو کرده و وارد ربات شوید.</li>
                        <li>با استفاده از گزینه مربوط، یک ربات جدید ایجاد کنید.</li>
                        <li>ربات ایجادشده را با انتخاب گزینه «Start» فعال کنید.</li>
                        <li>وارد پروفایل ربات شوید، گزینه «افزودن به گروه یا کانال» را انتخاب کنید و ربات را به کانال خود اضافه نمایید.</li>
                        <li>سپس وارد پروفایل کانال شوید و از بخش «مدیران»، ربات را به‌عنوان مدیر کانال اضافه کنید.</li>
                        <li>دسترسی «ارسال پیام» را برای ربات فعال کرده و تغییرات را ذخیره کنید.</li>
                    </ol>
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_rubika == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            توکن ربات روبیکا
                        </span></label>
                    <input name="rubika_bot_api_key"
                           value="{{ \App\Helpers\Configs::get('rubika_bot_api_key' , '#')}}" type="text"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_rubika == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            شناسه داخلی کانال روبیکا (object_guid، معمولاً با c شروع می‌شود)
                        </span></label>
                    <input name="rubika_channel_id"
                           value="{{ \App\Helpers\Configs::get('rubika_channel_id' , '#')}}" type="text"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                </div>

                <hr class="my-6 border-0 h-px bg-slate-400 dark:bg-slate-500">

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">انتشار آگهی ها در تلگرام</span></label>
                    <select name="share_in_telegram"
                            x-model="share_in_telegram"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('share_in_telegram' , false) == false) selected
                                @endif value="0">
                            غیر
                            فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('share_in_telegram' , false) != false) selected
                                @endif value="1">
                            فعال
                        </option>
                    </select>
                </div>

                @php
                    $telegramDirectConnectionAvailable = true;

                    try {
                        $telegramDirectConnectionResponse = \Illuminate\Support\Facades\Http::connectTimeout(3)
                            ->timeout(5)
                            ->get('https://api.telegram.org');
                    } catch (\Throwable $exception) {
                        $telegramDirectConnectionAvailable = false;
                    }
                @endphp

                @if(!$telegramDirectConnectionAvailable)
                    <div
                        class="mb-4 rounded-lg border border-amber-300 bg-amber-50 p-3 text-sm text-amber-800 dark:border-amber-700 dark:bg-amber-950/30 dark:text-amber-200"
                        role="alert">
                        سرور شما امکان اتصال مستقیم به تلگرام را ندارد. برای ارسال آگهی، از پروکسی معتبر یا Cloudflare
                        Worker استفاده کنید.
                    </div>
                @endif

                <div class="w-full form-control mb-4" x-show="share_in_telegram == '1'">
                    <label class="label"><span class="dark:text-white label-text">ارسال از طریق Cloudflare Worker</span></label>
                    <select name="telegram_cloudflare_worker_enabled"
                            x-model="telegram_cloudflare_worker_enabled"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option value="0">غیر فعال</option>
                        <option value="1">فعال</option>
                        <option value="public">استفاده از Worker عمومی</option>
                    </select>
                </div>

                <div x-show="telegram_cloudflare_worker_enabled == 'public'"
                     class="mb-4 rounded-lg border border-blue-200 bg-blue-50 p-3 text-sm text-blue-800 dark:border-blue-900 dark:bg-blue-950/30 dark:text-blue-200">
                    Worker عمومی فعال است و برای استفاده از آن نیازی به واردکردن آدرس یا رمز مشترک ندارید.
                </div>

                <div x-show="telegram_cloudflare_worker_enabled == '1'"
                     class="bg-slate-100/30 dark:bg-gray-800/30 p-3 rounded-lg text-sm font-light my-2 block text-neutral-600 dark:text-slate-300">
                    <p class="font-medium text-neutral-800 dark:text-white">راهنمای کامل راه‌اندازی Cloudflare Worker</p>
                    <ol class="list-decimal list-inside mt-2 space-y-2 text-pretty">
                        <li>ابتدا وارد <a href="https://dash.cloudflare.com/" target="_blank" rel="noopener noreferrer" class="text-blue-600 hover:underline dark:text-blue-400">داشبورد Cloudflare</a> شوید. سپس از منوی سمت چپ دقیقاً مسیر <span dir="ltr">Build → Compute → Workers &amp; Pages</span> را باز کرده و <span dir="ltr">Create application</span> را بزنید.</li>
                        <li>در صفحه <span dir="ltr">Ship something new</span> که چهار گزینه نمایش می‌دهد، فقط روی <span dir="ltr">Start with Hello World!</span> کلیک کنید. گزینه‌های <span dir="ltr">Connect GitHub</span>، <span dir="ltr">Connect GitLab</span>، <span dir="ltr">Select a template</span> و <span dir="ltr">Upload your static files</span> برای این کار لازم نیستند.</li>
                        <li>یک نام ساده مانند <span dir="ltr">telegram-gateway</span> وارد کنید و <span dir="ltr">Deploy</span> را بزنید. صبر کنید تا ساخت Worker کامل شود؛ در این مرحله بازشدن خودکار ویرایشگر ضروری نیست.</li>
                        <li>پس از ساخت، دوباره از مسیر <span dir="ltr">Build → Compute → Workers &amp; Pages</span> به فهرست Workerها برگردید و روی نام Worker ساخته‌شده، مثلاً <span dir="ltr">telegram-gateway</span>، کلیک کنید.</li>
                        <li>در صفحه Worker، بالای صفحه سمت راست دکمه <span dir="ltr">Edit code</span> را بزنید. در بعضی نسخه‌های پنل این گزینه با نام <span dir="ltr">Quick edit</span> یا آیکن <span dir="ltr">&lt;/&gt;</span> نمایش داده می‌شود؛ هرکدام را دیدید همان ویرایشگر کد است.</li>
                        <li>در ویرایشگر بازشده، همه کد پیش‌فرض را انتخاب و پاک کنید. سپس کد زیر را کامل کپی و جای‌گذاری کنید و دکمه <span dir="ltr">Deploy</span> را بزنید.</li>
                    </ol>
                    <div class="mt-3 overflow-hidden rounded-lg border border-slate-700 bg-slate-950" x-data="{
                        copied: false,
                        copyFailed: false,
                        copyCode() {
                            const code = this.$refs.telegramWorkerCode.textContent.trim();

                            if (navigator.clipboard?.writeText) {
                                navigator.clipboard.writeText(code)
                                    .then(() => this.showCopied())
                                    .catch(() => this.copyWithFallback(code));

                                return;
                            }

                            this.copyWithFallback(code);
                        },
                        copyWithFallback(code) {
                            const textarea = document.createElement('textarea');
                            textarea.value = code;
                            textarea.style.position = 'fixed';
                            textarea.style.opacity = '0';
                            document.body.appendChild(textarea);
                            textarea.select();
                            const copied = document.execCommand('copy');
                            textarea.remove();

                            copied ? this.showCopied() : this.copyFailed = true;
                        },
                        showCopied() {
                            this.copied = true;
                            this.copyFailed = false;
                            setTimeout(() => this.copied = false, 2000);
                        }
                    }">
                        <div class="flex items-center justify-between gap-3 border-b border-slate-700 bg-slate-900 px-3 py-2">
                            <span dir="ltr" class="text-xs font-medium text-slate-300">telegram-gateway.js</span>
                            <button type="button"
                                    aria-label="کپی کد Cloudflare Worker"
                                    @click="copyCode()"
                                    class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-400">
                                <span x-show="!copied">کپی کد</span>
                                <span x-show="copied">کپی شد</span>
                            </button>
                        </div>
                        <pre dir="ltr" class="overflow-x-auto p-4 text-left text-xs leading-5 text-slate-100"><code x-ref="telegramWorkerCode">export default {
  async fetch(request, env) {
    if (request.method !== 'POST') {
      return new Response('Method not allowed.', { status: 405 });
    }

    if (!env.TELEGRAM_WORKER_SECRET || request.headers.get('X-Telegram-Worker-Secret') !== env.TELEGRAM_WORKER_SECRET) {
      return new Response('Unauthorized.', { status: 401 });
    }

    const requestUrl = new URL(request.url);
    if (!/^\/bot[^/]+\/[A-Za-z]+$/.test(requestUrl.pathname)) {
      return new Response('Invalid Telegram API path.', { status: 400 });
    }

    const telegramUrl = new URL(`https://api.telegram.org${requestUrl.pathname}${requestUrl.search}`);
    const headers = new Headers();
    const contentType = request.headers.get('Content-Type');
    if (contentType) headers.set('Content-Type', contentType);

    const response = await fetch(telegramUrl, {
      method: 'POST',
      headers,
      body: request.body,
    });

    return new Response(response.body, {
      status: response.status,
      headers: {
        'Content-Type': response.headers.get('Content-Type') || 'application/json; charset=UTF-8',
      },
    });
  },
};</code></pre>
                        <p x-show="copyFailed" x-cloak role="status" aria-live="polite" class="border-t border-red-900 bg-rose-950 px-3 py-2 text-xs text-rose-200">
                            کپی خودکار انجام نشد؛ کد را انتخاب و به‌صورت دستی کپی کنید.
                        </p>
                    </div>
                    <ol class="list-decimal list-inside mt-3 space-y-2 text-pretty" start="7">
                        <li>از صفحه Worker، به <span dir="ltr">Settings → Variables and Secrets</span> بروید. گزینه <span dir="ltr">Add</span> را بزنید، نوع را <span dir="ltr">Secret</span> انتخاب کنید، نام را <span dir="ltr">TELEGRAM_WORKER_SECRET</span> بگذارید و یک رمز تصادفی و بلند وارد کنید.</li>
                        <li>بعد از ذخیره Secret، یک بار دیگر Worker را <span dir="ltr">Deploy</span> کنید.</li>
                        <li>آدرس عمومی Worker را از بخش <span dir="ltr">Workers &amp; Pages</span> کپی کنید؛ نمونه: <span dir="ltr">https://telegram-gateway.your-name.workers.dev</span>. فقط آدرس اصلی را وارد کنید و مسیر دیگری به انتهای آن اضافه نکنید.</li>
                        <li>در همین صفحه، گزینه «ارسال از طریق Cloudflare Worker» را فعال کنید، آدرس کپی‌شده را در «آدرس Cloudflare Worker» و همان Secret را در «رمز مشترک Cloudflare Worker» وارد کنید؛ سپس تغییرات را ذخیره کنید.</li>
                        <li>یک آگهی آزمایشی منتشر کنید. اگر ارسال انجام نشد، در داشبورد Worker بخش <span dir="ltr">Logs</span> را بررسی کنید؛ خطای <span dir="ltr">401</span> یعنی مقدار Secret در Cloudflare و پنل یکسان نیست.</li>
                    </ol>
                    <p class="mt-3 text-amber-700 dark:text-amber-300">رمز مشترک را عمومی نکنید. این Worker فقط درخواست‌های <span dir="ltr">POST</span> به API تلگرام را می‌پذیرد.</p>
                </div>

                <div class="w-full form-control mb-4" x-show="telegram_cloudflare_worker_enabled == '1'">
                    <label class="label"><span class="dark:text-white label-text">آدرس Cloudflare Worker</span></label>
                    <input name="telegram_cloudflare_worker_url"
                           value="{{ \App\Helpers\Configs::get('telegram_cloudflare_worker_url', '') }}" type="url"
                           placeholder="https://telegram-gateway.example.workers.dev"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="url">
                </div>

                <div class="w-full form-control mb-4" x-show="telegram_cloudflare_worker_enabled == '1'">
                    <label class="label"><span class="dark:text-white label-text">رمز مشترک Cloudflare Worker</span></label>
                    <input name="telegram_cloudflare_worker_secret"
                           value="{{ \App\Helpers\Configs::get('telegram_cloudflare_worker_secret', '') }}" type="password"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="new-password">
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_telegram == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            توکن ربات تلگرام
                        </span></label>
                    <input name="telegram_bot_api_key"
                           value="{{ \App\Helpers\Configs::get('telegram_bot_api_key' , '#')}}" type="text"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_telegram == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            آی دی کانال تلگرام بدون @
                        </span></label>
                    <input name="telegram_channel_id"
                           value="{{ \App\Helpers\Configs::get('telegram_channel_id' , '#')}}" type="text"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_telegram == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            آدرس پروکسی تلگرام
                        </span></label>
                    <input name="telegram_proxy_url"
                           value="{{ \App\Helpers\Configs::get('telegram_proxy_url' , '')}}" type="text"
                           placeholder="socks5://127.0.0.1:1080"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                    <p class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                        در صورت نیاز مقدار را با فرمت http://user:pass@host:port یا socks5://host:port وارد کنید. خالی
                        بودن این فیلد یعنی ارسال بدون پروکسی.
                    </p>
                </div>

                <hr class="my-6 border-0 h-px bg-slate-400 dark:bg-slate-500">

                <div class="w-full form-control mb-4">
                    <label class="label"><span
                            class="dark:text-white label-text">انتشار آگهی ها در سروش پلاس</span></label>
                    <select name="share_in_splus"
                            x-model="share_in_splus"
                            class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                        <option @if(\App\Helpers\Configs::get('share_in_splus' , false) == false) selected
                                @endif value="0">
                            غیر
                            فعال
                        </option>
                        <option @if(\App\Helpers\Configs::get('share_in_splus' , false) != false) selected
                                @endif value="1">
                            فعال
                        </option>
                    </select>
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_splus == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            توکن ربات سروش پلاس
                        </span></label>
                    <input name="splus_bot_api_key"
                           value="{{ \App\Helpers\Configs::get('splus_bot_api_key' , '#')}}" type="text"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                </div>

                <div class="w-full form-control mb-4" x-show="share_in_splus == '1'">
                    <label class="label"><span
                            class="dark:text-white label-text">
                            آی دی کانال سروش پلاس بدون @
                        </span></label>
                    <input name="splus_channel_id"
                           value="{{ \App\Helpers\Configs::get('splus_channel_id' , '#')}}" type="text"
                           style="direction: ltr"
                           class="w-full text-left bg-slate-100 border-slate-300 dark:border-0 input input-bordered dark:bg-slate-600 dark:text-white"
                           autocomplete="off">
                </div>

                <hr class="my-6 border-0 h-px bg-slate-400 dark:bg-slate-500">

                <div x-show="share_ad_in_social_networls == '1'">
                    <div class="w-full form-control">
                        <label class="label"><span
                                class="dark:text-white label-text">درج شماره تماس در متن آگهی</span></label>
                        <select name="include_phone_number_in_social_media_text"
                                x-model="include_phone_number_in_social_media_text"
                                class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                            <option
                                @if(!\App\Helpers\Configs::get('include_phone_number_in_social_media_text' , '0')) selected
                                @endif value="0">
                                غیر
                                فعال
                            </option>
                            <option
                                @if(\App\Helpers\Configs::get('include_phone_number_in_social_media_text' , '0')) selected
                                @endif value="1">
                                فعال
                            </option>
                        </select>
                    </div>

                    <div class="w-full form-control mb-4">
                        <label class="label"><span
                                class="dark:text-white label-text">
                            امضای انتهای پیام
                        </span></label>
                        <textarea name="social_share_signature"
                                  rows="4"
                                  class="w-full bg-slate-100 border-slate-300 dark:border-0 textarea textarea-bordered dark:bg-slate-600 dark:text-white"
                                  autocomplete="off">{{ \App\Helpers\Configs::get('social_share_signature', '') }}</textarea>
                    </div>
                </div>

            </div>

            <button type="submit"
                    aria-label="اعمال تغییرات"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>
@endsection
