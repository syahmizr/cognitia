{{--
    Shown by the service worker when there is no connection. It is fetched without cookies, so it
    never contains account or child information. Saved pages are listed from this browser only.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => __('You are offline')])
    </head>
    <body class="min-h-screen bg-canvas text-ink">
        <main class="mx-auto flex max-w-xl flex-col items-start gap-6 px-4 py-16 sm:px-6">
            <span class="flex size-12 items-center justify-center rounded-xl bg-primary text-on-primary"><x-app-logo-icon class="size-7" /></span>
            <div>
                <h1 class="text-3xl text-ink">{{ __('You are offline') }}</h1>
                <p class="mt-2 text-lg text-ink-soft">{{ __('This page needs an internet connection. Learning Hub pages you saved for offline reading still open.') }}</p>
            </div>

            <section x-data="offlineList" class="w-full" aria-labelledby="saved-offline-heading">
                <h2 id="saved-offline-heading" class="font-display text-xl text-ink">{{ __('Saved for offline reading') }}</h2>
                <ul class="mt-3 space-y-2" x-show="pages.length > 0">
                    <template x-for="page in pages" :key="page.url">
                        <li><a :href="page.url" class="c-card-link block p-4 font-medium text-ink" x-text="page.title"></a></li>
                    </template>
                </ul>
                <p class="mt-3 text-ink-soft" x-show="pages.length === 0">{{ __('No pages saved yet. When you are online, open a Learning Hub topic and choose "Save for offline".') }}</p>
            </section>

            <p class="text-sm text-ink-muted">{{ __('Child profiles, screenings, observations, appointments and reports are never saved on this device. Reconnect to see them.') }}</p>
            <button type="button" onclick="window.location.reload()" class="inline-flex min-h-11 items-center rounded-full bg-primary px-5 font-medium text-on-primary">{{ __('Try again') }}</button>
        </main>
        @fluxScripts
    </body>
</html>
