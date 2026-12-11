{{--
    Hands a signed-in member's saved, viewed and finished Learning Hub items to the page, so the
    learning store keeps them in the account. Visitors get nothing here: their items stay in the
    browser. Only public items are ever listed.
--}}
@auth
    @unless (auth()->user()->isAdmin())
        @php
            $state = ['saved' => [], 'viewed' => [], 'completed' => []];

            foreach (auth()->user()->learningActivities()->latest('updated_at')->get() as $entry) {
                $state[$entry->kind][] = ['type' => $entry->item_type, 'key' => $entry->item_key, 'title' => $entry->title, 'url' => $entry->url];
            }
        @endphp
        <script>
            window.cognitiaLearning = @js($state);
            window.cognitiaLearningUrl = @js(route('learn.progress'));
        </script>
    @endunless
@endauth
