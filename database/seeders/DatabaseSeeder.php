<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmGrowthDashboardRecord;
use App\Models\FarmGrowthDashboardParty;
use App\Models\FarmGrowthDashboardCash;
use App\Models\FarmGrowthDashboardCrew;
use App\Models\FarmGrowthDashboardSupply;
use App\Models\FarmGrowthDashboardDiary;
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
                'name' => 'Goldenpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3400000523',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-growth-dashboard.test'],
            [
                'name' => 'Elena Keller Goldenpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+34000005231',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-growth-dashboard.test'],
            [
                'name' => 'Jonas Lind Goldenpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+34000005232',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Goldenpost',
            'legal_name' => 'Goldenpost Farm Growth Dashboard',
            'tagline' => 'Farm Growth Dashboard in Madrid',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Spain',
            'city' => 'Madrid',
            'currency' => 'EUR',
            'address' => '623 Calle Alcala, Madrid, Spain',
            'timezone' => 'Europe/Madrid',
            'locale' => 'es_ES',
            'company_phone' => '+3400000523',
            'company_email' => 'hello@farm-growth-dashboard.test',
            'whatsapp' => '3400000523',
            'service_area' => 'Madrid, Spain',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'GOLD-0523',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmGrowthDashboardRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Growth Dashboard record 1 · Elena Keller Goldenpost · Goldenpost'],
            [
                'field_code' => 'Farm Growth Dashboard record 1 · Elena Keller Goldenpost · Goldenpost',
                'crop_name' => 'Elena Keller Goldenpost',
                'irrigated' => true,
                'window_start' => '2026-12-11 08:15:00',
                'external_ref' => 'Madrid External reference 1',
                'sequence_no' => 75
            ]
        );
        FarmGrowthDashboardRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Growth Dashboard record 2 · Jonas Lind Goldenpost · Goldenpost'],
            [
                'field_code' => 'Farm Growth Dashboard record 2 · Jonas Lind Goldenpost · Goldenpost',
                'crop_name' => 'Jonas Lind Goldenpost',
                'irrigated' => false,
                'window_start' => '2026-12-12 09:15:00',
                'external_ref' => 'Madrid External reference 2',
                'sequence_no' => 80
            ]
        );
        FarmGrowthDashboardRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Growth Dashboard record 3 · Ines Keller Goldenpost · Goldenpost'],
            [
                'field_code' => 'Farm Growth Dashboard record 3 · Ines Keller Goldenpost · Goldenpost',
                'crop_name' => 'Ines Keller Goldenpost',
                'irrigated' => true,
                'window_start' => '2026-12-13 10:15:00',
                'external_ref' => 'Madrid External reference 3',
                'sequence_no' => 85
            ]
        );
        FarmGrowthDashboardRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Growth Dashboard record 4 · Hugo Lind Goldenpost · Goldenpost'],
            [
                'field_code' => 'Farm Growth Dashboard record 4 · Hugo Lind Goldenpost · Goldenpost',
                'crop_name' => 'Hugo Lind Goldenpost',
                'irrigated' => false,
                'window_start' => '2026-12-14 11:15:00',
                'external_ref' => 'Madrid External reference 4',
                'sequence_no' => 90
            ]
        );
        FarmGrowthDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Farm Growth Dashboard party 1 · Greta Keller Goldenpost · Goldenpost'],
            [
                'account_name' => 'Farm Growth Dashboard party 1 · Greta Keller Goldenpost · Goldenpost',
                'contact_name' => 'Greta Keller Goldenpost',
                'account_note' => 'Farm Growth Dashboard party 1 · Greta Keller Goldenpost · Goldenpost is a agriculture row for Goldenpost in Madrid, Spain. The amount on this row is 388.00 EUR. It belongs on the Accounts · Farm Growth Dashboard book and is not reused by another application.',
                'reference_code' => 'Madrid Reference 1',
                'due_on' => '2026-12-11',
                'handler_name' => 'Greta Keller Goldenpost'
            ]
        );
        FarmGrowthDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Farm Growth Dashboard party 2 · Luca Lind Goldenpost · Goldenpost'],
            [
                'account_name' => 'Farm Growth Dashboard party 2 · Luca Lind Goldenpost · Goldenpost',
                'contact_name' => 'Luca Lind Goldenpost',
                'account_note' => 'Farm Growth Dashboard party 2 · Luca Lind Goldenpost · Goldenpost is a agriculture row for Goldenpost in Madrid, Spain. The amount on this row is 412.00 EUR. It belongs on the Accounts · Farm Growth Dashboard book and is not reused by another application.',
                'reference_code' => 'Madrid Reference 2',
                'due_on' => '2026-12-12',
                'handler_name' => 'Luca Lind Goldenpost'
            ]
        );
        FarmGrowthDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Farm Growth Dashboard party 3 · Freya Keller Goldenpost · Goldenpost'],
            [
                'account_name' => 'Farm Growth Dashboard party 3 · Freya Keller Goldenpost · Goldenpost',
                'contact_name' => 'Freya Keller Goldenpost',
                'account_note' => 'Farm Growth Dashboard party 3 · Freya Keller Goldenpost · Goldenpost is a agriculture row for Goldenpost in Madrid, Spain. The amount on this row is 436.00 EUR. It belongs on the Accounts · Farm Growth Dashboard book and is not reused by another application.',
                'reference_code' => 'Madrid Reference 3',
                'due_on' => '2026-12-13',
                'handler_name' => 'Freya Keller Goldenpost'
            ]
        );
        FarmGrowthDashboardParty::query()->updateOrCreate(
            ['account_name' => 'Farm Growth Dashboard party 4 · Mateo Lind Goldenpost · Goldenpost'],
            [
                'account_name' => 'Farm Growth Dashboard party 4 · Mateo Lind Goldenpost · Goldenpost',
                'contact_name' => 'Mateo Lind Goldenpost',
                'account_note' => 'Farm Growth Dashboard party 4 · Mateo Lind Goldenpost · Goldenpost is a agriculture row for Goldenpost in Madrid, Spain. The amount on this row is 460.00 EUR. It belongs on the Accounts · Farm Growth Dashboard book and is not reused by another application.',
                'reference_code' => 'Madrid Reference 4',
                'due_on' => '2026-12-14',
                'handler_name' => 'Mateo Lind Goldenpost'
            ]
        );
        FarmGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Farm Growth Dashboard cash 1 · Clara Keller Goldenpost · Goldenpost'],
            [
                'money_title' => 'Farm Growth Dashboard cash 1 · Clara Keller Goldenpost · Goldenpost',
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'paid_amount' => 399.00,
                'receipt_sent' => true,
                'late_fee' => 399.00
            ]
        );
        FarmGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Farm Growth Dashboard cash 2 · Soren Lind Goldenpost · Goldenpost'],
            [
                'money_title' => 'Farm Growth Dashboard cash 2 · Soren Lind Goldenpost · Goldenpost',
                'issued_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'paid_amount' => 423.00,
                'receipt_sent' => false,
                'late_fee' => 423.00
            ]
        );
        FarmGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Farm Growth Dashboard cash 3 · Petra Keller Goldenpost · Goldenpost'],
            [
                'money_title' => 'Farm Growth Dashboard cash 3 · Petra Keller Goldenpost · Goldenpost',
                'issued_on' => '2026-12-13',
                'due_on' => '2026-12-13',
                'paid_amount' => 447.00,
                'receipt_sent' => true,
                'late_fee' => 447.00
            ]
        );
        FarmGrowthDashboardCash::query()->updateOrCreate(
            ['money_title' => 'Farm Growth Dashboard cash 4 · Nolan Lind Goldenpost · Goldenpost'],
            [
                'money_title' => 'Farm Growth Dashboard cash 4 · Nolan Lind Goldenpost · Goldenpost',
                'issued_on' => '2026-12-14',
                'due_on' => '2026-12-14',
                'paid_amount' => 471.00,
                'receipt_sent' => false,
                'late_fee' => 471.00
            ]
        );
        FarmGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Growth Dashboard crew 1 · Elena Keller Goldenpost · Goldenpost'],
            [
                'crew_name' => 'Farm Growth Dashboard crew 1 · Elena Keller Goldenpost · Goldenpost',
                'shift_name' => 'open',
                'phone_no' => 'Madrid Phone 1',
                'hired_on' => '2026-12-11',
                'overtime_ok' => true,
                'language_name' => 'Elena Keller Goldenpost'
            ]
        );
        FarmGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Growth Dashboard crew 2 · Jonas Lind Goldenpost · Goldenpost'],
            [
                'crew_name' => 'Farm Growth Dashboard crew 2 · Jonas Lind Goldenpost · Goldenpost',
                'shift_name' => 'mid',
                'phone_no' => 'Madrid Phone 2',
                'hired_on' => '2026-12-12',
                'overtime_ok' => false,
                'language_name' => 'Jonas Lind Goldenpost'
            ]
        );
        FarmGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Growth Dashboard crew 3 · Ines Keller Goldenpost · Goldenpost'],
            [
                'crew_name' => 'Farm Growth Dashboard crew 3 · Ines Keller Goldenpost · Goldenpost',
                'shift_name' => 'close',
                'phone_no' => 'Madrid Phone 3',
                'hired_on' => '2026-12-13',
                'overtime_ok' => true,
                'language_name' => 'Ines Keller Goldenpost'
            ]
        );
        FarmGrowthDashboardCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Growth Dashboard crew 4 · Hugo Lind Goldenpost · Goldenpost'],
            [
                'crew_name' => 'Farm Growth Dashboard crew 4 · Hugo Lind Goldenpost · Goldenpost',
                'shift_name' => 'night',
                'phone_no' => 'Madrid Phone 4',
                'hired_on' => '2026-12-14',
                'overtime_ok' => false,
                'language_name' => 'Hugo Lind Goldenpost'
            ]
        );
        FarmGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Growth Dashboard supply 1 · Greta Keller Goldenpost · Goldenpost'],
            [
                'supplier_name' => 'Farm Growth Dashboard supply 1 · Greta Keller Goldenpost · Goldenpost',
                'sku_code' => 'Madrid Supplier SKU 1',
                'lead_days' => 75,
                'next_delivery' => '2026-12-11',
                'preferred' => true,
                'warehouse_name' => 'Greta Keller Goldenpost'
            ]
        );
        FarmGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Growth Dashboard supply 2 · Luca Lind Goldenpost · Goldenpost'],
            [
                'supplier_name' => 'Farm Growth Dashboard supply 2 · Luca Lind Goldenpost · Goldenpost',
                'sku_code' => 'Madrid Supplier SKU 2',
                'lead_days' => 80,
                'next_delivery' => '2026-12-12',
                'preferred' => false,
                'warehouse_name' => 'Luca Lind Goldenpost'
            ]
        );
        FarmGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Growth Dashboard supply 3 · Freya Keller Goldenpost · Goldenpost'],
            [
                'supplier_name' => 'Farm Growth Dashboard supply 3 · Freya Keller Goldenpost · Goldenpost',
                'sku_code' => 'Madrid Supplier SKU 3',
                'lead_days' => 85,
                'next_delivery' => '2026-12-13',
                'preferred' => true,
                'warehouse_name' => 'Freya Keller Goldenpost'
            ]
        );
        FarmGrowthDashboardSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Growth Dashboard supply 4 · Mateo Lind Goldenpost · Goldenpost'],
            [
                'supplier_name' => 'Farm Growth Dashboard supply 4 · Mateo Lind Goldenpost · Goldenpost',
                'sku_code' => 'Madrid Supplier SKU 4',
                'lead_days' => 90,
                'next_delivery' => '2026-12-14',
                'preferred' => false,
                'warehouse_name' => 'Mateo Lind Goldenpost'
            ]
        );
        FarmGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Growth Dashboard diary 1 · Clara Keller Goldenpost · Goldenpost'],
            [
                'entry_title' => 'Farm Growth Dashboard diary 1 · Clara Keller Goldenpost · Goldenpost',
                'happened_at' => '2026-12-11 08:15:00',
                'closed_flag' => true,
                'entry_body' => 'Farm Growth Dashboard diary 1 · Clara Keller Goldenpost · Goldenpost is a agriculture row for Goldenpost in Madrid, Spain. The amount on this row is 432.00 EUR. It belongs on the Diary · Goldenpost book and is not reused by another application.',
                'attachment_ref' => 'Madrid File reference 1',
                'public_flag' => true
            ]
        );
        FarmGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Growth Dashboard diary 2 · Soren Lind Goldenpost · Goldenpost'],
            [
                'entry_title' => 'Farm Growth Dashboard diary 2 · Soren Lind Goldenpost · Goldenpost',
                'happened_at' => '2026-12-12 09:15:00',
                'closed_flag' => false,
                'entry_body' => 'Farm Growth Dashboard diary 2 · Soren Lind Goldenpost · Goldenpost is a agriculture row for Goldenpost in Madrid, Spain. The amount on this row is 456.00 EUR. It belongs on the Diary · Goldenpost book and is not reused by another application.',
                'attachment_ref' => 'Madrid File reference 2',
                'public_flag' => false
            ]
        );
        FarmGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Growth Dashboard diary 3 · Petra Keller Goldenpost · Goldenpost'],
            [
                'entry_title' => 'Farm Growth Dashboard diary 3 · Petra Keller Goldenpost · Goldenpost',
                'happened_at' => '2026-12-13 10:15:00',
                'closed_flag' => true,
                'entry_body' => 'Farm Growth Dashboard diary 3 · Petra Keller Goldenpost · Goldenpost is a agriculture row for Goldenpost in Madrid, Spain. The amount on this row is 480.00 EUR. It belongs on the Diary · Goldenpost book and is not reused by another application.',
                'attachment_ref' => 'Madrid File reference 3',
                'public_flag' => true
            ]
        );
        FarmGrowthDashboardDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Growth Dashboard diary 4 · Nolan Lind Goldenpost · Goldenpost'],
            [
                'entry_title' => 'Farm Growth Dashboard diary 4 · Nolan Lind Goldenpost · Goldenpost',
                'happened_at' => '2026-12-14 11:15:00',
                'closed_flag' => false,
                'entry_body' => 'Farm Growth Dashboard diary 4 · Nolan Lind Goldenpost · Goldenpost is a agriculture row for Goldenpost in Madrid, Spain. The amount on this row is 504.00 EUR. It belongs on the Diary · Goldenpost book and is not reused by another application.',
                'attachment_ref' => 'Madrid File reference 4',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-growth-dashboard-open'],
            [
                'title' => 'How Goldenpost opens Farm Growth Dashboard',
                'excerpt' => 'Goldenpost keeps Farm Growth Dashboard on one screen so a agriculture team in Madrid can see jobs, stock, and cash together.',
                'body' => 'Goldenpost in Madrid runs Farm Growth Dashboard from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-growth-dashboard-monday'],
            [
                'title' => 'Farm Growth Dashboard Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Growth Dashboard, then Money · Goldenpost, then Diary · Goldenpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
