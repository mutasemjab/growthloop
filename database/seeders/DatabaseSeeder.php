<?php

namespace Database\Seeders;

use App\Models\AiSuggestion;
use App\Models\Business;
use App\Models\Customer;
use App\Models\QrCode;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin user ──────────────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'admin@growthloop.app'],
            [
                'name'     => 'GrowthLoop Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // ── Demo merchant ───────────────────────────────────────────────────────
        $user = User::firstOrCreate(
            ['email' => 'demo@growthloop.app'],
            [
                'name'     => 'Ahmad Al-Rashid',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        // ── Demo business ────────────────────────────────────────────────────────
        if ($user->business) {
            $this->command->info('Demo business already exists, skipping business seed.');
            return;
        }

        $business = Business::create([
            'user_id'             => $user->id,
            'name'                => 'The Daily Grind Café',
            'slug'                => 'the-daily-grind',
            'category'            => 'cafe',
            'phone'               => '+962 6 123 4567',
            'city'                => 'Amman',
            'address'             => 'Rainbow Street, Jabal Amman',
            'currency'            => 'JOD',
            'points_per_purchase' => 10,
            'points_to_reward'    => 100,
        ]);

        // ── QR code ──────────────────────────────────────────────────────────────
        QrCode::create([
            'business_id' => $business->id,
            'type'        => 'checkin',
            'token'       => 'DEMO1234',
            'label'       => 'Main Check-in',
            'scan_count'  => 142,
            'is_active'   => true,
        ]);

        // ── Rewards ──────────────────────────────────────────────────────────────
        $rewards = [
            ['name' => 'Free Coffee',     'type' => 'free_item', 'points_required' => 100, 'description' => 'Any size, any drink'],
            ['name' => '20% Discount',    'type' => 'discount',  'points_required' => 50,  'discount_value' => 20, 'discount_type' => 'percentage'],
            ['name' => 'Free Pastry',     'type' => 'free_item', 'points_required' => 80,  'description' => 'Choose any pastry from the display'],
            ['name' => 'Loyalty Upgrade', 'type' => 'upgrade',   'points_required' => 200, 'description' => 'Upgrade to any premium size'],
        ];

        foreach ($rewards as $r) {
            $business->rewards()->create($r + ['is_active' => true]);
        }

        // ── Customers ─────────────────────────────────────────────────────────────
        $customerData = [
            ['name' => 'Sara Al-Hassan',  'phone' => '+962791000001', 'segment' => 'vip',      'points' => 340, 'visits' => 28, 'days_ago' => 1],
            ['name' => 'Omar Khalil',     'phone' => '+962791000002', 'segment' => 'vip',      'points' => 210, 'visits' => 22, 'days_ago' => 3],
            ['name' => 'Lina Nasser',     'phone' => '+962791000003', 'segment' => 'active',   'points' => 80,  'visits' => 8,  'days_ago' => 5],
            ['name' => 'Yusuf Barakat',   'phone' => '+962791000004', 'segment' => 'active',   'points' => 60,  'visits' => 6,  'days_ago' => 7],
            ['name' => 'Dina Samir',      'phone' => '+962791000005', 'segment' => 'active',   'points' => 120, 'visits' => 12, 'days_ago' => 2],
            ['name' => 'Karim Mansour',   'phone' => '+962791000006', 'segment' => 'inactive', 'points' => 30,  'visits' => 3,  'days_ago' => 45],
            ['name' => 'Rania Ibrahim',   'phone' => '+962791000007', 'segment' => 'inactive', 'points' => 10,  'visits' => 1,  'days_ago' => 60],
            ['name' => 'Hassan Zaid',     'phone' => '+962791000008', 'segment' => 'active',   'points' => 50,  'visits' => 5,  'days_ago' => 10],
            ['name' => 'Mona Taher',      'phone' => '+962791000009', 'segment' => 'vip',      'points' => 500, 'visits' => 40, 'days_ago' => 0],
            ['name' => 'Firas Al-Amin',   'phone' => '+962791000010', 'segment' => 'active',   'points' => 90,  'visits' => 9,  'days_ago' => 14],
        ];

        foreach ($customerData as $cd) {
            $lastVisit = now()->subDays($cd['days_ago']);
            $customer  = Customer::create([
                'business_id'     => $business->id,
                'name'            => $cd['name'],
                'phone'           => $cd['phone'],
                'total_points'    => $cd['points'],
                'lifetime_points' => $cd['points'] + rand(0, 100),
                'total_visits'    => $cd['visits'],
                'segment'         => $cd['segment'],
                'last_visit_at'   => $lastVisit,
                'qr_token'        => Customer::generateQrToken(),
                'created_at'      => $lastVisit->copy()->subDays(rand(30, 180)),
            ]);

            for ($i = 0; $i < min($cd['visits'], 5); $i++) {
                Transaction::create([
                    'business_id' => $business->id,
                    'customer_id' => $customer->id,
                    'type'        => 'earn',
                    'points'      => 10,
                    'note'        => 'Check-in via QR',
                    'reference'   => Str::upper(Str::random(8)),
                    'created_at'  => now()->subDays(rand(1, 60)),
                ]);
            }
        }

        // ── AI Suggestions ─────────────────────────────────────────────────────
        $suggestions = [
            ['type' => 'marketing_idea',       'icon' => '☕', 'title' => 'Weekend Bundle Offer',        'body' => 'Create a coffee + pastry bundle deal for weekends. Bundle deals typically increase average order value by 25-30%.'],
            ['type' => 'marketing_idea',       'icon' => '📸', 'title' => 'Instagram Check-in Reward',   'body' => 'Offer 20 bonus points to customers who tag your café on Instagram. User-generated content is free marketing.'],
            ['type' => 'marketing_idea',       'icon' => '👥', 'title' => 'Bring-a-Friend Campaign',     'body' => 'Give both customer and friend 50 bonus points on their first shared visit.'],
            ['type' => 'offer_suggestion',     'icon' => '🎁', 'title' => 'Free Pastry After 5 Visits',  'body' => 'Add a visible "5th visit = free pastry" reward. Clear milestones drive repeat behavior consistently.'],
            ['type' => 'offer_suggestion',     'icon' => '⏰', 'title' => 'Happy Hour Double Points',    'body' => 'Double points between 2–4pm — your slowest hours. Drive traffic exactly when you need it most.'],
            ['type' => 'reactivation_message', 'icon' => '💌', 'title' => 'We Miss You Discount',        'body' => 'Send customers inactive for 14+ days a 15% discount message.'],
            ['type' => 'reactivation_message', 'icon' => '🎂', 'title' => 'Birthday Surprise Offer',     'body' => 'Message customers on their birthday with a free drink offer. Personal touches build lasting loyalty.'],
        ];

        foreach ($suggestions as $s) {
            AiSuggestion::create([
                'business_id'  => $business->id,
                'type'         => $s['type'],
                'title'        => $s['title'],
                'body'         => $s['body'],
                'icon'         => $s['icon'],
                'generated_at' => now()->subDays(2),
            ]);
        }

        $this->command->info('✅ Demo data seeded!');
        $this->command->info('   Admin:    admin@growthloop.app / password  (is_admin = true)');
        $this->command->info('   Merchant: demo@growthloop.app / password  (is_admin = false)');
    }
}
