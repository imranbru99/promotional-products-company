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
                'phone' => '(612) 555-0744',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@merchvault.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0744',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@merchvault.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0744',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Merchvault Promo',
            'company_phone' => '(612) 555-0744',
            'company_email' => 'hello@merchvault.example',
            'whatsapp' => '16125550744',
            'service_area' => 'Minneapolis, St. Paul, Twin Cities corporates & remote US brands',
            'tax_rate' => '8.03',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Apparel Run — 50 Tees', 'sku' => 'PP-TEE50', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 875, 'stock_qty' => 999],
            ['name' => 'Embroidery Digitizing', 'sku' => 'PP-DIG', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Screen Print Setup', 'sku' => 'PP-SCR', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 140, 'stock_qty' => 999],
            ['name' => 'Drinkware Imprint — 100', 'sku' => 'PP-DRK', 'category' => 'service', 'unit_cost' => 190, 'unit_price' => 620, 'stock_qty' => 999],
            ['name' => 'Event Kit Assembly', 'sku' => 'PP-KIT', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Poly Mailers (100)', 'sku' => 'SUP-MAIL', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Blank Polo Stock (dozen)', 'sku' => 'INV-POLO', 'category' => 'inventory', 'unit_cost' => 96, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Rush Fulfillment Block', 'sku' => 'PP-RUSH', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Avery Lind', 'email' => 'avery@example.com', 'phone' => '(612) 555-8501', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55401', 'address' => '100 N 1st St'],
            ['name' => 'Noah Berg', 'email' => 'noah@northstarhr.example', 'phone' => '(651) 555-8510', 'company' => 'Northstar HR', 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55101', 'address' => '400 Wabasha'],
            ['name' => 'Kim Park', 'email' => 'ops@twinsummit.org', 'phone' => '(612) 555-8599', 'company' => 'Twin Summit Events', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55415', 'address' => '900 S 2nd'],
            ['name' => 'Riley Soto', 'email' => 'riley.soto@example.com', 'phone' => '(763) 555-8588', 'company' => null, 'city' => 'Plymouth', 'state' => 'MN', 'zip' => '55441', 'address' => '3400 Vicksburg'],
            ['name' => 'Dana Wu', 'email' => 'dana@lakebrand.example', 'phone' => '(952) 555-8577', 'company' => 'Lake Brand Co', 'city' => 'Edina', 'state' => 'MN', 'zip' => '55435', 'address' => '6800 France Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Apparel run — Lind launch', 'service_type' => 'apparel', 'status' => 'scheduled', 'sq_ft' => 50, 'quoted_amount' => 875],
            ['customer' => 1, 'title' => 'Embroidery — Northstar HR polos', 'service_type' => 'embroidery', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Event kits — Twin Summit', 'service_type' => 'kits', 'status' => 'quoted', 'sq_ft' => 200, 'quoted_amount' => 2400],
            ['customer' => 3, 'title' => 'Drinkware — Soto retreat', 'service_type' => 'drinkware', 'status' => 'completed', 'sq_ft' => 100, 'quoted_amount' => 620, 'final_amount' => 610],
            ['customer' => 4, 'title' => 'Fulfillment — Lake Brand portal', 'service_type' => 'fulfill', 'status' => 'invoiced', 'sq_ft' => 75, 'quoted_amount' => 110, 'final_amount' => 110],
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
                    'notes' => 'Seeded demo job for Merchvault ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.03/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.03/100), 2) : 0,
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
            ['title' => 'Merch brief — Avery Lind'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Proof review — Twin Summit'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'proof',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Art Proofs Save Pantone Surprises',
                'excerpt' => 'Signed art before imprint.',
                'cover' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Merchvault locks production until proofs are approved — brand kits stay honest.",
            ],
            [
                'title' => 'Size Curves Beat Warehouse Panic',
                'excerpt' => 'Mediums sell out first.',
                'cover' => 'https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We plan apparel runs with size curves so launch kits do not fail mid-pack.",
            ],
            [
                'title' => 'Event Kits Need Packing Lists',
                'excerpt' => 'Reconcile before the box closes.',
                'cover' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kit jobs match SKUs to the list so booths open complete.",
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
            ['category' => 'issues', 'title' => 'Imprint color mismatch on arrival', 'body' => "1. Compare to signed proof.
2. Photograph under daylight.
3. Open remake ticket.
4. Hold shipping."],
            ['category' => 'issues', 'title' => 'Event kit short on units', 'body' => "Recount pack list, pull from blank stock, and document the shortage on the order."],
            ['category' => 'guides', 'title' => 'First merch brief checklist', 'body' => "1. Brand guidelines.
2. SKU list.
3. Event date.
4. Ship-to.
5. Proof contacts."],
            ['category' => 'guides', 'title' => 'From brief to kit ship', 'body' => "Brief.
Quote.
Proof.
Produce.
Kit.
Ship.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create merch orders.
3. Schedule proof reviews.
4. Track blanks and mailers.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: production status and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Blank polo inventory shows zero', 'body' => "Check open kits holding stock. Return unused dozens. Reorder under threshold."],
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
