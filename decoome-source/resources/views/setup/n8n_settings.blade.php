@extends('layout')

@section('head')
    <style>
        .n8n-api-example,
        .n8n-api-example pre,
        .n8n-api-example pre code {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
            font-feature-settings: normal !important;
            -webkit-font-feature-settings: normal !important;
            -moz-font-feature-settings: normal !important;
            font-variant-numeric: lining-nums !important;
            direction: ltr !important;
            text-align: left !important;
            unicode-bidi: isolate !important;
            color: #f4f4f5 !important;
        }
    </style>
@endsection

@section('dashboard_content')
    <div class="bg-white rounded-2xl p-4 md:p-6 dark:bg-slate-900 container mx-auto max-w-5xl">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">@lang('settings.n8n_settings_title')</h2>
            <p class="text-gray-500 dark:text-gray-400 mt-1 text-sm">@lang('settings.n8n_integration_description')</p>
        </div>

        <form action="{{ route('update_configs') }}" method="post" class="space-y-6">
            @csrf

            <div class="rounded-xl border border-gray-200 dark:border-slate-700 p-4 md:p-5">
                <div class="flex items-start gap-3">
                    <i class="fas fa-exclamation-triangle text-gray-400 mt-0.5"></i>
                    <div>
                        <h4 class="font-medium text-gray-800 dark:text-gray-200 text-sm">@lang('settings.important_note')</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">@lang('settings.api_warning_note')</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-slate-700 p-4 md:p-5 space-y-4">
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">@lang('settings.api_token_section')</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">@lang('settings.api_token_description')</p>
                </div>

                <div class="w-full form-control">
                    <label class="label flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-4 px-0">
                        <span
                            class="dark:text-gray-200 label-text font-medium text-sm">@lang('settings.api_token_label')</span>
                        <button type="button" onclick="copyToClipboard(document.getElementById('api_token').value)"
                                class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200 text-sm w-full sm:w-auto">
                            <i class="fas fa-copy mr-1"></i>@lang('settings.copy')
                        </button>
                    </label>
                    <input id="api_token" name="api_token" readonly
                           value="{{ \App\Helpers\Configs::get('api_token' , Str::random(50))}}" type="text"
                           style="direction: ltr; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;"
                           class="w-full text-left bg-gray-50 dark:bg-slate-800 border-gray-200 dark:border-slate-600 input input-bordered dark:text-white text-sm"
                           autocomplete="off">
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-slate-700 p-4 md:p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">@lang('settings.outgoing_webhook_section')</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">@lang('settings.outgoing_webhook_description')</p>
                    </div>
                    <span
                        class="text-xs text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-slate-600 rounded px-2 py-1 self-start">@lang('settings.outgoing')</span>
                </div>

                <div class="w-full form-control">
                    <label class="label px-0">
                        <span
                            class="dark:text-gray-200 label-text font-medium text-sm">@lang('settings.N8N_webhook_url')</span>
                    </label>
                    <input name="N8N_webhook_url"
                           value="{{ \App\Helpers\Configs::get('N8N_webhook_url') ?? 'your N8N webhook endpoint'}}"
                           type="text"
                           placeholder="https://your-n8n-instance.com/webhook/your-webhook-id"
                           style="direction: ltr; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;"
                           class="w-full text-left bg-gray-50 dark:bg-slate-800 border-gray-200 dark:border-slate-600 input input-bordered dark:text-white text-sm"
                           autocomplete="off">
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>@lang('settings.webhook_url_help')
                    </p>
                </div>

                @if(\App\Helpers\Configs::get('Blog_module' ,0))
                    <div class="w-full form-control">
                        <label class="label px-0">
                        <span
                            class="dark:text-gray-200 label-text font-medium text-sm">N8N Blog Posts</span>
                        </label>
                        <input name="blog_posts_N8N_webhook_url"
                               value="{{ \App\Helpers\Configs::get('blog_posts_N8N_webhook_url') ?? 'your N8N webhook endpoint'}}"
                               type="text"
                               placeholder="https://your-n8n-instance.com/webhook/your-webhook-id"
                               style="direction: ltr; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;"
                               class="w-full text-left bg-gray-50 dark:bg-slate-800 border-gray-200 dark:border-slate-600 input input-bordered dark:text-white text-sm"
                               autocomplete="off">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>@lang('settings.webhook_url_help')
                        </p>
                    </div>
                @endif

            </div>

            <div class="rounded-xl border border-gray-200 dark:border-slate-700 p-4 md:p-5 space-y-5">
                <div>
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white">@lang('settings.incoming_api_section')</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">@lang('settings.incoming_api_description')</p>
                </div>

                <div class="space-y-4">
                    <div class="rounded-lg border border-gray-100 dark:border-slate-700 p-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                            <h4 class="font-medium text-gray-800 dark:text-gray-200 text-sm">@lang('settings.api_address')</h4>
                            <span
                                class="text-xs text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-slate-600 rounded px-2 py-0.5 self-start">@lang('settings.incoming')</span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-2">
                            <code
                                class="bg-gray-50 dark:bg-slate-800 border border-gray-200 dark:border-slate-600 px-3 py-2 rounded text-sm flex-1 w-full text-gray-700 dark:text-gray-300"
                                style="direction: ltr; text-align: left; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">
                                {{ url('/api/v1/importer/') }}
                            </code>
                            <button type="button" onclick="copyToClipboard('{{ url('/api/v1/importer/') }}')"
                                    class="bg-gray-800 hover:bg-gray-900 dark:bg-slate-700 dark:hover:bg-slate-600 text-white px-3 py-2 rounded text-sm transition-colors w-full sm:w-auto">
                                <i class="fas fa-copy mr-1"></i>@lang('settings.copy')
                            </button>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-100 dark:border-slate-700 p-4">
                        <h4 class="font-medium text-gray-800 dark:text-gray-200 text-sm mb-3">@lang('settings.request_type')</h4>
                        <div class="flex items-center gap-3">
                            <span
                                class="bg-gray-100 dark:bg-slate-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-slate-600 px-3 py-1 rounded text-xs font-semibold"
                                style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">POST</span>
                            <span
                                class="text-sm text-gray-500 dark:text-gray-400">@lang('settings.http_method_description')</span>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-100 dark:border-slate-700 p-4">
                        <h4 class="font-medium text-gray-800 dark:text-gray-200 text-sm mb-4">@lang('settings.required_parameters')</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                <tr class="border-b border-gray-200 dark:border-slate-700">
                                    <th class="text-right py-2.5 px-3 font-medium text-gray-600 dark:text-gray-400">@lang('settings.parameter')</th>
                                    <th class="text-right py-2.5 px-3 font-medium text-gray-600 dark:text-gray-400">@lang('settings.description')</th>
                                    <th class="text-right py-2.5 px-3 font-medium text-gray-600 dark:text-gray-400 w-24">@lang('settings.type')</th>
                                </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                                @foreach ([
                                    ['api_token', 'settings.api_token_required'],
                                    ['title', 'settings.ad_title_required'],
                                    ['phone', 'settings.phone_required'],
                                    ['final_category_level', 'settings.category_level'],
                                    ['final_category_id', 'settings.final_category_id'],
                                    ['city_id', 'settings.city_id'],
                                ] as [$param, $desc])
                                    <tr>
                                        <td class="py-2.5 px-3"><code class="text-xs text-gray-700 dark:text-gray-300"
                                                                      style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">{{ $param }}</code>
                                        </td>
                                        <td class="py-2.5 px-3 text-gray-500 dark:text-gray-400">@lang($desc)</td>
                                        <td class="py-2.5 px-3"><span
                                                class="text-xs text-gray-600 dark:text-gray-400">@lang('settings.required')</span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-100 dark:border-slate-700 p-4">
                        <h4 class="font-medium text-gray-800 dark:text-gray-200 text-sm mb-4">@lang('settings.optional_parameters')</h4>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                <tr class="border-b border-gray-200 dark:border-slate-700">
                                    <th class="text-right py-2.5 px-3 font-medium text-gray-600 dark:text-gray-400">@lang('settings.parameter')</th>
                                    <th class="text-right py-2.5 px-3 font-medium text-gray-600 dark:text-gray-400">@lang('settings.description')</th>
                                    <th class="text-right py-2.5 px-3 font-medium text-gray-600 dark:text-gray-400 w-24">@lang('settings.type')</th>
                                </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                                @foreach ([
                                    ['description', 'settings.ad_description'],
                                    ['price', 'settings.ad_price'],
                                    ['status', 'settings.ad_status'],
                                    ['slug', 'settings.ad_slug'],
                                    ['type', 'settings.ad_type'],
                                    ['images', 'settings.importer_images_param'],
                                    ['location', 'settings.ad_location'],
                                    ['video', 'settings.aparat_video_link'],
                                    ['link', 'settings.external_link'],
                                    ['likes_count', 'settings.likes_count'],
                                    ['brand_id', 'settings.brand_id_if_enabled'],
                                ] as [$param, $desc])
                                    <tr>
                                        <td class="py-2.5 px-3"><code class="text-xs text-gray-700 dark:text-gray-300"
                                                                      style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">{{ $param }}</code>
                                        </td>
                                        <td class="py-2.5 px-3 text-gray-500 dark:text-gray-400">@lang($desc)</td>
                                        <td class="py-2.5 px-3"><span
                                                class="text-xs text-gray-500 dark:text-gray-500">@lang('settings.optional')</span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-4 pt-4 border-t border-gray-100 dark:border-slate-700">
                            <i class="fas fa-info-circle mr-1"></i>
                            @lang('settings.importer_images_help')
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 dark:border-slate-700 p-4">
                        <h4 class="font-medium text-gray-800 dark:text-gray-200 text-sm mb-3">@lang('settings.request_example')</h4>
                        <div class="bg-gray-950 rounded-lg p-4 overflow-x-auto n8n-api-example" lang="en" dir="ltr">
                            <pre class="text-zinc-100 text-sm leading-relaxed"><code>{
  "api_token": "your_api_token_here",
  "title": "Sample Ad Title",
  "description": "Sample ad description text",
  "phone": "09123456789",
  "price": "1000000",
  "city_id": "Tehran",
  "final_category_level": 3,
  "final_category_id": 5,
  "status": "published",
  "location": "35.699719,51.337427",
  "images": "https://example.com/image.jpg"
}</code></pre>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-100 dark:border-slate-700 p-4">
                        <h4 class="font-medium text-gray-800 dark:text-gray-200 text-sm mb-4">@lang('settings.possible_responses')</h4>
                        <div class="space-y-3 text-sm">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                                <span class="text-gray-600 dark:text-gray-400 font-medium shrink-0">@lang('settings.success_response'):</span>
                                <code class="text-gray-700 dark:text-gray-300 text-xs"
                                      style="direction: ltr; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">{"msg":
                                    "success"}</code>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                                <span class="text-gray-600 dark:text-gray-400 font-medium shrink-0">@lang('settings.invalid_token_error'):</span>
                                <code class="text-gray-700 dark:text-gray-300 text-xs"
                                      style="direction: ltr; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">{"msg":
                                    "api_token not valid"}</code>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                                <span class="text-gray-600 dark:text-gray-400 font-medium shrink-0">@lang('settings.duplicate_title_error'):</span>
                                <code class="text-gray-700 dark:text-gray-300 text-xs"
                                      style="direction: ltr; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">{"msg":
                                    "title already exists, skipping"}</code>
                            </div>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-3">
                                <span class="text-gray-600 dark:text-gray-400 font-medium shrink-0">@lang('settings.server_error'):</span>
                                <code class="text-gray-700 dark:text-gray-300 text-xs"
                                      style="direction: ltr; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">{"msg":
                                    "error", "error": "..."}</code>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function copyToClipboard(text) {
                    navigator.clipboard.writeText(text).then(function () {
                        const button = event.target.closest('button');
                        const originalHTML = button.innerHTML;
                        button.innerHTML = '<i class="fas fa-check"></i>';
                        setTimeout(() => {
                            button.innerHTML = originalHTML;
                        }, 2000);
                    });
                }
            </script>

            <button type="submit"
                    class="group relative h-12 overflow-hidden rounded-md bg-blue-500 px-6 text-neutral-50 transition w-full mt-2">
                <span>@lang('ui.apply_changes')</span>
            </button>
        </form>
    </div>
@endsection
