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
                'phone' => '(312) 555-0142',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@curtaincallcostume.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0142',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'vault@curtaincallcostume.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Curtaincall Costume Vault',
            'company_phone' => '(312) 555-0142',
            'company_email' => 'hello@curtaincallcostume.example',
            'whatsapp' => '13125550142',
            'service_area' => 'Chicago, Evanston, Oak Park & Near Suburbs',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Theatrical Rental — Week', 'sku' => 'CST-RENT-WK', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 200],
            ['name' => 'Character Package — Night', 'sku' => 'CST-CHAR-N', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 125, 'stock_qty' => 120],
            ['name' => 'School Show Bundle (20)', 'sku' => 'CST-SCH-20', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 720, 'stock_qty' => 40],
            ['name' => 'Weekend Event Kit', 'sku' => 'CST-EVT-WKD', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 240, 'stock_qty' => 80],
            ['name' => 'Fitting Appointment', 'sku' => 'CST-FIT', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 150],
            ['name' => 'Steam & Press Restock', 'sku' => 'CST-STEAM', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 300],
            ['name' => 'Notion / Hem Kit', 'sku' => 'CST-NOTION', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 180],
            ['name' => 'Damage Deposit Hold', 'sku' => 'CST-DEP', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 50, 'stock_qty' => 500],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Halden', 'email' => 'nora@lakefrontplayers.example', 'phone' => '(312) 555-3301', 'company' => 'Lakefront Players', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '800 W Diversey Pkwy'],
            ['name' => 'Marcus Reid', 'email' => 'marcus@evanstonhsdrama.example', 'phone' => '(847) 555-3310', 'company' => 'Evanston HS Drama', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '1600 Dodge Ave'],
            ['name' => 'Priya Shah', 'email' => 'priya@oakparkgala.example', 'phone' => '(708) 555-3399', 'company' => 'Oak Park Gala Committee', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60302', 'address' => '123 Madison St'],
            ['name' => 'Eli Torres', 'email' => 'eli.torres@example.com', 'phone' => '(312) 555-3388', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60647', 'address' => '1900 N Milwaukee Ave'],
            ['name' => 'Sam Quinn', 'email' => 'sam@northsideimprov.example', 'phone' => '(312) 555-3377', 'company' => 'Northside Improv Co', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60657', 'address' => '3200 N Southport Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Cast rental — Lakefront Players spring show', 'service_type' => 'theatrical', 'status' => 'scheduled', 'sq_ft' => 42, 'quoted_amount' => 3800],
            ['customer' => 1, 'title' => 'School bundle — Evanston HS musical', 'service_type' => 'school', 'status' => 'in_progress', 'sq_ft' => 60, 'quoted_amount' => 2100],
            ['customer' => 2, 'title' => 'Character kits — Oak Park gala', 'service_type' => 'character', 'status' => 'quoted', 'sq_ft' => 28, 'quoted_amount' => 1650],
            ['customer' => 3, 'title' => 'Weekend kit — Torres birthday', 'service_type' => 'event', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 480, 'final_amount' => 460],
            ['customer' => 4, 'title' => 'Fitting block — Northside Improv', 'service_type' => 'fitting', 'status' => 'invoiced', 'sq_ft' => 18, 'quoted_amount' => 720, 'final_amount' => 720],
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
                    'notes' => 'Seeded demo job for Curtaincall ERP.',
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
            ['title' => 'Fitting block — Lakefront Players'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'fitting',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(13, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Pick-up — Oak Park gala kits'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Cast Lists That Become Pick Tickets',
                'excerpt' => 'Size runs beat hope.',
                'cover' => 'https://images.unsplash.com/photo-1503095396549-807759245b35?auto=format&fit=crop&w=1200&q=80',
                'body' => "Curtaincall maps cast measurements to SKU availability before fittings, not during panic week.",
            ],
            [
                'title' => 'Weekend Returns Without Monday Chaos',
                'excerpt' => 'Steam jobs need a timeline.',
                'cover' => 'https://images.unsplash.com/photo-1518834107812-67b0b7c58434?auto=format&fit=crop&w=1200&q=80',
                'body' => "Event kits schedule cleaning and restock so theatrical racks are not empty on Tuesday.",
            ],
            [
                'title' => 'Deposits That Match Damage Notes',
                'excerpt' => 'Photos close arguments.',
                'cover' => 'https://images.unsplash.com/photo-1529636798458-92182e662485?auto=format&fit=crop&w=1200&q=80',
                'body' => "Return inspections attach photos to the rental file so refunds and invoices stay fair.",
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
            ['category' => 'issues', 'title' => 'Costume missing size for lead role', 'body' => "1. Check alternate SKU.
2. Schedule rush alteration.
3. Note on rental job.
4. Confirm with wardrobe lead."],
            ['category' => 'issues', 'title' => 'Late return blocking next cast', 'body' => "Extend hold, escalate cleaning, invoice late fee SKU, update next job start."],
            ['category' => 'guides', 'title' => 'Preparing a Curtaincall rental order', 'body' => "1. Send cast list with sizes.
2. Book fitting window.
3. Confirm deposit method.
4. Note pickup/return dates."],
            ['category' => 'guides', 'title' => 'From fitting to opening night', 'body' => "Measure.
Pull.
Fit.
Alter.
Steam.
Pickup.
Return.
Inspect."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add production clients.
2. Create a rental job.
3. Schedule fittings.
4. Track garment SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: rentals, inventory, invoices, scheduling.
Staff: fitting notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Garment stock shows zero', 'body' => "Return pieces on completed rentals. Adjust after count. Check open jobs holding SKUs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
