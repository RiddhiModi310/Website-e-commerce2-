@extends('user.layouts.main')

@push('title')

<title>Order History</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        
                        
                       
                           <div class="row my-5">
                                <div class="col-xl-12 col-md-12">
                                    <div class="d-flex mt-3">
                                        <h2>
                                            Order History
                                        </h2>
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
      <td><h4>₹ 1,40,051(5 Products)</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-warning">Processing</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>

     <tr>
      <th scope="row"><h4>002</h4></th>
      <td><h4>26-12-2025</h4></td>
      <td><h4>₹ 24333.00(6 Products)</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-info">On the way</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>

     <tr>
      <th scope="row"><h4>003</h4></th>
      <td><h4>12-12-2025</h4></td>
      <td><h4>₹ 34677.00(2 Products)</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>
    

    <tr>
      <th scope="row"><h4>004</h4></th>
      <td><h4>15-12-2025</h4></td>
      <td><h4>₹ 40000.00(10 Products)</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>
    


    <tr>
      <th scope="row"><h4>005</h4></th>
      <td><h4>13-13-2026</h4></td>
      <td><h4>₹ 56444.00(12 Products)</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>
    


    <tr>
      <th scope="row"><h4>006</h4></th>
      <td><h4>1-12-2025</h4></td>
      <td><h4>₹ 10000.00(6 Products)</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>
    


    <tr>
      <th scope="row"><h4>007</h4></th>
      <td><h4>5-12-2025</h4></td>
      <td><h4>₹ 50000.00(8 Products)</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>
    


    <tr>
      <th scope="row"><h4>008</h4></th>
      <td><h4>5-12-2025</h4></td>
      <td><h4>₹ 67666.00(5 Products)</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>
    


    <tr>
      <th scope="row"><h4>009</h4></th>
      <td><h4>10-12-2025</h4></td>
      <td><h4>₹ 12009.00(13 Products)</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>

    <tr>
      <th scope="row"><h4>010</h4></th>
      <td><h4>9-12-2025</h4></td>
      <td><h4>₹ 13567.00(0 Products)</h4></td>
      <td>
       <span class="badge rounded-pill text-bg-success">Delivered</span>
       <a href="{{url('detail')}}" class="text-decoration-none" class="mx-2">View details</a>
      </td>
    </tr>
    
     <tr>
      <th scope="row"><h4>011</h4></th>
      <td><h4>8-12-2025</h4></td>
      <td><h4>₹ 21000.00(2 Products)</h4></td>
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

                