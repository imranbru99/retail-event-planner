<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RetailEventPlannerRecord;
use App\Models\RetailEventPlannerParty;
use App\Models\RetailEventPlannerCash;
use App\Models\RetailEventPlannerCrew;
use App\Models\RetailEventPlannerSupply;
use App\Models\RetailEventPlannerDiary;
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
                'name' => 'Vividlane Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9100000048',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@retail-event-planner.test'],
            [
                'name' => 'Amina Ahmed Vividlane',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+91000000481',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@retail-event-planner.test'],
            [
                'name' => 'Yusuf Chowdhury Vividlane',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+91000000482',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividlane',
            'legal_name' => 'Vividlane Retail Event Planner',
            'tagline' => 'Retail Event Planner in Mumbai',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'India',
            'city' => 'Mumbai',
            'currency' => 'INR',
            'address' => '148 Linking Road, Mumbai, India',
            'timezone' => 'Asia/Kolkata',
            'locale' => 'en_IN',
            'company_phone' => '+9100000048',
            'company_email' => 'hello@retail-event-planner.test',
            'whatsapp' => '9100000048',
            'service_area' => 'Mumbai, India',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'VIVI-0048',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RetailEventPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Event Planner record 1 · Amina Ahmed · Vividlane'],
            [
                'counter_name' => 'Retail Event Planner record 1 · Amina Ahmed · Vividlane',
                'sku_code' => 'Mumbai SKU 1',
                'aisle_code' => 'Mumbai Aisle 1',
                'taxable_item' => true,
                'owner_name' => 'Amina Ahmed',
                'opened_on' => '2026-12-22'
            ]
        );
        RetailEventPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Event Planner record 2 · Yusuf Chowdhury · Vividlane'],
            [
                'counter_name' => 'Retail Event Planner record 2 · Yusuf Chowdhury · Vividlane',
                'sku_code' => 'Mumbai SKU 2',
                'aisle_code' => 'Mumbai Aisle 2',
                'taxable_item' => false,
                'owner_name' => 'Yusuf Chowdhury',
                'opened_on' => '2026-12-23'
            ]
        );
        RetailEventPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Event Planner record 3 · Noor Ahmed · Vividlane'],
            [
                'counter_name' => 'Retail Event Planner record 3 · Noor Ahmed · Vividlane',
                'sku_code' => 'Mumbai SKU 3',
                'aisle_code' => 'Mumbai Aisle 3',
                'taxable_item' => true,
                'owner_name' => 'Noor Ahmed',
                'opened_on' => '2026-12-24'
            ]
        );
        RetailEventPlannerRecord::query()->updateOrCreate(
            ['counter_name' => 'Retail Event Planner record 4 · Farid Chowdhury · Vividlane'],
            [
                'counter_name' => 'Retail Event Planner record 4 · Farid Chowdhury · Vividlane',
                'sku_code' => 'Mumbai SKU 4',
                'aisle_code' => 'Mumbai Aisle 4',
                'taxable_item' => false,
                'owner_name' => 'Farid Chowdhury',
                'opened_on' => '2026-12-25'
            ]
        );
        RetailEventPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Event Planner party 1 · Hana Ahmed · Vividlane'],
            [
                'shopper_name' => 'Retail Event Planner party 1 · Hana Ahmed · Vividlane',
                'loyalty_code' => 'Mumbai Loyalty code 1',
                'visit_count' => 50,
                'preferred_aisle' => 'Mumbai Preferred aisle 1',
                'window_end' => '2026-12-22 08:15:00',
                'renewal_on' => '2026-12-22'
            ]
        );
        RetailEventPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Event Planner party 2 · Imran Chowdhury · Vividlane'],
            [
                'shopper_name' => 'Retail Event Planner party 2 · Imran Chowdhury · Vividlane',
                'loyalty_code' => 'Mumbai Loyalty code 2',
                'visit_count' => 55,
                'preferred_aisle' => 'Mumbai Preferred aisle 2',
                'window_end' => '2026-12-23 09:15:00',
                'renewal_on' => '2026-12-23'
            ]
        );
        RetailEventPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Event Planner party 3 · Sadia Ahmed · Vividlane'],
            [
                'shopper_name' => 'Retail Event Planner party 3 · Sadia Ahmed · Vividlane',
                'loyalty_code' => 'Mumbai Loyalty code 3',
                'visit_count' => 60,
                'preferred_aisle' => 'Mumbai Preferred aisle 3',
                'window_end' => '2026-12-24 10:15:00',
                'renewal_on' => '2026-12-24'
            ]
        );
        RetailEventPlannerParty::query()->updateOrCreate(
            ['shopper_name' => 'Retail Event Planner party 4 · Rahim Chowdhury · Vividlane'],
            [
                'shopper_name' => 'Retail Event Planner party 4 · Rahim Chowdhury · Vividlane',
                'loyalty_code' => 'Mumbai Loyalty code 4',
                'visit_count' => 65,
                'preferred_aisle' => 'Mumbai Preferred aisle 4',
                'window_end' => '2026-12-25 11:15:00',
                'renewal_on' => '2026-12-25'
            ]
        );
        RetailEventPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Event Planner cash 1 · Lamia Ahmed · Vividlane'],
            [
                'money_title' => 'Retail Event Planner cash 1 · Lamia Ahmed · Vividlane',
                'issued_on' => '2026-12-22',
                'due_on' => '2026-12-22',
                'tax_amount' => 974.00,
                'paid_amount' => 974.00,
                'currency_code' => 'Mumbai Currency 1'
            ]
        );
        RetailEventPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Event Planner cash 2 · Kabir Chowdhury · Vividlane'],
            [
                'money_title' => 'Retail Event Planner cash 2 · Kabir Chowdhury · Vividlane',
                'issued_on' => '2026-12-23',
                'due_on' => '2026-12-23',
                'tax_amount' => 998.00,
                'paid_amount' => 998.00,
                'currency_code' => 'Mumbai Currency 2'
            ]
        );
        RetailEventPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Event Planner cash 3 · Nusrat Ahmed · Vividlane'],
            [
                'money_title' => 'Retail Event Planner cash 3 · Nusrat Ahmed · Vividlane',
                'issued_on' => '2026-12-24',
                'due_on' => '2026-12-24',
                'tax_amount' => 1022.00,
                'paid_amount' => 1022.00,
                'currency_code' => 'Mumbai Currency 3'
            ]
        );
        RetailEventPlannerCash::query()->updateOrCreate(
            ['money_title' => 'Retail Event Planner cash 4 · Tariq Chowdhury · Vividlane'],
            [
                'money_title' => 'Retail Event Planner cash 4 · Tariq Chowdhury · Vividlane',
                'issued_on' => '2026-12-25',
                'due_on' => '2026-12-25',
                'tax_amount' => 1046.00,
                'paid_amount' => 1046.00,
                'currency_code' => 'Mumbai Currency 4'
            ]
        );
        RetailEventPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Event Planner crew 1 · Amina Ahmed Vividlane · Vividlane'],
            [
                'crew_name' => 'Retail Event Planner crew 1 · Amina Ahmed Vividlane · Vividlane',
                'shift_name' => 'open',
                'hourly_rate' => 985.00,
                'skill_name' => 'Amina Ahmed Vividlane',
                'overtime_ok' => true,
                'crew_note' => 'Retail Event Planner crew 1 · Amina Ahmed Vividlane · Vividlane is a retail row for Vividlane in Mumbai, India. The amount on this row is 985.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.'
            ]
        );
        RetailEventPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Event Planner crew 2 · Yusuf Chowdhury Vividlane · Vividlane'],
            [
                'crew_name' => 'Retail Event Planner crew 2 · Yusuf Chowdhury Vividlane · Vividlane',
                'shift_name' => 'mid',
                'hourly_rate' => 1009.00,
                'skill_name' => 'Yusuf Chowdhury Vividlane',
                'overtime_ok' => false,
                'crew_note' => 'Retail Event Planner crew 2 · Yusuf Chowdhury Vividlane · Vividlane is a retail row for Vividlane in Mumbai, India. The amount on this row is 1009.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.'
            ]
        );
        RetailEventPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Event Planner crew 3 · Noor Ahmed Vividlane · Vividlane'],
            [
                'crew_name' => 'Retail Event Planner crew 3 · Noor Ahmed Vividlane · Vividlane',
                'shift_name' => 'close',
                'hourly_rate' => 1033.00,
                'skill_name' => 'Noor Ahmed Vividlane',
                'overtime_ok' => true,
                'crew_note' => 'Retail Event Planner crew 3 · Noor Ahmed Vividlane · Vividlane is a retail row for Vividlane in Mumbai, India. The amount on this row is 1033.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.'
            ]
        );
        RetailEventPlannerCrew::query()->updateOrCreate(
            ['crew_name' => 'Retail Event Planner crew 4 · Farid Chowdhury Vividlane · Vividlane'],
            [
                'crew_name' => 'Retail Event Planner crew 4 · Farid Chowdhury Vividlane · Vividlane',
                'shift_name' => 'night',
                'hourly_rate' => 1057.00,
                'skill_name' => 'Farid Chowdhury Vividlane',
                'overtime_ok' => false,
                'crew_note' => 'Retail Event Planner crew 4 · Farid Chowdhury Vividlane · Vividlane is a retail row for Vividlane in Mumbai, India. The amount on this row is 1057.00 INR. It belongs on the Crew · Mumbai book and is not reused by another application.'
            ]
        );
        RetailEventPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Event Planner supply 1 · Hana Ahmed Vividlane · Vividlane'],
            [
                'supplier_name' => 'Retail Event Planner supply 1 · Hana Ahmed Vividlane · Vividlane',
                'sku_code' => 'Mumbai Supplier SKU 1',
                'last_cost' => 996.00,
                'preferred' => true,
                'quality_ok' => true,
                'currency_code' => 'Mumbai Currency 1'
            ]
        );
        RetailEventPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Event Planner supply 2 · Imran Chowdhury Vividlane · Vividlane'],
            [
                'supplier_name' => 'Retail Event Planner supply 2 · Imran Chowdhury Vividlane · Vividlane',
                'sku_code' => 'Mumbai Supplier SKU 2',
                'last_cost' => 1020.00,
                'preferred' => false,
                'quality_ok' => false,
                'currency_code' => 'Mumbai Currency 2'
            ]
        );
        RetailEventPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Event Planner supply 3 · Sadia Ahmed Vividlane · Vividlane'],
            [
                'supplier_name' => 'Retail Event Planner supply 3 · Sadia Ahmed Vividlane · Vividlane',
                'sku_code' => 'Mumbai Supplier SKU 3',
                'last_cost' => 1044.00,
                'preferred' => true,
                'quality_ok' => true,
                'currency_code' => 'Mumbai Currency 3'
            ]
        );
        RetailEventPlannerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Retail Event Planner supply 4 · Rahim Chowdhury Vividlane · Vividlane'],
            [
                'supplier_name' => 'Retail Event Planner supply 4 · Rahim Chowdhury Vividlane · Vividlane',
                'sku_code' => 'Mumbai Supplier SKU 4',
                'last_cost' => 1068.00,
                'preferred' => false,
                'quality_ok' => false,
                'currency_code' => 'Mumbai Currency 4'
            ]
        );
        RetailEventPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Event Planner diary 1 · Lamia Ahmed Vividlane · Vividlane'],
            [
                'entry_title' => 'Retail Event Planner diary 1 · Lamia Ahmed Vividlane · Vividlane',
                'happened_at' => '2026-12-22 08:15:00',
                'follow_up_on' => '2026-12-22',
                'severity' => 'info',
                'witness_name' => 'Lamia Ahmed Vividlane',
                'next_step' => 'Mumbai Next step 1'
            ]
        );
        RetailEventPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Event Planner diary 2 · Kabir Chowdhury Vividlane · Vividlane'],
            [
                'entry_title' => 'Retail Event Planner diary 2 · Kabir Chowdhury Vividlane · Vividlane',
                'happened_at' => '2026-12-23 09:15:00',
                'follow_up_on' => '2026-12-23',
                'severity' => 'watch',
                'witness_name' => 'Kabir Chowdhury Vividlane',
                'next_step' => 'Mumbai Next step 2'
            ]
        );
        RetailEventPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Event Planner diary 3 · Nusrat Ahmed Vividlane · Vividlane'],
            [
                'entry_title' => 'Retail Event Planner diary 3 · Nusrat Ahmed Vividlane · Vividlane',
                'happened_at' => '2026-12-24 10:15:00',
                'follow_up_on' => '2026-12-24',
                'severity' => 'act',
                'witness_name' => 'Nusrat Ahmed Vividlane',
                'next_step' => 'Mumbai Next step 3'
            ]
        );
        RetailEventPlannerDiary::query()->updateOrCreate(
            ['entry_title' => 'Retail Event Planner diary 4 · Tariq Chowdhury Vividlane · Vividlane'],
            [
                'entry_title' => 'Retail Event Planner diary 4 · Tariq Chowdhury Vividlane · Vividlane',
                'happened_at' => '2026-12-25 11:15:00',
                'follow_up_on' => '2026-12-25',
                'severity' => 'stop',
                'witness_name' => 'Tariq Chowdhury Vividlane',
                'next_step' => 'Mumbai Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'retail-event-planner-open'],
            [
                'title' => 'How Vividlane opens Retail Event Planner',
                'excerpt' => 'Vividlane in Mumbai: For retail in Mumbai, Vividlane uses Retail Event Planner instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Vividlane in Mumbai runs Retail Event Planner from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'retail-event-planner-monday'],
            [
                'title' => 'Retail Event Planner Monday checklist',
                'category' => 'retail',
                'body' => 'Open Retail Event Planner, then Money · Vividlane, then Diary · Vividlane. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
