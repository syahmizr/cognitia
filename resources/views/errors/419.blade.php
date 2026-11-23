@include('errors.page', [
    'code' => 419,
    'title' => __('Your session has expired'),
    'message' => __('For your security, the page expired. Please go back, refresh and try again.'),
])
