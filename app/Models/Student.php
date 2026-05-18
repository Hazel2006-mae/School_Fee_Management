<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Models\FeeStructure;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['student_id', 'full_name', 'grade_level', 'section', 'guardian_name', 'guardian_contact', 'total_due', 'program_id'])]
class Student extends Model
{
    use HasFactory;

    protected $casts = [
        'total_due' => 'decimal:2',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Calculate and update the student's total due based on matching mandatory fee structures.
     */
    public function calculateTotalDue(): void
    {
        $mandatoryFees = FeeStructure::whereIn('grade_level', [$this->grade_level, 'All level'])
            ->where(function ($query) {
                $query->where('program_id', $this->program_id)
                    ->orWhereNull('program_id');
            })
            ->where('category', 'mandatory')
            ->sum('amount');

        $this->update(['total_due' => $mandatoryFees]);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function getAmountPaidAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function getRemainingBalanceAttribute(): float
    {
        return max($this->total_due - $this->amount_paid, 0);
    }

    public function getStatusAttribute(): string
    {
        return $this->remaining_balance <= 0 ? 'Settled' : 'Pending';
    }

    public function getNameAttribute(): string
    {
        return $this->full_name;
    }

    public function getYearLevelAttribute(): ?string
    {
        return $this->grade_level;
    }
}
