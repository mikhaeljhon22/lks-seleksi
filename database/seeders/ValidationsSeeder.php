<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ValidationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample validation data
        // In a real scenario, you might want to generate this with a factory
        // or import actual data from another source
        
        $validations = [];
        
        // Generate sample validations for demonstration
        // This creates validations linked to societies and validators
        for ($i = 1; $i <= 15; $i++) {
            $validations[] = [
                'society_id' => ($i % 45) + 1,  // Cycle through societies 1-45
                'validator_id' => ($i % 75) + 1,  // Cycle through validators 1-75
                'status' => collect(['pending', 'accepted', 'declined'])->random(),
                'job' => $this->getRandomJob(),
                'job_description' => $this->getRandomJobDescription(),
                'income' => rand(1000000, 100000000),
                'reason_accepted' => $this->getRandomReason(),
                'validator_notes' => $this->getRandomNote(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('validations')->insert($validations);
    }

    private function getRandomJob(): ?string
    {
        $jobs = [
            'Software Developer',
            'Data Analyst',
            'Project Manager',
            'Business Analyst',
            'System Administrator',
            'Network Engineer',
            'Database Administrator',
            'Quality Assurance Engineer',
            'UI/UX Designer',
            'DevOps Engineer',
            'Sales Manager',
            'Marketing Manager',
            'Human Resources Manager',
            'Financial Analyst',
            'Accountant',
            null
        ];

        return collect($jobs)->random();
    }

    private function getRandomJobDescription(): ?string
    {
        $descriptions = [
            'Responsible for developing web applications using Laravel framework',
            'Managing and analyzing large datasets for business intelligence',
            'Overseeing project timelines and team coordination',
            'Analyzing business requirements and translating them to technical solutions',
            'Managing company IT infrastructure and systems',
            'Designing and maintaining network architecture',
            'Optimizing database performance and security',
            'Testing software for bugs and quality assurance',
            'Creating user interfaces and user experience designs',
            'Managing deployment and infrastructure automation',
            'Leading sales team and revenue generation',
            'Executing marketing campaigns and brand strategy',
            'Managing HR operations and employee relations',
            'Analyzing financial data and preparing reports',
            'Managing accounting records and financial statements',
            null
        ];

        return collect($descriptions)->random();
    }

    private function getRandomReason(): ?string
    {
        $reasons = [
            'Verified employment and income documents',
            'Confirmed identity and residence',
            'Approved based on credit history',
            'Validated income level is sufficient',
            'Employment contract verified',
            'Financial documents authenticated',
            'Background check passed',
            null
        ];

        return collect($reasons)->random();
    }

    private function getRandomNote(): ?string
    {
        $notes = [
            'All documents submitted and verified',
            'Additional information requested and provided',
            'Validation completed successfully',
            'Pending additional documents',
            'Interview scheduled',
            'Awaiting confirmation from employer',
            'Documents under review',
            'Approved by validator team',
            null
        ];

        return collect($notes)->random();
    }
}
