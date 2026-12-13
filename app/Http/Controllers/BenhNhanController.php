<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BenhNhan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BenhNhanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && $user->VaiTro === 'benhnhan') {
            return $this->showProfile();
        }

        $benhNhans = BenhNhan::with('user')->orderBy('MaBenhNhan', 'desc')->get();
        return view('admin.benhnhan.index', compact('benhNhans'));
    }

    public function show($id = null)
    {
        $user = Auth::user();

        if ($user && $user->VaiTro === 'benhnhan') {
            return $this->showProfile();
        }

        $benhNhans = BenhNhan::with('user')->orderBy('MaBenhNhan', 'desc')->get();
        return view('admin.benhnhan.index', compact('benhNhans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'HoTen' => 'required|string|max:100',
            'Email' => 'required|email|max:100|unique:users,Email',
            'SoDienThoai' => 'nullable|string|max:15',
            'GioiTinh' => 'nullable|string|max:10',
            'DiaChi' => 'nullable|string|max:255',
            'MatKhau' => 'required|string|min:6',
            'CCCD' => 'nullable|string|max:20|unique:benhnhan,CCCD',
            'NguoiLienHeKhanCap' => 'nullable|string|max:150',
            'TienSuBenh' => 'nullable|string|max:500',
            'DiUng' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'HoTen' => $validated['HoTen'],
                'Email' => $validated['Email'],
                'SoDienThoai' => $validated['SoDienThoai'] ?? null,
                'GioiTinh' => $validated['GioiTinh'] ?? null,
                'DiaChi' => $validated['DiaChi'] ?? null,
                'MatKhau' => Hash::make($validated['MatKhau']),
                'VaiTro' => 'benhnhan',
                'TrangThai' => 'HoatDong',
                'NgayTao' => now(),
            ]);

            BenhNhan::create([
                'MaUser' => $newUser->MaUser,
                'MaBenhNhanCode' => 'BN' . str_pad($newUser->MaUser, 4, '0', STR_PAD_LEFT),
                'CCCD' => $validated['CCCD'] ?: null,
                'NguoiLienHeKhanCap' => $validated['NguoiLienHeKhanCap'] ?: null,
                'TienSuBenh' => $validated['TienSuBenh'] ?? null,
                'DiUng' => $validated['DiUng'] ?? null,
                'NgayTao' => now(),
            ]);
        });

        $routePrefix = Auth::user()->VaiTro === 'letan' ? 'letan' : 'admin';
        return redirect()->route($routePrefix . '.benh-nhan.index')
            ->with('success', 'Đã thêm hồ sơ bệnh nhân mới thành công!');
    }

    public function update(Request $request, $id = null)
    {
        $currentUser = Auth::user();

        // NẾU LÀ ADMIN HOẶC LỄ TÂN CẬP NHẬT HỒ SƠ BỆNH NHÂN THEO $id
        if ($currentUser && in_array($currentUser->VaiTro, ['admin', 'letan']) && $id !== null) {
            $benhNhan = BenhNhan::with('user')->findOrFail($id);
            $targetUser = $benhNhan->user;

            $validated = $request->validate([
                'HoTen' => 'required|string|max:100',
                'Email' => 'required|email|max:100|unique:users,Email,' . ($targetUser->MaUser ?? 0) . ',MaUser',
                'SoDienThoai' => 'nullable|string|max:15',
                'GioiTinh' => 'nullable|string|max:10',
                'DiaChi' => 'nullable|string|max:255',
                'CCCD' => 'nullable|string|max:20|unique:benhnhan,CCCD,' . $benhNhan->MaBenhNhan . ',MaBenhNhan',
                'NguoiLienHeKhanCap' => 'nullable|string|max:150',
                'TienSuBenh' => 'nullable|string|max:500',
                'DiUng' => 'nullable|string|max:500',
            ]);

            if ($targetUser) {
                $targetUser->update([
                    'HoTen' => $validated['HoTen'],
                    'Email' => $validated['Email'],
                    'SoDienThoai' => $validated['SoDienThoai'] ?? null,
                    'GioiTinh' => $validated['GioiTinh'] ?? null,
                    'DiaChi' => $validated['DiaChi'] ?? null,
                ]);
            }

            $benhNhan->update([
                'CCCD' => $validated['CCCD'] ?: null,
                'NguoiLienHeKhanCap' => $validated['NguoiLienHeKhanCap'] ?: null,
                'TienSuBenh' => $validated['TienSuBenh'] ?? null,
                'DiUng' => $validated['DiUng'] ?? null,
            ]);

            $routePrefix = $currentUser->VaiTro === 'letan' ? 'letan' : 'admin';
            return redirect()->route($routePrefix . '.benh-nhan.index')
                ->with('success', 'Đã cập nhật hồ sơ bệnh nhân thành công!');
        }

        // NẾU LÀ BỆNH NHÂN TỰ CẬP NHẬT HỒ SƠ CỦA MÌNH
        $actorProfile = BenhNhan::firstOrCreate(
            ['MaUser' => $currentUser->MaUser],
            [
                'MaBenhNhanCode' => 'BN' . str_pad($currentUser->MaUser, 4, '0', STR_PAD_LEFT),
                'NgayTao' => now(),
            ]
        );

        $validated = $request->validate([
            'HoTen' => 'required|string|max:100',
            'Email' => 'required|email|max:100|unique:users,Email,' . $currentUser->MaUser . ',MaUser',
            'SoDienThoai' => 'nullable|string|max:15',
            'NgaySinh' => 'nullable|date',
            'GioiTinh' => 'nullable|string|max:10',
            'DiaChi' => 'nullable|string|max:255',
            'CCCD' => 'nullable|string|max:20|unique:benhnhan,CCCD,' . $actorProfile->MaBenhNhan . ',MaBenhNhan',
            'NguoiLienHeKhanCap' => 'nullable|string|max:150',
            'TienSuBenh' => 'nullable|string|max:500',
            'DiUng' => 'nullable|string|max:500',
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

        $actorProfile->update([
            'CCCD' => $validated['CCCD'] ?: null,
            'NguoiLienHeKhanCap' => $validated['NguoiLienHeKhanCap'] ?: null,
            'TienSuBenh' => $validated['TienSuBenh'] ?? null,
            'DiUng' => $validated['DiUng'] ?? null,
        ]);

        return redirect()->route('benhnhan.thong-tin')
            ->with('success', 'Cập nhật thông tin hồ sơ thành công!');
    }

    public function destroy($id)
    {
        $routePrefix = Auth::user()->VaiTro === 'letan' ? 'letan' : 'admin';
        try {
            $benhNhan = BenhNhan::findOrFail($id);
            $benhNhan->delete();
            return redirect()->route($routePrefix . '.benh-nhan.index')
                ->with('success', 'Đã xóa hồ sơ bệnh nhân thành công!');
        } catch (\Exception $e) {
            return redirect()->route($routePrefix . '.benh-nhan.index')
                ->with('error', 'Không thể xóa bệnh nhân đã có lịch sử khám bệnh.');
        }
    }

    private function showProfile()
    {
        $user = Auth::user();
        $actorProfile = BenhNhan::firstOrCreate(
            ['MaUser' => $user->MaUser],
            [
                'MaBenhNhanCode' => 'BN' . str_pad($user->MaUser, 4, '0', STR_PAD_LEFT),
                'NgayTao' => now(),
            ]
        );

        return view('profile.show', compact('user', 'actorProfile'));
    }
}
