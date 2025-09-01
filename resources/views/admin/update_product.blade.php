<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <base href="/public">
      @include('admin.css')
      <style type="text/css">
        .div_center
        {
            text-align: center;
            padding-top: 40px;
        }

        .font_size
        {
            font-size: 40px;
            padding-bottom: 40px;
        }
        .text_color
        {
            color: black;
            padding-bottom: 20px;
        }
        .label
        {
            width: 50px;
            margin-block-end: 20px;
        }
        .div_design
        {
            padding-bottom: 15px;
        }
      </style>
  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_sidebar.html -->
      @include('admin.sidebar')
      <!-- partial -->
      @include('admin.header')
        <!-- partial -->
        <div class="main-panel">

            <div class="content-wrapper">
                <div class="div_center">

                @if(session()->has('message'))
            <div class="alert alert-success">
                <button type="button" class="close" data-dismiss="alert"
                aria-hidden="true">x</button>
                {{session()->get('message')}}
            </div>
            
                @endif

                    <h1 class="font_size">Update Product</h1>

                    <form action="{{url('/update_product_confirm',$data->id)}}" method="POST" enctype="multipart/form-data"> 

                    @csrf

                    <div class="div_design">
                    <label>Title: </label>
                    <input class="text_color" type="text" name="title" placeholder="Write a title" required="" value="{{$data->title}}">
                    </div>

                    <div class="div_design">
                    <label>Description: </label>
                    <input class="text_color" type="text" name="description" placeholder="Write a description" required="" value="{{$data->description}}">
                    </div>

                    <div class="div_design">
                    <label>Price: </label>
                    <input class="text_color" type="number" name="price" placeholder="Write a price" required="" value="{{$data->price}}">
                    </div>

                    <div class="div_design">
                    <label>Discount: </label>
                    <input class="text_color" type="number" name="dis_price" placeholder="Write a discount" value="{{$data->discount_price}}">
                    </div>

                    <div class="div_design">
                    <label>Quantity: </label>
                    <input class="text_color" type="number" min="0" name="quantity" placeholder="Write a title" required="" value="{{$data->quantity}}">
                    </div>

                    <div class="div_design">
                    <label>Catagory: </label>
                    <select class="text_color" name="catagory" required="">
                        <option value="{{$data->catagory}}" selected="">{{$data->catagory}}</option>
                        @foreach($catagory as $catagory) 
                        <option value="{{$catagory->catagory_name}}">{{$catagory->catagory_name}}</option>
                        @endforeach
                    </select>
                    </div>

                    <div class="div_design">
                    
                    </div>

                    <div class="div_design">
                    <label>Current Image: </label>
                     <img height="100" width="100" src="/product/{{$data->image}}" alt="">   
                    </div>
                    
                    <div class="div_design">
                    <label>Change Image: </label>
                    <input  type="file" name="image">
                    </div>

                    
                    <div class="div_design">
                    <input  type="submit" value="Update Product" class="btn btn-primary">
                    </div>
                    </form>
                </div>
            </div>
        </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
      @include('admin.script')
    <!-- End custom js for this page -->
  </body>
</html>