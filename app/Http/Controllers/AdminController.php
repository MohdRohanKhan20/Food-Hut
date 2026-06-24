<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;
use App\Models\BookTable;
use App\Models\Orders;
class AdminController extends Controller
{
    public function addFood(){
        return view('admin.addfood');
    }
    public function postAddFood(Request $request)
{
    $food = new Food();

    $food->food_name = $request->food_name;
    $food->food_details = $request->food_details;
    $food->food_price = $request->food_price;

    if ($request->hasFile('food_image')) {

        $image = $request->file('food_image');

        $imagename = time().'.'.$image->getClientOriginalExtension();

        $image->move(public_path('food_img'), $imagename);

        $food->food_image = $imagename;
    }

    $food->save();

    return redirect()->back()->with('success', 'Added Successfully');}


    public function showFood()
{
    $foods = Food::all();

    return view('admin.showfood', compact('foods'));
}
public function deleteFood($id)
{
    $food = Food::findOrFail($id);
    $food->delete();

    return redirect()->back()->with('danger', 'Deleted successfully');
}
public function updateFood($id)
{
    $food = Food::findOrFail($id);

    return view('admin.updatefood', compact('food'));
}

public function postUpdateFood(Request $request, $id)
{
    $food = Food::findOrFail($id);

    $food->food_name = $request->food_name;
    $food->food_details = $request->food_details;
    $food->food_price = $request->food_price;

    if ($request->hasFile('food_image')) {

        $image = $request->file('food_image');
        $imagename = time().'.'.$image->getClientOriginalExtension();

        $image->move(public_path('food_img'), $imagename);

        $food->food_image = $imagename;
    }

    $food->save();

    return redirect('/showfood')->with('success', 'Food updated successfully');
}
public function viewOrders(){
    $orders=Orders::all();
    return view('admin.vieworders', compact('orders'));
}
public function deliverOrder($id)
{
    $order = Orders::find($id);

    if (!$order) {
        return redirect()->back()->with('success', 'Order not found');
    }

    $order->order_status = 'Delivered';
    $order->save();

    return redirect()->back()->with('success', 'Order marked as Delivered');
}
public function cancelOrder($id)
{
    $order = Orders::find($id);

    if (!$order) {
        return redirect()->back()->with('success', 'Order not found');
    }

    $order->order_status = 'Cancelled';
    $order->save();

    return redirect()->back()->with('success', 'Order has been Cancelled');
}
public function bookTableStore(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'number_of_guests' => 'required|integer|min:1|max:20',
        'time' => 'required',
        'date' => 'required|date',
    ]);

    $booking = new BookTable();

    $booking->email = $request->email;
    $booking->number_of_guests = $request->number_of_guests;
    $booking->time = $request->time;
    $booking->date = $request->date;

    $booking->save();

    return redirect()->back()->with('success', 'Table booked successfully');
}
public function viewBookings()
{
    $bookings = BookTable::all();

    return view('admin.viewbookings', compact('bookings'));
}
public function cancelBooking($id)
{
    $booking = BookTable::find($id);

    if (!$booking) {
        return redirect()->back()->with('danger', 'Booking not found');
    }

    $booking->delete();

    return redirect()->back()->with('success', 'Booking cancelled successfully');
}
}

