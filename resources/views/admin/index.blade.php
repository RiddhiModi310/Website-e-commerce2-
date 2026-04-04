@extends('admin.includes.main')

@push('title')

<title>Dashboard - Admin</title>

@endpush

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
                                       <h2 class="text-center text-dark">25</h2>
                                      
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-3">
                                    <div class="card bg-warning text-white mb-4">
                                        <div class="card-body mx-auto mt-4">
                                       <h5 class="text-dark">Total Commssion</h5>
                                    </div>
                                    <div class="mb-4">
                                       <h2 class="text-center text-dark">50%</h2>
                                    </div>
                                </div>
                            </div>

                             <div class="col-xl-3 col-md-3">
                                    <div class="card bg-danger text-white mb-4">
                                        <div class="card-body mx-auto mt-4">
                                       <h5 class="text-dark">Total orders</h5>
                                    </div>
                                    <div class="mb-4">
                                       <h2 class="text-center text-dark">3</h2>
                                    </div>
                                </div>
                            </div>

                             <div class="col-xl-3 col-md-3">
                                    <div class="card bg-info text-white mb-4">
                                        <div class="card-body mx-auto mt-4">
                                       <h5 class="text-dark">Total Vendors</h5>
                                    </div>
                                    <div class="mb-4">
                                       <h2 class="text-center text-dark">50</h2>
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
    <tr>
      <th scope="row"><h4>001</h4></th>
      <td><h4>25-12-2025</h4>></td>
      <td><h4>₹ 1,40,051</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-warning">Processing</span>
       <a href="{{url('admin/order-detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>

     <tr>
      <th scope="row"><h4>002</h4></th>
      <td><h4>26-12-2025</h4>></td>
      <td><h4>₹ 24333.00</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-info">On the way</span>
       <a href="{{url('admin/order-detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>

     <tr>
      <th scope="row"><h4>003</h4></th>
      <td><h4>12-12-2025</h4>></td>
      <td><h4>₹ 34677.00</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('admin/order-detail')}}" class="text-decoration-none" class="mx-2">View details</a>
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

                