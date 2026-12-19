<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\UploadedFile;

class ThanhToan extends Model
{
    protected $table = 'thanhtoan';
    protected $primaryKey = 'MaThanhToan';

    public $timestamps = false;

    protected $fillable = [
        'MaLichHen',
        'MaNguoiThu',
        'TienDichVu',
        'TienThuoc',
        'SoTien',
        'PhuongThuc',
        'MaGiaoDich',
        'TrangThai',
        'NgayThanhToan',
        'NgayTao',
    ];

    public const RECEIPT_DIR = 'uploads/bienlai';
    public const RECEIPT_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function lichhen(): BelongsTo
    {
        return $this->belongsTo(LichHen::class, 'MaLichHen', 'MaLichHen');
    }

    public function nguoiThu(): BelongsTo
    {
        return $this->belongsTo(User::class, 'MaNguoiThu', 'MaUser');
    }

    /**
     * Tìm đường dẫn tương đối của ảnh biên lai theo quy ước tt_{MaThanhToan}.{ext}
     * (Không cần thêm cột vào database).
     */
    public function getReceiptRelativePath(): ?string
    {
        foreach (self::RECEIPT_EXTENSIONS as $ext) {
            $relative = self::RECEIPT_DIR . '/tt_' . $this->MaThanhToan . '.' . $ext;
            if (is_file(public_path($relative))) {
                return $relative;
            }
        }

        return null;
    }

    public function hasReceipt(): bool
    {
        return $this->getReceiptRelativePath() !== null;
    }

    public function getReceiptUrl(): ?string
    {
        $relative = $this->getReceiptRelativePath();
        if (!$relative) {
            return null;
        }

        $version = @filemtime(public_path($relative)) ?: time();
        return asset($relative) . '?v=' . $version;
    }

    /**
     * Lưu (hoặc ghi đè) file ảnh biên lai theo tên tt_{MaThanhToan}.{ext}.
     */
    public function saveReceiptFile(UploadedFile $file): string
    {
        $dir = public_path(self::RECEIPT_DIR);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // Xóa ảnh biên lai cũ (nếu khác đuôi mở rộng) để tránh trùng file
        foreach (self::RECEIPT_EXTENSIONS as $oldExt) {
            $oldFile = $dir . DIRECTORY_SEPARATOR . 'tt_' . $this->MaThanhToan . '.' . $oldExt;
            if (is_file($oldFile)) {
                @unlink($oldFile);
            }
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        if (!in_array($ext, self::RECEIPT_EXTENSIONS, true)) {
            $ext = 'jpg';
        }

        $fileName = 'tt_' . $this->MaThanhToan . '.' . $ext;
        $file->move($dir, $fileName);

        return self::RECEIPT_DIR . '/' . $fileName;
    }

    public function getTransferContent(): string
    {
        $code = $this->lichhen->MaPhieuHen ?? ('TT' . str_pad((string) $this->MaThanhToan, 4, '0', STR_PAD_LEFT));
        return 'PKTH ' . $code;
    }

    public function getVietQrUrl(): string
    {
        $bankId = rawurlencode((string) config('services.vietqr.bank_id', 'TCB'));
        $accountNo = rawurlencode((string) config('services.vietqr.account_no', '19030000000000'));
        $template = rawurlencode((string) config('services.vietqr.template', 'compact2'));
        $amount = (int) round((float) ($this->SoTien ?? 0));
        $addInfo = rawurlencode($this->getTransferContent());
        $accountName = rawurlencode((string) config('services.vietqr.account_name', 'PHONG KHAM NOI TONG QUAT TH'));

        return "https://img.vietqr.io/image/{$bankId}-{$accountNo}-{$template}.png?amount={$amount}&addInfo={$addInfo}&accountName={$accountName}";
    }
}
