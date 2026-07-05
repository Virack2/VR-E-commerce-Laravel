<div class="bg-neutral-400 text-white h-[var(--header-height)] sticky top-0 w-full flex items-center justify-center px-4 md:px-10 xl:px-25">
    <div class="relative flex size-full max-w-screen-4xl items-center justify-between">
        <div class="flex align-center gap-4">
            <p>{{ __('site.str_home') }}</p>
            <p>{{ __('site.str_about') }}</p>
        </div>
        <div class="right">
            <div class="flex items-center gap-2">
                @php
                    $currentRoute = Route::currentRouteName();
                    $params = request()->route()->parameters();
                @endphp
                <a href="{{ route($currentRoute, array_merge($params, ['locale' => 'en'])) }}" class="flex align-center overflow-hidden size-10 rounded-xl bg-light/5 transition-colors duration-300 md:block can-hover:hover:bg-light/10">
                    <div class="overflow-hidden relative size-5 mx-auto rounded-4">
                        <img class="size-full transition object-cover object-center opacity-100" src="{{ asset('Images/Lang/ic_en.svg') }}" />
                    </div>
                </a>
                <a href="{{ route($currentRoute, array_merge($params, ['locale' => 'km'])) }}" class="flex align-center overflow-hidden size-10 rounded-xl bg-light/5 transition-colors duration-300 md:block can-hover:hover:bg-light/10">
                    <div class="overflow-hidden relative size-5 mx-auto rounded-4">
                        <img class="size-full transition object-cover object-center opacity-100" src="{{ asset('Images/Lang/ic_kh.svg') }}" />
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
