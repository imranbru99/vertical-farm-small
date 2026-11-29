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
                'phone' => '(312) 555-0148',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tierlightfarms.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0148',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'grow@tierlightfarms.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0148',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Tierlight Farms',
            'company_phone' => '(312) 555-0148',
            'company_email' => 'hello@tierlightfarms.example',
            'whatsapp' => '13125550148',
            'service_area' => 'Chicago, Oak Park, Evanston, Cicero & near-west kitchens',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Salad Mix Tray', 'sku' => 'VF-SALAD', 'category' => 'produce', 'unit_cost' => 5, 'unit_price' => 16, 'stock_qty' => 70],
            ['name' => 'Butterhead Tray', 'sku' => 'VF-BUTTER', 'category' => 'produce', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 50],
            ['name' => 'Basil Tier Pack', 'sku' => 'VF-BASIL', 'category' => 'produce', 'unit_cost' => 4, 'unit_price' => 14, 'stock_qty' => 45],
            ['name' => 'Kitchen Sample Pack', 'sku' => 'VF-SAMP', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'LED Driver Kit', 'sku' => 'EQ-LED', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 15],
            ['name' => 'Tray Insert Pack', 'sku' => 'SUP-TRAY', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 100],
            ['name' => 'Rack Commission Day', 'sku' => 'SVC-COMM', 'category' => 'service', 'unit_cost' => 350, 'unit_price' => 780, 'stock_qty' => 999],
            ['name' => 'LED Recipe Tune', 'sku' => 'SVC-LED', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 180, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Brooks', 'email' => 'ava@example.com', 'phone' => '(312) 555-3301', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60612', 'address' => '1200 W Madison St'],
            ['name' => 'Omar Diaz', 'email' => 'omar@westloopplates.com', 'phone' => '(312) 555-3310', 'company' => 'West Loop Plates', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60607', 'address' => '900 W Randolph St'],
            ['name' => 'Sofia Reyes', 'email' => 'ops@oakparktable.com', 'phone' => '(312) 555-3399', 'company' => 'Oak Park Table', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60301', 'address' => '1100 Lake St'],
            ['name' => 'Noah Kim', 'email' => 'noah.kim@example.com', 'phone' => '(312) 555-3188', 'company' => null, 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1600 Chicago Ave'],
            ['name' => 'Lila Chen', 'email' => 'lila@ciceroeats.org', 'phone' => '(312) 555-3177', 'company' => 'Cicero Eats Co-op', 'city' => 'Cicero', 'state' => 'IL', 'zip' => '60804', 'address' => '4800 W 22nd St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Leafy rack — West Loop weekly', 'service_type' => 'leafy', 'status' => 'scheduled', 'sq_ft' => 48, 'quoted_amount' => 1920],
            ['customer' => 1, 'title' => 'Herb tier — garnish program', 'service_type' => 'herbs', 'status' => 'in_progress', 'sq_ft' => 24, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Neighborhood drops — Oak Park', 'service_type' => 'drop', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 640],
            ['customer' => 3, 'title' => 'Kitchen sample — new menu', 'service_type' => 'sample', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 192, 'final_amount' => 185],
            ['customer' => 4, 'title' => 'Rack commission — partner room', 'service_type' => 'commission', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 780, 'final_amount' => 760],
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
                    'notes' => 'Seeded demo job for Tierlight ERP.',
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
            ['title' => 'Night harvest — West Loop trays'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'harvest',
                'starts_at' => now()->addDays(1)->setTime(21, 0),
                'ends_at' => now()->addDays(1)->setTime(23, 0),
                'status' => 'scheduled',
                'location' => $customers[1]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'LED tune — herb tier'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'led',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[0]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Upper Tiers Need Different Light',
                'excerpt' => 'One recipe for every shelf wastes crop quality.',
                'cover' => 'https://images.unsplash.com/photo-1605812860427-4024433a70fd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tierlight logs LED recipes by tier so herbs and lettuce are not forced into the same spectrum.",
            ],
            [
                'title' => 'Neighborhood Drops Beat Warehouse Cases',
                'excerpt' => 'City kitchens care about hours since cut.',
                'cover' => 'https://images.unsplash.com/photo-1574943320219-553eb213f72d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Short near-west routes keep salad mixes crisp through dinner.",
            ],
            [
                'title' => 'Commissioning a Partner Micro-Room',
                'excerpt' => 'First cycles teach more than the sales brochure.',
                'cover' => 'https://images.unsplash.com/photo-1461354464878-ad924f0bd850?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document tray maps and baselines so partner rooms start with a known harvest plan.",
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
            ['category' => 'issues', 'title' => 'Lower-tier stretch on leafy greens', 'body' => "1. Review photoperiod.
2. Adjust LED recipe.
3. Thin overcrowded trays.
4. Log changes on the job."],
            ['category' => 'issues', 'title' => 'Drop late for dinner prep', 'body' => "Reorder stops, confirm tote ice, and update the standing delivery window."],
            ['category' => 'guides', 'title' => 'Chef onboarding checklist', 'body' => "1. Share weekly tray counts.
2. Confirm drop window.
3. Approve sample pack.
4. Lock SKU mix."],
            ['category' => 'guides', 'title' => 'From tray slot to kitchen drop', 'body' => "Seed.
LED schedule.
Harvest.
Pack.
Drop."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add kitchens.
2. Create a rack-cycle job.
3. Schedule harvests and drops.
4. Track trays and LED kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cycles, inventory, invoices, scheduling.
Staff: harvest and delivery records."],
            ['category' => 'troubleshoot', 'title' => 'Tray slots show zero but racks are full', 'body' => "Release holds from open jobs. Recount physical trays. Check sample reservations."],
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
