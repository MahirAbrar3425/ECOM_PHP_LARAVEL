<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order</title>
</head>
<body>
    <h1>Order Details</h1>
    Customer Name :<h3>{{$data->name}}</h3>
    Customer Email :<h3>{{$data->email}}</h3>
    Customer Phone :<h3>{{$data->phone}}</h3>
    Customer Address :<h3>{{$data->address}}</h3>
    Customer Id :<h3>{{$data->user_id}}</h3>

    Product Name :<h3>{{$data->product_title}}</h3>
    Product Price :<h3>${{$data->price}}</h3>
    Product Quantity :<h3>{{$data->quantity}}</h3>
    Product Status :<h3>{{$data->payment_status}}</h3>
    Product Id :<h3>{{$data->product_id}}</h3>
    <br><br>
    <img height="250" width="450" src="/product/{{$data->image}}" >

</body>
</html>