@extends('admin.includes.main')

@push('title')

<title>Dashboard - Admin</title>

@endpush

@php
$orderCount = App\Models\Order::count();
$userCount = App\Models\User::count();
$vendorCount = App\Models\Vendor::count();

$orders = App\Models\Order::latest()->get();

$allOrders = App\Models\Order::with(['items.product.category'])->get();

$totalCommision = 0;
foreach($allOrders as $order){
    foreach($order->items as $item){
            $product = $item->product;
            $commisionPercent = $product->category->c_commision ?? 0;
          $totalCommision += ($item->total * $commisionPercent) / 100;
    }
}
@endphp


@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="my-4">Dashboard</h1>
                        
                        <div class="row">
                            <div class="col-xl-3 col-md-3">
                                    <div class="card bg-primary text-white mb-4">
                                        <div class="card-body mx-auto mt-4">
                                       <h5 class="text-dark">Total Users</h5>
                                    </div>
                                    <div class="mb-4">
                                       <h2 class="text-center text-dark"> {{$orderCount}}</h2>
                                      
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-3">
                                    <div class="card bg-warning text-white mb-4">
                                        <div class="card-body mx-auto mt-4">
                                       <h5 class="text-dark">Total Commssion</h5>
                                    </div>
                                    <div class="mb-4">
                                       <h2 class="text-center text-dark">₹ {{number_format ($totalCommision, 2)}}</h2>
                                    </div>
                                </div>
                            </div>

                             <div class="col-xl-3 col-md-3">
                                    <div class="card bg-danger text-white mb-4">
                                        <div class="card-body mx-auto mt-4">
                                       <h5 class="text-dark">Total Users</h5>
                                    </div>
                                    <div class="mb-4">
                                       <h2 class="text-center text-dark">{{$userCount}}</h2>
                                    </div>
                                </div>
                            </div>

                             <div class="col-xl-3 col-md-3">
                                    <div class="card bg-info text-white mb-4">
                                        <div class="card-body mx-auto mt-4">
                                       <h5 class="text-dark">Total Vendors</h5>
                                    </div>
                                    <div class="mb-4">
                                       <h2 class="text-center text-dark">{{$vendorCount}}</h2>
                                    </div>
                                </div>
                            </div>
                            
                            
                                    
                            
                            
                            </div>
                           <div class="row">
                                <div class="col-xl-12 col-md-12">
                                    <div class="d-flex mt-3">
                                        <h2>
                                            Recent Orders
                                        </h2>
                                        <div class="ms-auto">
                                        <a href="{{url('admin/orders')}}" class="text-decoration-none btn btn-dark">View All</a>
</div>
                                    </div>
                                    
                                    
                                    <div class="mt-4">
                                    <table id="datatablesSimple">
                            
                                 <thead>
    <tr>
      <th scope="col"><h4>Order ID</h4></th>
      <th scope="col"><h4>Date</h4></th>
      <th scope="col"><h4>Total</h4></th>
      <th scope="col"><h4>Status</h4></th>
    </tr>
  </thead>
  <tbody>

   @foreach($orders as $order)
    <tr>
      <th scope="row"><h4>{{ $order->order_no }}</h4></th>
      <td><h4>{{ $order->created_at }}</h4></td>
      <td><h4>₹ {{ $order->total }}</h4></td>
      <td>

      @php
        $statusClass = match($order->status){
          'Pending' => 'text-bg-secondary',
          'processing' => 'text-bg-warning',
          'On the way' => 'text-bg-info',
          'delivered' => 'text-bg-success',
        }
        @endphp
       <span class="badge rounded-pill {{$statusClass}}">{{ $order->status }}</span>
      <a href="{{url('admin/order-detail/' .$order->order_id)}}" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>
        </td>
    </tr>

     <!--<tr>
      <th scope="row"><h4>002</h4></th>
      <td><h4>26-12-2025</h4></td>
      <td><h4>₹ 24333.00</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-info">On the way</span>
       <a href="{{url('admin/order-detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>

     <tr>
      <th scope="row"><h4>003</h4></th>
      <td><h4>12-12-2025</h4></td>
      <td><h4>₹ 34677.00</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('admin/order-detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>-->
    @endforeach
  </tbody>

                                    </table>
                                    
                                    </div>
                                    </div>

                           
                           </div>
                        </div>
                </main>

                



@endsection

                