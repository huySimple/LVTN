<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('MaUser', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'HoTen' => 'required|string|max:100',
            'Email' => 'required|email|max:100|unique:users,Email',
            'SoDienThoai' => 'nullable|string|max:15',
            'VaiTro' => 'required|in:admin,bacsi,letan,benhnhan',
            'TrangThai' => 'required|string|max:50',
            'MatKhau' => 'required|string|min:6',
        ]);

        User::create([
            'HoTen' => $validated['HoTen'],
            'Email' => $validated['Email'],
            'SoDienThoai' => $validated['SoDienThoai'] ?? null,
            'VaiTro' => $validated['VaiTro'],
            'TrangThai' => $validated['TrangThai'],
            'MatKhau' => Hash::make($validated['MatKhau']),
            'NgayTao' => now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Đã tạo tài khoản người dùng mới thành công!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'HoTen' => 'required|string|max:100',
            'Email' => 'required|email|max:100|unique:users,Email,' . $user->MaUser . ',MaUser',
            'SoDienThoai' => 'nullable|string|max:15',
            'VaiTro' => 'required|in:admin,bacsi,letan,benhnhan',
            'TrangThai' => 'required|string|max:50',
            'MatKhau' => 'nullable|string|min:6',
        ]);

        $data = [
            'HoTen' => $validated['HoTen'],
            'Email' => $validated['Email'],
            'SoDienThoai' => $validated['SoDienThoai'] ?? null,
            'VaiTro' => $validated['VaiTro'],
            'TrangThai' => $validated['TrangThai'],
        ];

        if (!empty($validated['MatKhau'])) {
            $data['MatKhau'] = Hash::make($validated['MatKhau']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Đã cập nhật tài khoản người dùng thành công!');
    }

    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();
            return redirect()->route('admin.users.index')
                ->with('success', 'Đã xóa tài khoản người dùng thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Không thể xóa tài khoản đang có dữ liệu hồ sơ liên kết.');
        }
    }
}
