<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRolesEducationRecord;
use App\Models\UserRolesEducationParty;
use App\Models\UserRolesEducationCash;
use App\Models\UserRolesEducationCrew;
use App\Models\UserRolesEducationSupply;
use App\Models\UserRolesEducationDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Ivoryroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000385',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@user-roles-education.test'],
            [
                'name' => 'Elena Silva Ivoryroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000003851',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@user-roles-education.test'],
            [
                'name' => 'Jonas Horvat Ivoryroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000003852',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ivoryroom',
            'legal_name' => 'Ivoryroom User Roles Education',
            'tagline' => 'User Roles Education in Madrid',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '485 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000385',
            'company_email' => 'hello@user-roles-education.test',
            'whatsapp' => '3400000385',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'IVOR-0385',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                UserRolesEducationRecord::query()->updateOrCreate(
            ['student_code' => 'User Roles Education record 1 · Elena Silva Ivoryroom · Ivoryroom'],
            [
                'student_code' => 'User Roles Education record 1 · Elena Silva Ivoryroom · Ivoryroom',
                'course_name' => 'Elena Silva Ivoryroom',
                'session_on' => '2026-12-08',
                'reference_code' => 'Madrid Reference 1',
                'opened_on' => '2026-12-08',
                'source_name' => 'Elena Silva Ivoryroom'
            ]
        );
        UserRolesEducationRecord::query()->updateOrCreate(
            ['student_code' => 'User Roles Education record 2 · Jonas Horvat Ivoryroom · Ivoryroom'],
            [
                'student_code' => 'User Roles Education record 2 · Jonas Horvat Ivoryroom · Ivoryroom',
                'course_name' => 'Jonas Horvat Ivoryroom',
                'session_on' => '2026-12-09',
                'reference_code' => 'Madrid Reference 2',
                'opened_on' => '2026-12-09',
                'source_name' => 'Jonas Horvat Ivoryroom'
            ]
        );
        UserRolesEducationRecord::query()->updateOrCreate(
            ['student_code' => 'User Roles Education record 3 · Ines Silva Ivoryroom · Ivoryroom'],
            [
                'student_code' => 'User Roles Education record 3 · Ines Silva Ivoryroom · Ivoryroom',
                'course_name' => 'Ines Silva Ivoryroom',
                'session_on' => '2026-12-10',
                'reference_code' => 'Madrid Reference 3',
                'opened_on' => '2026-12-10',
                'source_name' => 'Ines Silva Ivoryroom'
            ]
        );
        UserRolesEducationRecord::query()->updateOrCreate(
            ['student_code' => 'User Roles Education record 4 · Hugo Horvat Ivoryroom · Ivoryroom'],
            [
                'student_code' => 'User Roles Education record 4 · Hugo Horvat Ivoryroom · Ivoryroom',
                'course_name' => 'Hugo Horvat Ivoryroom',
                'session_on' => '2026-12-11',
                'reference_code' => 'Madrid Reference 4',
                'opened_on' => '2026-12-11',
                'source_name' => 'Hugo Horvat Ivoryroom'
            ]
        );
        UserRolesEducationParty::query()->updateOrCreate(
            ['learner_name' => 'User Roles Education party 1 · Greta Silva Ivoryroom · Ivoryroom'],
            [
                'learner_name' => 'User Roles Education party 1 · Greta Silva Ivoryroom · Ivoryroom',
                'guardian_name' => 'Greta Silva Ivoryroom',
                'attendance_pct' => 27,
                'active_student' => true,
                'channel_name' => 'Greta Silva Ivoryroom',
                'money_amount' => 2566.00
            ]
        );
        UserRolesEducationParty::query()->updateOrCreate(
            ['learner_name' => 'User Roles Education party 2 · Luca Horvat Ivoryroom · Ivoryroom'],
            [
                'learner_name' => 'User Roles Education party 2 · Luca Horvat Ivoryroom · Ivoryroom',
                'guardian_name' => 'Luca Horvat Ivoryroom',
                'attendance_pct' => 32,
                'active_student' => false,
                'channel_name' => 'Luca Horvat Ivoryroom',
                'money_amount' => 2590.00
            ]
        );
        UserRolesEducationParty::query()->updateOrCreate(
            ['learner_name' => 'User Roles Education party 3 · Freya Silva Ivoryroom · Ivoryroom'],
            [
                'learner_name' => 'User Roles Education party 3 · Freya Silva Ivoryroom · Ivoryroom',
                'guardian_name' => 'Freya Silva Ivoryroom',
                'attendance_pct' => 37,
                'active_student' => true,
                'channel_name' => 'Freya Silva Ivoryroom',
                'money_amount' => 2614.00
            ]
        );
        UserRolesEducationParty::query()->updateOrCreate(
            ['learner_name' => 'User Roles Education party 4 · Mateo Horvat Ivoryroom · Ivoryroom'],
            [
                'learner_name' => 'User Roles Education party 4 · Mateo Horvat Ivoryroom · Ivoryroom',
                'guardian_name' => 'Mateo Horvat Ivoryroom',
                'attendance_pct' => 42,
                'active_student' => false,
                'channel_name' => 'Mateo Horvat Ivoryroom',
                'money_amount' => 2638.00
            ]
        );
        UserRolesEducationCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Education cash 1 · Clara Silva Ivoryroom · Ivoryroom'],
            [
                'reference_code' => 'User Roles Education cash 1 · Clara Silva Ivoryroom · Ivoryroom',
                'chase_on' => '2026-12-08',
                'receipt_sent' => true,
                'currency_code' => 'Madrid Currency 1',
                'due_on' => '2026-12-08',
                'tax_amount' => 2577.00
            ]
        );
        UserRolesEducationCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Education cash 2 · Soren Horvat Ivoryroom · Ivoryroom'],
            [
                'reference_code' => 'User Roles Education cash 2 · Soren Horvat Ivoryroom · Ivoryroom',
                'chase_on' => '2026-12-09',
                'receipt_sent' => false,
                'currency_code' => 'Madrid Currency 2',
                'due_on' => '2026-12-09',
                'tax_amount' => 2601.00
            ]
        );
        UserRolesEducationCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Education cash 3 · Petra Silva Ivoryroom · Ivoryroom'],
            [
                'reference_code' => 'User Roles Education cash 3 · Petra Silva Ivoryroom · Ivoryroom',
                'chase_on' => '2026-12-10',
                'receipt_sent' => true,
                'currency_code' => 'Madrid Currency 3',
                'due_on' => '2026-12-10',
                'tax_amount' => 2625.00
            ]
        );
        UserRolesEducationCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Education cash 4 · Nolan Horvat Ivoryroom · Ivoryroom'],
            [
                'reference_code' => 'User Roles Education cash 4 · Nolan Horvat Ivoryroom · Ivoryroom',
                'chase_on' => '2026-12-11',
                'receipt_sent' => false,
                'currency_code' => 'Madrid Currency 4',
                'due_on' => '2026-12-11',
                'tax_amount' => 2649.00
            ]
        );
        UserRolesEducationCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Education crew 1 · Elena Silva Ivoryroom · Ivoryroom'],
            [
                'station_name' => 'User Roles Education crew 1 · Elena Silva Ivoryroom · Ivoryroom',
                'badge_code' => 'Madrid Badge 1',
                'emergency_name' => 'Elena Silva Ivoryroom',
                'language_name' => 'Elena Silva Ivoryroom',
                'hourly_rate' => 2588.00,
                'hours_week' => 27
            ]
        );
        UserRolesEducationCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Education crew 2 · Jonas Horvat Ivoryroom · Ivoryroom'],
            [
                'station_name' => 'User Roles Education crew 2 · Jonas Horvat Ivoryroom · Ivoryroom',
                'badge_code' => 'Madrid Badge 2',
                'emergency_name' => 'Jonas Horvat Ivoryroom',
                'language_name' => 'Jonas Horvat Ivoryroom',
                'hourly_rate' => 2612.00,
                'hours_week' => 32
            ]
        );
        UserRolesEducationCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Education crew 3 · Ines Silva Ivoryroom · Ivoryroom'],
            [
                'station_name' => 'User Roles Education crew 3 · Ines Silva Ivoryroom · Ivoryroom',
                'badge_code' => 'Madrid Badge 3',
                'emergency_name' => 'Ines Silva Ivoryroom',
                'language_name' => 'Ines Silva Ivoryroom',
                'hourly_rate' => 2636.00,
                'hours_week' => 37
            ]
        );
        UserRolesEducationCrew::query()->updateOrCreate(
            ['station_name' => 'User Roles Education crew 4 · Hugo Horvat Ivoryroom · Ivoryroom'],
            [
                'station_name' => 'User Roles Education crew 4 · Hugo Horvat Ivoryroom · Ivoryroom',
                'badge_code' => 'Madrid Badge 4',
                'emergency_name' => 'Hugo Horvat Ivoryroom',
                'language_name' => 'Hugo Horvat Ivoryroom',
                'hourly_rate' => 2660.00,
                'hours_week' => 42
            ]
        );
        UserRolesEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'User Roles Education supply 1 · Greta Silva Ivoryroom · Ivoryroom'],
            [
                'contact_name' => 'User Roles Education supply 1 · Greta Silva Ivoryroom · Ivoryroom',
                'contract_until' => '2026-12-08',
                'quality_ok' => true,
                'supply_note' => 'User Roles Education supply 1 · Greta Silva Ivoryroom · Ivoryroom is a education row for Ivoryroom in Madrid, Spain. The amount on this row is 2599.00 EUR. It belongs on the Suppliers · User Roles Education book and is not reused by another application.',
                'currency_code' => 'Madrid Currency 1',
                'pack_qty' => 27
            ]
        );
        UserRolesEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'User Roles Education supply 2 · Luca Horvat Ivoryroom · Ivoryroom'],
            [
                'contact_name' => 'User Roles Education supply 2 · Luca Horvat Ivoryroom · Ivoryroom',
                'contract_until' => '2026-12-09',
                'quality_ok' => false,
                'supply_note' => 'User Roles Education supply 2 · Luca Horvat Ivoryroom · Ivoryroom is a education row for Ivoryroom in Madrid, Spain. The amount on this row is 2623.00 EUR. It belongs on the Suppliers · User Roles Education book and is not reused by another application.',
                'currency_code' => 'Madrid Currency 2',
                'pack_qty' => 32
            ]
        );
        UserRolesEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'User Roles Education supply 3 · Freya Silva Ivoryroom · Ivoryroom'],
            [
                'contact_name' => 'User Roles Education supply 3 · Freya Silva Ivoryroom · Ivoryroom',
                'contract_until' => '2026-12-10',
                'quality_ok' => true,
                'supply_note' => 'User Roles Education supply 3 · Freya Silva Ivoryroom · Ivoryroom is a education row for Ivoryroom in Madrid, Spain. The amount on this row is 2647.00 EUR. It belongs on the Suppliers · User Roles Education book and is not reused by another application.',
                'currency_code' => 'Madrid Currency 3',
                'pack_qty' => 37
            ]
        );
        UserRolesEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'User Roles Education supply 4 · Mateo Horvat Ivoryroom · Ivoryroom'],
            [
                'contact_name' => 'User Roles Education supply 4 · Mateo Horvat Ivoryroom · Ivoryroom',
                'contract_until' => '2026-12-11',
                'quality_ok' => false,
                'supply_note' => 'User Roles Education supply 4 · Mateo Horvat Ivoryroom · Ivoryroom is a education row for Ivoryroom in Madrid, Spain. The amount on this row is 2671.00 EUR. It belongs on the Suppliers · User Roles Education book and is not reused by another application.',
                'currency_code' => 'Madrid Currency 4',
                'pack_qty' => 42
            ]
        );
        UserRolesEducationDiary::query()->updateOrCreate(
            ['location_name' => 'User Roles Education diary 1 · Clara Silva Ivoryroom · Ivoryroom'],
            [
                'location_name' => 'User Roles Education diary 1 · Clara Silva Ivoryroom · Ivoryroom',
                'follow_up_on' => '2026-12-08',
                'entry_body' => 'User Roles Education diary 1 · Clara Silva Ivoryroom · Ivoryroom is a education row for Ivoryroom in Madrid, Spain. The amount on this row is 2610.00 EUR. It belongs on the Diary · Ivoryroom book and is not reused by another application.',
                'severity' => 'info',
                'cost_impact' => 2610.00,
                'public_flag' => true
            ]
        );
        UserRolesEducationDiary::query()->updateOrCreate(
            ['location_name' => 'User Roles Education diary 2 · Soren Horvat Ivoryroom · Ivoryroom'],
            [
                'location_name' => 'User Roles Education diary 2 · Soren Horvat Ivoryroom · Ivoryroom',
                'follow_up_on' => '2026-12-09',
                'entry_body' => 'User Roles Education diary 2 · Soren Horvat Ivoryroom · Ivoryroom is a education row for Ivoryroom in Madrid, Spain. The amount on this row is 2634.00 EUR. It belongs on the Diary · Ivoryroom book and is not reused by another application.',
                'severity' => 'watch',
                'cost_impact' => 2634.00,
                'public_flag' => false
            ]
        );
        UserRolesEducationDiary::query()->updateOrCreate(
            ['location_name' => 'User Roles Education diary 3 · Petra Silva Ivoryroom · Ivoryroom'],
            [
                'location_name' => 'User Roles Education diary 3 · Petra Silva Ivoryroom · Ivoryroom',
                'follow_up_on' => '2026-12-10',
                'entry_body' => 'User Roles Education diary 3 · Petra Silva Ivoryroom · Ivoryroom is a education row for Ivoryroom in Madrid, Spain. The amount on this row is 2658.00 EUR. It belongs on the Diary · Ivoryroom book and is not reused by another application.',
                'severity' => 'act',
                'cost_impact' => 2658.00,
                'public_flag' => true
            ]
        );
        UserRolesEducationDiary::query()->updateOrCreate(
            ['location_name' => 'User Roles Education diary 4 · Nolan Horvat Ivoryroom · Ivoryroom'],
            [
                'location_name' => 'User Roles Education diary 4 · Nolan Horvat Ivoryroom · Ivoryroom',
                'follow_up_on' => '2026-12-11',
                'entry_body' => 'User Roles Education diary 4 · Nolan Horvat Ivoryroom · Ivoryroom is a education row for Ivoryroom in Madrid, Spain. The amount on this row is 2682.00 EUR. It belongs on the Diary · Ivoryroom book and is not reused by another application.',
                'severity' => 'stop',
                'cost_impact' => 2682.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'user-roles-education-open'],
            [
                'title' => 'How Ivoryroom opens User Roles Education',
                'excerpt' => 'User Roles Education is the operating desk Ivoryroom uses in Madrid for education work: customers, stock, money, and the people on the campus.',
                'body' => 'Ivoryroom in Madrid runs User Roles Education from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'user-roles-education-monday'],
            [
                'title' => 'User Roles Education Monday checklist',
                'category' => 'education',
                'body' => 'Open User Roles Education, then Money · Ivoryroom, then Diary · Ivoryroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
