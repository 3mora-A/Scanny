<?php

namespace App\Http\Controllers;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

use Illuminate\Http\Request;
use App\Models\VendingMachine;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class VendingMachineController extends Controller
{
public function qr($id)
{
    // If user is logged in → QR should send them to HOME
    if (Auth::check()) {
        $url = route('home');
    } 
    // If not logged in → QR should send them to MAIN
    else {
        $url = route('main.page');
    }

    // Generate QR code with the correct URL
    $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                ->size(260)
                ->generate($url);

    // Always show the QR page
    return view('machine.qr_page', [
        'qrCode' => $qrCode,
        'id' => $id
    ]);
}








 

    // Show vending machine page (requires login)
    public function show($id)
{
    $machine = VendingMachine::findOrFail($id);
    $items = Item::where('vending_machine_id', $id)->get();

    return view('machine.machine', compact('machine', 'items'));
}


    public function addToCart(Request $request)
    {
        $itemId = $request->item_id;
        if (!$itemId) {
            return response()->json(['error' => 'No item ID provided']);
        }

        $item = Item::find($itemId);
        if (!$item) {
            return response()->json(['error' => 'Item not found']);
        }

        $cart = session()->get('cart', []);
        if (isset($cart[$itemId])) {
            $cart[$itemId]['quantity']++;
        } else {
            $cart[$itemId] = [
                "name" => $item->name,
                "price" => $item->price,
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);





            $cartChosen = session()->get('cart_chosen', false);


       // ✅ Only set when item is chosen, never reset in buy()
    session()->put('cart_chosen', true);

        return response()->json([
            'message' => 'Item added',
            'cart' => $cart,
            'cartState' => $cartChosen ? 'Item chosen ✅' : 'No items ❌'
        ]);
    }

    public function buy(Request $request)
    {
        $cart = session()->get('cart', []);
        if (!$cart || count($cart) == 0) {
            session()->forget('cart');
            return response()->json(['error' => 'Cart is empty']);
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'User not logged in']);
        }
   


        // Get fresh balance from DB
    $userFresh = \App\Models\User::find($user->id);
    $balance = (float)$userFresh->balance;
    $total = (float)$total;

if($balance < $total){
    session()->forget('cart');
    return response()->json(['error'=>'Insufficient balance']);
}

// Deduct and save
$userFresh->balance = $balance - $total;
$userFresh->save();


        session()->forget('cart');
        // session()->forget('cart_chosen');

        return response()->json([
            'success' => 'Purchase completed',
            'spent' => $total,
            'new_balance' => $userFresh->balance
        ]);
    }

    public function addBalance(Request $request)
    {
        $request->validate([
            'amount'=> 'required|numeric|min:1',
        ]);

        $user = Auth::user();
        if(!$user){
            return response()->json(['error', 'User not logged in'],401);
        }

        $amount = (float)$request->amount;

        $userFresh = \App\Models\User::find($user->id);

        $userFresh->balance = (float)$userFresh->balance+$amount;
        $userFresh->save();

        return response()->json([
        'success' => 'Balance added successfully',
        'new_balance' => $userFresh->balance
    ]);
    }

}
