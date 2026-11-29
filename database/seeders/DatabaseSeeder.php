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
                'phone' => '(412) 555-0183',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@craftspantrades.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(412) 555-0183',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@craftspantrades.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(412) 555-0183',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Craftspan Trade Academy',
            'company_phone' => '(412) 555-0183',
            'company_email' => 'hello@craftspantrades.example',
            'whatsapp' => '14125550183',
            'service_area' => 'Pittsburgh, Cranberry, Monroeville, South Hills & Western PA',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Electrical Basics Term', 'sku' => 'TRD-ELEC', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1890, 'stock_qty' => 999],
            ['name' => 'HVAC Fundamentals Term', 'sku' => 'TRD-HVAC', 'category' => 'service', 'unit_cost' => 450, 'unit_price' => 1980, 'stock_qty' => 999],
            ['name' => 'Carpentry Fundamentals Term', 'sku' => 'TRD-CARP', 'category' => 'service', 'unit_cost' => 390, 'unit_price' => 1750, 'stock_qty' => 999],
            ['name' => 'OSHA-10 Ticket Course', 'sku' => 'TRD-OSHA', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 149, 'stock_qty' => 999],
            ['name' => 'Tool Crib Orientation', 'sku' => 'TRD-TOOL', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'PPE Starter Kit', 'sku' => 'SUP-PPE', 'category' => 'supplies', 'unit_cost' => 38, 'unit_price' => 0, 'stock_qty' => 45],
            ['name' => 'Multimeter Loaner', 'sku' => 'SUP-MM', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Employer Interview Day Seat', 'sku' => 'TRD-INT', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 60, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Luis Ortega', 'email' => 'luis.ortega@example.com', 'phone' => '(412) 555-3301', 'company' => null, 'city' => 'Pittsburgh', 'state' => 'PA', 'zip' => '15222', 'address' => '100 17th St'],
            ['name' => 'Nina Cho', 'email' => 'nina@cranberrybuilders.example', 'phone' => '(724) 555-3310', 'company' => 'Cranberry Builders', 'city' => 'Cranberry Twp', 'state' => 'PA', 'zip' => '16066', 'address' => '2001 Freedom Rd'],
            ['name' => 'Sam Whitaker', 'email' => 'ops@monroevillefacilities.example', 'phone' => '(412) 555-3399', 'company' => 'Monroeville Facilities', 'city' => 'Monroeville', 'state' => 'PA', 'zip' => '15146', 'address' => '2700 Mosside Blvd'],
            ['name' => 'Elena Brooks', 'email' => 'elena.brooks@example.com', 'phone' => '(412) 555-3188', 'company' => null, 'city' => 'Bethel Park', 'state' => 'PA', 'zip' => '15102', 'address' => '5200 Library Rd'],
            ['name' => 'Omar Hassan', 'email' => 'omar@southhillsmechanical.example', 'phone' => '(412) 555-3177', 'company' => 'South Hills Mechanical', 'city' => 'Mt Lebanon', 'state' => 'PA', 'zip' => '15228', 'address' => '700 Washington Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Electrical basics — Ortega', 'service_type' => 'electrical', 'status' => 'scheduled', 'sq_ft' => 180, 'quoted_amount' => 1890],
            ['customer' => 1, 'title' => 'HVAC cohort — Cranberry Builders', 'service_type' => 'hvac', 'status' => 'in_progress', 'sq_ft' => 200, 'quoted_amount' => 7920],
            ['customer' => 2, 'title' => 'OSHA-10 block — Monroeville', 'service_type' => 'osha', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 1490],
            ['customer' => 3, 'title' => 'Carpentry term — Brooks', 'service_type' => 'carpentry', 'status' => 'completed', 'sq_ft' => 160, 'quoted_amount' => 1750, 'final_amount' => 1720],
            ['customer' => 4, 'title' => 'Interview day — South Hills Mech', 'service_type' => 'employer', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 240, 'final_amount' => 240],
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
                    'notes' => 'Seeded demo job for Craftspan ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Shop tour — Luis Ortega'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'tour',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'HVAC lab — Cranberry cohort'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'lab',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Employers Ask Craftspan Graduates',
                'excerpt' => 'Competency lists beat vague certificates.',
                'cover' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80',
                'body' => "Western PA crews want verified tasks, PPE habits, and reliable attendance — we document all three.",
            ],
            [
                'title' => 'OSHA Tickets Before Tool Time',
                'excerpt' => 'Safety cards belong on the trainee record.',
                'cover' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP tracking keeps card dates ready for jobsite onboarding.",
            ],
            [
                'title' => 'Tool Crib Discipline Saves Cohorts',
                'excerpt' => 'Missing meters stall whole labs.',
                'cover' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Orientation and checkout rules keep bay schedules honest.",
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
            ['category' => 'issues', 'title' => 'Trainee missing PPE on lab day', 'body' => "1. Check crib inventory.
2. Issue loaner kit.
3. Note on enrollment.
4. Re-brief orientation rules."],
            ['category' => 'issues', 'title' => 'Bay blocked by incomplete prior cohort', 'body' => "Reschedule finish tasks; free the bay for the next block; update shop hours."],
            ['category' => 'guides', 'title' => 'First week shop checklist', 'body' => "1. Orientation.
2. PPE fit.
3. Tool checkout practice.
4. Safety ticket booked."],
            ['category' => 'guides', 'title' => 'From enrollment to interview day', 'body' => "Track choose.
Shop hours.
Competency sign-off.
OSHA card.
Portfolio.
Employer day."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add trainees.
2. Create cohort jobs.
3. Schedule shop blocks.
4. Track PPE/tools.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cohorts, inventory, invoices, scheduling.
Staff: shop-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Multimeter qty zero mid-lab', 'body' => "Recount crib. Check open checkouts. Adjust stock and re-link loaner SKUs."],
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
