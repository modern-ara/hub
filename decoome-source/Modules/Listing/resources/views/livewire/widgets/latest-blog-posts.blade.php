<div>
    @if($posts->count())
        <div class="container mx-auto mt-6">
            <div class="dark:bg-slate-900 bg-white rounded-2xl p-4 md:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg md:text-xl font-medium dark:text-neutral-100 text-neutral-800">
                        @lang('blog.news_and_articles')
                    </h3>

                    @if(Route::has('blog'))
                        <a href="{{ route('blog') }}" wire:navigate
                           class="text-sm text-blue-600 dark:text-blue-400 hover:underline">
                            @lang('forms.show_more')
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($posts as $post)
                        @php
                            $postImageRelative = $post->image ? 'storage/' . $post->image : null;
                            $postImageUrl = $postImageRelative && file_exists(public_path($postImageRelative))
                                ? '/' . $postImageRelative
                                : '/storage/photos/default_image.png';
                        @endphp

                        <article
                            class="rounded-2xl border border-slate-200 dark:border-slate-700 overflow-hidden bg-white dark:bg-slate-800">
                            @if(Route::has('blog.post_view'))
                                <a href="{{ route('blog.post_view', ['post' => $post->slug]) }}" wire:navigate>
                                    <img src="{{ $postImageUrl }}" alt="{{ $post->title }}"
                                         class="w-full h-44 object-cover">
                                </a>
                            @else
                                <img src="{{ $postImageUrl }}" alt="{{ $post->title }}"
                                     class="w-full h-44 object-cover">
                            @endif

                            <div class="p-4">
                                <div class="text-xs text-neutral-500 dark:text-neutral-400 mb-2">
                                    @formatDateDirect($post->created_at)
                                </div>

                                @if(Route::has('blog.post_view'))
                                    <a href="{{ route('blog.post_view', ['post' => $post->slug]) }}" wire:navigate
                                       class="font-semibold dark:text-neutral-100 text-neutral-800 line-clamp-2 hover:underline">
                                        {{ $post->title }}
                                    </a>
                                @else
                                    <h4 class="font-semibold dark:text-neutral-100 text-neutral-800 line-clamp-2">
                                        {{ $post->title }}
                                    </h4>
                                @endif

                                <p class="mt-2 text-sm text-neutral-600 dark:text-neutral-300 line-clamp-2">
                                    {{ \App\Helpers\ExcerptHelper::cleanHtmlExcerpt($post->body, 18) }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
