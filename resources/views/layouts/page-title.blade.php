@php
    $pageTitle = match (request()->route()?->getName()) {
        'dashboard' => __('feed'),
        'posts.index' => __('posts'),
        'posts.show' => __('post'),
        'posts.create' => __('new post'),
        'posts.edit' => __('edit post'),
        'profile.edit' => __('profile'),
        'login' => __('login'),
        'register' => __('register'),
        'password.request' => __('forgot password'),
        'password.reset' => __('reset password'),
        'password.confirm' => __('confirm password'),
        'verification.notice' => __('verify email'),
        'helloworld' => __('hello world'),
        default => null,
    };
@endphp
<title>{{ $pageTitle === null ? 'myblog' : 'myblog - '.$pageTitle }}</title>
