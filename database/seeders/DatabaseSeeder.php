<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\GarageNotificationRecord;
use App\Models\GarageNotificationParty;
use App\Models\GarageNotificationCash;
use App\Models\GarageNotificationCrew;
use App\Models\GarageNotificationSupply;
use App\Models\GarageNotificationDiary;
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
                'name' => 'Vividloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5600000748',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@garage-notification.test'],
            [
                'name' => 'Mateo Fernandes Vividloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+56000007481',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@garage-notification.test'],
            [
                'name' => 'Sofia Ibarra Vividloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+56000007482',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Vividloft',
            'legal_name' => 'Vividloft Garage Notification',
            'tagline' => 'Garage Notification in Santiago',
            'brand_color' => '#0f766e',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Chile',
            'city' => 'Santiago',
            'currency' => 'CLP',
            'address' => '848 Avenida Providencia, Santiago, Chile',
            'timezone' => 'America/Santiago',
            'locale' => 'es_CL',
            'company_phone' => '+5600000748',
            'company_email' => 'hello@garage-notification.test',
            'whatsapp' => '5600000748',
            'service_area' => 'Santiago, Chile',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'VIVI-0748',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                GarageNotificationRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Notification record 1 · Mateo Fernandes Vividloft · Vividloft'],
            [
                'job_card' => 'Garage Notification record 1 · Mateo Fernandes Vividloft · Vividloft',
                'plate_no' => 'Santiago Plate 1',
                'due_on' => '2026-12-20',
                'channel_name' => 'Mateo Fernandes Vividloft',
                'quantity_count' => 30,
                'sequence_no' => 30
            ]
        );
        GarageNotificationRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Notification record 2 · Sofia Ibarra Vividloft · Vividloft'],
            [
                'job_card' => 'Garage Notification record 2 · Sofia Ibarra Vividloft · Vividloft',
                'plate_no' => 'Santiago Plate 2',
                'due_on' => '2026-12-21',
                'channel_name' => 'Sofia Ibarra Vividloft',
                'quantity_count' => 35,
                'sequence_no' => 35
            ]
        );
        GarageNotificationRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Notification record 3 · Camila Fernandes Vividloft · Vividloft'],
            [
                'job_card' => 'Garage Notification record 3 · Camila Fernandes Vividloft · Vividloft',
                'plate_no' => 'Santiago Plate 3',
                'due_on' => '2026-12-22',
                'channel_name' => 'Camila Fernandes Vividloft',
                'quantity_count' => 40,
                'sequence_no' => 40
            ]
        );
        GarageNotificationRecord::query()->updateOrCreate(
            ['job_card' => 'Garage Notification record 4 · Andre Ibarra Vividloft · Vividloft'],
            [
                'job_card' => 'Garage Notification record 4 · Andre Ibarra Vividloft · Vividloft',
                'plate_no' => 'Santiago Plate 4',
                'due_on' => '2026-12-23',
                'channel_name' => 'Andre Ibarra Vividloft',
                'quantity_count' => 45,
                'sequence_no' => 45
            ]
        );
        GarageNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Garage Notification party 1 · Lucia Fernandes Vividloft · Vividloft'],
            [
                'account_name' => 'Garage Notification party 1 · Lucia Fernandes Vividloft · Vividloft',
                'contact_name' => 'Lucia Fernandes Vividloft',
                'due_on' => '2026-12-20',
                'location_name' => 'Lucia Fernandes Vividloft',
                'approved_flag' => true,
                'condition_note' => 'Garage Notification party 1 · Lucia Fernandes Vividloft · Vividloft is a automotive row for Vividloft in Santiago, Chile. The amount on this row is 4663.00 CLP. It belongs on the Accounts · Garage Notification book and is not reused by another application.'
            ]
        );
        GarageNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Garage Notification party 2 · Diego Ibarra Vividloft · Vividloft'],
            [
                'account_name' => 'Garage Notification party 2 · Diego Ibarra Vividloft · Vividloft',
                'contact_name' => 'Diego Ibarra Vividloft',
                'due_on' => '2026-12-21',
                'location_name' => 'Diego Ibarra Vividloft',
                'approved_flag' => false,
                'condition_note' => 'Garage Notification party 2 · Diego Ibarra Vividloft · Vividloft is a automotive row for Vividloft in Santiago, Chile. The amount on this row is 4687.00 CLP. It belongs on the Accounts · Garage Notification book and is not reused by another application.'
            ]
        );
        GarageNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Garage Notification party 3 · Valentina Fernandes Vividloft · Vividloft'],
            [
                'account_name' => 'Garage Notification party 3 · Valentina Fernandes Vividloft · Vividloft',
                'contact_name' => 'Valentina Fernandes Vividloft',
                'due_on' => '2026-12-22',
                'location_name' => 'Valentina Fernandes Vividloft',
                'approved_flag' => true,
                'condition_note' => 'Garage Notification party 3 · Valentina Fernandes Vividloft · Vividloft is a automotive row for Vividloft in Santiago, Chile. The amount on this row is 4711.00 CLP. It belongs on the Accounts · Garage Notification book and is not reused by another application.'
            ]
        );
        GarageNotificationParty::query()->updateOrCreate(
            ['account_name' => 'Garage Notification party 4 · Noah Ibarra Vividloft · Vividloft'],
            [
                'account_name' => 'Garage Notification party 4 · Noah Ibarra Vividloft · Vividloft',
                'contact_name' => 'Noah Ibarra Vividloft',
                'due_on' => '2026-12-23',
                'location_name' => 'Noah Ibarra Vividloft',
                'approved_flag' => false,
                'condition_note' => 'Garage Notification party 4 · Noah Ibarra Vividloft · Vividloft is a automotive row for Vividloft in Santiago, Chile. The amount on this row is 4735.00 CLP. It belongs on the Accounts · Garage Notification book and is not reused by another application.'
            ]
        );
        GarageNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Notification cash 1 · Isabella Fernandes Vividloft · Vividloft'],
            [
                'payer_name' => 'Garage Notification cash 1 · Isabella Fernandes Vividloft · Vividloft',
                'money_state' => 'draft',
                'reference_code' => 'Santiago Reference 1',
                'chase_on' => '2026-12-20',
                'currency_code' => 'Santiago Currency 1',
                'late_fee' => 4674.00
            ]
        );
        GarageNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Notification cash 2 · Leo Ibarra Vividloft · Vividloft'],
            [
                'payer_name' => 'Garage Notification cash 2 · Leo Ibarra Vividloft · Vividloft',
                'money_state' => 'sent',
                'reference_code' => 'Santiago Reference 2',
                'chase_on' => '2026-12-21',
                'currency_code' => 'Santiago Currency 2',
                'late_fee' => 4698.00
            ]
        );
        GarageNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Notification cash 3 · Maya Fernandes Vividloft · Vividloft'],
            [
                'payer_name' => 'Garage Notification cash 3 · Maya Fernandes Vividloft · Vividloft',
                'money_state' => 'partial',
                'reference_code' => 'Santiago Reference 3',
                'chase_on' => '2026-12-22',
                'currency_code' => 'Santiago Currency 3',
                'late_fee' => 4722.00
            ]
        );
        GarageNotificationCash::query()->updateOrCreate(
            ['payer_name' => 'Garage Notification cash 4 · Owen Ibarra Vividloft · Vividloft'],
            [
                'payer_name' => 'Garage Notification cash 4 · Owen Ibarra Vividloft · Vividloft',
                'money_state' => 'paid',
                'reference_code' => 'Santiago Reference 4',
                'chase_on' => '2026-12-23',
                'currency_code' => 'Santiago Currency 4',
                'late_fee' => 4746.00
            ]
        );
        GarageNotificationCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Notification crew 1 · Mateo Fernandes Vividloft · Vividloft'],
            [
                'phone_no' => 'Garage Notification crew 1 · Mateo Fernandes Vividloft · Vividloft',
                'hours_week' => 30,
                'crew_note' => 'Garage Notification crew 1 · Mateo Fernandes Vividloft · Vividloft is a automotive row for Vividloft in Santiago, Chile. The amount on this row is 4685.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.',
                'language_name' => 'Mateo Fernandes Vividloft',
                'shift_name' => 'open',
                'hourly_rate' => 4685.00
            ]
        );
        GarageNotificationCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Notification crew 2 · Sofia Ibarra Vividloft · Vividloft'],
            [
                'phone_no' => 'Garage Notification crew 2 · Sofia Ibarra Vividloft · Vividloft',
                'hours_week' => 35,
                'crew_note' => 'Garage Notification crew 2 · Sofia Ibarra Vividloft · Vividloft is a automotive row for Vividloft in Santiago, Chile. The amount on this row is 4709.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.',
                'language_name' => 'Sofia Ibarra Vividloft',
                'shift_name' => 'mid',
                'hourly_rate' => 4709.00
            ]
        );
        GarageNotificationCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Notification crew 3 · Camila Fernandes Vividloft · Vividloft'],
            [
                'phone_no' => 'Garage Notification crew 3 · Camila Fernandes Vividloft · Vividloft',
                'hours_week' => 40,
                'crew_note' => 'Garage Notification crew 3 · Camila Fernandes Vividloft · Vividloft is a automotive row for Vividloft in Santiago, Chile. The amount on this row is 4733.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.',
                'language_name' => 'Camila Fernandes Vividloft',
                'shift_name' => 'close',
                'hourly_rate' => 4733.00
            ]
        );
        GarageNotificationCrew::query()->updateOrCreate(
            ['phone_no' => 'Garage Notification crew 4 · Andre Ibarra Vividloft · Vividloft'],
            [
                'phone_no' => 'Garage Notification crew 4 · Andre Ibarra Vividloft · Vividloft',
                'hours_week' => 45,
                'crew_note' => 'Garage Notification crew 4 · Andre Ibarra Vividloft · Vividloft is a automotive row for Vividloft in Santiago, Chile. The amount on this row is 4757.00 CLP. It belongs on the Crew · Santiago book and is not reused by another application.',
                'language_name' => 'Andre Ibarra Vividloft',
                'shift_name' => 'night',
                'hourly_rate' => 4757.00
            ]
        );
        GarageNotificationSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Notification supply 1 · Lucia Fernandes Vividloft · Vividloft'],
            [
                'sku_code' => 'Garage Notification supply 1 · Lucia Fernandes Vividloft · Vividloft',
                'pack_qty' => 30,
                'lead_days' => 30,
                'preferred' => true,
                'min_order' => 30,
                'warehouse_name' => 'Lucia Fernandes Vividloft'
            ]
        );
        GarageNotificationSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Notification supply 2 · Diego Ibarra Vividloft · Vividloft'],
            [
                'sku_code' => 'Garage Notification supply 2 · Diego Ibarra Vividloft · Vividloft',
                'pack_qty' => 35,
                'lead_days' => 35,
                'preferred' => false,
                'min_order' => 35,
                'warehouse_name' => 'Diego Ibarra Vividloft'
            ]
        );
        GarageNotificationSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Notification supply 3 · Valentina Fernandes Vividloft · Vividloft'],
            [
                'sku_code' => 'Garage Notification supply 3 · Valentina Fernandes Vividloft · Vividloft',
                'pack_qty' => 40,
                'lead_days' => 40,
                'preferred' => true,
                'min_order' => 40,
                'warehouse_name' => 'Valentina Fernandes Vividloft'
            ]
        );
        GarageNotificationSupply::query()->updateOrCreate(
            ['sku_code' => 'Garage Notification supply 4 · Noah Ibarra Vividloft · Vividloft'],
            [
                'sku_code' => 'Garage Notification supply 4 · Noah Ibarra Vividloft · Vividloft',
                'pack_qty' => 45,
                'lead_days' => 45,
                'preferred' => false,
                'min_order' => 45,
                'warehouse_name' => 'Noah Ibarra Vividloft'
            ]
        );
        GarageNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Notification diary 1 · Isabella Fernandes Vividloft · Vividloft'],
            [
                'owner_name' => 'Garage Notification diary 1 · Isabella Fernandes Vividloft · Vividloft',
                'closed_flag' => true,
                'witness_name' => 'Isabella Fernandes Vividloft',
                'minutes_spent' => 30,
                'next_step' => 'Santiago Next step 1',
                'happened_at' => '2026-12-20 08:15:00'
            ]
        );
        GarageNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Notification diary 2 · Leo Ibarra Vividloft · Vividloft'],
            [
                'owner_name' => 'Garage Notification diary 2 · Leo Ibarra Vividloft · Vividloft',
                'closed_flag' => false,
                'witness_name' => 'Leo Ibarra Vividloft',
                'minutes_spent' => 35,
                'next_step' => 'Santiago Next step 2',
                'happened_at' => '2026-12-21 09:15:00'
            ]
        );
        GarageNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Notification diary 3 · Maya Fernandes Vividloft · Vividloft'],
            [
                'owner_name' => 'Garage Notification diary 3 · Maya Fernandes Vividloft · Vividloft',
                'closed_flag' => true,
                'witness_name' => 'Maya Fernandes Vividloft',
                'minutes_spent' => 40,
                'next_step' => 'Santiago Next step 3',
                'happened_at' => '2026-12-22 10:15:00'
            ]
        );
        GarageNotificationDiary::query()->updateOrCreate(
            ['owner_name' => 'Garage Notification diary 4 · Owen Ibarra Vividloft · Vividloft'],
            [
                'owner_name' => 'Garage Notification diary 4 · Owen Ibarra Vividloft · Vividloft',
                'closed_flag' => false,
                'witness_name' => 'Owen Ibarra Vividloft',
                'minutes_spent' => 45,
                'next_step' => 'Santiago Next step 4',
                'happened_at' => '2026-12-23 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'garage-notification-open'],
            [
                'title' => 'How Vividloft opens Garage Notification',
                'excerpt' => 'Garage Notification at Vividloft is how a Santiago garage opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Vividloft in Santiago runs Garage Notification from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'garage-notification-monday'],
            [
                'title' => 'Garage Notification Monday checklist',
                'category' => 'automotive',
                'body' => 'Open Garage Notification, then Money · Vividloft, then Diary · Vividloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
