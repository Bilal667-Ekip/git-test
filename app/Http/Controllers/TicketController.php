<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use FedaPay\FedaPay;

class TicketController extends Controller
{
    /**
     * Achat d'un ticket pour un événement.
     */
    public function buy(Request $request, $event_id)
    {
        $event = \App\Models\Event::findOrFail($event_id);

        if ($request->input('method') === 'fedapay') {
            return $this->payWithFedaPay($event);
        }

        // ...autres méthodes de paiement ou gestion par défaut...
        return redirect()->back()->with('error', 'Méthode de paiement inconnue.');
    }

    public function payWithFedaPay($event)
    {
        \FedaPay\FedaPay::setApiKey(env('FEDAPAY_SECRET_KEY'));
        \FedaPay\FedaPay::setEnvironment(env('FEDAPAY_ENV', 'sandbox'));

        $transaction = \FedaPay\Transaction::create([
            'description' => 'Ticket pour ' . $event->name,
            'amount' => $event->price ?? 1000,
            'currency' => ['iso' => 'XOF'],
            'callback_url' => route('events.index'),
            'customer' => [
                'firstname' => auth()->user()->name,
                'email' => auth()->user()->email,
            ],
        ]);

        $url = "https://sandbox.fedapay.com/checkout/{$transaction->token}";
        return redirect($url);
    }
}
