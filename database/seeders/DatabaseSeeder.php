<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PaymentTrackerWholesaleRecord;
use App\Models\PaymentTrackerWholesaleParty;
use App\Models\PaymentTrackerWholesaleCash;
use App\Models\PaymentTrackerWholesaleCrew;
use App\Models\PaymentTrackerWholesaleSupply;
use App\Models\PaymentTrackerWholesaleDiary;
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
                'name' => 'Lanternbarn Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000788',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@payment-tracker-wholesale.test'],
            [
                'name' => 'Mateo Fernandes Lanternbarn',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000007881',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@payment-tracker-wholesale.test'],
            [
                'name' => 'Sofia Ibarra Lanternbarn',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000007882',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lanternbarn',
            'legal_name' => 'Lanternbarn Payment Tracker Wholesale',
            'tagline' => 'Payment Tracker Wholesale in Austin',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United States',
            'city' => 'Austin',
            'currency' => 'USD',
            'address' => '888 Congress Avenue, Austin, United States',
            'timezone' => 'America/Chicago',
            'locale' => 'en_US',
            'company_phone' => '+100000788',
            'company_email' => 'hello@payment-tracker-wholesale.test',
            'whatsapp' => '100000788',
            'service_area' => 'Austin, United States',
            'tax_name' => 'Sales tax',
            'tax_rate' => '8.25',
            'invoice_prefix' => 'LANT-0788',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PaymentTrackerWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Payment Tracker Wholesale record 1 · Mateo Fernandes Lanternbarn · Lanternbarn'],
            [
                'order_no' => 'Payment Tracker Wholesale record 1 · Mateo Fernandes Lanternbarn · Lanternbarn',
                'account_name' => 'Mateo Fernandes Lanternbarn',
                'priority_band' => 'low',
                'money_amount' => 612.00,
                'window_start' => '2026-12-06 08:15:00',
                'external_ref' => 'Austin External reference 1'
            ]
        );
        PaymentTrackerWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Payment Tracker Wholesale record 2 · Sofia Ibarra Lanternbarn · Lanternbarn'],
            [
                'order_no' => 'Payment Tracker Wholesale record 2 · Sofia Ibarra Lanternbarn · Lanternbarn',
                'account_name' => 'Sofia Ibarra Lanternbarn',
                'priority_band' => 'normal',
                'money_amount' => 636.00,
                'window_start' => '2026-12-07 09:15:00',
                'external_ref' => 'Austin External reference 2'
            ]
        );
        PaymentTrackerWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Payment Tracker Wholesale record 3 · Camila Fernandes Lanternbarn · Lanternbarn'],
            [
                'order_no' => 'Payment Tracker Wholesale record 3 · Camila Fernandes Lanternbarn · Lanternbarn',
                'account_name' => 'Camila Fernandes Lanternbarn',
                'priority_band' => 'high',
                'money_amount' => 660.00,
                'window_start' => '2026-12-08 10:15:00',
                'external_ref' => 'Austin External reference 3'
            ]
        );
        PaymentTrackerWholesaleRecord::query()->updateOrCreate(
            ['order_no' => 'Payment Tracker Wholesale record 4 · Andre Ibarra Lanternbarn · Lanternbarn'],
            [
                'order_no' => 'Payment Tracker Wholesale record 4 · Andre Ibarra Lanternbarn · Lanternbarn',
                'account_name' => 'Andre Ibarra Lanternbarn',
                'priority_band' => 'urgent',
                'money_amount' => 684.00,
                'window_start' => '2026-12-09 11:15:00',
                'external_ref' => 'Austin External reference 4'
            ]
        );
        PaymentTrackerWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Wholesale party 1 · Lucia Fernandes Lanternbarn · Lanternbarn'],
            [
                'account_name' => 'Payment Tracker Wholesale party 1 · Lucia Fernandes Lanternbarn · Lanternbarn',
                'contact_name' => 'Lucia Fernandes Lanternbarn',
                'priority_band' => 'low',
                'window_end' => '2026-12-06 08:15:00',
                'balance_due' => 623.00,
                'condition_note' => 'Payment Tracker Wholesale party 1 · Lucia Fernandes Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 623.00 USD. It belongs on the Accounts · Payment Tracker Wholesale book and is not reused by another application.'
            ]
        );
        PaymentTrackerWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Wholesale party 2 · Diego Ibarra Lanternbarn · Lanternbarn'],
            [
                'account_name' => 'Payment Tracker Wholesale party 2 · Diego Ibarra Lanternbarn · Lanternbarn',
                'contact_name' => 'Diego Ibarra Lanternbarn',
                'priority_band' => 'normal',
                'window_end' => '2026-12-07 09:15:00',
                'balance_due' => 647.00,
                'condition_note' => 'Payment Tracker Wholesale party 2 · Diego Ibarra Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 647.00 USD. It belongs on the Accounts · Payment Tracker Wholesale book and is not reused by another application.'
            ]
        );
        PaymentTrackerWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Wholesale party 3 · Valentina Fernandes Lanternbarn · Lanternbarn'],
            [
                'account_name' => 'Payment Tracker Wholesale party 3 · Valentina Fernandes Lanternbarn · Lanternbarn',
                'contact_name' => 'Valentina Fernandes Lanternbarn',
                'priority_band' => 'high',
                'window_end' => '2026-12-08 10:15:00',
                'balance_due' => 671.00,
                'condition_note' => 'Payment Tracker Wholesale party 3 · Valentina Fernandes Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 671.00 USD. It belongs on the Accounts · Payment Tracker Wholesale book and is not reused by another application.'
            ]
        );
        PaymentTrackerWholesaleParty::query()->updateOrCreate(
            ['account_name' => 'Payment Tracker Wholesale party 4 · Noah Ibarra Lanternbarn · Lanternbarn'],
            [
                'account_name' => 'Payment Tracker Wholesale party 4 · Noah Ibarra Lanternbarn · Lanternbarn',
                'contact_name' => 'Noah Ibarra Lanternbarn',
                'priority_band' => 'urgent',
                'window_end' => '2026-12-09 11:15:00',
                'balance_due' => 695.00,
                'condition_note' => 'Payment Tracker Wholesale party 4 · Noah Ibarra Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 695.00 USD. It belongs on the Accounts · Payment Tracker Wholesale book and is not reused by another application.'
            ]
        );
        PaymentTrackerWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Payment Tracker Wholesale cash 1 · Isabella Fernandes Lanternbarn · Lanternbarn'],
            [
                'reference_code' => 'Payment Tracker Wholesale cash 1 · Isabella Fernandes Lanternbarn · Lanternbarn',
                'late_fee' => 634.00,
                'money_note' => 'Payment Tracker Wholesale cash 1 · Isabella Fernandes Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 634.00 USD. It belongs on the Money · Lanternbarn book and is not reused by another application.',
                'issued_on' => '2026-12-06',
                'net_amount' => 634.00,
                'paid_amount' => 634.00
            ]
        );
        PaymentTrackerWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Payment Tracker Wholesale cash 2 · Leo Ibarra Lanternbarn · Lanternbarn'],
            [
                'reference_code' => 'Payment Tracker Wholesale cash 2 · Leo Ibarra Lanternbarn · Lanternbarn',
                'late_fee' => 658.00,
                'money_note' => 'Payment Tracker Wholesale cash 2 · Leo Ibarra Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 658.00 USD. It belongs on the Money · Lanternbarn book and is not reused by another application.',
                'issued_on' => '2026-12-07',
                'net_amount' => 658.00,
                'paid_amount' => 658.00
            ]
        );
        PaymentTrackerWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Payment Tracker Wholesale cash 3 · Maya Fernandes Lanternbarn · Lanternbarn'],
            [
                'reference_code' => 'Payment Tracker Wholesale cash 3 · Maya Fernandes Lanternbarn · Lanternbarn',
                'late_fee' => 682.00,
                'money_note' => 'Payment Tracker Wholesale cash 3 · Maya Fernandes Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 682.00 USD. It belongs on the Money · Lanternbarn book and is not reused by another application.',
                'issued_on' => '2026-12-08',
                'net_amount' => 682.00,
                'paid_amount' => 682.00
            ]
        );
        PaymentTrackerWholesaleCash::query()->updateOrCreate(
            ['reference_code' => 'Payment Tracker Wholesale cash 4 · Owen Ibarra Lanternbarn · Lanternbarn'],
            [
                'reference_code' => 'Payment Tracker Wholesale cash 4 · Owen Ibarra Lanternbarn · Lanternbarn',
                'late_fee' => 706.00,
                'money_note' => 'Payment Tracker Wholesale cash 4 · Owen Ibarra Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 706.00 USD. It belongs on the Money · Lanternbarn book and is not reused by another application.',
                'issued_on' => '2026-12-09',
                'net_amount' => 706.00,
                'paid_amount' => 706.00
            ]
        );
        PaymentTrackerWholesaleCrew::query()->updateOrCreate(
            ['phone_no' => 'Payment Tracker Wholesale crew 1 · Mateo Fernandes Lanternbarn · Lanternbarn'],
            [
                'phone_no' => 'Payment Tracker Wholesale crew 1 · Mateo Fernandes Lanternbarn · Lanternbarn',
                'station_name' => 'Mateo Fernandes Lanternbarn',
                'skill_name' => 'Mateo Fernandes Lanternbarn',
                'review_on' => '2026-12-06',
                'language_name' => 'Mateo Fernandes Lanternbarn',
                'shift_name' => 'open'
            ]
        );
        PaymentTrackerWholesaleCrew::query()->updateOrCreate(
            ['phone_no' => 'Payment Tracker Wholesale crew 2 · Sofia Ibarra Lanternbarn · Lanternbarn'],
            [
                'phone_no' => 'Payment Tracker Wholesale crew 2 · Sofia Ibarra Lanternbarn · Lanternbarn',
                'station_name' => 'Sofia Ibarra Lanternbarn',
                'skill_name' => 'Sofia Ibarra Lanternbarn',
                'review_on' => '2026-12-07',
                'language_name' => 'Sofia Ibarra Lanternbarn',
                'shift_name' => 'mid'
            ]
        );
        PaymentTrackerWholesaleCrew::query()->updateOrCreate(
            ['phone_no' => 'Payment Tracker Wholesale crew 3 · Camila Fernandes Lanternbarn · Lanternbarn'],
            [
                'phone_no' => 'Payment Tracker Wholesale crew 3 · Camila Fernandes Lanternbarn · Lanternbarn',
                'station_name' => 'Camila Fernandes Lanternbarn',
                'skill_name' => 'Camila Fernandes Lanternbarn',
                'review_on' => '2026-12-08',
                'language_name' => 'Camila Fernandes Lanternbarn',
                'shift_name' => 'close'
            ]
        );
        PaymentTrackerWholesaleCrew::query()->updateOrCreate(
            ['phone_no' => 'Payment Tracker Wholesale crew 4 · Andre Ibarra Lanternbarn · Lanternbarn'],
            [
                'phone_no' => 'Payment Tracker Wholesale crew 4 · Andre Ibarra Lanternbarn · Lanternbarn',
                'station_name' => 'Andre Ibarra Lanternbarn',
                'skill_name' => 'Andre Ibarra Lanternbarn',
                'review_on' => '2026-12-09',
                'language_name' => 'Andre Ibarra Lanternbarn',
                'shift_name' => 'night'
            ]
        );
        PaymentTrackerWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Payment Tracker Wholesale supply 1 · Lucia Fernandes Lanternbarn · Lanternbarn'],
            [
                'sku_code' => 'Payment Tracker Wholesale supply 1 · Lucia Fernandes Lanternbarn · Lanternbarn',
                'lead_days' => 70,
                'next_delivery' => '2026-12-06',
                'contract_until' => '2026-12-06',
                'quality_ok' => true,
                'supply_note' => 'Payment Tracker Wholesale supply 1 · Lucia Fernandes Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 656.00 USD. It belongs on the Suppliers · Payment Tracker Wholesale book and is not reused by another application.'
            ]
        );
        PaymentTrackerWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Payment Tracker Wholesale supply 2 · Diego Ibarra Lanternbarn · Lanternbarn'],
            [
                'sku_code' => 'Payment Tracker Wholesale supply 2 · Diego Ibarra Lanternbarn · Lanternbarn',
                'lead_days' => 75,
                'next_delivery' => '2026-12-07',
                'contract_until' => '2026-12-07',
                'quality_ok' => false,
                'supply_note' => 'Payment Tracker Wholesale supply 2 · Diego Ibarra Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 680.00 USD. It belongs on the Suppliers · Payment Tracker Wholesale book and is not reused by another application.'
            ]
        );
        PaymentTrackerWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Payment Tracker Wholesale supply 3 · Valentina Fernandes Lanternbarn · Lanternbarn'],
            [
                'sku_code' => 'Payment Tracker Wholesale supply 3 · Valentina Fernandes Lanternbarn · Lanternbarn',
                'lead_days' => 80,
                'next_delivery' => '2026-12-08',
                'contract_until' => '2026-12-08',
                'quality_ok' => true,
                'supply_note' => 'Payment Tracker Wholesale supply 3 · Valentina Fernandes Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 704.00 USD. It belongs on the Suppliers · Payment Tracker Wholesale book and is not reused by another application.'
            ]
        );
        PaymentTrackerWholesaleSupply::query()->updateOrCreate(
            ['sku_code' => 'Payment Tracker Wholesale supply 4 · Noah Ibarra Lanternbarn · Lanternbarn'],
            [
                'sku_code' => 'Payment Tracker Wholesale supply 4 · Noah Ibarra Lanternbarn · Lanternbarn',
                'lead_days' => 85,
                'next_delivery' => '2026-12-09',
                'contract_until' => '2026-12-09',
                'quality_ok' => false,
                'supply_note' => 'Payment Tracker Wholesale supply 4 · Noah Ibarra Lanternbarn · Lanternbarn is a wholesale row for Lanternbarn in Austin, United States. The amount on this row is 728.00 USD. It belongs on the Suppliers · Payment Tracker Wholesale book and is not reused by another application.'
            ]
        );
        PaymentTrackerWholesaleDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Payment Tracker Wholesale diary 1 · Isabella Fernandes Lanternbarn · Lanternbarn'],
            [
                'attachment_ref' => 'Payment Tracker Wholesale diary 1 · Isabella Fernandes Lanternbarn · Lanternbarn',
                'minutes_spent' => 70,
                'cost_impact' => 667.00,
                'next_step' => 'Austin Next step 1',
                'happened_at' => '2026-12-06 08:15:00',
                'follow_up_on' => '2026-12-06'
            ]
        );
        PaymentTrackerWholesaleDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Payment Tracker Wholesale diary 2 · Leo Ibarra Lanternbarn · Lanternbarn'],
            [
                'attachment_ref' => 'Payment Tracker Wholesale diary 2 · Leo Ibarra Lanternbarn · Lanternbarn',
                'minutes_spent' => 75,
                'cost_impact' => 691.00,
                'next_step' => 'Austin Next step 2',
                'happened_at' => '2026-12-07 09:15:00',
                'follow_up_on' => '2026-12-07'
            ]
        );
        PaymentTrackerWholesaleDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Payment Tracker Wholesale diary 3 · Maya Fernandes Lanternbarn · Lanternbarn'],
            [
                'attachment_ref' => 'Payment Tracker Wholesale diary 3 · Maya Fernandes Lanternbarn · Lanternbarn',
                'minutes_spent' => 80,
                'cost_impact' => 715.00,
                'next_step' => 'Austin Next step 3',
                'happened_at' => '2026-12-08 10:15:00',
                'follow_up_on' => '2026-12-08'
            ]
        );
        PaymentTrackerWholesaleDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Payment Tracker Wholesale diary 4 · Owen Ibarra Lanternbarn · Lanternbarn'],
            [
                'attachment_ref' => 'Payment Tracker Wholesale diary 4 · Owen Ibarra Lanternbarn · Lanternbarn',
                'minutes_spent' => 85,
                'cost_impact' => 739.00,
                'next_step' => 'Austin Next step 4',
                'happened_at' => '2026-12-09 11:15:00',
                'follow_up_on' => '2026-12-09'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'payment-tracker-wholesale-open'],
            [
                'title' => 'How Lanternbarn opens Payment Tracker Wholesale',
                'excerpt' => 'Payment Tracker Wholesale at Lanternbarn is how a Austin warehouse opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Lanternbarn in Austin runs Payment Tracker Wholesale from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'payment-tracker-wholesale-monday'],
            [
                'title' => 'Payment Tracker Wholesale Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Payment Tracker Wholesale, then Money · Lanternbarn, then Diary · Lanternbarn. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
