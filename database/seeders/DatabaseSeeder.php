<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ProfessionalComplianceRecord;
use App\Models\ProfessionalComplianceParty;
use App\Models\ProfessionalComplianceCash;
use App\Models\ProfessionalComplianceCrew;
use App\Models\ProfessionalComplianceSupply;
use App\Models\ProfessionalComplianceDiary;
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
                'name' => 'Metrogate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4600000619',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@professional-compliance.test'],
            [
                'name' => 'Elena Costa Metrogate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+46000006191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@professional-compliance.test'],
            [
                'name' => 'Jonas Moreau Metrogate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+46000006192',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Metrogate',
            'legal_name' => 'Metrogate Professional Compliance',
            'tagline' => 'Professional Compliance in Stockholm',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sweden',
            'city' => 'Stockholm',
            'currency' => 'SEK',
            'address' => '719 Drottninggatan, Stockholm, Sweden',
            'timezone' => 'Europe/Stockholm',
            'locale' => 'sv_SE',
            'company_phone' => '+4600000619',
            'company_email' => 'hello@professional-compliance.test',
            'whatsapp' => '4600000619',
            'service_area' => 'Stockholm, Sweden',
            'tax_name' => 'Moms',
            'tax_rate' => '25',
            'invoice_prefix' => 'METR-0619',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ProfessionalComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Professional Compliance record 1 · Elena Costa Metrogate · Metrogate'],
            [
                'control_name' => 'Professional Compliance record 1 · Elena Costa Metrogate · Metrogate',
                'rule_ref' => 'Stockholm Rule reference 1',
                'finding_count' => 81,
                'priority_band' => 'low',
                'window_end' => '2026-12-26 08:15:00',
                'sequence_no' => 81
            ]
        );
        ProfessionalComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Professional Compliance record 2 · Jonas Moreau Metrogate · Metrogate'],
            [
                'control_name' => 'Professional Compliance record 2 · Jonas Moreau Metrogate · Metrogate',
                'rule_ref' => 'Stockholm Rule reference 2',
                'finding_count' => 86,
                'priority_band' => 'normal',
                'window_end' => '2026-12-27 09:15:00',
                'sequence_no' => 86
            ]
        );
        ProfessionalComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Professional Compliance record 3 · Ines Costa Metrogate · Metrogate'],
            [
                'control_name' => 'Professional Compliance record 3 · Ines Costa Metrogate · Metrogate',
                'rule_ref' => 'Stockholm Rule reference 3',
                'finding_count' => 91,
                'priority_band' => 'high',
                'window_end' => '2026-12-01 10:15:00',
                'sequence_no' => 91
            ]
        );
        ProfessionalComplianceRecord::query()->updateOrCreate(
            ['control_name' => 'Professional Compliance record 4 · Hugo Moreau Metrogate · Metrogate'],
            [
                'control_name' => 'Professional Compliance record 4 · Hugo Moreau Metrogate · Metrogate',
                'rule_ref' => 'Stockholm Rule reference 4',
                'finding_count' => 6,
                'priority_band' => 'urgent',
                'window_end' => '2026-12-02 11:15:00',
                'sequence_no' => 6
            ]
        );
        ProfessionalComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Professional Compliance party 1 · Greta Costa Metrogate · Metrogate'],
            [
                'account_name' => 'Professional Compliance party 1 · Greta Costa Metrogate · Metrogate',
                'contact_name' => 'Greta Costa Metrogate',
                'reference_code' => 'Stockholm Reference 1',
                'channel_name' => 'Greta Costa Metrogate',
                'quantity_count' => 81,
                'balance_due' => 2212.00
            ]
        );
        ProfessionalComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Professional Compliance party 2 · Luca Moreau Metrogate · Metrogate'],
            [
                'account_name' => 'Professional Compliance party 2 · Luca Moreau Metrogate · Metrogate',
                'contact_name' => 'Luca Moreau Metrogate',
                'reference_code' => 'Stockholm Reference 2',
                'channel_name' => 'Luca Moreau Metrogate',
                'quantity_count' => 86,
                'balance_due' => 2236.00
            ]
        );
        ProfessionalComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Professional Compliance party 3 · Freya Costa Metrogate · Metrogate'],
            [
                'account_name' => 'Professional Compliance party 3 · Freya Costa Metrogate · Metrogate',
                'contact_name' => 'Freya Costa Metrogate',
                'reference_code' => 'Stockholm Reference 3',
                'channel_name' => 'Freya Costa Metrogate',
                'quantity_count' => 91,
                'balance_due' => 2260.00
            ]
        );
        ProfessionalComplianceParty::query()->updateOrCreate(
            ['account_name' => 'Professional Compliance party 4 · Mateo Moreau Metrogate · Metrogate'],
            [
                'account_name' => 'Professional Compliance party 4 · Mateo Moreau Metrogate · Metrogate',
                'contact_name' => 'Mateo Moreau Metrogate',
                'reference_code' => 'Stockholm Reference 4',
                'channel_name' => 'Mateo Moreau Metrogate',
                'quantity_count' => 6,
                'balance_due' => 2284.00
            ]
        );
        ProfessionalComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Professional Compliance cash 1 · Clara Costa Metrogate · Metrogate'],
            [
                'money_title' => 'Professional Compliance cash 1 · Clara Costa Metrogate · Metrogate',
                'paid_amount' => 2223.00,
                'method_name' => 'cash',
                'money_state' => 'draft',
                'chase_on' => '2026-12-26',
                'approved_flag' => true
            ]
        );
        ProfessionalComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Professional Compliance cash 2 · Soren Moreau Metrogate · Metrogate'],
            [
                'money_title' => 'Professional Compliance cash 2 · Soren Moreau Metrogate · Metrogate',
                'paid_amount' => 2247.00,
                'method_name' => 'card',
                'money_state' => 'sent',
                'chase_on' => '2026-12-27',
                'approved_flag' => false
            ]
        );
        ProfessionalComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Professional Compliance cash 3 · Petra Costa Metrogate · Metrogate'],
            [
                'money_title' => 'Professional Compliance cash 3 · Petra Costa Metrogate · Metrogate',
                'paid_amount' => 2271.00,
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'chase_on' => '2026-12-01',
                'approved_flag' => true
            ]
        );
        ProfessionalComplianceCash::query()->updateOrCreate(
            ['money_title' => 'Professional Compliance cash 4 · Nolan Moreau Metrogate · Metrogate'],
            [
                'money_title' => 'Professional Compliance cash 4 · Nolan Moreau Metrogate · Metrogate',
                'paid_amount' => 2295.00,
                'method_name' => 'credit',
                'money_state' => 'paid',
                'chase_on' => '2026-12-02',
                'approved_flag' => false
            ]
        );
        ProfessionalComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Compliance crew 1 · Elena Costa Metrogate · Metrogate'],
            [
                'crew_name' => 'Professional Compliance crew 1 · Elena Costa Metrogate · Metrogate',
                'active_crew' => true,
                'station_name' => 'Elena Costa Metrogate',
                'skill_name' => 'Elena Costa Metrogate',
                'emergency_name' => 'Elena Costa Metrogate',
                'language_name' => 'Elena Costa Metrogate'
            ]
        );
        ProfessionalComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Compliance crew 2 · Jonas Moreau Metrogate · Metrogate'],
            [
                'crew_name' => 'Professional Compliance crew 2 · Jonas Moreau Metrogate · Metrogate',
                'active_crew' => false,
                'station_name' => 'Jonas Moreau Metrogate',
                'skill_name' => 'Jonas Moreau Metrogate',
                'emergency_name' => 'Jonas Moreau Metrogate',
                'language_name' => 'Jonas Moreau Metrogate'
            ]
        );
        ProfessionalComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Compliance crew 3 · Ines Costa Metrogate · Metrogate'],
            [
                'crew_name' => 'Professional Compliance crew 3 · Ines Costa Metrogate · Metrogate',
                'active_crew' => true,
                'station_name' => 'Ines Costa Metrogate',
                'skill_name' => 'Ines Costa Metrogate',
                'emergency_name' => 'Ines Costa Metrogate',
                'language_name' => 'Ines Costa Metrogate'
            ]
        );
        ProfessionalComplianceCrew::query()->updateOrCreate(
            ['crew_name' => 'Professional Compliance crew 4 · Hugo Moreau Metrogate · Metrogate'],
            [
                'crew_name' => 'Professional Compliance crew 4 · Hugo Moreau Metrogate · Metrogate',
                'active_crew' => false,
                'station_name' => 'Hugo Moreau Metrogate',
                'skill_name' => 'Hugo Moreau Metrogate',
                'emergency_name' => 'Hugo Moreau Metrogate',
                'language_name' => 'Hugo Moreau Metrogate'
            ]
        );
        ProfessionalComplianceSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Compliance supply 1 · Greta Costa Metrogate · Metrogate'],
            [
                'item_name' => 'Professional Compliance supply 1 · Greta Costa Metrogate · Metrogate',
                'sku_code' => 'Stockholm Supplier SKU 1',
                'pack_qty' => 81,
                'last_cost' => 2245.00,
                'preferred' => true,
                'contact_name' => 'Greta Costa Metrogate'
            ]
        );
        ProfessionalComplianceSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Compliance supply 2 · Luca Moreau Metrogate · Metrogate'],
            [
                'item_name' => 'Professional Compliance supply 2 · Luca Moreau Metrogate · Metrogate',
                'sku_code' => 'Stockholm Supplier SKU 2',
                'pack_qty' => 86,
                'last_cost' => 2269.00,
                'preferred' => false,
                'contact_name' => 'Luca Moreau Metrogate'
            ]
        );
        ProfessionalComplianceSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Compliance supply 3 · Freya Costa Metrogate · Metrogate'],
            [
                'item_name' => 'Professional Compliance supply 3 · Freya Costa Metrogate · Metrogate',
                'sku_code' => 'Stockholm Supplier SKU 3',
                'pack_qty' => 91,
                'last_cost' => 2293.00,
                'preferred' => true,
                'contact_name' => 'Freya Costa Metrogate'
            ]
        );
        ProfessionalComplianceSupply::query()->updateOrCreate(
            ['item_name' => 'Professional Compliance supply 4 · Mateo Moreau Metrogate · Metrogate'],
            [
                'item_name' => 'Professional Compliance supply 4 · Mateo Moreau Metrogate · Metrogate',
                'sku_code' => 'Stockholm Supplier SKU 4',
                'pack_qty' => 6,
                'last_cost' => 2317.00,
                'preferred' => false,
                'contact_name' => 'Mateo Moreau Metrogate'
            ]
        );
        ProfessionalComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Compliance diary 1 · Clara Costa Metrogate · Metrogate'],
            [
                'owner_name' => 'Professional Compliance diary 1 · Clara Costa Metrogate · Metrogate',
                'entry_body' => 'Professional Compliance diary 1 · Clara Costa Metrogate · Metrogate is a professional services row for Metrogate in Stockholm, Sweden. The amount on this row is 2256.00 SEK. It belongs on the Diary · Metrogate book and is not reused by another application.',
                'attachment_ref' => 'Stockholm File reference 1',
                'cost_impact' => 2256.00,
                'happened_on' => '2026-12-26',
                'happened_at' => '2026-12-26 08:15:00'
            ]
        );
        ProfessionalComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Compliance diary 2 · Soren Moreau Metrogate · Metrogate'],
            [
                'owner_name' => 'Professional Compliance diary 2 · Soren Moreau Metrogate · Metrogate',
                'entry_body' => 'Professional Compliance diary 2 · Soren Moreau Metrogate · Metrogate is a professional services row for Metrogate in Stockholm, Sweden. The amount on this row is 2280.00 SEK. It belongs on the Diary · Metrogate book and is not reused by another application.',
                'attachment_ref' => 'Stockholm File reference 2',
                'cost_impact' => 2280.00,
                'happened_on' => '2026-12-27',
                'happened_at' => '2026-12-27 09:15:00'
            ]
        );
        ProfessionalComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Compliance diary 3 · Petra Costa Metrogate · Metrogate'],
            [
                'owner_name' => 'Professional Compliance diary 3 · Petra Costa Metrogate · Metrogate',
                'entry_body' => 'Professional Compliance diary 3 · Petra Costa Metrogate · Metrogate is a professional services row for Metrogate in Stockholm, Sweden. The amount on this row is 2304.00 SEK. It belongs on the Diary · Metrogate book and is not reused by another application.',
                'attachment_ref' => 'Stockholm File reference 3',
                'cost_impact' => 2304.00,
                'happened_on' => '2026-12-01',
                'happened_at' => '2026-12-01 10:15:00'
            ]
        );
        ProfessionalComplianceDiary::query()->updateOrCreate(
            ['owner_name' => 'Professional Compliance diary 4 · Nolan Moreau Metrogate · Metrogate'],
            [
                'owner_name' => 'Professional Compliance diary 4 · Nolan Moreau Metrogate · Metrogate',
                'entry_body' => 'Professional Compliance diary 4 · Nolan Moreau Metrogate · Metrogate is a professional services row for Metrogate in Stockholm, Sweden. The amount on this row is 2328.00 SEK. It belongs on the Diary · Metrogate book and is not reused by another application.',
                'attachment_ref' => 'Stockholm File reference 4',
                'cost_impact' => 2328.00,
                'happened_on' => '2026-12-02',
                'happened_at' => '2026-12-02 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'professional-compliance-open'],
            [
                'title' => 'How Metrogate opens Professional Compliance',
                'excerpt' => 'Metrogate keeps Professional Compliance on one screen so a professional services team in Stockholm can see jobs, stock, and cash together.',
                'body' => 'Metrogate in Stockholm runs Professional Compliance from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'professional-compliance-monday'],
            [
                'title' => 'Professional Compliance Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Professional Compliance, then Money · Metrogate, then Diary · Metrogate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
