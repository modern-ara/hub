<div
    class="grid lg:flex grid-cols-4 md:grid-cols-6 lg:grid-cols-8 gap-6 mt-6 container mx-auto
           rounded-2xl p-4 mb-6 text-xs md:text-sm lg:flex-wrap
           lg:flex-row
           .0
           justify-center
           justify-items-center">
    @foreach($featureBoxItems as $item)
        <a href="{{ $item['link'] }}"
           target="{{ $item['target'] }}"
           rel="{{ $item['rel'] }}"
           class="block rounded-2xl text-center lg:min-w-24">
            <img src="{{ $item['image'] }}"
                 alt="{{ $item['title'] }}"
                 class="w-full max-w-full object-contain mx-auto rounded-md lg:size-32">
            <div class="mt-2">
                <div class="featureBoxTitle font-semibold text-gray-800 dark:text-gray-100">
                    {{ $item['title'] }}
                </div>
            </div>
        </a>
    @endforeach
</div>
