@extends('user.layouts.main')

@push('title')

<title>Dashboard - User</title>

@endpush

@php
            $user = auth()->user();
            $billing = null;
            if($user && $user->is_login){
            $billing = \App\Models\Billing::where('user_id', $user->getKey())->first();
            $orders = \App\Models\Order::where('user_id', $user->getKey())->get();
            }

@endphp

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="my-4">Dashboard</h1>

                        
                        
                        <div class="row">
                            <!--<div class="col-xl-6 col-md-6">
                                    <div class="card bg-info text-white mb-4">
                                        <div class="card-body mx-auto">
                                        <img src="{{asset('assets/images/review/user.avif')}}" style="width:150px;">
                                    </div>
                                    <div class="my-3">
                                       <h5 class="text-center text-dark">John Deo</h5>
                                    </div>
                                </div>
                            </div>-->

                            <div class="col-xl-6 col-md-6">
                    <div class="card bg-info text-white mb-4">
                        <div class="card-body mx-auto">
                            <img src="{{asset('assets/images/review/user.avif')}}" style="width:150px;">
                        </div>
                        <div class="my-3">
                            {{-- ✅ Show real user name --}}
                                <h5 class="text-center text-dark">{{ $billing?->fullname ?? 'No Name' }}</h5>
                            </div>
                        </div>
                    </div>

                            <div class="col-xl-6 col-md-6">
                                    <div class="card bg-info text-white mb-4" style="height:250px">
                                        <div class="card-body mx-auto my-4">
                                            <h5 class="text-dark">Billing Address :</h5>
                                       <h5 class="text-dark">{{ $billing?->address ?? 'No Address' }}</h5>


                                      
                                       

                                        <span class="text-dark"><strong>Email:</strong> {{ $billing?->email ?? 'No Email' }}
                                       </span><br>

                                        <span class="text-dark"><strong>Phone:</strong> {{ $user->phone ?? 'No Phone' }}
                                       </span>
                                        <br>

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
                                        <a href="{{url('order-history')}}" class="text-decoration-none btn btn-dark">View All</a>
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
    @foreach ( $orders as $order)
    <tr>
      <th scope="row"><h4>{{ $order->order_no }}</h4></th>
      <td><h4>{{ $order->created_at->format('d-m-y') }}</h4></td>
      <td><h4>₹ {{ $order->total }}</h4></td>
      <td>
        @php
            $statusClass = match($order->status){
                'Pending' => 'text-bg-secondary',
                'Processing' => 'text-bg-warning',
                'On the way' => 'text-bg-info',
                'delivered' => 'text-bg-success',
            }
        @endphp
       <span class="badge rounded-pill {{  $statusClass }}">{{ $order->status }}</span>
     <a href="{{ route('user.detail', $order->order_id) }}" class="text-decoration-none mx-2">
    View Details
      </td>
    </tr>

    @endforeach

     <!--<tr>
      <th scope="row"><h4>002</h4></th>
      <td><h4>26-12-2025</h4></td>
      <td><h4>₹ 24333.00</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-info">On the way</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>

     <tr>
      <th scope="row"><h4>003</h4></th>
      <td><h4>12-12-2025</h4></td>
      <td><h4>₹ 34677.00</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>-->
    



  </tbody>

                                    </table>
                                    
                                    </div>
                                    </div>

                           
                           </div>
                        </div>
                </main>

                



@endsection

                