@php($reason = $exception->getMessage())

@include('errors.page', [
    'code' => 403,
    'title' => __('This page is private'),
    'message' => $reason !== '' && $reason !== 'This action is unauthorized.'
        ? $reason
        : __('Your account does not have access to this page. Child records are only visible to the people the parent has allowed.'),
])
