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
                'phone' => '(503) 555-0100',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@oakmereclear.com'],
            [
                'name' => 'Maya Ellison',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0101',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crew@oakmereclear.com'],
            [
                'name' => 'Jonah Park',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0102',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakmere Estate Cleanouts',
            'company_phone' => '(503) 555-0172',
            'company_email' => 'hello@oakmereclear.com',
            'whatsapp' => '15035550172',
            'service_area' => 'Portland, Beaverton, Lake Oswego & Willamette Valley',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Half-Day Estate Crew', 'sku' => 'EST-HALF', 'category' => 'labor', 'unit_cost' => 280, 'unit_price' => 620, 'stock_qty' => 999],
            ['name' => 'Full-Day Estate Crew', 'sku' => 'EST-FULL', 'category' => 'labor', 'unit_cost' => 480, 'unit_price' => 1120, 'stock_qty' => 999],
            ['name' => 'Truck Load Haul (est. volume)', 'sku' => 'HAUL-TRK', 'category' => 'haul', 'unit_cost' => 110, 'unit_price' => 385, 'stock_qty' => 999],
            ['name' => 'Donation Coordination Fee', 'sku' => 'DON-COORD', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Moving Blankets (set of 8)', 'sku' => 'ACC-BLK-8', 'category' => 'supply', 'unit_cost' => 56, 'unit_price' => 0, 'stock_qty' => 36],
            ['name' => 'Floor Protection Runners', 'sku' => 'ACC-FLR', 'category' => 'supply', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 42],
            ['name' => 'Heavy-Duty Bags (bundle)', 'sku' => 'SUP-BAG', 'category' => 'supply', 'unit_cost' => 18, 'unit_price' => 32, 'stock_qty' => 80],
            ['name' => 'Transfer / Disposal Pass-Through', 'sku' => 'FEE-DISP', 'category' => 'fee', 'unit_cost' => 0, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Ward', 'email' => 'elena@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1820 SE Belmont St'],
            ['name' => 'Daniel Ruiz', 'email' => 'daniel@willamettettrust.com', 'phone' => '(503) 555-3310', 'company' => 'Willamette Trust Desk', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '3900 SW Cedar Hills Blvd'],
            ['name' => 'Priya Nair', 'email' => 'ops@lakeridgehomes.com', 'phone' => '(503) 555-3399', 'company' => 'Lakeridge Homes Realty', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '440 A Ave'],
            ['name' => 'Sam Ortega', 'email' => 'sam.ortega@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Tigard', 'state' => 'OR', 'zip' => '97223', 'address' => '11800 SW Greenburg Rd'],
            ['name' => 'Helen Cho', 'email' => 'helen@cascadeprobate.org', 'phone' => '(971) 555-3177', 'company' => 'Cascade Probate Support', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '921 NW Couch St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full home estate clear — Belmont', 'service_type' => 'full_estate', 'status' => 'scheduled', 'sq_ft' => 2100, 'quoted_amount' => 3850],
            ['customer' => 1, 'title' => 'Probate bungalow clear — Beaverton', 'service_type' => 'probate', 'status' => 'in_progress', 'sq_ft' => 1450, 'quoted_amount' => 2940],
            ['customer' => 2, 'title' => 'Listing prep cleanout — Lake Oswego', 'service_type' => 'full_estate', 'status' => 'quoted', 'sq_ft' => 3200, 'quoted_amount' => 5200],
            ['customer' => 3, 'title' => 'Senior downsizing — Tigard condo', 'service_type' => 'downsizing', 'status' => 'completed', 'sq_ft' => 980, 'quoted_amount' => 1680, 'final_amount' => 1725],
            ['customer' => 4, 'title' => 'Sensitive soft cleanout — NW Portland', 'service_type' => 'soft_cleanout', 'status' => 'invoiced', 'sq_ft' => 1600, 'quoted_amount' => 4100, 'final_amount' => 4050],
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
                    'notes' => 'Seeded demo job for Oakmere ERP.',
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
                    'tax' => 0,
                    'total' => $project->final_amount ?? $project->quoted_amount,
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? ($project->final_amount ?? $project->quoted_amount) : 0,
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
            ['title' => 'Walkthrough — Ward estate'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'measure',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Crew day 1 — Beaverton probate'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(5)->setTime(8, 0),
                'ends_at' => now()->addDays(5)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Prepare a Home for an Estate Cleanout',
                'excerpt' => 'A calm checklist for families and trustees before Oakmere trucks arrive.',
                'cover' => 'https://images.unsplash.com/photo-1600121848594-d8644e57abab?auto=format&fit=crop&w=1400&q=80',
                'body' => "Walk the house once with a notepad. Mark rooms that still need keep decisions. Bag personal papers separately. Photograph jewelry and collectibles for the estate contact.\n\nOakmere works faster when one person can approve donate-vs-haul piles. If siblings disagree, pause those items and clear the rest so the property keeps moving toward broom-clean.",
            ],
            [
                'title' => 'Probate Cleanouts: What Trustees Should Expect',
                'excerpt' => 'Timelines, documentation, and why sort-first crews protect the estate.',
                'cover' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1400&q=80',
                'body' => "Trustees need predictable access windows and clear invoices. Oakmere stages valuables and paperwork for pickup by the estate contact, documents progress when requested, and sequences multi-day clears around lockbox schedules.\n\nWe do not appraise antiques or give legal advice — we clear physical contents so counsel and heirs can focus on the estate itself.",
            ],
            [
                'title' => 'Donation vs Haul: Making Better Estate Decisions',
                'excerpt' => 'Usable goods deserve a second life — and estates often save on transfer fees.',
                'cover' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=1400&q=80',
                'body' => "Solid furniture, clean linens, and working appliances can often be donated instead of dumped. Oakmere separates donation-ready items during the sort and coordinates nonprofit pickups when partners have capacity.\n\nItems that are broken, stained, or unsafe still go to the haul lane. Honest sorting protects charities and keeps your cleanout efficient.",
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
            ['category' => 'issues', 'title' => 'Family cannot agree on keep items', 'body' => "1. Pause contested items in a labeled staging zone.\n2. Clear undisputed rooms first so momentum continues.\n3. Ask the estate contact for a written keep list by end of day.\n4. Resume contested rooms only after decisions arrive."],
            ['category' => 'issues', 'title' => 'Unexpected hazardous materials found', 'body' => "Stop loading the affected area. Photograph containers if safe. Note paint, solvents, or chemicals for special handling. Contact dispatch before continuing so the load is routed correctly."],
            ['category' => 'guides', 'title' => 'Full estate cleanout day plan', 'body' => "Morning: protect floors, walk rooms with client, set keep/donate/haul lanes.\nMidday: clear secondary rooms and garage.\nAfternoon: load haul lanes, stage donations, broom-sweep finished rooms.\nCloseout: photo report and invoice notes in ERP."],
            ['category' => 'guides', 'title' => 'How to prepare for a senior downsizing move', 'body' => "Decide the new home’s floor plan first. Label what travels. Pack a first-week kit. Let Oakmere sequence rooms so bedrooms stay usable until move day. Schedule donation pickup before final haul."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.\n1. Add customers in CRM.\n2. Create a Job/Project with scope and quote.\n3. Schedule walkthroughs and crew days.\n4. Convert completed jobs to invoices and record payments.\n5. Use AI Studio for blog drafts and troubleshooting suggestions.\n6. Update company Settings for phone, WhatsApp, and tax rate."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.\nManager: jobs, inventory, invoices, scheduling.\nStaff: field-facing records and appointment updates.\nAssign roles on the Users resource."],
            ['category' => 'troubleshoot', 'title' => 'Job running over estimated crew days', 'body' => "Compare walkthrough photos to actual volume. Check for late keep decisions that forced rework. Log extra half-days on the job notes, create a change-order invoice line, and update inventory bag/supply counts."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present."],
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
    }
}
