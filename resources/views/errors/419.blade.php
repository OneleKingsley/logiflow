@php
  $code = 419;
  $title = 'Session Expired';
  $message = 'Your session has expired. Please refresh the page and try again.';
  $linkHref = url()->previous() ?? (route('home') ?? '/');
  $linkLabel = 'Try Again';
  $requestId = request()->header('X-Request-Id');
@endphp

@include('errors.layout')
