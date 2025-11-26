<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Employee Management System')</title>
  @yield('css')
  <!-- <link rel="stylesheet" href="/css/login.css">
  <link rel="stylesheet" href="/css/register.css"> -->
  <style>
    /* Use a reliable system UI font stack so the same font appears across pages
       without needing local font files. On Windows this picks 'Segoe UI'. */
    :root { --app-font: 'Segoe UI', system-ui, -apple-system, 'Roboto', 'Helvetica Neue', Arial, sans-serif; }
    html, body, input, textarea, button, select {
      font-family: var(--app-font);
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }
  </style>
</head>
<body>

 

  <main>
    @yield('content')
  </main>

@yield('scripts')
