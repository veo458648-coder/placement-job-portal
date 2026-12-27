<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Fake / synthetic demo data only.
 * Never seed real names, real emails, real passwords, or private data.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 2 demo users
        DB::table('users')->insert([
            [
                'name' => 'Demo User One',
                'email' => 'demo.one@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('password'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Demo User Two',
                'email' => 'demo.two@example.com',
                'email_verified_at' => $now,
                'password' => Hash::make('password'),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 3 fake companies
        DB::table('companies')->insert([
            ['name' => 'Example Tech Labs', 'website' => 'https://example.com', 'location' => 'Remote', 'industry' => 'Software', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'SampleSoft Studio', 'website' => 'https://example.org', 'location' => 'Lahore, Pakistan', 'industry' => 'Web Development', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'DemoCloud Systems', 'website' => 'https://example.net', 'location' => 'Karachi, Pakistan', 'industry' => 'Cloud Services', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 5 fake job postings
        DB::table('job_postings')->insert([
            ['company_id' => 1, 'title' => 'Full-Stack Developer Intern', 'description' => 'Fake demo posting.', 'location' => 'Remote', 'work_mode' => 'remote', 'employment_type' => 'internship', 'apply_url' => 'https://example.com/apply/1', 'posted_date' => '2026-12-20', 'deadline' => '2027-01-15', 'created_at' => $now, 'updated_at' => $now],
            ['company_id' => 1, 'title' => 'Laravel Developer Intern', 'description' => 'Fake demo posting.', 'location' => 'Remote', 'work_mode' => 'remote', 'employment_type' => 'internship', 'apply_url' => 'https://example.com/apply/2', 'posted_date' => '2026-12-21', 'deadline' => '2027-01-20', 'created_at' => $now, 'updated_at' => $now],
            ['company_id' => 2, 'title' => 'Vue Frontend Intern', 'description' => 'Fake demo posting.', 'location' => 'Lahore, Pakistan', 'work_mode' => 'hybrid', 'employment_type' => 'internship', 'apply_url' => 'https://example.org/apply/3', 'posted_date' => '2026-12-22', 'deadline' => '2027-01-25', 'created_at' => $now, 'updated_at' => $now],
            ['company_id' => 3, 'title' => 'Junior PHP Developer', 'description' => 'Fake demo posting.', 'location' => 'Karachi, Pakistan', 'work_mode' => 'onsite', 'employment_type' => 'full_time', 'apply_url' => 'https://example.net/apply/4', 'posted_date' => '2026-12-23', 'deadline' => '2027-01-31', 'created_at' => $now, 'updated_at' => $now],
            ['company_id' => 3, 'title' => 'QA Intern', 'description' => 'Fake demo posting.', 'location' => 'Remote', 'work_mode' => 'remote', 'employment_type' => 'internship', 'apply_url' => 'https://example.net/apply/5', 'posted_date' => '2026-12-24', 'deadline' => '2027-02-05', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 4 applications in varied statuses
        DB::table('applications')->insert([
            ['user_id' => 1, 'job_posting_id' => 1, 'status' => 'applied', 'applied_date' => '2026-12-22', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 1, 'job_posting_id' => 2, 'status' => 'interviewing', 'applied_date' => '2026-12-21', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 2, 'job_posting_id' => 3, 'status' => 'offer', 'applied_date' => '2026-12-20', 'created_at' => $now, 'updated_at' => $now],
            ['user_id' => 2, 'job_posting_id' => 4, 'status' => 'rejected', 'applied_date' => '2026-12-19', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 2 interviews
        DB::table('interviews')->insert([
            ['application_id' => 2, 'scheduled_at' => '2026-12-29 11:00:00', 'type' => 'video', 'interviewer_name' => 'Demo Interviewer', 'location_or_link' => 'https://example.com/meet/demo-1', 'outcome' => 'pending', 'created_at' => $now, 'updated_at' => $now],
            ['application_id' => 3, 'scheduled_at' => '2026-12-24 15:00:00', 'type' => 'technical', 'interviewer_name' => 'Sample Interviewer', 'location_or_link' => 'https://example.com/meet/demo-2', 'outcome' => 'passed', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
