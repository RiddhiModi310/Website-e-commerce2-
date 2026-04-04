@extends('user.layouts.main')

@push('title')

<title>Dashboard - User</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="my-4">Dashboard</h1>
                        
                        <div class="row">
                            <div class="col-xl-6 col-md-6">
                                    <div class="card bg-info text-white mb-4">
                                        <div class="card-body mx-auto">
                                        <img src="{{asset('assets/images/review/user.avif')}}" style="width:150px;">
                                    </div>
                                    <div class="my-3">
                                       <h5 class="text-center text-dark">John Deo</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6">
                                    <div class="card bg-info text-white mb-4" style="height:250px">
                                        <div class="card-body mx-auto my-4">
                                       <h5 class="text-dark">Billing Address</h5>


                                        <h6 class="text-dark">
                                        Reference site about Lorem Ipsum, giving information on its origins.                               
                                        </h6>
                                       

                                        <span class="text-dark"><strong>
                                        Email:</strong> john@gmail.com
                                       </span><br>

                                        <span class="text-dark"><strong>
                                        Phone:</strong> +91 789985674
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
    <tr>
      <th scope="row"><h4>001</h4></th>
      <td><h4>25-12-2025</h4></td>
      <td><h4>₹ 1,40,051</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-warning">Processing</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>

     <tr>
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
    </tr>
    
  </tbody>

                                    </table>
                                    
                                    </div>
                                    </div>

                           
                           </div>
                        </div>
                </main>

                



@endsection

                