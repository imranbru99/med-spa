<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(480) 555-0283',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@virellemedspa.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(480) 555-0283',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'concierge@virellemedspa.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(480) 555-0283',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Virelle Med Spa',
            'company_phone' => '(480) 555-0283',
            'company_email' => 'hello@virellemedspa.example',
            'whatsapp' => '14805550283',
            'service_area' => 'Scottsdale, Paradise Valley, Arcadia, Tempe & East Valley',
            'tax_rate' => '8.05',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Aesthetic Consult', 'sku' => 'MS-CONS-1', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Neuromodulator (per unit credit)', 'sku' => 'MS-NEURO-U', 'category' => 'service', 'unit_cost' => 4, 'unit_price' => 14, 'stock_qty' => 999],
            ['name' => 'Filler Syringe Plan', 'sku' => 'MS-FILL-1', 'category' => 'package', 'unit_cost' => 180, 'unit_price' => 750, 'stock_qty' => 25],
            ['name' => 'Peel Kit (clinic)', 'sku' => 'SUP-PEEL-1', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'SPF Retail 50ml', 'sku' => 'RTL-SPF-1', 'category' => 'retail', 'unit_cost' => 12, 'unit_price' => 48, 'stock_qty' => 60],
            ['name' => 'Virelle Membership Month', 'sku' => 'MS-MEM-M', 'category' => 'package', 'unit_cost' => 80, 'unit_price' => 199, 'stock_qty' => 999],
            ['name' => 'Laser Visit Credit', 'sku' => 'MS-LAS-1', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 250, 'stock_qty' => 999],
            ['name' => 'Aftercare Kit', 'sku' => 'RTL-AC-1', 'category' => 'retail', 'unit_cost' => 15, 'unit_price' => 55, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Taylor Brooks', 'email' => 'taylor@scottsdalewell.example', 'phone' => '(480) 555-3301', 'company' => 'Scottsdale Wellness Club', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7300 E Indian School'],
            ['name' => 'Jordan Hale', 'email' => 'jordan.hale@example.com', 'phone' => '(480) 555-3310', 'company' => null, 'city' => 'Paradise Valley', 'state' => 'AZ', 'zip' => '85253', 'address' => '5400 E Lincoln Dr'],
            ['name' => 'Morgan Quinn', 'email' => 'morgan@arcadiacorp.example', 'phone' => '(602) 555-3399', 'company' => 'Arcadia Corp', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85018', 'address' => '4200 N 44th St'],
            ['name' => 'Casey Nguyen', 'email' => 'casey.nguyen@example.com', 'phone' => '(480) 555-3188', 'company' => null, 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '1000 E University'],
            ['name' => 'Riley Santos', 'email' => 'riley@eastvalleymgt.example', 'phone' => '(480) 555-3177', 'company' => 'East Valley Management', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '200 W Main St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Consult + neuro — Brooks', 'service_type' => 'neuro', 'status' => 'scheduled', 'sq_ft' => 40, 'quoted_amount' => 560],
            ['customer' => 1, 'title' => 'Filler plan — Hale', 'service_type' => 'filler', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 1500],
            ['customer' => 2, 'title' => 'Peel series — Quinn', 'service_type' => 'peel', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 540],
            ['customer' => 3, 'title' => 'Laser package — Nguyen', 'service_type' => 'laser', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 1000, 'final_amount' => 980],
            ['customer' => 4, 'title' => 'Membership — East Valley Mgt', 'service_type' => 'membership', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 2388, 'final_amount' => 2388],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Virelle ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.05/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.05/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.05/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Consult — Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Laser visit 2 — Nguyen'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'laser',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Consults Come Before Product',
                'excerpt' => 'Charts beat impulse treatment days.',
                'cover' => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=1200&q=80',
                'body' => "Virelle documents goals and contraindications before any lot is opened.",
            ],
            [
                'title' => 'Lot Numbers Belong on the Visit Note',
                'excerpt' => 'Traceability is part of care.',
                'cover' => 'https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Injectables and peels deduct from inventory tied to the appointment.",
            ],
            [
                'title' => 'Membership Credits Without Spreadsheet Chaos',
                'excerpt' => 'Balances should live next to the schedule.',
                'cover' => 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1200&q=80',
                'body' => "Member credits and freeze rules renew in the ERP with reminders.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Guest requests same-day filler without consult', 'body' => "1. Offer consult first.
2. Review contraindications.
3. Schedule treatment when cleared.
4. Note the request on the chart."],
            ['category' => 'issues', 'title' => 'Laser package visits remaining unclear', 'body' => "Check package balance on the client file, confirm settings notes, and rebook remaining visits."],
            ['category' => 'guides', 'title' => 'Preparing for neuromodulator day', 'body' => "1. Complete consult.
2. Avoid blood thinners per provider guidance.
3. Arrive makeup-light.
4. Schedule follow-up window."],
            ['category' => 'guides', 'title' => 'From consult to membership', 'body' => "Consult.
Treatment plan.
Consent.
First visit.
Membership if recurring."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a plan or membership job.
3. Schedule rooms.
4. Track lots and retail.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: clients, inventory, invoices, scheduling.
Staff: check-in and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Injectable lot below safety stock', 'body' => "Pause related bookings if needed. Reorder lots. Receive into inventory with lot IDs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
