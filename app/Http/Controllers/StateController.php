<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StateController extends Controller
{
   // QR state logic (text version)
    public function Qr_state(Request $request)
    {
        $qrScanned = $request->session()->get('qr_scanned', false);

        if($qrScanned){
            return "QR scanned -> move to next state";
        } else {
            return "QR not scanned yet";
        }
    }

    // QR state view (renders dashboard)
    public function qrStateView(Request $request)
    {
        return $this->renderDashboard($request);
    }

    // Login state logic (text version)
    public function Login_state(Request $request)
    {
        $loginSuccess = $request->session()->get('login_success', false);

        if($loginSuccess){
            return "User is logged in -> move to next state";
        } else {
            return "User not logged in yet";
        }
    }

    // Login state view (renders dashboard)
    public function loginStateView(Request $request)
    {
        return $this->renderDashboard($request);
    }

    public function Cart_State(Request $request)
    {
        $cartChosen = $request->session()->get('cart_chosen',false);

        if($cartChosen){
            return " Cart has items -> True";

        }else{
            return "cart empty -> False";
        }
    }

    // Private helper: renders the shared states view
    private function renderDashboard(Request $request)
    {
        $states = [
            'QR Scan' => $request->session()->get('qr_scanned', false) ? 'Scanned ✅' : 'Not Scanned ❌',
            'Login'   => $request->session()->get('login_success', false) ? 'Logged in ✅' : 'Not Logged in ❌',
            'Cart'    => $request->session()->get('cart_chosen', false) ? 'Item chosen 🛒' : 'No items chosen ❌',
            // Add more states here later
        ];

        return view('states.states', compact('states'));
    }
}
