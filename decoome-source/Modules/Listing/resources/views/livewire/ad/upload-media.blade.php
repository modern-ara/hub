<div>
    <script>
        try {
            document.querySelector('#side_new').classList.add('bg-slate-200', 'dark:bg-gray-800');
            document.querySelector('#side_new').classList.remove('hover:bg-slate-200', 'dark:hover:bg-gray-800');
            document.querySelector('#side_new svg').classList.remove('text-[#6574b3]');
        } catch {
        }
    </script>

    <div class="container mx-auto w-full rounded-2xl bg-white p-4 dark:bg-slate-900 lg:p-6">
        @if(\App\Helpers\Configs::get('new_ad_upload_image_guide'))
            <div
                class="mb-6 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800 dark:border-blue-900 dark:bg-blue-950/40 dark:text-blue-200">
                <p>
                    {!! \App\Helpers\Configs::get('new_ad_upload_image_guide') !!}
                </p>
            </div>
        @endif

        {{-- 1. Images Section --}}
        <div class="mb-6">
            @livewire('listing::Ad\DashboardEditAdImages' , ['ad' => $ad])
        </div>

        @php
            if (auth()->user()->has_subscription) {
                    $max_images_count = \App\Helpers\Configs::get('vip_users_ad_images_max_count', 8);
                } else {
                    $max_images_count = \App\Helpers\Configs::get('ad_images_max_count', 8);
                }
            if (\App\Helpers\Configs::get('VIPADS_module', 0) && (int) $ad->tier > 0) {
                $planMaxImagesCount = \Modules\VIPADS\App\Models\VipAdsPlan::query()
                    ->where('tier', (int) $ad->tier)
                    ->max('image_count');

                if (is_numeric($planMaxImagesCount)) {
                    $max_images_count = max(0, (int) $planMaxImagesCount);
                }
            }
            $ad->load('videos');
            $video = $ad->videos()->first();
            $videoBaseUrl = \App\Helpers\Configs::get('use_ftp', 0)
                ? rtrim((string) \App\Helpers\Configs::get('FTP_BASE_URL', ''), '/')
                : null;
            $vipAdsModuleEnabled = (bool) \App\Helpers\Configs::get('VIPADS_module', 0);
            $vipadsVideoAllowed = ! $vipAdsModuleEnabled;

            if ($vipAdsModuleEnabled && class_exists(\Modules\VIPADS\App\Models\VipAdsPlan::class)) {
                $plan = \Modules\VIPADS\App\Models\VipAdsPlan::query()
                    ->where('tier', (int) $ad->tier)
                    ->orderBy('id')
                    ->first();

                $vipadsVideoAllowed = $plan && (int) ($plan->allow_video ?? 0) === 1;
            }
        @endphp

        {{-- 2. Video Section --}}
        @php
            $videoMethod = \App\Helpers\Configs::get('video_method', 'local');
            // Support old values for backward compatibility
            if ($videoMethod == '1') $videoMethod = 'local';
        @endphp
        @if($videoMethod == 'local' && $vipadsVideoAllowed)
            <div class="mb-6 border-t border-slate-200 pt-6 dark:border-slate-700">
                <div
                    class="mb-4 rounded-xl border border-violet-200 bg-violet-50 p-4 dark:border-violet-900 dark:bg-violet-950/30">
                    <div class="flex items-center space-x-3 rtl:space-x-reverse">
                        <div class="flex-shrink-0 p-2 bg-purple-100 rounded-lg dark:bg-purple-800">
                            <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="text-base font-semibold text-slate-900 sm:text-lg dark:text-white">@lang('ads.upload_video')</h3>
                            <p class="mt-1 text-xs text-slate-600 sm:text-sm dark:text-slate-400">@lang('ads.video_formats')
                                : MP4, MOV, AVI, WebM (@lang('ads.max_size'): 100MB)</p>
                        </div>
                    </div>
                </div>

                @if($video)
                    <div
                        class="mb-4 overflow-hidden transition-all duration-300 bg-white border border-gray-200 rounded-xl shadow-lg dark:bg-gray-800 dark:border-gray-700 hover:shadow-xl">
                        <div class="relative group">
                            <div class="bg-slate-950" style="max-height: 300px;">
                                <video class="w-full h-auto max-h-[300px] object-contain" controls preload="metadata">
                                    <source
                                        src="{{ $videoBaseUrl ? $videoBaseUrl . '/' . ltrim($video->path, '/') : asset('storage/' . $video->path) }}"
                                        type="video/mp4">
                                    @lang('ads.video_not_supported')
                                </video>
                            </div>
                            <div
                                class="absolute top-4 left-4 px-3 py-1 bg-black/70 backdrop-blur-sm text-white text-xs font-medium rounded-full">
                                @lang('ads.video_uploaded')
                            </div>
                            <div class="absolute top-4 right-4">
                                <button onclick="deleteVideo({{ $video->id }})"
                                        class="p-2 bg-rose-500/90 backdrop-blur-sm text-white rounded-lg hover:bg-rose-600 transition-all duration-200 shadow-lg hover:shadow-xl"
                                        title="@lang('ui.delete')"
                                        aria-label="@lang('ui.delete')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300 truncate">
                                {{ basename($video->path) }}
                            </p>
                        </div>
                    </div>
                @else
                    <div
                        class="relative overflow-hidden transition-all duration-300 bg-white border-2 border-dashed border-purple-300 rounded-xl dark:bg-gray-800 dark:border-purple-700 hover:border-purple-400 hover:bg-purple-50/50 dark:hover:bg-purple-900/20"
                        id="video-upload-area">
                        <input type="file"
                               id="video-file-input"
                               accept="video/mp4,video/mov,video/avi,video/webm"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                               onchange="uploadVideoFile(this)">
                        <div class="flex flex-col items-center justify-center p-12 text-center"
                             id="video-upload-content">
                            <div class="mb-4 p-4 bg-purple-100 rounded-full dark:bg-purple-800">
                                <svg class="w-12 h-12 text-purple-600 dark:text-purple-400" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h4 class="mb-2 text-lg font-semibold text-gray-800 dark:text-white">@lang('ads.click_here_to_upload_video')</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">@lang('ads.video_formats'): MP4, MOV,
                                AVI, WebM</p>
                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">@lang('ads.max_size'): 100MB</p>
                        </div>
                        {{-- Progress Bar (hidden by default) --}}
                        <div id="video-upload-progress"
                             class="hidden flex flex-col items-center justify-center p-12 text-center">
                            <div class="mb-4 p-4 bg-purple-100 rounded-full dark:bg-purple-800">
                                <svg class="w-12 h-12 text-purple-600 dark:text-purple-400 animate-spin" fill="none"
                                     stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </div>
                            <h4 class="mb-4 text-lg font-semibold text-gray-800 dark:text-white">@lang('ads.uploading_video')</h4>
                            <div class="w-full max-w-md">
                                <div class="flex justify-between mb-2 text-sm text-gray-600 dark:text-gray-400">
                                    <span id="video-upload-percent">0%</span>
                                    <span id="video-upload-size">0 MB / 0 MB</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-3 dark:bg-gray-700 overflow-hidden">
                                    <div id="video-progress-bar"
                                         class="bg-purple-600 h-3 rounded-full transition-all duration-300 ease-out"
                                         style="width: 0%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Tags Section --}}
        @if(\App\Helpers\Configs::get('Tags_module' , 0) && (auth()->user()->is_admin || \App\Helpers\Configs::get('allow_users_to_submit_tag' , 0)) && !request()->route()->named('ad.edit') && in_array($ad->status , ['photos' , 'payment']))
            <div class="mb-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                @livewire('tags::ad-tags', ['ad' => $ad])
            </div>
        @endif

        @if(\App\Helpers\Configs::get('DigitalFile_module', 0))
            @livewire('digitalfile::ad.upload-digital-file', ['ad' => $ad], key('digital-file-upload-' . $ad->id))
        @endif

        <script>
            setTimeout(function () {
                new VenoBox({
                    selector: '.ad-image',
                    numeration: true,
                    dictMaxFilesExceeded: "@lang('ads.ad_max_images_count_is' , ['count' => $max_images_count])",
                    dictDefaultMessage: '@lang('ad.click_here_to_upload_images')',
                    infinigall: true,
                    maxWidth: '600px',
                    share: false,
                    spinner: 'wander'
                })
            }, 100);
        </script>

        <button
            class="relative inline-flex h-12 w-full items-center justify-center overflow-hidden rounded-xl bg-blue-600 px-6 font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-70 dark:bg-blue-700 dark:hover:bg-blue-600"
            wire:click="submit" wire:navigate wire:loading.attr="disabled" wire:target="submit"
            aria-label="@lang('ui.next_step')">
            <div wire:loading.remove wire:target="submit" class="translate-x-0 opacity-100 transition group-hover:-translate-x-[150%] group-hover:opacity-0">
                @lang('ui.next_step')
            </div>
            <div wire:loading.remove wire:target="submit"
                class="absolute translate-x-[150%] opacity-0 transition group-hover:translate-x-0 group-hover:opacity-100">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                     stroke="CurrentColor">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <path d="M6 12H18M6 12L11 7M6 12L11 17" stroke="CurrentColor" stroke-width="2"
                              stroke-linecap="round" stroke-linejoin="round"></path>
                    </g>
                </svg>
            </div>
            <div wire:loading.flex wire:target="submit" class="absolute inset-0 items-center justify-center gap-2">
                <svg class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-90" d="M22 12a10 10 0 00-10-10" stroke="currentColor" stroke-width="4" stroke-linecap="round"></path>
                </svg>
                <span>در حال بارگذاری...</span>
            </div>
        </button>
    </div>

    <script src="/assets/js/venobox.min.js"></script>

    @php
        if (auth()->user()->has_subscription) {
                $max_images_count = \App\Helpers\Configs::get('vip_users_ad_images_max_count', 8);
            } else {
                $max_images_count = \App\Helpers\Configs::get('ad_images_max_count', 8);
            }
        if (\App\Helpers\Configs::get('VIPADS_module', 0) && (int) $ad->tier > 0) {
            $planMaxImagesCount = \Modules\VIPADS\App\Models\VipAdsPlan::query()
                ->where('tier', (int) $ad->tier)
                ->max('image_count');

            if (is_numeric($planMaxImagesCount)) {
                $max_images_count = max(0, (int) $planMaxImagesCount);
            }
        }
    @endphp

    <script>
        // Video upload function. Small chunks are much more reliable on mobile networks.
        async function uploadVideoFile(input) {
            if (!input.files || !input.files[0]) {
                return;
            }

            const file = input.files[0];
            const maxSize = 100 * 1024 * 1024; // 100MB
            const allowedTypes = ['video/mp4', 'video/quicktime', 'video/x-msvideo', 'video/webm'];

            if (file.size > maxSize) {
                alert('@lang('ads.max_size'): 100MB');
                input.value = '';
                return;
            }

            if (!allowedTypes.includes(file.type)) {
                alert('@lang('ads.video_formats'): MP4, MOV, AVI, WebM');
                input.value = '';
                return;
            }

            // Show progress bar
            const uploadArea = document.getElementById('video-upload-area');
            const uploadContent = document.getElementById('video-upload-content');
            const progressDiv = document.getElementById('video-upload-progress');
            const progressBar = document.getElementById('video-progress-bar');
            const percentSpan = document.getElementById('video-upload-percent');
            const sizeSpan = document.getElementById('video-upload-size');

            if (uploadContent) uploadContent.classList.add('hidden');
            if (progressDiv) progressDiv.classList.remove('hidden');

            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            sizeSpan.textContent = `0 MB / ${fileSizeMB} MB`;

            // Use XMLHttpRequest for progress tracking
            const chunkSize = 5 * 1024 * 1024;
            const totalChunks = Math.ceil(file.size / chunkSize);
            const uploadId = crypto.randomUUID
                ? crypto.randomUUID()
                : ([1e7]+-1e3+-4e3+-8e3+-1e11).replace(/[018]/g, c =>
                    (c ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> c / 4).toString(16));
            let uploadedBytes = 0;

            const sendChunk = (chunk, chunkIndex) => new Promise((resolve, reject) => {
                const formData = new FormData();
                formData.append('file', chunk);
                formData.append('upload_id', uploadId);
                formData.append('chunk_index', chunkIndex);
                formData.append('total_chunks', totalChunks);
                formData.append('total_size', file.size);
                formData.append('extension', (file.name.split('.').pop() || '').toLowerCase());

                const xhr = new XMLHttpRequest();
                xhr.open('POST', '{{ route('ajaxStoreVideo', ['ad' => $ad]) }}');
                xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                xhr.timeout = 120000;
                xhr.upload.onprogress = (event) => {
                    if (!event.lengthComputable) return;
                    const currentBytes = uploadedBytes + event.loaded;
                    const percent = Math.min(99, Math.round((currentBytes / file.size) * 100));
                    progressBar.style.width = percent + '%';
                    percentSpan.textContent = percent + '%';
                    sizeSpan.textContent = `${(currentBytes / (1024 * 1024)).toFixed(2)} MB / ${fileSizeMB} MB`;
                };
                xhr.onload = () => {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        try {
                            const data = JSON.parse(xhr.responseText);
                            if (data.success || data.chunk_received) return resolve(data);
                            reject(new Error(data.error || 'Upload failed'));
                        } catch (error) {
                            reject(new Error('@lang('ads.error_processing_server_response')'));
                        }
                    } else {
                        reject(new Error('@lang('ads.error_uploading_video')'));
                    }
                };
                xhr.onerror = () => reject(new Error('@lang('ads.error_uploading_video')'));
                xhr.ontimeout = () => reject(new Error('@lang('ads.error_uploading_video')'));
                xhr.send(formData);
            });

            try {
                for (let chunkIndex = 0; chunkIndex < totalChunks; chunkIndex++) {
                    const start = chunkIndex * chunkSize;
                    const chunk = file.slice(start, Math.min(start + chunkSize, file.size));
                    let lastError;
                    for (let attempt = 0; attempt < 3; attempt++) {
                        try {
                            await sendChunk(chunk, chunkIndex);
                            lastError = null;
                            break;
                        } catch (error) {
                            lastError = error;
                            await new Promise(resolve => setTimeout(resolve, 1000 * (attempt + 1)));
                        }
                    }
                    if (lastError) throw lastError;
                    uploadedBytes += chunk.size;
                    const percent = Math.round((uploadedBytes / file.size) * 100);
                    progressBar.style.width = percent + '%';
                    percentSpan.textContent = percent + '%';
                    sizeSpan.textContent = `${(uploadedBytes / (1024 * 1024)).toFixed(2)} MB / ${fileSizeMB} MB`;
                }

                progressBar.style.width = '100%';
                percentSpan.textContent = '100%';
                setTimeout(() => location.reload(), 500);
            } catch (error) {
                alert(error.message || '@lang('ads.error_uploading_video')');
                input.value = '';
                if (uploadContent) uploadContent.classList.remove('hidden');
                if (progressDiv) progressDiv.classList.add('hidden');
            }
        }

        // Delete video function
        function deleteVideo(videoId) {
            if (!confirm('@lang('ads.confirm_delete_video')')) {
                return;
            }

            const url = '{{ route('deleteVideo', ['ad' => $ad, 'video' => 'VIDEO_ID']) }}'.replace('VIDEO_ID', videoId);
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                },
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.error || '@lang('ads.error_deleting_video')');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('@lang('ads.error_deleting_video')');
                });
        }
    </script>
</div>
