<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\product\Product;
use App\Models\product\Order;
use App\Models\product\Booking;
use App\Models\Admin\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;


class AdminsController extends Controller
{
    public function viewLogin (){
        return view('admins.login');
    }

    public function checkLogin (Request $request){
        $remember_me = $request->has('remember_me') ? true : false;

        if (auth()->guard('admin')->attempt(['email' => $request->input("email"), 'password' => $request->input("password")], $remember_me)) {
            
            return redirect() -> route('admins.dashboard');
        }
        return redirect()->back()->with(['error' => 'error logging in']);
    }

    public function index (){
        $productsCount = Product::select()->count();
        $ordersCount = Order::select()->count();
        $bookingsCount = Booking::select()->count();
        $adminsCount = Admin::select()->count();
        return view('admins.index' , compact('productsCount' , 'ordersCount' , 'bookingsCount' , 'adminsCount'));
    }

    public function displayAllAdmins (){
        $allAdmins = Admin::select()->orderBy('id' , 'desc')->get();
        
        return view('admins.alladmins' , compact('allAdmins'));
    }

    public function createAdmins (){
        
        
        return view('admins.createadmins');
    }

    public function storeAdmins (Request $request){
        Request()->validate([
        'name' => 'required|string',
        'email' => 'required|string',
        'password' => 'required|max:40',
        
    ]);

        $storeAdmins = Admin::Create([
            "name"=> $request->name,
            "email"=> $request->email,
            "password"=> Hash::make($request->password),
        ]);

        if($storeAdmins){
            return Redirect::route('all.admins')->with(['success'=> "Admin created succeffully"]);


        }

    }

    ///orders
    public function displayAllOrders (){
        $allOrders = Order::select()->orderBy('id' , 'desc')->get();
        
        return view('admins.allorders' , compact('allOrders'));
    }

    public function editOrders ($id){
        $order = Order::find($id);
        
        return view('admins.editorders' , compact('order'));
    }

    public function UpdateOrders (Request $request ,$id){
        
        $order = Order::find($id);
        $order ->update ($request->all());
        if($order){

            return Redirect::route('all.orders')->with(['update'=> "order status updated succeffully"]);

        }
       
    }


    public function deleteOrders ($id){
        
        $order = Order::find($id);
        $order ->delete ();
        if($order){

            return Redirect::route('all.orders')->with(['delete'=> "order deleted succeffully"]);

        }
       
    }
    

    

    

    
}
