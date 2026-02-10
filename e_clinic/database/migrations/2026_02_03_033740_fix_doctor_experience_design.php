<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    public function up()
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->date('career_start_date')->nullable()->after('date_of_birth');
        });

        // 🔁 Convert existing years_experience into career_start_date
        $doctors = DB::table('doctors')->get();

        foreach ($doctors as $doc) {
            if ($doc->years_experience) {
                $startDate = Carbon::now()
                    ->subYears((int) $doc->years_experience)
                    ->format('Y-m-d');

                DB::table('doctors')
                    ->where('id', $doc->id)
                    ->update(['career_start_date' => $startDate]);
            }
        }

        // ❌ Remove wrong column
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn('years_experience');
        });
    }

    public function down()
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->integer('years_experience')->nullable();
            $table->dropColumn('career_start_date');
        });
    }
};

