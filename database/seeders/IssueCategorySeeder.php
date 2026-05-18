<?php

namespace Database\Seeders;

use App\Models\IssueCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IssueCategorySeeder extends Seeder
{
    public function run(): void
    {
        collect([
            'Login Problem',
            'System Error',
            'Report Issue',
            'Data Correction',
            'Performance Problem',
            'Other',
        ])->each(function (string $name): void {
            IssueCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'is_active' => true],
            );
        });
    }
}
