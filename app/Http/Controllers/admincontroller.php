<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
  public function tables(Request $request)
    {
        $search = $request->search;

        $users = User::where(function ($query) use ($search) {
            $query->when($search, function ($q) use ($search) {
                $q->where('username', 'like', "%$search%")
                    ->orWhereHas('deposits', function ($q2) use ($search) {
                        $q2->where('amount', 'like', "%$search%")
                            ->orWhere('payment_id', 'like', "%$search%")
                            ->orWhere('payment_status', 'like', "%$search%");
                    });
            });
        })
            ->with(['deposits' => function ($q) {
                $q->latest();
            }, 'wallet'])
            // ORDER USERS by latest deposit's created_at DESC
            ->join('deposits', 'users.id', '=', 'deposits.user_id')
            ->select('users.*')
            ->orderBy('deposits.created_at', 'desc')
            ->distinct()
            ->paginate(10);

        return view('admin.tables', compact('users', 'search'));
    }


    public function credit(Request $request, User $user)
{
    $request->validate(['amount' => 'required|numeric|min:0.01']);
    $wallet = $user->wallet;
    $wallet->balance += $request->amount;
    $wallet->save();

    // Optional: log transaction

    return back()->with('success', 'Wallet credited successfully.');
}

public function debit(Request $request, User $user)
{
    $request->validate(['amount' => 'required|numeric|min:0.01']);
    $wallet = $user->wallet;

    if ($wallet->balance < $request->amount) {
        return back()->with('error', 'Insufficient balance.');
    }

    $wallet->balance -= $request->amount;
    $wallet->save();

    // Optional: log transaction

    return back()->with('success', 'Wallet debited successfully.');
}


}

