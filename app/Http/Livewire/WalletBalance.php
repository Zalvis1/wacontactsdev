<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class WalletBalance extends Component
{
    public $balance;

    // Called when the component is first mounted
    public function mount()
    {
        $this->balance = Auth::user()?->wallet->balance ?? 0;
    }

    // Listens for frontend events to update the balance
    protected $listeners = ['refreshWalletBalance' => 'refreshBalance'];

    // Updates balance manually from event
    public function refreshBalance()
    {
        $this->balance = Auth::user()?->wallet->balance ?? 0;
    }

    // Renders the Blade view and passes the $balance
    public function render()
    {
        return view('livewire.wallet-balance', [
            'balance' => $this->balance,
        ]);
    }
}

