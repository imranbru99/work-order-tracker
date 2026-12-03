<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WorkOrderTrackerRecord;
use App\Models\WorkOrderTrackerParty;
use App\Models\WorkOrderTrackerCash;
use App\Models\WorkOrderTrackerCrew;
use App\Models\WorkOrderTrackerSupply;
use App\Models\WorkOrderTrackerDiary;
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
                'name' => 'Lumenhouse Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000154',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@work-order-tracker.test'],
            [
                'name' => 'Elena Moreau Lumenhouse',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000001541',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@work-order-tracker.test'],
            [
                'name' => 'Jonas Costa Lumenhouse',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000001542',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenhouse',
            'legal_name' => 'Lumenhouse Work Order Tracker',
            'tagline' => 'Work Order Tracker in Paris',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '254 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000154',
            'company_email' => 'hello@work-order-tracker.test',
            'whatsapp' => '3300000154',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'LUME-0154',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WorkOrderTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Work Order Tracker record 1 · Elena Moreau Lumenhouse · Lumenhouse'],
            [
                'work_order_no' => 'Work Order Tracker record 1 · Elena Moreau Lumenhouse · Lumenhouse',
                'batch_code' => 'Paris Batch 1',
                'qty_good' => 66,
                'unit_cost' => 2966.00,
                'reference_code' => 'Paris Reference 1',
                'money_amount' => 2966.00
            ]
        );
        WorkOrderTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Work Order Tracker record 2 · Jonas Costa Lumenhouse · Lumenhouse'],
            [
                'work_order_no' => 'Work Order Tracker record 2 · Jonas Costa Lumenhouse · Lumenhouse',
                'batch_code' => 'Paris Batch 2',
                'qty_good' => 71,
                'unit_cost' => 2990.00,
                'reference_code' => 'Paris Reference 2',
                'money_amount' => 2990.00
            ]
        );
        WorkOrderTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Work Order Tracker record 3 · Ines Moreau Lumenhouse · Lumenhouse'],
            [
                'work_order_no' => 'Work Order Tracker record 3 · Ines Moreau Lumenhouse · Lumenhouse',
                'batch_code' => 'Paris Batch 3',
                'qty_good' => 76,
                'unit_cost' => 3014.00,
                'reference_code' => 'Paris Reference 3',
                'money_amount' => 3014.00
            ]
        );
        WorkOrderTrackerRecord::query()->updateOrCreate(
            ['work_order_no' => 'Work Order Tracker record 4 · Hugo Costa Lumenhouse · Lumenhouse'],
            [
                'work_order_no' => 'Work Order Tracker record 4 · Hugo Costa Lumenhouse · Lumenhouse',
                'batch_code' => 'Paris Batch 4',
                'qty_good' => 81,
                'unit_cost' => 3038.00,
                'reference_code' => 'Paris Reference 4',
                'money_amount' => 3038.00
            ]
        );
        WorkOrderTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Work Order Tracker party 1 · Greta Moreau Lumenhouse · Lumenhouse'],
            [
                'account_name' => 'Work Order Tracker party 1 · Greta Moreau Lumenhouse · Lumenhouse',
                'contact_name' => 'Greta Moreau Lumenhouse',
                'city_name' => 'Greta Moreau Lumenhouse',
                'since_on' => '2026-12-20',
                'handler_name' => 'Greta Moreau Lumenhouse',
                'balance_due' => 2977.00
            ]
        );
        WorkOrderTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Work Order Tracker party 2 · Luca Costa Lumenhouse · Lumenhouse'],
            [
                'account_name' => 'Work Order Tracker party 2 · Luca Costa Lumenhouse · Lumenhouse',
                'contact_name' => 'Luca Costa Lumenhouse',
                'city_name' => 'Luca Costa Lumenhouse',
                'since_on' => '2026-12-21',
                'handler_name' => 'Luca Costa Lumenhouse',
                'balance_due' => 3001.00
            ]
        );
        WorkOrderTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Work Order Tracker party 3 · Freya Moreau Lumenhouse · Lumenhouse'],
            [
                'account_name' => 'Work Order Tracker party 3 · Freya Moreau Lumenhouse · Lumenhouse',
                'contact_name' => 'Freya Moreau Lumenhouse',
                'city_name' => 'Freya Moreau Lumenhouse',
                'since_on' => '2026-12-22',
                'handler_name' => 'Freya Moreau Lumenhouse',
                'balance_due' => 3025.00
            ]
        );
        WorkOrderTrackerParty::query()->updateOrCreate(
            ['account_name' => 'Work Order Tracker party 4 · Mateo Costa Lumenhouse · Lumenhouse'],
            [
                'account_name' => 'Work Order Tracker party 4 · Mateo Costa Lumenhouse · Lumenhouse',
                'contact_name' => 'Mateo Costa Lumenhouse',
                'city_name' => 'Mateo Costa Lumenhouse',
                'since_on' => '2026-12-23',
                'handler_name' => 'Mateo Costa Lumenhouse',
                'balance_due' => 3049.00
            ]
        );
        WorkOrderTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Work Order Tracker cash 1 · Clara Moreau Lumenhouse · Lumenhouse'],
            [
                'money_title' => 'Work Order Tracker cash 1 · Clara Moreau Lumenhouse · Lumenhouse',
                'paid_amount' => 2988.00,
                'chase_on' => '2026-12-20',
                'receipt_sent' => true,
                'currency_code' => 'Paris Currency 1',
                'approved_flag' => true
            ]
        );
        WorkOrderTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Work Order Tracker cash 2 · Soren Costa Lumenhouse · Lumenhouse'],
            [
                'money_title' => 'Work Order Tracker cash 2 · Soren Costa Lumenhouse · Lumenhouse',
                'paid_amount' => 3012.00,
                'chase_on' => '2026-12-21',
                'receipt_sent' => false,
                'currency_code' => 'Paris Currency 2',
                'approved_flag' => false
            ]
        );
        WorkOrderTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Work Order Tracker cash 3 · Petra Moreau Lumenhouse · Lumenhouse'],
            [
                'money_title' => 'Work Order Tracker cash 3 · Petra Moreau Lumenhouse · Lumenhouse',
                'paid_amount' => 3036.00,
                'chase_on' => '2026-12-22',
                'receipt_sent' => true,
                'currency_code' => 'Paris Currency 3',
                'approved_flag' => true
            ]
        );
        WorkOrderTrackerCash::query()->updateOrCreate(
            ['money_title' => 'Work Order Tracker cash 4 · Nolan Costa Lumenhouse · Lumenhouse'],
            [
                'money_title' => 'Work Order Tracker cash 4 · Nolan Costa Lumenhouse · Lumenhouse',
                'paid_amount' => 3060.00,
                'chase_on' => '2026-12-23',
                'receipt_sent' => false,
                'currency_code' => 'Paris Currency 4',
                'approved_flag' => false
            ]
        );
        WorkOrderTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Work Order Tracker crew 1 · Elena Moreau Lumenhouse · Lumenhouse'],
            [
                'crew_name' => 'Work Order Tracker crew 1 · Elena Moreau Lumenhouse · Lumenhouse',
                'skill_name' => 'Elena Moreau Lumenhouse',
                'overtime_ok' => true,
                'badge_code' => 'Paris Badge 1',
                'emergency_name' => 'Elena Moreau Lumenhouse',
                'language_name' => 'Elena Moreau Lumenhouse'
            ]
        );
        WorkOrderTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Work Order Tracker crew 2 · Jonas Costa Lumenhouse · Lumenhouse'],
            [
                'crew_name' => 'Work Order Tracker crew 2 · Jonas Costa Lumenhouse · Lumenhouse',
                'skill_name' => 'Jonas Costa Lumenhouse',
                'overtime_ok' => false,
                'badge_code' => 'Paris Badge 2',
                'emergency_name' => 'Jonas Costa Lumenhouse',
                'language_name' => 'Jonas Costa Lumenhouse'
            ]
        );
        WorkOrderTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Work Order Tracker crew 3 · Ines Moreau Lumenhouse · Lumenhouse'],
            [
                'crew_name' => 'Work Order Tracker crew 3 · Ines Moreau Lumenhouse · Lumenhouse',
                'skill_name' => 'Ines Moreau Lumenhouse',
                'overtime_ok' => true,
                'badge_code' => 'Paris Badge 3',
                'emergency_name' => 'Ines Moreau Lumenhouse',
                'language_name' => 'Ines Moreau Lumenhouse'
            ]
        );
        WorkOrderTrackerCrew::query()->updateOrCreate(
            ['crew_name' => 'Work Order Tracker crew 4 · Hugo Costa Lumenhouse · Lumenhouse'],
            [
                'crew_name' => 'Work Order Tracker crew 4 · Hugo Costa Lumenhouse · Lumenhouse',
                'skill_name' => 'Hugo Costa Lumenhouse',
                'overtime_ok' => false,
                'badge_code' => 'Paris Badge 4',
                'emergency_name' => 'Hugo Costa Lumenhouse',
                'language_name' => 'Hugo Costa Lumenhouse'
            ]
        );
        WorkOrderTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Work Order Tracker supply 1 · Greta Moreau Lumenhouse · Lumenhouse'],
            [
                'item_name' => 'Work Order Tracker supply 1 · Greta Moreau Lumenhouse · Lumenhouse',
                'sku_code' => 'Paris Supplier SKU 1',
                'pack_qty' => 66,
                'next_delivery' => '2026-12-20',
                'contract_until' => '2026-12-20',
                'warehouse_name' => 'Greta Moreau Lumenhouse'
            ]
        );
        WorkOrderTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Work Order Tracker supply 2 · Luca Costa Lumenhouse · Lumenhouse'],
            [
                'item_name' => 'Work Order Tracker supply 2 · Luca Costa Lumenhouse · Lumenhouse',
                'sku_code' => 'Paris Supplier SKU 2',
                'pack_qty' => 71,
                'next_delivery' => '2026-12-21',
                'contract_until' => '2026-12-21',
                'warehouse_name' => 'Luca Costa Lumenhouse'
            ]
        );
        WorkOrderTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Work Order Tracker supply 3 · Freya Moreau Lumenhouse · Lumenhouse'],
            [
                'item_name' => 'Work Order Tracker supply 3 · Freya Moreau Lumenhouse · Lumenhouse',
                'sku_code' => 'Paris Supplier SKU 3',
                'pack_qty' => 76,
                'next_delivery' => '2026-12-22',
                'contract_until' => '2026-12-22',
                'warehouse_name' => 'Freya Moreau Lumenhouse'
            ]
        );
        WorkOrderTrackerSupply::query()->updateOrCreate(
            ['item_name' => 'Work Order Tracker supply 4 · Mateo Costa Lumenhouse · Lumenhouse'],
            [
                'item_name' => 'Work Order Tracker supply 4 · Mateo Costa Lumenhouse · Lumenhouse',
                'sku_code' => 'Paris Supplier SKU 4',
                'pack_qty' => 81,
                'next_delivery' => '2026-12-23',
                'contract_until' => '2026-12-23',
                'warehouse_name' => 'Mateo Costa Lumenhouse'
            ]
        );
        WorkOrderTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Work Order Tracker diary 1 · Clara Moreau Lumenhouse · Lumenhouse'],
            [
                'location_name' => 'Work Order Tracker diary 1 · Clara Moreau Lumenhouse · Lumenhouse',
                'follow_up_on' => '2026-12-20',
                'attachment_ref' => 'Paris File reference 1',
                'next_step' => 'Paris Next step 1',
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 08:15:00'
            ]
        );
        WorkOrderTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Work Order Tracker diary 2 · Soren Costa Lumenhouse · Lumenhouse'],
            [
                'location_name' => 'Work Order Tracker diary 2 · Soren Costa Lumenhouse · Lumenhouse',
                'follow_up_on' => '2026-12-21',
                'attachment_ref' => 'Paris File reference 2',
                'next_step' => 'Paris Next step 2',
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 09:15:00'
            ]
        );
        WorkOrderTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Work Order Tracker diary 3 · Petra Moreau Lumenhouse · Lumenhouse'],
            [
                'location_name' => 'Work Order Tracker diary 3 · Petra Moreau Lumenhouse · Lumenhouse',
                'follow_up_on' => '2026-12-22',
                'attachment_ref' => 'Paris File reference 3',
                'next_step' => 'Paris Next step 3',
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 10:15:00'
            ]
        );
        WorkOrderTrackerDiary::query()->updateOrCreate(
            ['location_name' => 'Work Order Tracker diary 4 · Nolan Costa Lumenhouse · Lumenhouse'],
            [
                'location_name' => 'Work Order Tracker diary 4 · Nolan Costa Lumenhouse · Lumenhouse',
                'follow_up_on' => '2026-12-23',
                'attachment_ref' => 'Paris File reference 4',
                'next_step' => 'Paris Next step 4',
                'happened_on' => '2026-12-23',
                'happened_at' => '2026-12-23 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'work-order-tracker-open'],
            [
                'title' => 'How Lumenhouse opens Work Order Tracker',
                'excerpt' => 'In Paris, Lumenhouse runs Work Order Tracker as the daily book of the plant, from the first quote to the paid invoice.',
                'body' => 'Lumenhouse in Paris runs Work Order Tracker from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'work-order-tracker-monday'],
            [
                'title' => 'Work Order Tracker Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Work Order Tracker, then Money · Lumenhouse, then Diary · Lumenhouse. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
