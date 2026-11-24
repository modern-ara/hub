@extends('layout')
@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 dark:bg-slate-900 container mx-auto">
        <form method="post">
            <div class="w-full form-control mb-8">
                <label class="label"><span class="dark:text-white label-text">@lang('settings.select_site_font')</span></label>
                <select id="ui_font" name="ui_font"
                        class="bg-slate-100 border-slate-300 select select-bordered dark:bg-gray-800 dark:text-white dark:border-0">
                    <option @if(\App\Helpers\Configs::get('ui_font' , 'iranyekan') == 'iranyekan') selected
                            @endif value="iranyekan">@lang('settings.iranyekan_font')
                    </option>
                    <option @if(\App\Helpers\Configs::get('ui_font' , 'iranyekan') == 'iranyekanx') selected
                            @endif value="iranyekanx">@lang('settings.iranyekanx_font')
                    </option>
                    <option @if(\App\Helpers\Configs::get('ui_font' , 'iranyekan') == 'yekanbakh') selected
                            @endif value="yekanbakh">@lang('settings.yekanbakh_font')
                    </option>
                    <option @if(\App\Helpers\Configs::get('ui_font' , 'iranyekan') == 'iransans') selected
                            @endif value="iransans">@lang('settings.iransans_font')
                    </option>
                    @if(\App\Helpers\Configs::get('websiteLifetime') > 30)
                        <option @if(\App\Helpers\Configs::get('ui_font' , 'iranyekan') == 'iransansx') selected
                                @endif value="iransansx">@lang('settings.iransansx_font')
                        </option>
                    @endif
                </select>
            </div>

            <h2>@lang('settings.custom_css_title')</h2>

            <div
                class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
                @lang('settings.custom_css_note')
            </div>
            <hr class="my-2">
            @csrf
            <div class="w-full form-control">
                <label style="direction: ltr" class="label"><span
                        class="dark:text-white label-text">Custom CSS</span></label>
                <div id="font_variation_css_builder"
                    class="mb-3 rounded-lg border border-slate-200 bg-slate-50 p-3 dark:border-slate-700 dark:bg-gray-800">
                    <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900 dark:text-white">تنظیم ضخامت و نقطه‌های فونت</h3>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-300">
                                کد در محل نشانگر متن اضافه می‌شود و اگر از قبل همین تنظیم وجود داشته باشد ویرایش می‌شود.
                            </p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-300">
                                این قابلیت فقط روی فونت‌هایی که از تنظیمات متغیر wght و dots پشتیبانی می‌کنند اعمال می‌شود.
                            </p>
                        </div>
                        <button type="button" id="apply_font_variation_css"
                                class="rounded-md bg-blue-500 px-4 py-2 text-sm text-white transition hover:bg-blue-600 dark:bg-blue-800 dark:hover:bg-blue-700">
                            افزودن / ویرایش
                        </button>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm text-slate-700 dark:text-slate-200">
                                <label for="font_variation_wght">wght</label>
                                <span id="font_variation_wght_value" class="font-mono">600</span>
                            </div>
                            <input id="font_variation_wght" type="range" min="100" max="900" step="1" value="600"
                                   class="range range-sm range-primary w-full">
                        </div>
                        <div>
                            <div class="mb-2 flex items-center justify-between text-sm text-slate-700 dark:text-slate-200">
                                <label for="font_variation_dots">DOTS</label>
                                <span id="font_variation_dots_value" class="font-mono">4</span>
                            </div>
                            <input id="font_variation_dots" type="range" min="0" max="8" step="1" value="4"
                                   class="range range-sm range-primary w-full">
                        </div>
                    </div>
                    <pre id="font_variation_preview"
                         class="mt-3 overflow-x-auto rounded-md bg-white p-2 text-left text-xs text-slate-700 dark:bg-slate-900 dark:text-slate-200"
                         style="direction: ltr"></pre>
                    <div id="font_variation_sample"
                         class="mt-3 rounded-md bg-white p-3 text-right text-slate-900 dark:bg-slate-900 dark:text-white">
                        <div class="text-lg">
                            {{ \App\Helpers\Configs::get('site_name') }}
                        </div>
                        <div class="mt-1 text-sm text-slate-500 dark:text-slate-300">
                            {{ \App\Helpers\Configs::get('site_slogan', 'site_slogan') }}
                        </div>
                        <div class="mt-3 text-base">
                            نمونه متن برای مشاهده تغییر ضخامت و نقطه‌های فونت
                        </div>
                    </div>
                </div>
                <textarea style="direction: ltr;height: 300px" id="custom_css" name="custom_css"
                          class="bg-slate-100 border-slate-300 textarea textarea-bordered dark:border-0 dark:bg-gray-800 dark:text-white"
                          placeholder="Custom Css Here">{{ $css }}</textarea>
            </div>
            <a target="_blank"
               href="/assets/css/custom.css?v={{ \App\Helpers\Configs::get('ASSETS_VERSION' , uniqid()) }}"
               class="px-3 py-2 mt-2 me-2 ms-auto text-white w-full bg-blue-500 dark:bg-blue-800 rounded-lg inline-block text-center mb-2">@lang('settings.view_css_file')
                فایل css</a>
            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full">
                <span>@lang('ui.apply_changes')</span>
                <div class="absolute inset-0 h-full w-0 bg-white/30 transition-[width] group-hover:w-full"></div>
            </button>
        </form>
    </div>

    <div
        class="bg-white mt-4 rounded-2xl p-4 text-sm font-medium flex-col flex gap-4 dark:bg-slate-900 container mx-auto">
        <div
            class="bg-slate-100/30 dark:bg-gray-800/30 p-2 rounded-lg text-sm font-light my-2 block text-neutral-500 hover:text-neutral-950 dark:hover:text-white">
            اگر با زبان css آشنایی ندارید، هر کدام از این کد‌ها را می‌توانید در یک خط قرار دهید
        </div>
        <h2 class="text-lg font-semibold mb-4">کد‌های آماده</h2>

        {{--
        <h3 class="text-blue-500 dark:text-blue-600 font-semibold textarea-md">صفحه اصلی</h3>
        --}}

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن عنوان و شعار سایت از صفحه اصلی
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            #site_slogan,#site_name{display:none}
        </span>
        </div>
        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن دکمه‌های یادداشت‌های آماده
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            #personal_notes_samples{display:none}
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن یادداشت‌های زیر آگهی
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            #ad_notes{display:none}
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن تاریخ انتشار آگهی‌ها از صفحه اصلی
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            #home_items_box .ad-date{display:none}
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن قیمت از آگهی‌ها در صفحه اصلی و صفحه آگهی
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            .archive_ad_price{display:none}
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن متن هشدار از صفحه نمایش آگهی
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            #ad_view_danger_text{display:none}
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن برچسب " با امکان انتخاب محله "
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            .select_neighborhood_label{visibility:hidden}
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن تعداد آگهی‌ها از صفحه انتخاب محله‌ها
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            .locationFilter_ads_count{visibility:hidden}
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن برچسب " مشاهده شده "
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            .viewed-label{display:none !important}
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن دکمه جستجوی صوتی
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            .speech_search{display:none !important}
        </span>
        </div>

        <div class="mb-4">
            <span class="w-full p-1 rounded block">
                مخفی کردن دکمه‌های تغییر حالت روز / خودکار/ تاریک
        </span>
            <span style="direction: ltr !important;"
                  class="bg-slate-100 w-full p-1 rounded text-left block dark:bg-gray-800">
            .theme_switcher{display:none !important}
        </span>
        </div>

    </div>

    <script>
        (function () {
            function bootFontVariationCssBuilder() {
                const builder = document.getElementById('font_variation_css_builder');

                if (!builder || builder.dataset.initialized === 'true') {
                    return;
                }

                builder.dataset.initialized = 'true';
            const textarea = document.getElementById('custom_css');
            const wghtInput = document.getElementById('font_variation_wght');
            const dotsInput = document.getElementById('font_variation_dots');
            const wghtValue = document.getElementById('font_variation_wght_value');
            const dotsValue = document.getElementById('font_variation_dots_value');
            const preview = document.getElementById('font_variation_preview');
            const sample = document.getElementById('font_variation_sample');
            const applyButton = document.getElementById('apply_font_variation_css');
            const universalRuleRegex = /\*\s*\{[\s\S]*?\}/g;
            const fontVariationRegex = /font-variation-settings\s*:\s*["']wght["']\s+(\d+)\s*,\s*["'](?:DOTS|dots)["']\s+(\d+)\s*(?:!important)?\s*;?/i;

            function buildCss() {
                return '*{\nfont-variation-settings: "wght" ' + wghtInput.value + ', "dots" ' + dotsInput.value + ';\n}';
            }

            function updatePreview() {
                wghtValue.textContent = wghtInput.value;
                dotsValue.textContent = dotsInput.value;
                preview.textContent = buildCss();
                sample.style.setProperty('font-variation-settings', '"wght" ' + wghtInput.value + ', "dots" ' + dotsInput.value, 'important');

                sample.querySelectorAll('*').forEach(function (item) {
                    item.style.setProperty('font-variation-settings', '"wght" ' + wghtInput.value + ', "dots" ' + dotsInput.value, 'important');
                });
            }

            function findFontVariationRule() {
                universalRuleRegex.lastIndex = 0;

                let match;
                while ((match = universalRuleRegex.exec(textarea.value)) !== null) {
                    const fontVariation = match[0].match(fontVariationRegex);

                    if (fontVariation) {
                        return {
                            rule: match[0],
                            index: match.index,
                            values: fontVariation,
                        };
                    }
                }

                return null;
            }

            function readCurrentValues() {
                const match = findFontVariationRule();

                if (!match) {
                    updatePreview();
                    return;
                }

                wghtInput.value = match.values[1];
                dotsInput.value = match.values[2];
                updatePreview();
            }

            function applyCss() {
                const css = buildCss();
                const match = findFontVariationRule();

                if (match) {
                    textarea.value = textarea.value.substring(0, match.index) + css
                        + textarea.value.substring(match.index + match.rule.length);
                } else {
                    const start = textarea.selectionStart || 0;
                    const end = textarea.selectionEnd || 0;
                    const before = textarea.value.substring(0, start);
                    const after = textarea.value.substring(end);
                    const prefix = before && !before.endsWith('\n') ? '\n' : '';
                    const suffix = after && !after.startsWith('\n') ? '\n' : '';

                    textarea.value = before + prefix + css + suffix + after;
                    textarea.selectionStart = textarea.selectionEnd = before.length + prefix.length + css.length;
                }

                textarea.focus();
            }

            wghtInput.addEventListener('input', function () {
                updatePreview();
                if (findFontVariationRule()) {
                    applyCss();
                }
            });

            dotsInput.addEventListener('input', function () {
                updatePreview();
                if (findFontVariationRule()) {
                    applyCss();
                }
            });

            textarea.addEventListener('input', readCurrentValues);
            applyButton.addEventListener('click', applyCss);
            readCurrentValues();
            }

            document.addEventListener('DOMContentLoaded', bootFontVariationCssBuilder);
            document.addEventListener('livewire:navigated', bootFontVariationCssBuilder);
            bootFontVariationCssBuilder();
        })();
    </script>

@endsection
