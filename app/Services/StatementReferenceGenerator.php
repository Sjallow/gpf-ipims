<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class StatementReferenceGenerator
{
    public function generate(string $category): string
    {
        $year = (int) now()->year;
        $codes = [
            'complainant' => 'CMP',
            'witness' => 'WIT',
            'voluntary' => 'VOL',
            'cautionary' => 'CAU',
            'additional' => 'ADD',
            'supplementary' => 'SUP',
        ];
        $code = $codes[$category] ?? 'STM';

        return DB::transaction(function () use ($category, $year, $code): string {
            DB::table('statement_sequences')->insertOrIgnore([
                'category' => $category,
                'year' => $year,
                'next_number' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $sequence = DB::table('statement_sequences')
                ->where('category', $category)
                ->where('year', $year)
                ->lockForUpdate()
                ->first();

            $number = (int) $sequence->next_number;
            DB::table('statement_sequences')
                ->where('id', $sequence->id)
                ->update([
                    'next_number' => $number + 1,
                    'updated_at' => now(),
                ]);

            return sprintf('GPF/STMT/%s/%d/%05d', $code, $year, $number);
        });
    }
}
