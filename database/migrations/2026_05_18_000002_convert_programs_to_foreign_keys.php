<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Seed default programs
        $defaults = [
            ['code' => 'BSIT', 'name' => 'Bachelor of Science in Information Technology', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'BSCS', 'name' => 'Bachelor of Science in Computer Science', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'BSA', 'name' => 'Bachelor of Science in Accountancy', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'SHS STEM', 'name' => 'Senior High School - STEM', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ABM', 'name' => 'Accountancy, Business, and Management', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('programs')->insert($defaults);

        // 2. Add program_id columns to students and fee_structures
        Schema::table('students', function (Blueprint $table) {
            $table->unsignedBigInteger('program_id')->nullable()->after('grade_level');
            $table->foreign('program_id')->references('id')->on('programs')->onDelete('set null');
        });

        Schema::table('fee_structures', function (Blueprint $table) {
            $table->unsignedBigInteger('program_id')->nullable()->after('grade_level');
            $table->foreign('program_id')->references('id')->on('programs')->onDelete('set null');
        });

        // 3. Migrate existing student program data to program_id
        $students = DB::table('students')->get();
        foreach ($students as $student) {
            if (!empty($student->program)) {
                // Find or create matching program
                $program = DB::table('programs')->where('code', $student->program)->first();
                if (!$program) {
                    $programId = DB::table('programs')->insertGetId([
                        'code' => $student->program,
                        'name' => $student->program,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                } else {
                    $programId = $program->id;
                }

                DB::table('students')->where('id', $student->id)->update(['program_id' => $programId]);
            }
        }

        // 4. Migrate existing fee_structure program data to program_id
        $fees = DB::table('fee_structures')->get();
        foreach ($fees as $fee) {
            if (!empty($fee->program)) {
                // Find or create matching program
                $program = DB::table('programs')->where('code', $fee->program)->first();
                if (!$program) {
                    $programId = DB::table('programs')->insertGetId([
                        'code' => $fee->program,
                        'name' => $fee->program,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                } else {
                    $programId = $program->id;
                }

                DB::table('fee_structures')->where('id', $fee->id)->update(['program_id' => $programId]);
            }
        }

        // 5. Drop the old program string columns
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('program');
        });

        Schema::table('fee_structures', function (Blueprint $table) {
            $table->dropColumn('program');
        });
    }

    public function down(): void
    {
        // 1. Re-add program string columns
        Schema::table('students', function (Blueprint $table) {
            $table->string('program')->nullable()->after('grade_level');
        });

        Schema::table('fee_structures', function (Blueprint $table) {
            $table->string('program')->nullable()->after('grade_level');
        });

        // 2. Re-populate the old columns from programs table
        $students = DB::table('students')->get();
        foreach ($students as $student) {
            if ($student->program_id) {
                $program = DB::table('programs')->where('id', $student->program_id)->first();
                if ($program) {
                    DB::table('students')->where('id', $student->id)->update(['program' => $program->code]);
                }
            }
        }

        $fees = DB::table('fee_structures')->get();
        foreach ($fees as $fee) {
            if ($fee->program_id) {
                $program = DB::table('programs')->where('id', $fee->program_id)->first();
                if ($program) {
                    DB::table('fee_structures')->where('id', $fee->id)->update(['program' => $program->code]);
                }
            }
        }

        // 3. Drop foreign keys and program_id columns
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['program_id']);
            $table->dropColumn('program_id');
        });

        Schema::table('fee_structures', function (Blueprint $table) {
            $table->dropForeign(['program_id']);
            $table->dropColumn('program_id');
        });
    }
};
