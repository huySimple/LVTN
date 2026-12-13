
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Phòng khám TH</title>

    @vite(['resources/css/auth/layout.css'])
    @yield('styles')
</head>
<body>

    <main class="auth-container">

        <div class="brand">
            <h1>Phòng khám TH</h1>
            <p>Chăm sóc sức khỏe - Đặt lịch khám dễ dàng</p>
        </div>

        @yield('content')

    </main>

    @include('partials.toast')

</body>
</html>
