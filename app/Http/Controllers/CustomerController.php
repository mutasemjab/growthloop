<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Reward;
use App\Services\LoyaltyService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(private LoyaltyService $loyaltyService) {}

    public function index(Request $request)
    {
        $business = $request->user()->business;
        $segment  = $request->get('segment', 'all');
        $search   = $request->get('search');

        $query = $business->customers()->latest();

        if ($segment !== 'all') {
            $query->where('segment', $segment);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(20)->withQueryString();
        $counts    = [
            'all'      => $business->customers()->count(),
            'active'   => $business->customers()->where('segment', 'active')->count(),
            'inactive' => $business->customers()->where('segment', 'inactive')->count(),
            'vip'      => $business->customers()->where('segment', 'vip')->count(),
        ];

        return view('customers.index', compact('business', 'customers', 'segment', 'search', 'counts'));
    }

    public function create(Request $request)
    {
        $business = $request->user()->business;
        return view('customers.create', compact('business'));
    }

    public function store(Request $request)
    {
        $business  = $request->user()->business;
        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'required|string|max:30|unique:customers,phone,NULL,id,business_id,' . $business->id,
            'email' => 'nullable|email|max:150',
        ]);

        $customer = Customer::create([
            ...$validated,
            'business_id'   => $business->id,
            'segment'       => 'active',
            'last_visit_at' => now(),
            'qr_token'      => Customer::generateQrToken(),
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'customer' => $customer]);
        }

        return redirect()->route('customers.show', $customer)->with('success', 'Customer added!');
    }

    public function show(Request $request, Customer $customer)
    {
        $this->authorize('view', $customer);
        $business     = $request->user()->business;
        $transactions = $customer->transactions()->with('reward')->latest()->paginate(15);
        $rewards      = $business->rewards()->where('is_active', true)->get();
        return view('customers.show', compact('customer', 'transactions', 'rewards'));
    }

    public function addPoints(Request $request, Customer $customer)
    {
        $this->authorize('update', $customer);
        $validated = $request->validate([
            'points'          => 'required|integer|min:1|max:10000',
            'purchase_amount' => 'nullable|numeric|min:0',
            'note'            => 'nullable|string|max:200',
        ]);

        $this->loyaltyService->addPoints(
            $customer,
            $validated['points'],
            'manual_add',
            $validated['purchase_amount'] ?? null,
            $validated['note'] ?? 'Manual points added'
        );

        return back()->with('success', "{$validated['points']} points added to {$customer->name}!");
    }

    public function redeemReward(Request $request, Customer $customer)
    {
        $this->authorize('update', $customer);
        $request->validate(['reward_id' => 'required|exists:rewards,id']);

        $reward = Reward::findOrFail($request->reward_id);
        $result = $this->loyaltyService->redeemReward($customer, $reward);

        return back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }
}
