@include('errors.page', [
    'code' => 500,
    'title' => __('Something went wrong'),
    'message' => __('An unexpected error occurred. Your saved answers and records are safe. Please try again in a moment.'),
])
