import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/home.css',
                'resources/css/profile.css',
                'resources/css/toast.css',
                'resources/css/auth/layout.css',
                'resources/css/auth/login.css',
                'resources/css/auth/register.css',
                'resources/css/admin/layout.css',
                'resources/css/admin/crud.css',
                'resources/css/admin/dashboard.css',
                'resources/css/admin/bacsi.css',
                'resources/css/admin/benhnhan.css',
                'resources/css/admin/dichvu.css',
                'resources/css/admin/kho.css',
                'resources/css/admin/letan.css',
                'resources/css/admin/lichhen.css',
                'resources/css/admin/lichlamviec.css',
                'resources/css/admin/luong.css',
                'resources/css/admin/thanhtoan.css',
                'resources/css/admin/thongbao.css',
                'resources/css/admin/users.css',
                'resources/css/admin/ketquakham.css',
                'resources/css/admin/donthuoc.css',
                'resources/css/admin/lichsulichhen.css',
                'resources/css/bacsi/layout.css',
                'resources/css/letan/layout.css',
                'resources/css/letan/tiep-nhan.css',
                'resources/css/benhnhan/layout.css',
                'resources/css/benhnhan/datlich.css',
                'resources/css/benhnhan/dat-lich.css',
                'resources/js/app.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
