<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\catagory;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\PDF;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;


class AdminController extends Controller
{
    public function view_catagory()
    {
        $data=catagory::all();
        return view('admin.catagory',compact('data'));
    }
    public function add_catagory(Request $request)
    {
        $data=new catagory;
        $data->catagory_name=$request->catagory;
        $data->save();
        return redirect()->back()->with('message','Catagory Added Successfully');
    }
    public function delete_catagory($id)
    {
        $data=catagory::find($id);
        $data->delete();
        return redirect()->back()->with('message','Catagory Deleted Successfully');  
    }

    public function view_product()
    {
        $catagory =catagory::all();
        return view('admin.product',compact('catagory'));
    }

    public function add_product(Request $request)
    {
        $product=new product;
        $product->title=$request->title;
        $product->description=$request->description;
        $product->price=$request->price;
        $product->quantity=$request->quantity;
        $product->discount_price=$request->dis_price;
        $product->catagory=$request->catagory;

        $image=$request->image;
        $imagename=time().'.'.$image->getClientOriginalExtension();
        $request->image->move('product',$imagename);
        $product->image=$imagename;


        $product->save();

        return redirect()->back()->with('message','Product added successfully');
    }
    public function show_product()
    {
        $product = product::all();
        return view('admin.show_product',compact('product'));
    }
    public function delete_product($id)
    {
        $data=Product::find($id);
        $data->delete();
        return redirect()->back()->with('message','Product Deleted Successfully');  
    }
    public function update_product($id)
    {
        $data=Product::find($id);
        $catagory = catagory::all();
        return view('admin.update_product',compact('data','catagory'));
    }
    public function update_product_confirm(Request $request,$id)
    {
        $data= Product::find($id);
        $data->title = $request->title;
        $data->description = $request->description;
        $data->price = $request->price;
        $data->discount_price = $request->dis_price;
        $data->catagory = $request->catagory;
        $data->quantity = $request->quantity;

        $image = $request->image;

        if($image)
        {
            $imagename=time().'.'.$image->getClientOriginalExtension();
            $request->image->move('product',$imagename); 
            $data->image = $imagename;
        }
        

       
        $data->save();
        return redirect()->back()->with('message','product updated successfully');
    }

    public function order()
    {
        $data = order::all();
        return view('admin.order',compact('data'));
    }

    public function delivered($id)
    {
        $order=order::find($id);
        $order->delivery_status="delivered";
        $order->payment_status='Paid';
        $order->save();
        return redirect()->back();
    }

    public function print_pdf($id)
    {
        $data=order::find($id);
        $pdf = FacadePdf::loadView('admin.pdf', compact('data'));
         return $pdf->download('order_details.pdf');
    }
}
