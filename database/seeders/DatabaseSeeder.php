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
                'phone' => '(612) 555-0311',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@plankwright.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0311',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crew@plankwright.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0311',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Plankwright Floor Co',
            'company_phone' => '(612) 555-0311',
            'company_email' => 'hello@plankwright.example',
            'whatsapp' => '16125550311',
            'service_area' => 'Minneapolis, St. Paul, Edina, Bloomington & Twin Cities metro',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Oak Hardwood Bundle (20 sf)', 'sku' => 'FLR-OAK-20', 'category' => 'hardwood', 'unit_cost' => 85, 'unit_price' => 168, 'stock_qty' => 48],
            ['name' => 'Engineered Maple Bundle (25 sf)', 'sku' => 'FLR-ENG-25', 'category' => 'engineered', 'unit_cost' => 72, 'unit_price' => 145, 'stock_qty' => 36],
            ['name' => 'LVP Plank Carton (30 sf)', 'sku' => 'FLR-LVP-30', 'category' => 'lvp', 'unit_cost' => 48, 'unit_price' => 96, 'stock_qty' => 80],
            ['name' => 'Porcelain Tile Carton (16 sf)', 'sku' => 'FLR-TIL-16', 'category' => 'tile', 'unit_cost' => 38, 'unit_price' => 78, 'stock_qty' => 55],
            ['name' => 'Underlayment Roll', 'sku' => 'FLR-UND-1', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Moisture Barrier Kit', 'sku' => 'FLR-MB-1', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 48, 'stock_qty' => 30],
            ['name' => 'Stair Tread (oak)', 'sku' => 'FLR-STR-1', 'category' => 'stairs', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 24],
            ['name' => 'Leveling Compound Bag', 'sku' => 'FLR-LVL-1', 'category' => 'prep', 'unit_cost' => 12, 'unit_price' => 32, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Lindgren', 'email' => 'nora@lakesidemgt.example', 'phone' => '(612) 555-4401', 'company' => 'Lakeside Property Mgt', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '800 Washington Ave N'],
            ['name' => 'Marcus Hale', 'email' => 'marcus.hale@example.com', 'phone' => '(651) 555-4410', 'company' => null, 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '340 Summit Ave'],
            ['name' => 'Priya Desai', 'email' => 'priya@edinarenov.example', 'phone' => '(952) 555-4499', 'company' => 'Edina Renovations', 'city' => 'Edina', 'state' => 'MN', 'zip' => '55424', 'address' => '50th & France'],
            ['name' => 'Owen Briggs', 'email' => 'owen.briggs@example.com', 'phone' => '(952) 555-4188', 'company' => null, 'city' => 'Bloomington', 'state' => 'MN', 'zip' => '55420', 'address' => '9800 Lyndale Ave S'],
            ['name' => 'Ava Cho', 'email' => 'ava@twincitiesgc.example', 'phone' => '(612) 555-4177', 'company' => 'Twin Cities GC', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2940 Lyndale Ave S'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Oak living + hall — Lakeside Mgt', 'service_type' => 'hardwood', 'status' => 'scheduled', 'sq_ft' => 920, 'quoted_amount' => 11800],
            ['customer' => 1, 'title' => 'LVP main level — Hale residence', 'service_type' => 'lvp', 'status' => 'in_progress', 'sq_ft' => 1100, 'quoted_amount' => 6400],
            ['customer' => 2, 'title' => 'Tile kitchen/bath — Edina Renov', 'service_type' => 'tile', 'status' => 'quoted', 'sq_ft' => 380, 'quoted_amount' => 5200],
            ['customer' => 3, 'title' => 'Stair treads + risers — Briggs', 'service_type' => 'stairs', 'status' => 'completed', 'sq_ft' => 14, 'quoted_amount' => 2800, 'final_amount' => 2650],
            ['customer' => 4, 'title' => 'Subfloor prep + engineered — Twin Cities GC', 'service_type' => 'engineered', 'status' => 'invoiced', 'sq_ft' => 1400, 'quoted_amount' => 9800, 'final_amount' => 9650],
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
                    'notes' => 'Seeded demo job for Plankwright ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Moisture check — Lakeside oak'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'moisture',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install day — Hale LVP'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why We Meter Moisture Before Day One',
                'excerpt' => 'Cupping starts under the boards.',
                'cover' => 'https://images.unsplash.com/photo-1615874959471-d3dcdcbb0f0c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Plankwright logs slab and wood RH so Twin Cities installs do not fight winter dryness later.",
            ],
            [
                'title' => 'Hardwood vs LVP for Busy Hallways',
                'excerpt' => 'Traffic and pets change the answer.',
                'cover' => 'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?auto=format&fit=crop&w=1200&q=80',
                'body' => "We match product to rooms, then store SKUs and transitions on the job card.",
            ],
            [
                'title' => 'Stair Treads That Match the Field Floor',
                'excerpt' => 'Templates beat guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1513694203232-719a280e022f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Photo templates and finish schedules keep nosings aligned with the main floor.",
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
            ['category' => 'issues', 'title' => 'Boards cupping after install', 'body' => "1. Re-check RH logs.
2. Confirm HVAC setpoints.
3. Inspect expansion gaps.
4. Schedule corrective visit."],
            ['category' => 'issues', 'title' => 'Tile lippage complaints', 'body' => "Verify substrate flatness, adjust mortar method, photograph lighting angles, document punch fix."],
            ['category' => 'guides', 'title' => 'Homeowner prep before install day', 'body' => "1. Clear rooms.
2. Confirm pets out.
3. Keep HVAC running.
4. Review color boards."],
            ['category' => 'guides', 'title' => 'From estimate to punch list', 'body' => "Site measure.
Moisture.
Quote.
Deposit.
Install.
Photos.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create an install job.
3. Schedule moisture/install.
4. Track flooring SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero underlayment', 'body' => "Restock rolls, adjust after count, check open LVP jobs."],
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
