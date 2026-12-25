@php
  $code = 400;
  $title = 'Bad Request';
  $message = 'We couldn\'t understand that request. Please check what you entered and try again.';
  $linkHref = route('home') ?? '/';
  $linkLabel = 'Back to Home';
  $requestId = request()->header('X-Request-Id');
@endphp

@include('errors.layout')
