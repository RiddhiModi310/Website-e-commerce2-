@extends('vendor.includes.main')

@push('title')

<title>Orders</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="row p-4 mt-4">
                                <div class="col-xl-12 col-md-12">
                                    <div class="d-flex mt-3">
                                        <h2>
                                            Orders
                                        </h2>
                                    </div>
                                    <div class="mt-4">
                                        <table id="datatablesSimple">
  <thead>
    <tr>
      <th scope="col"><h4>Order ID</h4></th>
      <th scope="col"><h4>Customer Name</h4></th>
      <th scope="col"><h4>Total</h4></th>
      <th scope="col"><h4>Status</h4></th>
      <th scope="col"><h4>Action</h4></th>
    </tr>
  </thead>
  <tbody>
 
   @forelse ($orders as $order)


    <tr>
      <th scope="row"><h5>{{ $order->order_no }}</h5></th>
      <td><h5>{{ $order->billing?->fullname }}</h5></td>
      <td><h5>₹ {{ $order->total }}</h5></td>
      <td>
        @php
                $statusClass=match($order->status){
                    'Pending' => 'text-bg-secondary',
                    'processing' => 'text-bg-warning',
                    'On the way' => 'text-bg-info',
                    'delivered' => 'text-bg-success',
                    'pending' => 'text-bg-secondary',
                    
                }
        @endphp
       <span class="badge rounded-pill {{$statusClass}}">{{ $order->status }}</span>
       
      </td>
      <td>
      
        @if ($order->status != 'delivered')
       <a href="{{ route('order.processing', $order->order_id)}}" class="btn btn-secondary" title="Processing"><i class="fa-solid fa-arrows-rotate"></i></a>
       <a href="{{ route('order.ontheway', $order->order_id)}}" class="btn btn-primary" title="On the way"><i class="fa-solid fa-truck"></i></a>
       @endif
       <a href="{{ route('order.delivered', $order->order_id)}}" class="btn btn-success" title="Delivered"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail/' .$order->order_id)}}" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>

     
        </td>
    </tr>

    @empty

     <!--<tr>
      <th scope="row"><h5>002</h5></th>
      <td><h5>Smith Johson</h5></td>
      <td><h5>₹ 299990</h5></td>
      <td>
       <span class="badge rounded-pill text-bg-info">Delieverd</span>
       
      </td>
      <td>
       <a href="#" class="btn btn-primary"><i class="fa-solid fa-truck"></i></a>
       <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>
        </td>
    </tr>

    <tr>
      <th scope="row"><h5>003</h5></th>
      <td><h5>Jackson Michel</h5></td>
      <td><h5>₹ 54667</h5></td>
      <td>
       <span class="badge rounded-pill text-bg-warning">Pending</span>
       
      </td>
      <td>
       <a href="#" class="btn btn-primary"><i class="fa-solid fa-truck"></i></a>
       <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>
        </td>
    </tr>

     <tr>
      <th scope="row"><h5>004</h5></th>
      <td><h5>Nash Ledner</h5></td>
      <td><h5>₹ 45332</h5></td>
      <td>
       <span class="badge rounded-pill text-bg-warning">Pending</span>
       
      </td>
      <td>
       <a href="#" class="btn btn-primary"><i class="fa-solid fa-truck"></i></a>
       <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>
        </td>
    </tr>


    <tr>
      <th scope="row"><h5>005</h5></th>
      <td><h5>Emmalee Olson</h5></td>
      <td><h5>₹ 10000</h5></td>
      <td>
       <span class="badge rounded-pill text-bg-info">On the way</span>
       
      </td>
      <td>
       <a href="#" class="btn btn-primary"><i class="fa-solid fa-truck"></i></a>
       <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>
        </td>
    </tr>

    <tr>
      <th scope="row"><h5>005</h5></th>
      <td><h5>Alana Lesch</h5></td>
      <td><h5>₹ 777770</h5></td>
      <td>
       <span class="badge rounded-pill text-bg-warning">Pending</span>
       
      </td>
      <td>
       <a href="#" class="btn btn-primary"><i class="fa-solid fa-truck"></i></a>
       <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>
        </td>
    </tr>

    <tr>
      <th scope="row"><h5>006</h5></th>
      <td><h5>Emiliano Beer</h5></td>
      <td><h5>₹ 18990</h5></td>
      <td>
       <span class="badge rounded-pill text-bg-warning">Pending</span>
       
      </td>
      <td>
       <a href="#" class="btn btn-primary"><i class="fa-solid fa-truck"></i></a>
       <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>
        </td>
    </tr>

    <tr>
      <th scope="row"><h5>007</h5></th>
      <td><h5>Kattie Satterfield</h5></td>
      <td><h5>₹ 899999</h5></td>
      <td>
       <span class="badge rounded-pill text-bg-warning">Pending</span>
       
      </td>
      <td>
       <a href="#" class="btn btn-primary"><i class="fa-solid fa-truck"></i></a>
       <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-warning"><i class="fa-solid fa-eye"></i></a>
        </td>
    </tr>-->

    

      @endforelse

   

    
    
  </tbody>
</table>


                                    </div>
                                    
                                    
                            </div>
                           </div>
                    </div>
                </main>

                



@endsection

                 
