@vite(['resources/css/toast.css'])

<script>
    (function () {
        const menu = document.querySelector('.sidebar-menu');
        if (!menu) return;
        const key = 'sidebar_scroll_' + (window.location.pathname.split('/')[1] || 'app');
        const saved = sessionStorage.getItem(key);
        if (saved !== null) {
            menu.scrollTop = parseInt(saved, 10) || 0;
        }
        menu.addEventListener('scroll', function () {
            sessionStorage.setItem(key, menu.scrollTop);
        }, { passive: true });
    })();
</script>

@if(session('success') || session('error') || $errors->any())
    <div class="toast-container" id="globalToastContainer">
        @if(session('success'))
            <div class="toast-popup toast-success" data-autodismiss="3000">
                <div class="toast-content">{{ session('success') }}</div>
                <button type="button" class="toast-close" aria-label="Đóng">&times;</button>
                <div class="toast-progress"></div>
            </div>
        @endif

        @if(session('error'))
            <div class="toast-popup toast-error" data-autodismiss="3000">
                <div class="toast-content">{{ session('error') }}</div>
                <button type="button" class="toast-close" aria-label="Đóng">&times;</button>
                <div class="toast-progress"></div>
            </div>
        @endif

        @if($errors->any())
            <div class="toast-popup toast-error" data-autodismiss="3000">
                <div class="toast-content">
                    @if($errors->count() === 1)
                        {{ $errors->first() }}
                    @else
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <button type="button" class="toast-close" aria-label="Đóng">&times;</button>
                <div class="toast-progress"></div>
            </div>
        @endif
    </div>

    <script>
        (function () {
            const toasts = document.querySelectorAll('#globalToastContainer .toast-popup');
            toasts.forEach(function (toast) {
                const duration = parseInt(toast.getAttribute('data-autodismiss') || '3000', 10);
                const closeBtn = toast.querySelector('.toast-close');

                function dismissToast() {
                    if (toast.classList.contains('toast-hide')) return;
                    toast.classList.add('toast-hide');
                    setTimeout(function () {
                        toast.remove();
                    }, 300);
                }

                if (closeBtn) {
                    closeBtn.addEventListener('click', dismissToast);
                }

                setTimeout(dismissToast, duration);
            });
        })();
    </script>
@endif
