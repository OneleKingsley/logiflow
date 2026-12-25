@php
  $code = 403;
  $title = 'Forbidden';
  $message = 'You don\'t have permission to view this page. Sign in with an account that has access, or go back to the home page.';
  $linkHref = route('home') ?? '/';
  $linkLabel = 'Back to Home';
  $requestId = request()->header('X-Request-Id');
@endphp

@include('errors.layout')
