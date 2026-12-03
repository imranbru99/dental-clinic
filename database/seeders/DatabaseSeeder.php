<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DentalClinicRecord;
use App\Models\DentalClinicParty;
use App\Models\DentalClinicCash;
use App\Models\DentalClinicCrew;
use App\Models\DentalClinicSupply;
use App\Models\DentalClinicDiary;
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
                'name' => 'Ridgehall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000894',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@dental-clinic.test'],
            [
                'name' => 'Elena Moreau Ridgehall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000008941',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@dental-clinic.test'],
            [
                'name' => 'Jonas Costa Ridgehall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000008942',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgehall',
            'legal_name' => 'Ridgehall Dental Clinic',
            'tagline' => 'Dental Clinic in Amsterdam',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '994 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000894',
            'company_email' => 'hello@dental-clinic.test',
            'whatsapp' => '3100000894',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'RIDG-0894',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                DentalClinicRecord::query()->updateOrCreate(
            ['job_title' => 'Dental Clinic record 1 · Elena Moreau Ridgehall · Ridgehall'],
            [
                'job_title' => 'Dental Clinic record 1 · Elena Moreau Ridgehall · Ridgehall',
                'booked_for' => '2026-12-04 08:15:00',
                'charge_amt' => 2626.00,
                'owner_name' => 'Elena Moreau Ridgehall',
                'channel_name' => 'Elena Moreau Ridgehall',
                'window_end' => '2026-12-04 08:15:00'
            ]
        );
        DentalClinicRecord::query()->updateOrCreate(
            ['job_title' => 'Dental Clinic record 2 · Jonas Costa Ridgehall · Ridgehall'],
            [
                'job_title' => 'Dental Clinic record 2 · Jonas Costa Ridgehall · Ridgehall',
                'booked_for' => '2026-12-05 09:15:00',
                'charge_amt' => 2650.00,
                'owner_name' => 'Jonas Costa Ridgehall',
                'channel_name' => 'Jonas Costa Ridgehall',
                'window_end' => '2026-12-05 09:15:00'
            ]
        );
        DentalClinicRecord::query()->updateOrCreate(
            ['job_title' => 'Dental Clinic record 3 · Ines Moreau Ridgehall · Ridgehall'],
            [
                'job_title' => 'Dental Clinic record 3 · Ines Moreau Ridgehall · Ridgehall',
                'booked_for' => '2026-12-06 10:15:00',
                'charge_amt' => 2674.00,
                'owner_name' => 'Ines Moreau Ridgehall',
                'channel_name' => 'Ines Moreau Ridgehall',
                'window_end' => '2026-12-06 10:15:00'
            ]
        );
        DentalClinicRecord::query()->updateOrCreate(
            ['job_title' => 'Dental Clinic record 4 · Hugo Costa Ridgehall · Ridgehall'],
            [
                'job_title' => 'Dental Clinic record 4 · Hugo Costa Ridgehall · Ridgehall',
                'booked_for' => '2026-12-07 11:15:00',
                'charge_amt' => 2698.00,
                'owner_name' => 'Hugo Costa Ridgehall',
                'channel_name' => 'Hugo Costa Ridgehall',
                'window_end' => '2026-12-07 11:15:00'
            ]
        );
        DentalClinicParty::query()->updateOrCreate(
            ['account_name' => 'Dental Clinic party 1 · Greta Moreau Ridgehall · Ridgehall'],
            [
                'account_name' => 'Dental Clinic party 1 · Greta Moreau Ridgehall · Ridgehall',
                'phone_no' => 'Amsterdam Phone 1',
                'city_name' => 'Greta Moreau Ridgehall',
                'since_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'source_name' => 'Greta Moreau Ridgehall'
            ]
        );
        DentalClinicParty::query()->updateOrCreate(
            ['account_name' => 'Dental Clinic party 2 · Luca Costa Ridgehall · Ridgehall'],
            [
                'account_name' => 'Dental Clinic party 2 · Luca Costa Ridgehall · Ridgehall',
                'phone_no' => 'Amsterdam Phone 2',
                'city_name' => 'Luca Costa Ridgehall',
                'since_on' => '2026-12-05',
                'due_on' => '2026-12-05',
                'source_name' => 'Luca Costa Ridgehall'
            ]
        );
        DentalClinicParty::query()->updateOrCreate(
            ['account_name' => 'Dental Clinic party 3 · Freya Moreau Ridgehall · Ridgehall'],
            [
                'account_name' => 'Dental Clinic party 3 · Freya Moreau Ridgehall · Ridgehall',
                'phone_no' => 'Amsterdam Phone 3',
                'city_name' => 'Freya Moreau Ridgehall',
                'since_on' => '2026-12-06',
                'due_on' => '2026-12-06',
                'source_name' => 'Freya Moreau Ridgehall'
            ]
        );
        DentalClinicParty::query()->updateOrCreate(
            ['account_name' => 'Dental Clinic party 4 · Mateo Costa Ridgehall · Ridgehall'],
            [
                'account_name' => 'Dental Clinic party 4 · Mateo Costa Ridgehall · Ridgehall',
                'phone_no' => 'Amsterdam Phone 4',
                'city_name' => 'Mateo Costa Ridgehall',
                'since_on' => '2026-12-07',
                'due_on' => '2026-12-07',
                'source_name' => 'Mateo Costa Ridgehall'
            ]
        );
        DentalClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Dental Clinic cash 1 · Clara Moreau Ridgehall · Ridgehall'],
            [
                'currency_code' => 'Dental Clinic cash 1 · Clara Moreau Ridgehall · Ridgehall',
                'net_amount' => 2648.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'chase_on' => '2026-12-04',
                'receipt_sent' => true
            ]
        );
        DentalClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Dental Clinic cash 2 · Soren Costa Ridgehall · Ridgehall'],
            [
                'currency_code' => 'Dental Clinic cash 2 · Soren Costa Ridgehall · Ridgehall',
                'net_amount' => 2672.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'chase_on' => '2026-12-05',
                'receipt_sent' => false
            ]
        );
        DentalClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Dental Clinic cash 3 · Petra Moreau Ridgehall · Ridgehall'],
            [
                'currency_code' => 'Dental Clinic cash 3 · Petra Moreau Ridgehall · Ridgehall',
                'net_amount' => 2696.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'chase_on' => '2026-12-06',
                'receipt_sent' => true
            ]
        );
        DentalClinicCash::query()->updateOrCreate(
            ['currency_code' => 'Dental Clinic cash 4 · Nolan Costa Ridgehall · Ridgehall'],
            [
                'currency_code' => 'Dental Clinic cash 4 · Nolan Costa Ridgehall · Ridgehall',
                'net_amount' => 2720.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'chase_on' => '2026-12-07',
                'receipt_sent' => false
            ]
        );
        DentalClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Dental Clinic crew 1 · Elena Moreau Ridgehall · Ridgehall'],
            [
                'station_name' => 'Dental Clinic crew 1 · Elena Moreau Ridgehall · Ridgehall',
                'emergency_name' => 'Elena Moreau Ridgehall',
                'language_name' => 'Elena Moreau Ridgehall',
                'hired_on' => '2026-12-04',
                'hours_week' => 86,
                'active_crew' => true
            ]
        );
        DentalClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Dental Clinic crew 2 · Jonas Costa Ridgehall · Ridgehall'],
            [
                'station_name' => 'Dental Clinic crew 2 · Jonas Costa Ridgehall · Ridgehall',
                'emergency_name' => 'Jonas Costa Ridgehall',
                'language_name' => 'Jonas Costa Ridgehall',
                'hired_on' => '2026-12-05',
                'hours_week' => 91,
                'active_crew' => false
            ]
        );
        DentalClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Dental Clinic crew 3 · Ines Moreau Ridgehall · Ridgehall'],
            [
                'station_name' => 'Dental Clinic crew 3 · Ines Moreau Ridgehall · Ridgehall',
                'emergency_name' => 'Ines Moreau Ridgehall',
                'language_name' => 'Ines Moreau Ridgehall',
                'hired_on' => '2026-12-06',
                'hours_week' => 6,
                'active_crew' => true
            ]
        );
        DentalClinicCrew::query()->updateOrCreate(
            ['station_name' => 'Dental Clinic crew 4 · Hugo Costa Ridgehall · Ridgehall'],
            [
                'station_name' => 'Dental Clinic crew 4 · Hugo Costa Ridgehall · Ridgehall',
                'emergency_name' => 'Hugo Costa Ridgehall',
                'language_name' => 'Hugo Costa Ridgehall',
                'hired_on' => '2026-12-07',
                'hours_week' => 11,
                'active_crew' => false
            ]
        );
        DentalClinicSupply::query()->updateOrCreate(
            ['contact_name' => 'Dental Clinic supply 1 · Greta Moreau Ridgehall · Ridgehall'],
            [
                'contact_name' => 'Dental Clinic supply 1 · Greta Moreau Ridgehall · Ridgehall',
                'quality_ok' => true,
                'warehouse_name' => 'Greta Moreau Ridgehall',
                'supply_note' => 'Dental Clinic supply 1 · Greta Moreau Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2670.00 EUR. It belongs on the Suppliers · Dental Clinic book and is not reused by another application.',
                'lead_days' => 86,
                'preferred' => true
            ]
        );
        DentalClinicSupply::query()->updateOrCreate(
            ['contact_name' => 'Dental Clinic supply 2 · Luca Costa Ridgehall · Ridgehall'],
            [
                'contact_name' => 'Dental Clinic supply 2 · Luca Costa Ridgehall · Ridgehall',
                'quality_ok' => false,
                'warehouse_name' => 'Luca Costa Ridgehall',
                'supply_note' => 'Dental Clinic supply 2 · Luca Costa Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2694.00 EUR. It belongs on the Suppliers · Dental Clinic book and is not reused by another application.',
                'lead_days' => 91,
                'preferred' => false
            ]
        );
        DentalClinicSupply::query()->updateOrCreate(
            ['contact_name' => 'Dental Clinic supply 3 · Freya Moreau Ridgehall · Ridgehall'],
            [
                'contact_name' => 'Dental Clinic supply 3 · Freya Moreau Ridgehall · Ridgehall',
                'quality_ok' => true,
                'warehouse_name' => 'Freya Moreau Ridgehall',
                'supply_note' => 'Dental Clinic supply 3 · Freya Moreau Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2718.00 EUR. It belongs on the Suppliers · Dental Clinic book and is not reused by another application.',
                'lead_days' => 6,
                'preferred' => true
            ]
        );
        DentalClinicSupply::query()->updateOrCreate(
            ['contact_name' => 'Dental Clinic supply 4 · Mateo Costa Ridgehall · Ridgehall'],
            [
                'contact_name' => 'Dental Clinic supply 4 · Mateo Costa Ridgehall · Ridgehall',
                'quality_ok' => false,
                'warehouse_name' => 'Mateo Costa Ridgehall',
                'supply_note' => 'Dental Clinic supply 4 · Mateo Costa Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2742.00 EUR. It belongs on the Suppliers · Dental Clinic book and is not reused by another application.',
                'lead_days' => 11,
                'preferred' => false
            ]
        );
        DentalClinicDiary::query()->updateOrCreate(
            ['next_step' => 'Dental Clinic diary 1 · Clara Moreau Ridgehall · Ridgehall'],
            [
                'next_step' => 'Dental Clinic diary 1 · Clara Moreau Ridgehall · Ridgehall',
                'diary_note' => 'Dental Clinic diary 1 · Clara Moreau Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2681.00 EUR. It belongs on the Diary · Ridgehall book and is not reused by another application.',
                'closed_flag' => true,
                'entry_body' => 'Dental Clinic diary 1 · Clara Moreau Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2681.00 EUR. It belongs on the Diary · Ridgehall book and is not reused by another application.',
                'severity' => 'info',
                'minutes_spent' => 86
            ]
        );
        DentalClinicDiary::query()->updateOrCreate(
            ['next_step' => 'Dental Clinic diary 2 · Soren Costa Ridgehall · Ridgehall'],
            [
                'next_step' => 'Dental Clinic diary 2 · Soren Costa Ridgehall · Ridgehall',
                'diary_note' => 'Dental Clinic diary 2 · Soren Costa Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2705.00 EUR. It belongs on the Diary · Ridgehall book and is not reused by another application.',
                'closed_flag' => false,
                'entry_body' => 'Dental Clinic diary 2 · Soren Costa Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2705.00 EUR. It belongs on the Diary · Ridgehall book and is not reused by another application.',
                'severity' => 'watch',
                'minutes_spent' => 91
            ]
        );
        DentalClinicDiary::query()->updateOrCreate(
            ['next_step' => 'Dental Clinic diary 3 · Petra Moreau Ridgehall · Ridgehall'],
            [
                'next_step' => 'Dental Clinic diary 3 · Petra Moreau Ridgehall · Ridgehall',
                'diary_note' => 'Dental Clinic diary 3 · Petra Moreau Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2729.00 EUR. It belongs on the Diary · Ridgehall book and is not reused by another application.',
                'closed_flag' => true,
                'entry_body' => 'Dental Clinic diary 3 · Petra Moreau Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2729.00 EUR. It belongs on the Diary · Ridgehall book and is not reused by another application.',
                'severity' => 'act',
                'minutes_spent' => 6
            ]
        );
        DentalClinicDiary::query()->updateOrCreate(
            ['next_step' => 'Dental Clinic diary 4 · Nolan Costa Ridgehall · Ridgehall'],
            [
                'next_step' => 'Dental Clinic diary 4 · Nolan Costa Ridgehall · Ridgehall',
                'diary_note' => 'Dental Clinic diary 4 · Nolan Costa Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2753.00 EUR. It belongs on the Diary · Ridgehall book and is not reused by another application.',
                'closed_flag' => false,
                'entry_body' => 'Dental Clinic diary 4 · Nolan Costa Ridgehall · Ridgehall is a local business row for Ridgehall in Amsterdam, Netherlands. The amount on this row is 2753.00 EUR. It belongs on the Diary · Ridgehall book and is not reused by another application.',
                'severity' => 'stop',
                'minutes_spent' => 11
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'dental-clinic-open'],
            [
                'title' => 'How Ridgehall opens Dental Clinic',
                'excerpt' => 'Amsterdam is where Ridgehall put Dental Clinic. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Ridgehall in Amsterdam runs Dental Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'dental-clinic-monday'],
            [
                'title' => 'Dental Clinic Monday checklist',
                'category' => 'local business',
                'body' => 'Open Dental Clinic, then Money · Ridgehall, then Diary · Ridgehall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
