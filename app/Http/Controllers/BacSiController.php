<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BacSi;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BacSiController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && $user->VaiTro === 'bacsi') {
            return redirect()->route('bacsi.lich-hen.index');
        }

        $bacSis = BacSi::with('user')->orderBy('MaBacSi', 'desc')->get();
        return view('admin.bacsi.index', compact('bacSis'));
    }

    public function show($id = null)
    {
        $user = Auth::user();

        if ($user && $user->VaiTro === 'bacsi') {
            return $this->showProfile();
        }

        $bacSis = BacSi::with('user')->orderBy('MaBacSi', 'desc')->get();
        return view('admin.bacsi.index', compact('bacSis'));
    }

    /**
     * Admin thêm mới bác sĩ (tạo User + BacSi)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'HoTen' => 'required|string|max:100',
            'Email' => 'required|email|max:100|unique:users,Email',
            'SoDienThoai' => 'nullable|string|max:15',
            'MatKhau' => 'required|string|min:6',
            'SoGiayPhepHanhNghe' => 'required|string|max:100',
            'TrinhDoChuyenMon' => 'nullable|string|max:150',
            'SoNamKinhNghiem' => 'nullable|integer|min:0',
            'PhiKham' => 'nullable|numeric|min:0',
            'TrangThai' => 'required|string|max:50',
        ]);

        DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'HoTen' => $validated['HoTen'],
                'Email' => $validated['Email'],
                'SoDienThoai' => $validated['SoDienThoai'] ?? null,
                'MatKhau' => Hash::make($validated['MatKhau']),
                'VaiTro' => 'bacsi',
                'TrangThai' => 'HoatDong',
                'NgayTao' => now(),
            ]);

            BacSi::create([
                'MaUser' => $newUser->MaUser,
                'SoGiayPhepHanhNghe' => $validated['SoGiayPhepHanhNghe'],
                'TrinhDoChuyenMon' => $validated['TrinhDoChuyenMon'] ?? 'Bác sĩ nội tổng quát',
                'SoNamKinhNghiem' => $validated['SoNamKinhNghiem'] ?? 0,
                'PhiKham' => $validated['PhiKham'] ?? 200000,
                'TrangThai' => $validated['TrangThai'],
                'NgayTao' => now(),
            ]);
        });

        return redirect()->route('admin.bac-si.index')
            ->with('success', 'Đã thêm bác sĩ mới thành công!');
    }

    /**
     * Cập nhật bác sĩ (Admin sửa theo $id hoặc Bác sĩ tự cập nhật hồ sơ của mình)
     */
    public function update(Request $request, $id = null)
    {
        $currentUser = Auth::user();

        // NẾU LÀ ADMIN CẬP NHẬT BÁC SĨ TRONG TRANG QUẢN TRỊ
        if ($currentUser && $currentUser->VaiTro === 'admin' && $id !== null) {
            $bacSi = BacSi::with('user')->findOrFail($id);
            $targetUser = $bacSi->user;

            $validated = $request->validate([
                'HoTen' => 'required|string|max:100',
                'Email' => 'required|email|max:100|unique:users,Email,' . ($targetUser->MaUser ?? 0) . ',MaUser',
                'SoDienThoai' => 'nullable|string|max:15',
                'MatKhau' => 'nullable|string|min:6',
                'SoGiayPhepHanhNghe' => 'required|string|max:100',
                'TrinhDoChuyenMon' => 'nullable|string|max:150',
                'SoNamKinhNghiem' => 'nullable|integer|min:0',
                'PhiKham' => 'nullable|numeric|min:0',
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

            $bacSi->update([
                'SoGiayPhepHanhNghe' => $validated['SoGiayPhepHanhNghe'],
                'TrinhDoChuyenMon' => $validated['TrinhDoChuyenMon'] ?? 'Bác sĩ nội tổng quát',
                'SoNamKinhNghiem' => $validated['SoNamKinhNghiem'] ?? 0,
                'PhiKham' => $validated['PhiKham'] ?? 0,
                'TrangThai' => $validated['TrangThai'],
            ]);

            return redirect()->route('admin.bac-si.index')
                ->with('success', 'Đã cập nhật thông tin bác sĩ thành công!');
        }

        // NẾU LÀ BÁC SĨ TỰ CẬP NHẬT HỒ SƠ CỦA MÌNH
        $validated = $request->validate([
            'HoTen' => 'required|string|max:100',
            'Email' => 'required|email|max:100|unique:users,Email,' . $currentUser->MaUser . ',MaUser',
            'SoDienThoai' => 'nullable|string|max:15',
            'NgaySinh' => 'nullable|date',
            'GioiTinh' => 'nullable|string|max:10',
            'DiaChi' => 'nullable|string|max:255',
            'SoGiayPhepHanhNghe' => 'nullable|string|max:100',
            'TrinhDoChuyenMon' => 'nullable|string|max:150',
            'SoNamKinhNghiem' => 'nullable|integer|min:0',
            'TrangThai' => 'nullable|in:NhanLich,TamNgung',
            'GioiThieu' => 'nullable|string|max:1000',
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

        $actorProfile = BacSi::firstOrCreate(
            ['MaUser' => $currentUser->MaUser],
            [
                'TrangThai' => 'NhanLich',
                'NgayTao' => now(),
            ]
        );

        $actorProfile->update([
            'SoGiayPhepHanhNghe' => $validated['SoGiayPhepHanhNghe'] ?? $actorProfile->SoGiayPhepHanhNghe,
            'TrinhDoChuyenMon' => $validated['TrinhDoChuyenMon'] ?? $actorProfile->TrinhDoChuyenMon,
            'SoNamKinhNghiem' => $validated['SoNamKinhNghiem'] ?? $actorProfile->SoNamKinhNghiem,
            'TrangThai' => $validated['TrangThai'] ?? $actorProfile->TrangThai,
            'GioiThieu' => $validated['GioiThieu'] ?? $actorProfile->GioiThieu,
        ]);

        return redirect()->route('bacsi.thong-tin')
            ->with('success', 'Cập nhật thông tin hồ sơ bác sĩ thành công!');
    }

    public function destroy($id)
    {
        try {
            $bacSi = BacSi::findOrFail($id);
            $bacSi->delete();
            return redirect()->route('admin.bac-si.index')
                ->with('success', 'Đã xóa hồ sơ bác sĩ thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.bac-si.index')
                ->with('error', 'Không thể xóa bác sĩ đang có lịch làm việc hoặc lịch hẹn.');
        }
    }

    private function showProfile()
    {
        $user = Auth::user();
        $actorProfile = BacSi::firstOrCreate(
            ['MaUser' => $user->MaUser],
            [
                'TrangThai' => 'NhanLich',
                'NgayTao' => now(),
            ]
        );

        return view('profile.show', compact('user', 'actorProfile'));
    }
}
