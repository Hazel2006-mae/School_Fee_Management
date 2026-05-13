<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['student_id', 'fee_type', 'amount', 'payment_method', 'payment_date', 'receipt_number', 'balance_after_payment'])]
class Payment extends Model
{
    use HasFactory;

    public const PAYMENT_METHODS = ['Cash', 'Check', 'Online'];
    public const FEE_TYPES = ['Tuition Fee', 'Miscellaneous Fee', 'Laboratory Fee', 'Uniform Fee', 'Other'];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_after_payment' => 'decimal:2',
        'payment_date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getInstallmentNumberAttribute(): int
    {
        return $this->student
            ? $this->student->payments()
                ->where('id', '<=', $this->id)
                ->count()
            : 0;
    }

    public static function generateReceiptNumber(): string
    {
        do {
            $receipt = 'OR-' . str_pad((string) mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (self::where('receipt_number', $receipt)->exists());

        return $receipt;
    }
}
