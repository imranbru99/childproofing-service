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
                'phone' => '(312) 555-0169',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@latchline.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0169',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'installs@latchline.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0169',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Latchline Home Safety',
            'company_phone' => '(312) 555-0169',
            'company_email' => 'hello@latchline.example',
            'whatsapp' => '13125550169',
            'service_area' => 'Chicago, Evanston, Oak Park, Naperville & North Shore',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Home Safety Audit', 'sku' => 'CP-AUDIT', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Stair Gate Install', 'sku' => 'CP-GATE', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Cabinet Hardware Set', 'sku' => 'CP-CAB', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Furniture Anchor Kit Labor', 'sku' => 'CP-ANCH', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'Hardware-Mount Gate', 'sku' => 'EQ-GATE-HW', 'category' => 'equipment', 'unit_cost' => 28, 'unit_price' => 75, 'stock_qty' => 35],
            ['name' => 'Magnetic Latch Pack', 'sku' => 'SUP-LATCH', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 32, 'stock_qty' => 80],
            ['name' => 'Outlet Cover Pack', 'sku' => 'SUP-OUT', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 120],
            ['name' => 'Toddler Follow-Up Visit', 'sku' => 'CP-FU', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 150, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Emma Walsh', 'email' => 'emma@example.com', 'phone' => '(312) 555-3301', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2100 N Clark St'],
            ['name' => 'Ruth Patel', 'email' => 'ruth@oakparkfamily.com', 'phone' => '(312) 555-3310', 'company' => 'Oak Park Family Care', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60302', 'address' => '123 Madison St'],
            ['name' => 'Cole Byrne', 'email' => 'ops@evanstonparents.org', 'phone' => '(312) 555-3399', 'company' => 'Evanston Parents Network', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '900 Church St'],
            ['name' => 'Jade Moss', 'email' => 'jade.moss@example.com', 'phone' => '(312) 555-3188', 'company' => null, 'city' => 'Naperville', 'state' => 'IL', 'zip' => '60540', 'address' => '200 S Main St'],
            ['name' => 'Harper Quinn', 'email' => 'harper@northshorekids.org', 'phone' => '(312) 555-3177', 'company' => 'North Shore Kids', 'city' => 'Wilmette', 'state' => 'IL', 'zip' => '60091', 'address' => '1000 Central Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full audit + gates — Lincoln Park', 'service_type' => 'audit', 'status' => 'scheduled', 'sq_ft' => 8, 'quoted_amount' => 880],
            ['customer' => 1, 'title' => 'Cabinet hardware — Oak Park kitchen', 'service_type' => 'cabinet', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 220],
            ['customer' => 2, 'title' => 'Furniture anchoring — Evanston condo', 'service_type' => 'anchor', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 375],
            ['customer' => 3, 'title' => 'Stair gates — Naperville duplex', 'service_type' => 'gate', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 280, 'final_amount' => 275],
            ['customer' => 4, 'title' => 'Toddler follow-up — North Shore', 'service_type' => 'followup', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 150, 'final_amount' => 145],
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
                    'notes' => 'Seeded demo job for Latchline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Audit walk — Lincoln Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'audit',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Gate install — Naperville'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Buy Hardware After the Audit',
                'excerpt' => 'Shopping first creates orphan latches in junk drawers.',
                'cover' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Latchline maps rooms before SKUs leave inventory so spend matches risk.",
            ],
            [
                'title' => 'Renter-Friendly Gate Options Exist',
                'excerpt' => 'Not every stair needs drilled posts — but some do.',
                'cover' => 'https://images.unsplash.com/photo-1484101403633-562f8917211b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document mount type and landlord constraints on the job record.",
            ],
            [
                'title' => 'Toddler Follow-Ups Catch Climbers',
                'excerpt' => 'Mobility leaps invent new hazards overnight.',
                'cover' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1200&q=80',
                'body' => "Follow-up visits revisit reach zones after the first install.",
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
            ['category' => 'issues', 'title' => 'Landlord forbids drilled gate mounts', 'body' => "1. Offer pressure-mount options where safe.
2. Document limitations.
3. Prioritize other hazards.
4. Note constraints on the job."],
            ['category' => 'issues', 'title' => 'Hardware kit short mid-install', 'body' => "Pull reserve stock, adjust inventory, and reschedule remaining rooms if needed."],
            ['category' => 'guides', 'title' => 'Prep checklist before your audit', 'body' => "1. Clear floor clutter.
2. Unlock cabinets for inspection.
3. Note rental constraints.
4. List priority rooms."],
            ['category' => 'guides', 'title' => 'From audit to toddler follow-up', 'body' => "Audit.
Quote.
Install.
Invoice.
Follow-up after mobility leap."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a home job.
3. Schedule audit/install.
4. Track hardware kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field installs and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Gate stock zero but truck has units', 'body' => "Return units from closed jobs. Adjust stock after count. Re-link SKUs to open installs."],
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
