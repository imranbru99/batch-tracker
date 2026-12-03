<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BatchTrackerRecord;
use App\Models\BatchTrackerParty;
use App\Models\BatchTrackerCash;
use App\Models\BatchTrackerCrew;
use App\Models\BatchTrackerSupply;
use App\Models\BatchTrackerDiary;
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
                'name' => 'Riverforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97400000211',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@batch-tracker.test'],
            [
                'name' => 'Omar Haddad Riverforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+974000002111',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@batch-tracker.test'],
            [
                'name' => 'Layla Qureshi Riverforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+974000002112',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverforge',
            'legal_name' => 'Riverforge Batch Tracker',
            'tagline' => 'Batch Tracker in Doha',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Qatar',
            'city' => 'Doha',
            'currency' => 'QAR',
            'address' => '311 Corniche, Doha, Qatar',
            'timezone' => 'Asia/Qatar',
            'locale' => 'ar_QA',
            'company_phone' => '+97400000211',
            'company_email' => 'hello@batch-tracker.test',
            'whatsapp' => '97400000211',
            'service_area' => 'Doha, Qatar',
            'tax_name' => 'VAT',
            'tax_rate' => '0',
            'invoice_prefix' => 'RIVE-0211',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BatchTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Batch Tracker record 1 · Omar Haddad Riverforge · Riverforge'],
            [
                'work_order_no' => 'Batch Tracker record 1 · Omar Haddad Riverforge · Riverforge',
                'batch_code' => 'Doha Batch 1',
                'qty_good' => 33,
                'opened_on' => '2026-12-23',
                'quantity_count' => 33,
                'tax_amount' => 4049.00
            ]
        );
        BatchTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Batch Tracker record 2 · Layla Qureshi Riverforge · Riverforge'],
            [
                'work_order_no' => 'Batch Tracker record 2 · Layla Qureshi Riverforge · Riverforge',
                'batch_code' => 'Doha Batch 2',
                'qty_good' => 38,
                'opened_on' => '2026-12-24',
                'quantity_count' => 38,
                'tax_amount' => 4073.00
            ]
        );
        BatchTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Batch Tracker record 3 · Hassan Haddad Riverforge · Riverforge'],
            [
                'work_order_no' => 'Batch Tracker record 3 · Hassan Haddad Riverforge · Riverforge',
                'batch_code' => 'Doha Batch 3',
                'qty_good' => 43,
                'opened_on' => '2026-12-25',
                'quantity_count' => 43,
                'tax_amount' => 4097.00
            ]
        );
        BatchTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Batch Tracker record 4 · Yara Qureshi Riverforge · Riverforge'],
            [
                'work_order_no' => 'Batch Tracker record 4 · Yara Qureshi Riverforge · Riverforge',
                'batch_code' => 'Doha Batch 4',
                'qty_good' => 48,
                'opened_on' => '2026-12-26',
                'quantity_count' => 48,
                'tax_amount' => 4121.00
            ]
        );
        BatchTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Batch Tracker party 1 · Karim Haddad Riverforge · Riverforge'],
            [
                'account_name' => 'Batch Tracker party 1 · Karim Haddad Riverforge · Riverforge',
                'contact_name' => 'Karim Haddad Riverforge',
                'city_name' => 'Karim Haddad Riverforge',
                'due_on' => '2026-12-23',
                'money_amount' => 4060.00,
                'tax_amount' => 4060.00
            ]
        );
        BatchTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Batch Tracker party 2 · Hiba Qureshi Riverforge · Riverforge'],
            [
                'account_name' => 'Batch Tracker party 2 · Hiba Qureshi Riverforge · Riverforge',
                'contact_name' => 'Hiba Qureshi Riverforge',
                'city_name' => 'Hiba Qureshi Riverforge',
                'due_on' => '2026-12-24',
                'money_amount' => 4084.00,
                'tax_amount' => 4084.00
            ]
        );
        BatchTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Batch Tracker party 3 · Samir Haddad Riverforge · Riverforge'],
            [
                'account_name' => 'Batch Tracker party 3 · Samir Haddad Riverforge · Riverforge',
                'contact_name' => 'Samir Haddad Riverforge',
                'city_name' => 'Samir Haddad Riverforge',
                'due_on' => '2026-12-25',
                'money_amount' => 4108.00,
                'tax_amount' => 4108.00
            ]
        );
        BatchTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Batch Tracker party 4 · Dina Qureshi Riverforge · Riverforge'],
            [
                'account_name' => 'Batch Tracker party 4 · Dina Qureshi Riverforge · Riverforge',
                'contact_name' => 'Dina Qureshi Riverforge',
                'city_name' => 'Dina Qureshi Riverforge',
                'due_on' => '2026-12-26',
                'money_amount' => 4132.00,
                'tax_amount' => 4132.00
            ]
        );
        BatchTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Batch Tracker cash 1 · Rashid Haddad Riverforge · Riverforge'],
            [
                'payer_name' => 'Batch Tracker cash 1 · Rashid Haddad Riverforge · Riverforge',
                'due_on' => '2026-12-23',
                'net_amount' => 4071.00,
                'money_state' => 'draft',
                'reference_code' => 'Doha Reference 1',
                'money_note' => 'Batch Tracker cash 1 · Rashid Haddad Riverforge · Riverforge is a manufacturing row for Riverforge in Doha, Qatar. The amount on this row is 4071.00 QAR. It belongs on the Money · Riverforge book and is not reused by another application.'
            ]
        );
        BatchTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Batch Tracker cash 2 · Salma Qureshi Riverforge · Riverforge'],
            [
                'payer_name' => 'Batch Tracker cash 2 · Salma Qureshi Riverforge · Riverforge',
                'due_on' => '2026-12-24',
                'net_amount' => 4095.00,
                'money_state' => 'sent',
                'reference_code' => 'Doha Reference 2',
                'money_note' => 'Batch Tracker cash 2 · Salma Qureshi Riverforge · Riverforge is a manufacturing row for Riverforge in Doha, Qatar. The amount on this row is 4095.00 QAR. It belongs on the Money · Riverforge book and is not reused by another application.'
            ]
        );
        BatchTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Batch Tracker cash 3 · Farid Haddad Riverforge · Riverforge'],
            [
                'payer_name' => 'Batch Tracker cash 3 · Farid Haddad Riverforge · Riverforge',
                'due_on' => '2026-12-25',
                'net_amount' => 4119.00,
                'money_state' => 'partial',
                'reference_code' => 'Doha Reference 3',
                'money_note' => 'Batch Tracker cash 3 · Farid Haddad Riverforge · Riverforge is a manufacturing row for Riverforge in Doha, Qatar. The amount on this row is 4119.00 QAR. It belongs on the Money · Riverforge book and is not reused by another application.'
            ]
        );
        BatchTrackerCash::query()->updateOrCreate(
            ['payer_name' => 'Batch Tracker cash 4 · Amira Qureshi Riverforge · Riverforge'],
            [
                'payer_name' => 'Batch Tracker cash 4 · Amira Qureshi Riverforge · Riverforge',
                'due_on' => '2026-12-26',
                'net_amount' => 4143.00,
                'money_state' => 'paid',
                'reference_code' => 'Doha Reference 4',
                'money_note' => 'Batch Tracker cash 4 · Amira Qureshi Riverforge · Riverforge is a manufacturing row for Riverforge in Doha, Qatar. The amount on this row is 4143.00 QAR. It belongs on the Money · Riverforge book and is not reused by another application.'
            ]
        );
        BatchTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Batch Tracker crew 1 · Omar Haddad Riverforge · Riverforge'],
            [
                'role_title' => 'Batch Tracker crew 1 · Omar Haddad Riverforge · Riverforge',
                'hourly_rate' => 4082.00,
                'hired_on' => '2026-12-23',
                'station_name' => 'Omar Haddad Riverforge',
                'badge_code' => 'Doha Badge 1',
                'emergency_name' => 'Omar Haddad Riverforge'
            ]
        );
        BatchTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Batch Tracker crew 2 · Layla Qureshi Riverforge · Riverforge'],
            [
                'role_title' => 'Batch Tracker crew 2 · Layla Qureshi Riverforge · Riverforge',
                'hourly_rate' => 4106.00,
                'hired_on' => '2026-12-24',
                'station_name' => 'Layla Qureshi Riverforge',
                'badge_code' => 'Doha Badge 2',
                'emergency_name' => 'Layla Qureshi Riverforge'
            ]
        );
        BatchTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Batch Tracker crew 3 · Hassan Haddad Riverforge · Riverforge'],
            [
                'role_title' => 'Batch Tracker crew 3 · Hassan Haddad Riverforge · Riverforge',
                'hourly_rate' => 4130.00,
                'hired_on' => '2026-12-25',
                'station_name' => 'Hassan Haddad Riverforge',
                'badge_code' => 'Doha Badge 3',
                'emergency_name' => 'Hassan Haddad Riverforge'
            ]
        );
        BatchTrackerCrew::query()->updateOrCreate(
            ['role_title' => 'Batch Tracker crew 4 · Yara Qureshi Riverforge · Riverforge'],
            [
                'role_title' => 'Batch Tracker crew 4 · Yara Qureshi Riverforge · Riverforge',
                'hourly_rate' => 4154.00,
                'hired_on' => '2026-12-26',
                'station_name' => 'Yara Qureshi Riverforge',
                'badge_code' => 'Doha Badge 4',
                'emergency_name' => 'Yara Qureshi Riverforge'
            ]
        );
        BatchTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Batch Tracker supply 1 · Karim Haddad Riverforge · Riverforge'],
            [
                'item_name' => 'Batch Tracker supply 1 · Karim Haddad Riverforge · Riverforge',
                'pack_qty' => 33,
                'preferred' => true,
                'contact_name' => 'Karim Haddad Riverforge',
                'contract_until' => '2026-12-23',
                'warehouse_name' => 'Karim Haddad Riverforge'
            ]
        );
        BatchTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Batch Tracker supply 2 · Hiba Qureshi Riverforge · Riverforge'],
            [
                'item_name' => 'Batch Tracker supply 2 · Hiba Qureshi Riverforge · Riverforge',
                'pack_qty' => 38,
                'preferred' => false,
                'contact_name' => 'Hiba Qureshi Riverforge',
                'contract_until' => '2026-12-24',
                'warehouse_name' => 'Hiba Qureshi Riverforge'
            ]
        );
        BatchTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Batch Tracker supply 3 · Samir Haddad Riverforge · Riverforge'],
            [
                'item_name' => 'Batch Tracker supply 3 · Samir Haddad Riverforge · Riverforge',
                'pack_qty' => 43,
                'preferred' => true,
                'contact_name' => 'Samir Haddad Riverforge',
                'contract_until' => '2026-12-25',
                'warehouse_name' => 'Samir Haddad Riverforge'
            ]
        );
        BatchTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Batch Tracker supply 4 · Dina Qureshi Riverforge · Riverforge'],
            [
                'item_name' => 'Batch Tracker supply 4 · Dina Qureshi Riverforge · Riverforge',
                'pack_qty' => 48,
                'preferred' => false,
                'contact_name' => 'Dina Qureshi Riverforge',
                'contract_until' => '2026-12-26',
                'warehouse_name' => 'Dina Qureshi Riverforge'
            ]
        );
        BatchTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Batch Tracker diary 1 · Rashid Haddad Riverforge · Riverforge'],
            [
                'location_name' => 'Batch Tracker diary 1 · Rashid Haddad Riverforge · Riverforge',
                'follow_up_on' => '2026-12-23',
                'closed_flag' => true,
                'severity' => 'info',
                'public_flag' => true,
                'happened_on' => '2026-12-23'
            ]
        );
        BatchTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Batch Tracker diary 2 · Salma Qureshi Riverforge · Riverforge'],
            [
                'location_name' => 'Batch Tracker diary 2 · Salma Qureshi Riverforge · Riverforge',
                'follow_up_on' => '2026-12-24',
                'closed_flag' => false,
                'severity' => 'watch',
                'public_flag' => false,
                'happened_on' => '2026-12-24'
            ]
        );
        BatchTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Batch Tracker diary 3 · Farid Haddad Riverforge · Riverforge'],
            [
                'location_name' => 'Batch Tracker diary 3 · Farid Haddad Riverforge · Riverforge',
                'follow_up_on' => '2026-12-25',
                'closed_flag' => true,
                'severity' => 'act',
                'public_flag' => true,
                'happened_on' => '2026-12-25'
            ]
        );
        BatchTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Batch Tracker diary 4 · Amira Qureshi Riverforge · Riverforge'],
            [
                'location_name' => 'Batch Tracker diary 4 · Amira Qureshi Riverforge · Riverforge',
                'follow_up_on' => '2026-12-26',
                'closed_flag' => false,
                'severity' => 'stop',
                'public_flag' => false,
                'happened_on' => '2026-12-26'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'batch-tracker-open'],
            [
                'title' => 'How Riverforge opens Batch Tracker',
                'excerpt' => 'Riverforge keeps Batch Tracker on one screen so a manufacturing team in Doha can see jobs, stock, and cash together.',
                'body' => 'Riverforge in Doha runs Batch Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'batch-tracker-monday'],
            [
                'title' => 'Batch Tracker Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Batch Tracker, then Money · Riverforge, then Diary · Riverforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
