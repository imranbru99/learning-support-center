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
                'phone' => '(734) 555-6501',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@scaffoldlearning.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(734) 555-6501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@scaffoldlearning.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(734) 555-6501',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Scaffold Learning Support',
            'company_phone' => '(734) 555-6501',
            'company_email' => 'hello@scaffoldlearning.example',
            'whatsapp' => '17345556501',
            'service_area' => 'Ann Arbor, Ypsilanti, Saline, Chelsea & Washtenaw County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Baseline / Diagnostic Session', 'sku' => 'SCF-DIAG', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Subject Coaching Pack (4 hrs)', 'sku' => 'SCF-COACH4', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 260, 'stock_qty' => 999],
            ['name' => 'Intensive Cohort Month', 'sku' => 'SCF-COH', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Skills Lab Seat', 'sku' => 'SCF-LAB', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 79, 'stock_qty' => 999],
            ['name' => 'Strategy Workshop', 'sku' => 'SCF-WS', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Planning / Review Session', 'sku' => 'SCF-REV', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Workbook & Supply Kit', 'sku' => 'SCF-WB', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 48],
            ['name' => 'Tools / Manipulative Loaner', 'sku' => 'SCF-TOOL', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 22],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Park', 'email' => 'elena.park@example.com', 'phone' => '(734) 555301', 'company' => null, 'city' => 'Ann Arbor', 'state' => 'MI', 'zip' => '00001', 'address' => '100 Study Row'],
            ['name' => 'Metro School Partners', 'email' => 'partners@metrochool.example', 'phone' => '(734) 555310', 'company' => 'Metro School Partners', 'city' => 'Ann Arbor', 'state' => 'MI', 'zip' => '00002', 'address' => '200 Campus Plaza'],
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@families.example', 'phone' => '(734) 555399', 'company' => 'Regional Families Circle', 'city' => 'Ann Arbor', 'state' => 'MI', 'zip' => '00003', 'address' => '44 Scholar Lane'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(734) 555388', 'company' => null, 'city' => 'Nearby', 'state' => 'MI', 'zip' => '00004', 'address' => '150 Main St'],
            ['name' => 'Priya Shah', 'email' => 'priya@cohort.org', 'phone' => '(734) 555377', 'company' => 'Workforce Cohort', 'city' => 'County', 'state' => 'MI', 'zip' => '00005', 'address' => '500 Community Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Diagnostic — Elena Park', 'service_type' => 'diagnostic', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 85],
            ['customer' => 1, 'title' => 'Coaching pack — Metro Partners', 'service_type' => 'math', 'status' => 'in_progress', 'sq_ft' => 16, 'quoted_amount' => 1040],
            ['customer' => 2, 'title' => 'Lab block — Families Circle', 'service_type' => 'homework', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 790],
            ['customer' => 3, 'title' => 'Cohort — Reed', 'service_type' => 'reading', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 320, 'final_amount' => 320],
            ['customer' => 4, 'title' => 'Review session — Workforce Cohort', 'service_type' => 'review', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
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
                    'notes' => 'Seeded demo job for Scaffold ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Intake — Elena Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(16, 0),
                'ends_at' => now()->addDays(1)->setTime(17, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Lab block — Families Circle'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'lab',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Progress Logs That Change the Plan',
                'excerpt' => 'Milestones only help if they update sessions.',
                'cover' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Scaffold logs skills gains so learners get a specific next week — not another generic worksheet.",
            ],
            [
                'title' => 'Diagnostics Before Booking More Hours',
                'excerpt' => 'Baselines save money and frustration.',
                'cover' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our intake compares pacing and weak domains so families stop guessing.",
            ],
            [
                'title' => 'Caregiver Reviews Without Inbox Chaos',
                'excerpt' => 'Families deserve one status screen.',
                'cover' => 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP enrollments keep session notes and review dates visible to coaches and guardians.",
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
            ['category' => 'issues', 'title' => 'Learner freezes before a lab block', 'body' => "1. Start with untimed warm-ups.
2. Review last concept note.
3. Shorten the first set.
4. Log the win on the enrollment."],
            ['category' => 'issues', 'title' => 'Missed Saturday lab seat', 'body' => "Message staff; we mark attendance and offer a make-up when available."],
            ['category' => 'guides', 'title' => 'First two weeks after diagnostic', 'body' => "1. Confirm priorities.
2. Book coaching pack.
3. Schedule first lab.
4. Set a review date."],
            ['category' => 'guides', 'title' => 'From enrollment to review milestone', 'body' => "Diagnostic.
Coaching.
Labs.
Review.
Adjust plan."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners.
2. Create enrollment jobs.
3. Schedule sessions/labs.
4. Track workbooks.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: enrollments, inventory, invoices, scheduling.
Staff: classroom and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Workbook kit shows zero stock', 'body' => "Recount kits. Check open loaner rows. Adjust stock and re-link SKUs."],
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
    }
}
