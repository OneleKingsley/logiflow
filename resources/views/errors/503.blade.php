@php
  $code = 503;
  $title = 'Service Unavailable';
  $message = 'The site is temporarily down for maintenance. Please check back soon.';
  $linkHref = route('home') ?? '/';
  $linkLabel = 'Back to Home';
  $requestId = request()->header('X-Request-Id');
@endphp

@include('errors.layout')
