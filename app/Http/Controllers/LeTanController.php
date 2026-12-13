<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeTan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class LeTanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && $user->VaiTro === 'letan') {
            return redirect()->route('letan.tiep-nhan');
        }

        $leTans = LeTan::with('user')->orderBy('MaLeTan', 'desc')->get();
        return view('admin.letan.index', compact('leTans'));
    }

    public function show($id = null)
    {
        $user = Auth::user();

        if ($user && $user->VaiTro === 'letan') {
            return $this->showProfile();
        }

        $leTans = LeTan::with('user')->orderBy('MaLeTan', 'desc')->get();
        return view('admin.letan.index', compact('leTans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'HoTen' => 'required|string|max:100',
            'Email' => 'required|email|max:100|unique:users,Email',
            'SoDienThoai' => 'nullable|string|max:15',
            'MatKhau' => 'required|string|min:6',
            'MaNhanVien' => 'nullable|string|max:50',
            'NgayVaoLam' => 'nullable|date',
            'TrangThai' => 'required|string|max:50',
        ]);

        DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'HoTen' => $validated['HoTen'],
                'Email' => $validated['Email'],
                'SoDienThoai' => $validated['SoDienThoai'] ?? null,
                'MatKhau' => Hash::make($validated['MatKhau']),
                'VaiTro' => 'letan',
                'TrangThai' => 'HoatDong',
                'NgayTao' => now(),
            ]);

            LeTan::create([
                'MaUser' => $newUser->MaUser,
                'MaNhanVien' => $validated['MaNhanVien'] ?: ('LT' . str_pad($newUser->MaUser, 3, '0', STR_PAD_LEFT)),
                'NgayVaoLam' => $validated['NgayVaoLam'] ?? now()->toDateString(),
                'TrangThai' => $validated['TrangThai'],
                'NgayTao' => now(),
            ]);
        });

        return redirect()->route('admin.le-tan.index')
            ->with('success', 'Đã thêm nhân viên lễ tân mới thành công!');
    }

    public function update(Request $request, $id = null)
    {
        $currentUser = Auth::user();

        // NẾU LÀ ADMIN CẬP NHẬT LỄ TÂN
        if ($currentUser && $currentUser->VaiTro === 'admin' && $id !== null) {
            $leTan = LeTan::with('user')->findOrFail($id);
            $targetUser = $leTan->user;

            $validated = $request->validate([
                'HoTen' => 'required|string|max:100',
                'Email' => 'required|email|max:100|unique:users,Email,' . ($targetUser->MaUser ?? 0) . ',MaUser',
                'SoDienThoai' => 'nullable|string|max:15',
                'MatKhau' => 'nullable|string|min:6',
                'MaNhanVien' => 'nullable|string|max:50',
                'NgayVaoLam' => 'nullable|date',
                'TrangThai' => 'required|string|max:50',
            ]);

            if ($targetUser) {
                $uData = [
                    'HoTen' => $validated['HoTen'],
                    'Email' => $validated['Email'],
                    'SoDienThoai' => $validated['SoDienThoai'] ?? null,
                ];
                if (!empty($validated['MatKhau'])) {
                    $uData['MatKhau'] = Hash::make($validated['MatKhau']);
                }
                $targetUser->update($uData);
            }

            $leTan->update([
                'MaNhanVien' => $validated['MaNhanVien'] ?: $leTan->MaNhanVien,
                'NgayVaoLam' => $validated['NgayVaoLam'] ?? $leTan->NgayVaoLam,
                'TrangThai' => $validated['TrangThai'],
            ]);

            return redirect()->route('admin.le-tan.index')
                ->with('success', 'Đã cập nhật thông tin lễ tân thành công!');
        }

        // NẾU LÀ LỄ TÂN TỰ CẬP NHẬT HỒ SƠ CỦA MÌNH
        $validated = $request->validate([
            'HoTen' => 'required|string|max:100',
            'Email' => 'required|email|max:100|unique:users,Email,' . $currentUser->MaUser . ',MaUser',
            'SoDienThoai' => 'nullable|string|max:15',
            'NgaySinh' => 'nullable|date',
            'GioiTinh' => 'nullable|string|max:10',
            'DiaChi' => 'nullable|string|max:255',
            'NgayVaoLam' => 'nullable|date',
            'MatKhau' => 'nullable|string|min:8|confirmed',
        ]);

        $userData = [
            'HoTen' => $validated['HoTen'],
            'Email' => $validated['Email'],
            'SoDienThoai' => $validated['SoDienThoai'] ?? null,
            'NgaySinh' => $validated['NgaySinh'] ?? null,
            'GioiTinh' => $validated['GioiTinh'] ?? null,
            'DiaChi' => $validated['DiaChi'] ?? null,
        ];

        if (!empty($validated['MatKhau'])) {
            $userData['MatKhau'] = Hash::make($validated['MatKhau']);
        }

        $currentUser->update($userData);

        $actorProfile = LeTan::firstOrCreate(
            ['MaUser' => $currentUser->MaUser],
            [
                'MaNhanVien' => 'LT' . str_pad($currentUser->MaUser, 3, '0', STR_PAD_LEFT),
                'TrangThai' => 'DangLamViec',
                'NgayTao' => now(),
            ]
        );

        if (array_key_exists('NgayVaoLam', $validated)) {
            $actorProfile->update([
                'NgayVaoLam' => $validated['NgayVaoLam'],
            ]);
        }

        return redirect()->route('letan.thong-tin')
            ->with('success', 'Cập nhật thông tin hồ sơ lễ tân thành công!');
    }

    public function destroy($id)
    {
        try {
            $leTan = LeTan::findOrFail($id);
            $leTan->delete();
            return redirect()->route('admin.le-tan.index')
                ->with('success', 'Đã xóa hồ sơ lễ tân thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.le-tan.index')
                ->with('error', 'Không thể xóa nhân viên lễ tân này.');
        }
    }

    private function showProfile()
    {
        $user = Auth::user();
        $actorProfile = LeTan::firstOrCreate(
            ['MaUser' => $user->MaUser],
            [
                'MaNhanVien' => 'LT' . str_pad($user->MaUser, 3, '0', STR_PAD_LEFT),
                'TrangThai' => 'DangLamViec',
                'NgayTao' => now(),
            ]
        );

        return view('profile.show', compact('user', 'actorProfile'));
    }
}
