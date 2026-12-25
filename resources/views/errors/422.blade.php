@php
  $code = 422;
  $title = 'Unprocessable Entity';
  $message = 'The information you provided could not be processed. Please correct the form and try again.';
  $linkHref = route('home') ?? '/';
  $linkLabel = 'Back to Home';
  $requestId = request()->header('X-Request-Id');
@endphp

@include('errors.layout')
