@php
  $code = 404;
  $title = 'Page Not Found';
  $message = 'The page you\'re looking for doesn\'t exist or has been moved.';
  $linkHref = route('home') ?? '/';
  $linkLabel = 'Back to Home';
  $requestId = request()->header('X-Request-Id');
@endphp

@include('errors.layout')
