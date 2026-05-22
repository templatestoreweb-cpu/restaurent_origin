<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::role('customer')->with('orders')->latest();

        if ($request->filled('search')) {
            $query->where(fn($q) => $q
                ->where('name',  'LIKE', "%{$request->search}%")
                ->orWhere('email', 'LIKE', "%{$request->search}%")
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('role')) {
            $query = User::role($request->role)->with('orders')->latest();
            // re-apply filters on the new query
            if ($request->filled('search')) {
                $query->where(fn($q) => $q
                    ->where('name',  'LIKE', "%{$request->search}%")
                    ->orWhere('email', 'LIKE', "%{$request->search}%")
                );
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
        }

        $customers = $query->paginate(20)->withQueryString();

        $totalCustomers   = User::role('customer')->count();
        $newThisMonth     = User::role('customer')->whereMonth('created_at', now()->month)->count();
        $activeCustomers  = User::role('customer')->where('status', 'active')->count();
        $adminCount       = User::role(['admin', 'super-admin', 'manager', 'staff'])->count();

        return view('admin.customers.index', compact(
            'customers', 'totalCustomers', 'newThisMonth', 'activeCustomers', 'adminCount'
        ));
    }

    public function show(User $user): View
    {
        $user->load('orders', 'reservations', 'reviews');
        return view('admin.customers.show', ['customer' => $user]);
    }

    /** Ban a user */
    public function ban(User $user): RedirectResponse
    {
        $this->guardSelf($user);
        $user->update(['status' => 'banned']);
        return back()->with('success', "{$user->name} has been banned.");
    }

    /** Unban (reactivate) a user */
    public function unban(User $user): RedirectResponse
    {
        $user->update(['status' => 'active']);
        return back()->with('success', "{$user->name} has been reactivated.");
    }

    /** Set status to inactive */
    public function deactivate(User $user): RedirectResponse
    {
        $this->guardSelf($user);
        $user->update(['status' => 'inactive']);
        return back()->with('success', "{$user->name} has been deactivated.");
    }

    /** Promote a customer to admin role */
    public function makeAdmin(User $user): RedirectResponse
    {
        $user->syncRoles(['admin']);
        $user->update(['status' => 'active']);
        return back()->with('success', "{$user->name} has been promoted to Admin.");
    }

    /** Promote a customer to manager role */
    public function makeManager(User $user): RedirectResponse
    {
        $user->syncRoles(['manager']);
        $user->update(['status' => 'active']);
        return back()->with('success', "{$user->name} has been promoted to Manager.");
    }

    /** Demote back to customer role */
    public function makeCustomer(User $user): RedirectResponse
    {
        $this->guardSelf($user);
        $user->syncRoles(['customer']);
        return back()->with('success', "{$user->name} has been set back to Customer.");
    }

    /** Save admin notes on a user */
    public function updateNotes(Request $request, User $user): RedirectResponse
    {
        $request->validate(['notes' => 'nullable|string|max:2000']);
        $user->update(['notes' => $request->notes]);
        return back()->with('success', 'Notes saved.');
    }

    /** Soft-delete a user */
    public function destroy(User $user): RedirectResponse
    {
        $this->guardSelf($user);
        $user->delete();
        return redirect()->route('admin.customers.index')->with('success', "{$user->name} has been deleted.");
    }

    /** Prevent admins from acting on themselves */
    private function guardSelf(User $user): void
    {
        if ($user->id === auth()->id()) {
            abort(403, 'You cannot perform this action on your own account.');
        }
    }
}
