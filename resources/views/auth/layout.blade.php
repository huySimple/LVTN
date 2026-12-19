
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Phòng khám TH</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">

    @vite(['resources/css/auth/layout.css'])
    @yield('styles')
</head>
<body>

    <main class="auth-container">

        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Phòng khám TH" style="width: 56px; height: 56px; object-fit: contain; margin: 0 auto 12px; display: block;">
            <h1>Phòng khám TH</h1>
            <p>Chăm sóc sức khỏe - Đặt lịch khám dễ dàng</p>
        </div>

        @yield('content')

    </main>

    @include('partials.toast')

</body>
</html>
