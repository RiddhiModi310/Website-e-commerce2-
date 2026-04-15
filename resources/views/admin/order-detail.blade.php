@extends('admin.includes.main')

@push('title')

<title>Order Detail</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                       
                             <div class="card p-4 mt-5">
                       
                                 <div class="row my-5">
                            <h4>Order Details:  {{ $order->created_at }}</h4>
                        <div class="col-xl-5 col-md-5 mt-3 border border-primary p-3 me-5">
                           
                        <h5 class="text-dark">Customer Information</h5>


                                       <!-- <h6 class="text-dark">
                                        Reference site about Lorem Ipsum, giving information on its origins.                               
                                        </h6>-->
                                       
                                         <span class="text-dark"><strong>
                                            Name:</strong> {{ $order->billing->fullname }}
                                        </span><br>

                                        <span class="text-dark"><strong>
                                        Email:</strong>  {{ $order->billing->email }}
                                       </span><br>

                                        <span class="text-dark"><strong>
                                        Phone:</strong> +91  {{ $order->billing->phone }}
                                       </span><br>

                                       <span class="text-dark"><strong>
                                        Shipping Address:</strong> {{ $order->billing->address }}
                                       </span>
                                    
                    
                        </div>

                        <div class="col-xl-5 col-md-5 mt-3 border border-primary p-3">
                           
                           


                                        
                                         <h5 class="text-dark">Order Summary</h5>

                                        <span class="text-dark"><strong>
                                        Order ID:</strong> {{ $order->order_no }}
                                       </span><br>

                                        <span class="text-dark"><strong>
                                        Payment Method:</strong> {{ $order->payment_mode }}
                                       </span><br>

                                       <span class="text-dark"><strong>
                                        Payment Status:</strong> <span class="badge text-bg-success">Completed</span>
                                       </span><br>

                                       

                                      

                                         <h5 class="text-dark mt-3">Total:  ₹ {{ $order->total }}</h5>
                                     
                                       
                        </div>
                        </div>

                        <div class="row">

                         <div class="col-lg-8 offset-lg-1">

        <div class="position-relative py-5">

            <!-- Progress Line -->
            <div class="progress position-absolute top-50 start-0 translate-middle-y w-100"
                 style="height: 5px;">
                <div class="progress-bar bg-primary"
                     role="progressbar"
                     style="width: 60%;">
                </div>
            </div>

            <!-- Step 1 -->
            <button type="button"
                class="position-absolute top-50 translate-middle btn btn-primary rounded-circle d-flex align-items-center justify-content-center"
                style="left:0%; width:40px; height:40px;">
                1
            </button>

            <!-- Step 2 -->
            <button type="button"
                class="position-absolute top-50 translate-middle btn btn-primary rounded-circle d-flex align-items-center justify-content-center"
                style="left:33%; width:40px; height:40px;">
                2
            </button>

            <!-- Step 3 -->
            <button type="button"
                class="position-absolute top-50 translate-middle btn btn-primary rounded-circle d-flex align-items-center justify-content-center"
                style="left:60%; width:40px; height:40px;">
                3
            </button>

            <!-- Step 4 -->
            <button type="button"
                class="position-absolute top-50 translate-middle btn btn-secondary rounded-circle d-flex align-items-center justify-content-center"
                style="left:100%; width:40px; height:40px;">
                4
            </button>
        </div>


         <div class="position-relative mt-4" style="height:40px;">

    <div class="position-absolute text-center" style="left:16.5%; top:-20px; transform:translateX(-50%); width:120px;">
        <h6>Order Received</h6>
    </div>

    <div class="position-absolute text-center" style="left:46.5%; top:-20px; transform:translateX(-50%); width:120px;">
        <h6>Processing</h6>
    </div>

    <div class="position-absolute text-center" style="left:80%; top:-20px; transform:translateX(-50%); width:120px;">
        <h6>On the Way</h6>
    </div>

    <div class="position-absolute text-center" style="left:100%; top:-20px; transform:translateX(-50%); width:120px;">
        <h6>Delivered</h6>
    </div>

</div>
    </div>
</div>
<div class="row my-5">
    <div class="col-lg-12">
<table id="datatablesSimple">
</div>
    <thead class="table-light">
        <tr>
            <th class="text-start"><h3>Product</h3></th>
            <th><h3>Price</h3></th>
            <th><h3>Quantity</h3></th>
            <th><h3>Total</h3></th>
            <!--<th><h3>Status</h3></th>-->
            <!-- <th><h3>Action</h3></th>-->
            
        </tr>
    </thead>
    
    <tbody>

    @foreach($order->items as $item)

        <!-- ROW 1 -->
        <tr>
            <td class="text-start">
                <div class="d-flex align-items-center gap-4">
                    <img src="{{ asset($item->image) }}"
                         style="width:80px; height:80px; object-fit:cover;">

                    <h5 class="mb-0">{{ $item->name }}</h5>
                </div>
            </td>

            <td><h5>₹ {{ $item->price }}</h5></td>

            <td><h5>
                {{ $item->qty }}
            </td></h5>

            <td><h5>₹ {{ $item->total }}</h5></td>

            <!-- <td><span class="badge text-bg-success">Delivered</td>-->

            <!--<td>
                <a href="#" class="btn btn-primary"><i class="fa-solid fa-truck"></i></a>
                <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
                <a href="#" class="btn btn-danger"><i class="fa-solid fa-ban"></i></a> 
            </td>-->

            
        </tr>

        <!-- ROW 2 -->
        <!--<tr>
            <td class="text-start">
                <div class="d-flex align-items-center gap-4">
                    <img src="{{ asset('assets/images/products/bracelets.png') }}"
                         style="width:80px; height:80px; object-fit:cover;">

                    <h7 class="mb-0">Silver Braclet</h7>
                </div>
            </td>

            <td>₹ 64577.00</td>

            <td>
                05
            </td>-->

             <!--<td>₹ 64577.00</td>

              <td><span class="badge text-bg-warning">Shipped</td>-->

             <!--<td>
                <a href="#" class="btn btn-primary"><i class="fa-solid fa-truck"></i></a>
                <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
                <a href="#" class="btn btn-danger"><i class="fa-solid fa-ban"></i></a> 
            </td>-->

           
        <!--</tr>-->

        <!-- ROW 3 -->
        <!--<tr>
            <td class="text-start">
                <div class="d-flex align-items-center gap-4">
                    <img src="{{ asset('assets/images/products/Fridge.avif') }}"
                         style="width:80px; height:80px; object-fit:cover;">

                    <h7 class="mb-0">Blueberry Fridge</h7>
                </div>
            </td>

            <td>₹ 56440.00</td>

            <td>
                06
            </td>

            <td>₹ 56440.00</td>

             <td><span class="badge text-bg-danger">Cancelled</td>-->

             <!--<td>
                <a href="#" class="btn btn-primary"><i class="fa-solid fa-truck"></i></a>
                <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
                <a href="#" class="btn btn-danger"><i class="fa-solid fa-ban"></i></a> 
            </td>-->


           
        <!--</tr>-->

    @endforeach
</tbody>

</table>
</div>
</div>

                      
                                 </div>


                </main>

                



@endsection

                 
