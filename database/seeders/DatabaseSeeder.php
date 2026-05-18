<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $bscs = \App\Models\Program::where('code', 'BSCS')->first();
        $bsit = \App\Models\Program::where('code', 'BSIT')->first();

        $students = [
            [
                'student_id' => 'S2026001',
                'full_name' => 'Alice Johnson',
                'grade_level' => '1st Year',
                'program_id' => $bscs ? $bscs->id : null,
                'section' => 'BSCS-B',
                'guardian_name' => 'Mary Johnson',
                'guardian_contact' => '555-0101',
                'total_due' => 20000,
            ],
            [
                'student_id' => 'S2026002',
                'full_name' => 'Bob Williams',
                'grade_level' => '2nd Year',
                'program_id' => $bsit ? $bsit->id : null,
                'section' => 'BSIT-A',
                'guardian_name' => 'John Williams',
                'guardian_contact' => '555-0102',
                'total_due' => 18000,
            ],
            [
                'student_id' => 'S2026003',
                'full_name' => 'Charlie Brown',
                'grade_level' => '3rd Year',
                'program_id' => $bsit ? $bsit->id : null,
                'section' => 'BSCPE',
                'guardian_name' => 'Patricia Brown',
                'guardian_contact' => '555-0103',
                'total_due' => 25000,
            ],
        ];

        foreach ($students as $studentData) {
            Student::create($studentData);
        }

        $student = Student::where('student_id', 'S2026001')->first();
        if ($student) {
            Payment::create([
                'student_id' => $student->id,
                'fee_type' => 'Tuition Fee',
                'payment_method' => 'Cash',
                'amount' => 5000,
                'payment_date' => now()->subDays(10)->toDateString(),
                'receipt_number' => Payment::generateReceiptNumber(),
                'balance_after_payment' => 15000,
            ]);

            Payment::create([
                'student_id' => $student->id,
                'fee_type' => 'Tuition Fee',
                'payment_method' => 'Online',
                'amount' => 5000,
                'payment_date' => now()->subDays(3)->toDateString(),
                'receipt_number' => Payment::generateReceiptNumber(),
                'balance_after_payment' => 10000,
            ]);
        }
    }
}
