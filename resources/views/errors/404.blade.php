@include('errors.page', [
    'code' => 404,
    'title' => __('Page not found'),
    'message' => __('The page you were looking for does not exist or may have moved.'),
    'scene' => 'sleeping-baby',
])
