@extends('layout')
@section('dashboard_content')
    <div class="container p-4 mx-auto bg-white rounded-2xl dark:bg-slate-900">
        <h2>تنظیمات سرور ایمیل</h2>
        <hr class="my-2">
        <form action="{{ route('update_configs') }}" method="post">
            @csrf
            <div class="w-full mb-4 text-left form-control *:text-left" style="direction: ltr">
                <label class="label"><span
                        class="dark:text-white label-text">MAIL_MAILER</span></label>
                <select name="MAIL_MAILER"
                        required
                        class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 border-slate-200"
                        style="direction: ltr; text-align: left; padding-left: 0.75rem; padding-right: 2.5rem; background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 4 5%22><path fill=%22%23666%22 d=%22M2 0L0 2h4zm0 5L0 3h4z%22/></svg>'); background-repeat: no-repeat; background-position: right 0.7rem center; background-size: 0.65rem auto; -webkit-appearance: none; -moz-appearance: none; appearance: none;">
                    <option value="smtp" {{ strtolower(App\Helpers\Configs::get('MAIL_MAILER', 'smtp')) == 'smtp' ? 'selected' : '' }}>
                        SMTP
                    </option>
                    <option value="sendmail" {{ strtolower(App\Helpers\Configs::get('MAIL_MAILER', 'smtp')) == 'sendmail' ? 'selected' : '' }}>
                        Sendmail
                    </option>
                    <option value="log" {{ strtolower(App\Helpers\Configs::get('MAIL_MAILER', 'smtp')) == 'log' ? 'selected' : '' }}>
                        Log
                    </option>
                </select>
                <div class="mt-2 bg-blue-50 text-blue-500 dark:bg-slate-800/60 border border-slate-200/60 dark:border-slate-700 p-3 rounded-xl text-xs sm:text-sm dark:text-slate-300"
                     style="direction: rtl; text-align: right;">
                    <table class="w-full border-collapse">
                        <thead>
                        <tr class="border-b border-slate-200/70 dark:border-slate-700">
                            <th class="py-2 pl-2 pr-0 text-right font-semibold">عنوان</th>
                            <th class="py-2 pl-0 pr-2 text-right font-semibold">توضیح</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr class="border-b border-slate-200/60 dark:border-slate-700/80">
                            <td class="py-2 pl-2 pr-0 font-medium">SMTP</td>
                            <td class="py-2 pl-0 pr-2">ارسال واقعی ایمیل از طریق سرور ایمیل (گزینه پیشنهادی برای Production).</td>
                        </tr>
                        <tr class="border-b border-slate-200/60 dark:border-slate-700/80">
                            <td class="py-2 pl-2 pr-0 font-medium">Sendmail</td>
                            <td class="py-2 pl-0 pr-2">ارسال از طریق سرویس mail سرور سیستم‌عامل (بیشتر روی سرورهای لینوکسی قدیمی).</td>
                        </tr>
                        <tr>
                            <td class="py-2 pl-2 pr-0 font-medium">Log</td>
                            <td class="py-2 pl-0 pr-2">ایمیل ارسال نمی‌شود و فقط محتوای آن در لاگ ثبت می‌شود (مناسب تست/دیباگ).</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="w-full mb-4 text-left form-control" style="direction: ltr">
                <label class="label"><span
                        class="dark:text-white label-text">MAIL_HOST</span></label>
                <input name="MAIL_HOST"
                       value="{{ App\Helpers\Configs::get('MAIL_HOST' , 'smtp.gmail.com') }}"
                       type="text"
                       placeholder="MAIL_HOST"
                       required
                       class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            </div>

            <div class="w-full mb-4 text-left form-control" style="direction: ltr">
                <label class="label"><span
                        class="dark:text-white label-text">MAIL_PORT</span></label>
                <input name="MAIL_PORT"
                       value="{{ App\Helpers\Configs::get('MAIL_PORT' , '587') }}"
                       type="number"
                       required
                       placeholder="MAIL_PORT"
                       class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            </div>

            <div class="w-full mb-4 text-left form-control" style="direction: ltr">
                <label class="label"><span
                        class="dark:text-white label-text">MAIL_USERNAME</span></label>
                <input name="MAIL_USERNAME"
                       value="{{ App\Helpers\Configs::get('MAIL_USERNAME' , 'MAIL_USERNAME') }}"
                       type="text"
                       required
                       placeholder="MAIL_USERNAME"
                       class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            </div>

            <div class="w-full mb-4 text-left form-control" style="direction: ltr">
                <label class="label"><span
                        class="dark:text-white label-text">MAIL_PASSWORD</span></label>
                <input name="MAIL_PASSWORD"
                       required
                       value="{{ App\Helpers\Configs::get('MAIL_PASSWORD' , 'MAIL_PASSWORD') }}"
                       type="password"
                       placeholder="MAIL_PASSWORD"
                       class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            </div>

            <div class="w-full mb-4 text-left form-control" style="direction: ltr">
                <label class="label"><span
                        class="dark:text-white label-text">MAIL_ENCRYPTION</span></label>
                <select name="MAIL_ENCRYPTION"
                        required
                        class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 border-slate-200"
                        style="direction: ltr; text-align: left; padding-left: 0.75rem; padding-right: 2.5rem; background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 4 5%22><path fill=%22%23666%22 d=%22M2 0L0 2h4zm0 5L0 3h4z%22/></svg>'); background-repeat: no-repeat; background-position: right 0.7rem center; background-size: 0.65rem auto; -webkit-appearance: none; -moz-appearance: none; appearance: none;">
                    <option
                        value="tls" {{ App\Helpers\Configs::get('MAIL_ENCRYPTION' , 'tls') == 'tls' ? 'selected' : '' }}>
                        TLS
                    </option>
                    <option
                        value="ssl" {{ App\Helpers\Configs::get('MAIL_ENCRYPTION' , 'tls') == 'ssl' ? 'selected' : '' }}>
                        SSL
                    </option>
                    <option value="" {{ App\Helpers\Configs::get('MAIL_ENCRYPTION' , 'tls') == '' ? 'selected' : '' }}>
                        None
                    </option>
                </select>
            </div>

            <div class="w-full mb-4 text-left form-control" style="direction: ltr">
                <label class="label"><span
                        class="dark:text-white label-text">MAIL_FROM_ADDRESS</span></label>
                <input name="MAIL_FROM_ADDRESS"
                       value="{{ App\Helpers\Configs::get('MAIL_FROM_ADDRESS' , 'MAIL_FROM_ADDRESS@site.com') }}"
                       type="email"
                       required
                       placeholder="MAIL_FROM_ADDRESS"
                       class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            </div>

            <div class="w-full mb-4 text-left form-control" style="direction: ltr">
                <label class="label"><span
                        class="dark:text-white label-text">MAIL_FROM_NAME</span></label>
                <input name="MAIL_FROM_NAME"
                       value="{{ App\Helpers\Configs::get('MAIL_FROM_NAME' , \App\Helpers\Configs::get('site_name')) }}"
                       type="text"
                       required
                       placeholder="MAIL_FROM_NAME"
                       class="w-full h-12 rounded-lg bg-slate-100 dark:border-0 dark:bg-gray-800 dark:text-white focus:ring-1 focus:ring-sky-500 placeholder:text-xs border-slate-200">
            </div>

            <button type="submit"
                    class="relative w-full h-12 px-6 overflow-hidden transition bg-blue-500 rounded-md group text-neutral-50">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>

        @livewire('settings.mail-tester')
    </div>
@endsection
