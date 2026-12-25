@php
  $code = 500;
  $title = 'Something Went Wrong';
  $message = 'We\'re sorry, but something went wrong on our end. Please try again later.';
  $linkHref = route('track') ?? '/track';
  $linkLabel = 'Go to Tracking';
  $requestId = request()->header('X-Request-Id');
@endphp

@include('errors.layout')
