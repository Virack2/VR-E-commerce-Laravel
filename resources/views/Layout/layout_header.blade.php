<div class="bg-neutral-400 text-white header-height sticky top-0 w-full flex items-center justify-center px-4 md:px-10 xl:px-25">
    <div class="relative flex size-full max-w-screen-4xl items-center justify-between">
        <div class="flex align-center gap-4">
            <a href="{{ route('categories.index', app()->getLocale()) }}" class="text-sm">{{ __('strings.str_categories') }}</a>
            <p class="text-sm">{{ __('strings.str_about') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <div x-data="{ open: false }" @click.away="open = false" class="relative inline-block text-left">
                <button @click="open = !open" type="button" class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white/5 px-3 py-2 text-sm text-primary-400 can-hover:hover:bg-light/10">
                    {{ __('strings.str_my_account') }}
                    <svg viewBox="0 0 20 20" fill="currentColor" class="-mr-1 size-5">
                        <path d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
                    </svg>
                </button>
                <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95"
                    class="absolute right-0 z-10 mt-1 w-56 origin-top-right rounded-md border border-[var(--white-op-5)] bg-neutral-400 outline-1 -outline-offset-1 outline-white/10 shadow-lg" style="display: none;">
                    <div class="py-1">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-white">{{ __('strings.str_register') }}</a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-white">{{ __('strings.str_login') }}</a>
                        <a href="{{ route('admin.login') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-white/5 hover:text-white">{{ __('strings.str_login_as_admin') }}</a>
                        <form action="#" method="POST">
                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-gray-300 hover:bg-white/5 hover:text-white">Sign out</button>
                        </form>
                    </div>
                </div>
            </div>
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
