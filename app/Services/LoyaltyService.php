<?php

namespace App\Services;

use App\Models\Business;
use App\Models\Customer;
use App\Models\Transaction;
use App\Models\Reward;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LoyaltyService
{
    /**
     * Add points to a customer (e.g. from a purchase).
     */
    public function addPoints(
        Customer $customer,
        int $points,
        string $type = 'earn',
        ?float $purchaseAmount = null,
        string $note = ''
    ): Transaction {
        return DB::transaction(function () use ($customer, $points, $type, $purchaseAmount, $note) {
            $transaction = Transaction::create([
                'business_id'     => $customer->business_id,
                'customer_id'     => $customer->id,
                'type'            => $type,
                'points'          => $points,
                'purchase_amount' => $purchaseAmount,
                'note'            => $note,
                'reference'       => Str::upper(Str::random(8)),
            ]);

            $customer->increment('total_points', $points);
            $customer->increment('lifetime_points', $points);
            $customer->increment('total_visits');
            $customer->update(['last_visit_at' => now()]);
            $customer->updateSegment();

            return $transaction;
        });
    }

    /**
     * Calculate points from a purchase amount.
     */
    public function calculatePointsFromPurchase(Business $business, float $amount): int
    {
        return (int) ($amount * $business->points_per_purchase / 10);
    }

    /**
     * Redeem a reward for a customer.
     */
    public function redeemReward(Customer $customer, Reward $reward): array
    {
        if (!$customer->canRedeem($reward)) {
            return [
                'success' => false,
                'message' => $customer->total_points < $reward->points_required
                    ? "Not enough points. Need {$reward->points_required}, have {$customer->total_points}."
                    : 'This reward is no longer available.',
            ];
        }

        DB::transaction(function () use ($customer, $reward) {
            Transaction::create([
                'business_id' => $customer->business_id,
                'customer_id' => $customer->id,
                'type'        => 'redeem',
                'points'      => -$reward->points_required,
                'reward_id'   => $reward->id,
                'reference'   => Str::upper(Str::random(8)),
            ]);

            $customer->decrement('total_points', $reward->points_required);
            $reward->increment('times_redeemed');
        });

        return [
            'success' => true,
            'message' => "Reward \"{$reward->name}\" redeemed successfully! {$reward->points_required} points used.",
        ];
    }

    /**
     * Handle QR check-in: find or create customer by phone and award points.
     */
    public function processCheckin(Business $business, array $data): array
    {
        $customer = Customer::where('business_id', $business->id)
            ->where('phone', $data['phone'])
            ->first();

        $isNew = false;

        if (!$customer) {
            $customer = Customer::create([
                'business_id'   => $business->id,
                'name'          => $data['name'],
                'phone'         => $data['phone'],
                'email'         => $data['email'] ?? null,
                'total_points'  => 0,
                'lifetime_points' => 0,
                'total_visits'  => 0,
                'segment'       => 'active',
                'qr_token'      => Customer::generateQrToken(),
                'last_visit_at' => now(),
            ]);
            $isNew = true;
        }

        $points = $business->points_per_purchase;

        $transaction = $this->addPoints(
            $customer,
            $points,
            'earn',
            null,
            'Check-in via QR'
        );

        return [
            'success'    => true,
            'customer'   => $customer->fresh(),
            'points'     => $points,
            'is_new'     => $isNew,
            'transaction' => $transaction,
        ];
    }

    /**
     * Refresh customer segments across a business.
     */
    public function refreshSegments(Business $business): void
    {
        $business->customers()->chunk(100, function ($customers) {
            foreach ($customers as $customer) {
                $customer->updateSegment();
            }
        });
    }

    /**
     * Get analytics summary for a business.
     */
    public function getAnalytics(Business $business): array
    {
        $thirtyDaysAgo = now()->subDays(30);
        $sevenDaysAgo  = now()->subDays(7);

        $totalCustomers    = $business->customers()->count();
        $activeCustomers   = $business->customers()->where('last_visit_at', '>=', $thirtyDaysAgo)->count();
        $inactiveCustomers = $business->customers()->where('segment', 'inactive')->count();
        $vipCustomers      = $business->customers()->where('segment', 'vip')->count();
        $newThisWeek       = $business->customers()->where('created_at', '>=', $sevenDaysAgo)->count();

        $totalPoints  = $business->transactions()->where('type', 'earn')->sum('points');
        $redeemCount  = $business->transactions()->where('type', 'redeem')->count();

        $recentActivity = $business->transactions()
            ->with('customer')
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return compact(
            'totalCustomers', 'activeCustomers', 'inactiveCustomers',
            'vipCustomers', 'newThisWeek', 'totalPoints',
            'redeemCount', 'recentActivity'
        );
    }
}
