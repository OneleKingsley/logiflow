@php
  $code = 429;
  $title = 'Too Many Requests';
  $message = 'You\'ve made too many requests. Please wait a moment and try again.';
  $linkHref = route('home') ?? '/';
  $linkLabel = 'Back to Home';
  $requestId = request()->header('X-Request-Id');
@endphp

@include('errors.layout')
