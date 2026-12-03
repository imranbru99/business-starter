<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessStarterRecord;
use App\Models\BusinessStarterParty;
use App\Models\BusinessStarterCash;
use App\Models\BusinessStarterCrew;
use App\Models\BusinessStarterSupply;
use App\Models\BusinessStarterDiary;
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
                'name' => 'Hearthwest Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+35100000984',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-starter.test'],
            [
                'name' => 'Elena Moreau Hearthwest',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+351000009841',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-starter.test'],
            [
                'name' => 'Jonas Costa Hearthwest',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+351000009842',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthwest',
            'legal_name' => 'Hearthwest Business Starter',
            'tagline' => 'Business Starter in Lisbon',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Portugal',
            'city' => 'Lisbon',
            'currency' => 'EUR',
            'address' => '1084 Avenida da Liberdade, Lisbon, Portugal',
            'timezone' => 'Europe/Lisbon',
            'locale' => 'pt_PT',
            'company_phone' => '+35100000984',
            'company_email' => 'hello@business-starter.test',
            'whatsapp' => '35100000984',
            'service_area' => 'Lisbon, Portugal',
            'tax_name' => 'IVA',
            'tax_rate' => '23',
            'invoice_prefix' => 'HEAR-0984',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessStarterRecord::query()->updateOrCreate(
            ['job_title' => 'Business Starter record 1 · Elena Moreau Hearthwest · Hearthwest'],
            [
                'job_title' => 'Business Starter record 1 · Elena Moreau Hearthwest · Hearthwest',
                'booked_for' => '2026-12-13 08:15:00',
                'due_on' => '2026-12-13',
                'opened_on' => '2026-12-13',
                'balance_due' => 4336.00,
                'external_ref' => 'Lisbon External reference 1'
            ]
        );
        BusinessStarterRecord::query()->updateOrCreate(
            ['job_title' => 'Business Starter record 2 · Jonas Costa Hearthwest · Hearthwest'],
            [
                'job_title' => 'Business Starter record 2 · Jonas Costa Hearthwest · Hearthwest',
                'booked_for' => '2026-12-14 09:15:00',
                'due_on' => '2026-12-14',
                'opened_on' => '2026-12-14',
                'balance_due' => 4360.00,
                'external_ref' => 'Lisbon External reference 2'
            ]
        );
        BusinessStarterRecord::query()->updateOrCreate(
            ['job_title' => 'Business Starter record 3 · Ines Moreau Hearthwest · Hearthwest'],
            [
                'job_title' => 'Business Starter record 3 · Ines Moreau Hearthwest · Hearthwest',
                'booked_for' => '2026-12-15 10:15:00',
                'due_on' => '2026-12-15',
                'opened_on' => '2026-12-15',
                'balance_due' => 4384.00,
                'external_ref' => 'Lisbon External reference 3'
            ]
        );
        BusinessStarterRecord::query()->updateOrCreate(
            ['job_title' => 'Business Starter record 4 · Hugo Costa Hearthwest · Hearthwest'],
            [
                'job_title' => 'Business Starter record 4 · Hugo Costa Hearthwest · Hearthwest',
                'booked_for' => '2026-12-16 11:15:00',
                'due_on' => '2026-12-16',
                'opened_on' => '2026-12-16',
                'balance_due' => 4408.00,
                'external_ref' => 'Lisbon External reference 4'
            ]
        );
        BusinessStarterParty::query()->updateOrCreate(
            ['account_name' => 'Business Starter party 1 · Greta Moreau Hearthwest · Hearthwest'],
            [
                'account_name' => 'Business Starter party 1 · Greta Moreau Hearthwest · Hearthwest',
                'phone_no' => 'Lisbon Phone 1',
                'city_name' => 'Greta Moreau Hearthwest',
                'handler_name' => 'Greta Moreau Hearthwest',
                'approved_flag' => true,
                'source_name' => 'Greta Moreau Hearthwest'
            ]
        );
        BusinessStarterParty::query()->updateOrCreate(
            ['account_name' => 'Business Starter party 2 · Luca Costa Hearthwest · Hearthwest'],
            [
                'account_name' => 'Business Starter party 2 · Luca Costa Hearthwest · Hearthwest',
                'phone_no' => 'Lisbon Phone 2',
                'city_name' => 'Luca Costa Hearthwest',
                'handler_name' => 'Luca Costa Hearthwest',
                'approved_flag' => false,
                'source_name' => 'Luca Costa Hearthwest'
            ]
        );
        BusinessStarterParty::query()->updateOrCreate(
            ['account_name' => 'Business Starter party 3 · Freya Moreau Hearthwest · Hearthwest'],
            [
                'account_name' => 'Business Starter party 3 · Freya Moreau Hearthwest · Hearthwest',
                'phone_no' => 'Lisbon Phone 3',
                'city_name' => 'Freya Moreau Hearthwest',
                'handler_name' => 'Freya Moreau Hearthwest',
                'approved_flag' => true,
                'source_name' => 'Freya Moreau Hearthwest'
            ]
        );
        BusinessStarterParty::query()->updateOrCreate(
            ['account_name' => 'Business Starter party 4 · Mateo Costa Hearthwest · Hearthwest'],
            [
                'account_name' => 'Business Starter party 4 · Mateo Costa Hearthwest · Hearthwest',
                'phone_no' => 'Lisbon Phone 4',
                'city_name' => 'Mateo Costa Hearthwest',
                'handler_name' => 'Mateo Costa Hearthwest',
                'approved_flag' => false,
                'source_name' => 'Mateo Costa Hearthwest'
            ]
        );
        BusinessStarterCash::query()->updateOrCreate(
            ['money_title' => 'Business Starter cash 1 · Clara Moreau Hearthwest · Hearthwest'],
            [
                'money_title' => 'Business Starter cash 1 · Clara Moreau Hearthwest · Hearthwest',
                'payer_name' => 'Clara Moreau Hearthwest',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'currency_code' => 'Lisbon Currency 1',
                'approved_flag' => true
            ]
        );
        BusinessStarterCash::query()->updateOrCreate(
            ['money_title' => 'Business Starter cash 2 · Soren Costa Hearthwest · Hearthwest'],
            [
                'money_title' => 'Business Starter cash 2 · Soren Costa Hearthwest · Hearthwest',
                'payer_name' => 'Soren Costa Hearthwest',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'currency_code' => 'Lisbon Currency 2',
                'approved_flag' => false
            ]
        );
        BusinessStarterCash::query()->updateOrCreate(
            ['money_title' => 'Business Starter cash 3 · Petra Moreau Hearthwest · Hearthwest'],
            [
                'money_title' => 'Business Starter cash 3 · Petra Moreau Hearthwest · Hearthwest',
                'payer_name' => 'Petra Moreau Hearthwest',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'currency_code' => 'Lisbon Currency 3',
                'approved_flag' => true
            ]
        );
        BusinessStarterCash::query()->updateOrCreate(
            ['money_title' => 'Business Starter cash 4 · Nolan Costa Hearthwest · Hearthwest'],
            [
                'money_title' => 'Business Starter cash 4 · Nolan Costa Hearthwest · Hearthwest',
                'payer_name' => 'Nolan Costa Hearthwest',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'currency_code' => 'Lisbon Currency 4',
                'approved_flag' => false
            ]
        );
        BusinessStarterCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Starter crew 1 · Elena Moreau Hearthwest · Hearthwest'],
            [
                'crew_name' => 'Business Starter crew 1 · Elena Moreau Hearthwest · Hearthwest',
                'shift_name' => 'open',
                'hourly_rate' => 4369.00,
                'hired_on' => '2026-12-13',
                'review_on' => '2026-12-13',
                'crew_note' => 'Business Starter crew 1 · Elena Moreau Hearthwest · Hearthwest is a local business row for Hearthwest in Lisbon, Portugal. The amount on this row is 4369.00 EUR. It belongs on the Crew · Lisbon book and is not reused by another application.'
            ]
        );
        BusinessStarterCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Starter crew 2 · Jonas Costa Hearthwest · Hearthwest'],
            [
                'crew_name' => 'Business Starter crew 2 · Jonas Costa Hearthwest · Hearthwest',
                'shift_name' => 'mid',
                'hourly_rate' => 4393.00,
                'hired_on' => '2026-12-14',
                'review_on' => '2026-12-14',
                'crew_note' => 'Business Starter crew 2 · Jonas Costa Hearthwest · Hearthwest is a local business row for Hearthwest in Lisbon, Portugal. The amount on this row is 4393.00 EUR. It belongs on the Crew · Lisbon book and is not reused by another application.'
            ]
        );
        BusinessStarterCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Starter crew 3 · Ines Moreau Hearthwest · Hearthwest'],
            [
                'crew_name' => 'Business Starter crew 3 · Ines Moreau Hearthwest · Hearthwest',
                'shift_name' => 'close',
                'hourly_rate' => 4417.00,
                'hired_on' => '2026-12-15',
                'review_on' => '2026-12-15',
                'crew_note' => 'Business Starter crew 3 · Ines Moreau Hearthwest · Hearthwest is a local business row for Hearthwest in Lisbon, Portugal. The amount on this row is 4417.00 EUR. It belongs on the Crew · Lisbon book and is not reused by another application.'
            ]
        );
        BusinessStarterCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Starter crew 4 · Hugo Costa Hearthwest · Hearthwest'],
            [
                'crew_name' => 'Business Starter crew 4 · Hugo Costa Hearthwest · Hearthwest',
                'shift_name' => 'night',
                'hourly_rate' => 4441.00,
                'hired_on' => '2026-12-16',
                'review_on' => '2026-12-16',
                'crew_note' => 'Business Starter crew 4 · Hugo Costa Hearthwest · Hearthwest is a local business row for Hearthwest in Lisbon, Portugal. The amount on this row is 4441.00 EUR. It belongs on the Crew · Lisbon book and is not reused by another application.'
            ]
        );
        BusinessStarterSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Starter supply 1 · Greta Moreau Hearthwest · Hearthwest'],
            [
                'supplier_name' => 'Business Starter supply 1 · Greta Moreau Hearthwest · Hearthwest',
                'sku_code' => 'Lisbon Supplier SKU 1',
                'pack_qty' => 86,
                'warehouse_name' => 'Greta Moreau Hearthwest',
                'tax_number' => 'Lisbon Tax number 1',
                'currency_code' => 'Lisbon Currency 1'
            ]
        );
        BusinessStarterSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Starter supply 2 · Luca Costa Hearthwest · Hearthwest'],
            [
                'supplier_name' => 'Business Starter supply 2 · Luca Costa Hearthwest · Hearthwest',
                'sku_code' => 'Lisbon Supplier SKU 2',
                'pack_qty' => 91,
                'warehouse_name' => 'Luca Costa Hearthwest',
                'tax_number' => 'Lisbon Tax number 2',
                'currency_code' => 'Lisbon Currency 2'
            ]
        );
        BusinessStarterSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Starter supply 3 · Freya Moreau Hearthwest · Hearthwest'],
            [
                'supplier_name' => 'Business Starter supply 3 · Freya Moreau Hearthwest · Hearthwest',
                'sku_code' => 'Lisbon Supplier SKU 3',
                'pack_qty' => 6,
                'warehouse_name' => 'Freya Moreau Hearthwest',
                'tax_number' => 'Lisbon Tax number 3',
                'currency_code' => 'Lisbon Currency 3'
            ]
        );
        BusinessStarterSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Starter supply 4 · Mateo Costa Hearthwest · Hearthwest'],
            [
                'supplier_name' => 'Business Starter supply 4 · Mateo Costa Hearthwest · Hearthwest',
                'sku_code' => 'Lisbon Supplier SKU 4',
                'pack_qty' => 11,
                'warehouse_name' => 'Mateo Costa Hearthwest',
                'tax_number' => 'Lisbon Tax number 4',
                'currency_code' => 'Lisbon Currency 4'
            ]
        );
        BusinessStarterDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Starter diary 1 · Clara Moreau Hearthwest · Hearthwest'],
            [
                'entry_title' => 'Business Starter diary 1 · Clara Moreau Hearthwest · Hearthwest',
                'happened_at' => '2026-12-13 08:15:00',
                'location_name' => 'Clara Moreau Hearthwest',
                'severity' => 'info',
                'next_step' => 'Lisbon Next step 1',
                'diary_note' => 'Business Starter diary 1 · Clara Moreau Hearthwest · Hearthwest is a local business row for Hearthwest in Lisbon, Portugal. The amount on this row is 4391.00 EUR. It belongs on the Diary · Hearthwest book and is not reused by another application.'
            ]
        );
        BusinessStarterDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Starter diary 2 · Soren Costa Hearthwest · Hearthwest'],
            [
                'entry_title' => 'Business Starter diary 2 · Soren Costa Hearthwest · Hearthwest',
                'happened_at' => '2026-12-14 09:15:00',
                'location_name' => 'Soren Costa Hearthwest',
                'severity' => 'watch',
                'next_step' => 'Lisbon Next step 2',
                'diary_note' => 'Business Starter diary 2 · Soren Costa Hearthwest · Hearthwest is a local business row for Hearthwest in Lisbon, Portugal. The amount on this row is 4415.00 EUR. It belongs on the Diary · Hearthwest book and is not reused by another application.'
            ]
        );
        BusinessStarterDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Starter diary 3 · Petra Moreau Hearthwest · Hearthwest'],
            [
                'entry_title' => 'Business Starter diary 3 · Petra Moreau Hearthwest · Hearthwest',
                'happened_at' => '2026-12-15 10:15:00',
                'location_name' => 'Petra Moreau Hearthwest',
                'severity' => 'act',
                'next_step' => 'Lisbon Next step 3',
                'diary_note' => 'Business Starter diary 3 · Petra Moreau Hearthwest · Hearthwest is a local business row for Hearthwest in Lisbon, Portugal. The amount on this row is 4439.00 EUR. It belongs on the Diary · Hearthwest book and is not reused by another application.'
            ]
        );
        BusinessStarterDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Starter diary 4 · Nolan Costa Hearthwest · Hearthwest'],
            [
                'entry_title' => 'Business Starter diary 4 · Nolan Costa Hearthwest · Hearthwest',
                'happened_at' => '2026-12-16 11:15:00',
                'location_name' => 'Nolan Costa Hearthwest',
                'severity' => 'stop',
                'next_step' => 'Lisbon Next step 4',
                'diary_note' => 'Business Starter diary 4 · Nolan Costa Hearthwest · Hearthwest is a local business row for Hearthwest in Lisbon, Portugal. The amount on this row is 4463.00 EUR. It belongs on the Diary · Hearthwest book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-starter-open'],
            [
                'title' => 'How Hearthwest opens Business Starter',
                'excerpt' => 'Hearthwest in Lisbon: For local business in Lisbon, Hearthwest uses Business Starter instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Hearthwest in Lisbon runs Business Starter from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-starter-monday'],
            [
                'title' => 'Business Starter Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Starter, then Money · Hearthwest, then Diary · Hearthwest. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
