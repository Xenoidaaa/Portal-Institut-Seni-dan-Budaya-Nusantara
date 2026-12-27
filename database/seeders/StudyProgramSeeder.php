<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    /**
     * Seed program studi sarjana sesuai profil institusi.
     */
    public function run(): void
    {
        $studyPrograms = [
            [
                'name' => 'Seni Rupa Murni',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Pendalaman seni lukis, patung, seni grafis, dan instalasi kontemporer berbasis riset material.',
                'image_path' => null,
                'sort_order' => 1,
            ],
            [
                'name' => 'Kriya',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Penguasaan kriya tekstil, keramik, kayu, dan logam dengan pendekatan desain fungsional dan artistik.',
                'image_path' => null,
                'sort_order' => 2,
            ],
            [
                'name' => 'Desain Komunikasi Visual',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Perancangan identitas visual, tipografi, ilustrasi editorial, dan media interaktif berbasis narasi budaya.',
                'image_path' => null,
                'sort_order' => 3,
            ],
            [
                'name' => 'Seni Tari',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Koreografi tari tradisi Nusantara dan tari kontemporer melalui praktik panggung serta kajian dramaturgi.',
                'image_path' => null,
                'sort_order' => 4,
            ],
            [
                'name' => 'Seni Musik',
                'degree' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Komposisi, etnomusikologi, dan pertunjukan musik tradisi maupun orkestrasi kontemporer.',
                'image_path' => null,
                'sort_order' => 5,
            ],
            [
                'name' => 'Kajian Film & Media',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Penyutradaraan dokumenter, sinematografi, dan kurasi arsip audio-visual Nusantara.',
                'image_path' => null,
                'sort_order' => 6,
            ],
        ];

        foreach ($studyPrograms as $studyProgram) {
            StudyProgram::updateOrCreate(
                ['name' => $studyProgram['name']],
                $studyProgram,
            );
        }
    }
}
