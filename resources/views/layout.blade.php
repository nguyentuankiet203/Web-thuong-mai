{{-- resources/views/layout.blade.php --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    @if(session('role') === 'admin')
    @include('layouts.admin_header')
    @else
        @include('layouts.user_header')
    @endif

    <div class="container">
        @yield('content')
    </div>
    @include('layouts.footer')
</body>
</html>
