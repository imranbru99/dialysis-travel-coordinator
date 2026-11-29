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
                'phone' => '(813) 555-5105',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearhelm.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(813) 555-5105',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'trips@clearhelm.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(813) 555-5105',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearhelm Dialysis Routes',
            'company_phone' => '(813) 555-5105',
            'company_email' => 'hello@clearhelm.example',
            'whatsapp' => '18135555105',
            'service_area' => 'Tampa Bay, Gulf Coast & Florida dialysis travel corridors',
            'tax_rate' => '8.5',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Chair Brief', 'sku' => 'CH-BRIEF', 'category' => 'service', 'unit_cost' => 23, 'unit_price' => 400, 'stock_qty' => 999],
            ['name' => 'Clinic Match Desk', 'sku' => 'CH-CLIN', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 760, 'stock_qty' => 999],
            ['name' => 'Route Itinerary', 'sku' => 'CH-ROUTE', 'category' => 'service', 'unit_cost' => 27, 'unit_price' => 295, 'stock_qty' => 999],
            ['name' => 'Care Pack Routing', 'sku' => 'CH-CARE', 'category' => 'service', 'unit_cost' => 33, 'unit_price' => 170, 'stock_qty' => 999],
            ['name' => 'Treatment Lodging Desk', 'sku' => 'CH-LODGE', 'category' => 'service', 'unit_cost' => 16, 'unit_price' => 230, 'stock_qty' => 999],
            ['name' => 'Traveler Care Pack', 'sku' => 'CH-PACK', 'category' => 'supplies', 'unit_cost' => 54, 'unit_price' => 0, 'stock_qty' => 34],
            ['name' => 'Private Coordinator Add-On', 'sku' => 'CH-PRIV', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Travel-Week Support Day', 'sku' => 'CH-SUP', 'category' => 'service', 'unit_cost' => 13, 'unit_price' => 158, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Sandra Miles', 'email' => 'sandra@example.com', 'phone' => '(813) 555-5205', 'company' => null, 'city' => 'Tampa', 'state' => 'FL', 'zip' => '33602', 'address' => '401 E Jackson St'],
            ['name' => 'Tom Rivera', 'email' => 'tom@baydialysis.example', 'phone' => '(813) 555-5215', 'company' => 'Bay Dialysis Collective', 'city' => 'St. Petersburg', 'state' => 'FL', 'zip' => '33701', 'address' => '100 Central Ave'],
            ['name' => 'Linda Cho', 'email' => 'ops@gulfserve.example', 'phone' => '(813) 555-5295', 'company' => 'Gulf Serve Collective', 'city' => 'Clearwater', 'state' => 'FL', 'zip' => '33755', 'address' => '200 Cleveland St'],
            ['name' => 'Kevin Park', 'email' => 'kevin.park@example.com', 'phone' => '(813) 555-5185', 'company' => null, 'city' => 'Brandon', 'state' => 'FL', 'zip' => '33511', 'address' => '222 W Brandon Blvd'],
            ['name' => 'Amy Ng', 'email' => 'amy@clearhelmnet.example', 'phone' => '(813) 555-5175', 'company' => 'Clearhelm Network', 'city' => 'Tampa', 'state' => 'FL', 'zip' => '33606', 'address' => '300 S Hyde Park Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Miles', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 400],
            ['customer' => 1, 'title' => 'Clinic - Bay Dialysis', 'service_type' => 'clinic', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 760],
            ['customer' => 2, 'title' => 'Route - Gulf Serve', 'service_type' => 'route', 'status' => 'quoted', 'sq_ft' => 5, 'quoted_amount' => 295],
            ['customer' => 3, 'title' => 'Care - Park', 'service_type' => 'care', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 170, 'final_amount' => 170],
            ['customer' => 4, 'title' => 'Lodging - Clearhelm Net', 'service_type' => 'lodging', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 230, 'final_amount' => 230],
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
                    'notes' => 'Seeded demo job for Clearhelm ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.5/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.5/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.5/100), 2) : 0,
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
            ['title' => 'Brief - Miles'],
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
            ['title' => 'Clinic - Bay Dialysis'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'clinic',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Chair Briefs Need Clinic Windows on Day One',
                'excerpt' => 'A vague treatment list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearhelm keeps chair holds and kit counts on one Tampa board.",
            ],
            [
                'title' => 'Route Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a dialysis travel plan.',
                'cover' => 'https://images.unsplash.com/photo-1466442929977-17f833a4aeae?auto=format&fit=crop&w=1200&q=80',
                'body' => "Route jobs attach treatment notes before tickets lock.",
            ],
            [
                'title' => 'Care Pack Desks Need Inventory Credits',
                'excerpt' => 'Group chats lose kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1483921029232-fee224664db7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Care jobs publish credits per route.",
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
            ['category' => 'issues', 'title' => 'Clinic cancelled after chair days locked', 'body' => "Open the clinic desk, hold chair days, then update the trip with alternate clinics."],
            ['category' => 'issues', 'title' => 'Care pack short mid-route', 'body' => "Pull the care board, reissue kit notes, then confirm with the lodge desk."],
            ['category' => 'guides', 'title' => 'First dialysis travel intake checklist', 'body' => "1. List treatments and clinic needs.
2. Note chair preferences.
3. Share clinic windows.
4. Flag care budget band."],
            ['category' => 'guides', 'title' => 'From brief to last treatment close', 'body' => "Chair brief.
Clinic match.
Route itinerary.
Care pack.
Treatment lodging.
Travel-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add travelers.
2. Create dialysis routes.
3. Schedule briefs.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: booking status and traveler updates."],
            ['category' => 'troubleshoot', 'title' => 'Care inventory shows zero mid-trip', 'body' => "Reconcile issued packs against open trips, restock, and pause add-ons until counts match."],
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
    }
}
