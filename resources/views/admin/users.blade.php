@extends('admin.includes.main')

@push('title')

<title>Users</title>

@endpush

@php
    $users = \App\Models\User::with('billing')->get();

@endphp



@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="row p-4 mt-4">
                                <div class="col-xl-12 col-md-12">
                                    <div class="d-flex mt-3">
                                        <h2>
                                            Users
                                        </h2>
                                    </div>
                                    <div class="mt-4">
                                        <table id="datatablesSimple">
  <thead>
    <tr>
      
      <th scope="col"><h4>Sr. No</h4></th>
      <th scope="col"><h4>Customer Name</h4></th>
      <th scope="col"><h4>Phone No.</h4></th>
      <th scope="col"><h4>Email</h4></th>
      <th scope="col"><h4>Address</h4></th>
      <!--<th scope="col"><h4>Status</h4></th>
      <th scope="col"><h4>Action</h4></th>-->
    </tr>
  </thead>
  <tbody>

  @foreach($users as $user)
    <tr>
       <td><h5>{{ $user->user_id }}</h5></td>
      <td><h5>{{ $user->billing->fullname ?? '-'}}</h5></td>
      <td><h5>+91 {{ $user->phone }}</h5></td>
       <td><h5>{{ $user->billing->email ?? '-'}}</h5></td>
        <td><h5>{{ $user->billing->address ?? '-'}}</h5></td>
        <!--<td><h5>
          <span class="badge text-bg-success">Unblock</span>
        </h5></td>

     
      <td>
      
       <a href="#" class="btn btn-success"><i class="fa-solid fa-shield"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-danger"><i class="fa-solid fa-ban"></i></a>
        </td>-->
    </tr>

    <!--<tr>

       <td><h5>2</h5></td>
      <td><h5>Michael Smith</h5></td>
      <td><h5>+91 6755893645</h5></td>
       <td><h5>test.email789@gmail.com</h5></td>
        <td><h5>123 Maple Street, Apt 4B, New York, NY 10001, USA</h5></td>
        <td><h5>
          <span class="badge text-bg-danger">Block</span>
        </h5></td>

     
      <td>
      
       <a href="#" class="btn btn-danger"><i class="fa-solid fa-ban"></i></a>
        </td>
    </tr>


     <tr>

       <td><h5>3</h5></td>
      <td><h5>David Miller</h5></td>
      <td><h5>+91 7688549023</h5></td>
       <td><h5>david.miller@example.com</h5></td>
        <td><h5>18 Sunrise Avenue</h5></td>
        <td><h5>
          <span class="badge text-bg-success">Unblock</span>
        </h5></td>

     
      <td>
    
      <a href="#" class="btn btn-success"><i class="fa-solid fa-shield"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-danger"><i class="fa-solid fa-ban"></i></a>
        </td>
    </tr>

    <tr>

       <td><h5>4</h5></td>
      <td><h5>Sarah Wilson</h5></td>
      <td><h5>+64 5647798981</h5></td>
       <td><h5>	sarah@gmail.com</h5></td>
        <td><h5>55 Lake View Road</h5></td>
        <td><h5>
          <span class="badge text-bg-success">Unblock</span>
        </h5></td>

     
      <td>
      <a href="#" class="btn btn-success"><i class="fa-solid fa-shield"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-danger"><i class="fa-solid fa-ban"></i></a>
        </td>
    </tr>

    <tr>

       <td><h5>5</h5></td>
      <td><h5>Daniel Anderson</h5></td>
      <td><h5>+64 5644433245</h5></td>
       <td><h5>daniel.anderson@yahoo.com</h5></td>
        <td><h5>230 Pine Street</h5></td>
        <td><h5>
          <span class="badge text-bg-danger">Block</span>
        </h5></td>

     
      <td>
      
      
      <a href="#" class="btn btn-danger"><i class="fa-solid fa-ban"></i></a>
        </td>
        </td>
    </tr>

    <tr>

       <td><h5>6</h5></td>
      <td><h5>Olivia Thomas</h5></td>
      <td><h5>+64 6667778890</h5></td>
       <td><h5>olivia.thomas@gmail.com</h5></td>
        <td><h5>72 Baker Street</h5></td>
        <td><h5>
          <span class="badge text-bg-success">Unblock</span>
        </h5></td>

     
      <td>
      
        
        <a href="#" class="btn btn-success"><i class="fa-solid fa-shield"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-danger"><i class="fa-solid fa-ban"></i></a>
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

                 
