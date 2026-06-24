<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\FoodCart;
use App\Models\Food;
use App\Models\Orders;
class UserController extends Controller
{
    public function home()
{
    $user = auth()->user();

    if (!$user) {
        return redirect('/login');
    }

 if ($user->usertype === 'admin') {

        $orders = Orders::all();

        return view('admin.dashboard', compact('orders'));
 }
    if ($user->usertype === 'user') {
        return view('dashboard');
    }

    abort(403, 'Unauthorized action.');
}

    public function index()
    {
        $foods=Food::all();
        return view('home',compact('foods'));
    }
    public function addToCart(Request $request){
        if (Auth::check()){
        $food=Food::findOrFail($request->food_id);
          $cart = new FoodCart();
          $cart->userID = Auth::id();
          $cart->food_id = $food->id;
          $cart->food_name = $food->food_name;
          $cart->food_details = $food->food_details;
          $cart->food_image = $food->food_image;
          $cart->food_quantity = $request->quantity;
          $price=$cart->food_quantity* $food->food_price;
          $cart->food_price =$price;
          $cart->save();
          return redirect()->back()->with('success', 'Food added to cart successfully');
        }

    }
public function foodCart()
{
    $carts = FoodCart::where('userID', Auth::id())->get();

    return view('show_cart', compact('carts'));
}
public function removeCart($id)
{
    $cart = FoodCart::where('id', $id)
                    ->where('userID', Auth::id())
                    ->firstOrFail();

    $cart->delete();

    return redirect()->back();
}
public function confirmOrderCart(Request $request)
{
    $current_user = Auth::id();

    $cart_foods = FoodCart::where('userID', $current_user)->get();

    foreach ($cart_foods as $cart_food)
    {
        $single_order = new Orders();

        $single_order->customer_name = Auth::user()->name;
        $single_order->customer_email = Auth::user()->email;
        $single_order->customer_phone = Auth::user()->phone;
        $single_order->customer_address = Auth::user()->address;

        $single_order->food_name = $cart_food->food_name;
        $single_order->food_image = $cart_food->food_image;
        $single_order->food_quantity = $cart_food->food_quantity;
        $single_order->food_price = $cart_food->food_price;

        $single_order->save();
    }

    FoodCart::where('userID', $current_user)->delete();

    return redirect()->back()->with('order', 'Order placed successfully!');
}
public function myOrders()
{
    $userEmail = Auth::user()->email;

    $orders = Orders::where('customer_email', $userEmail)->get();

    return view('orders', compact('orders'));
}
}
