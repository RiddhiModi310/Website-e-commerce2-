@extends('admin.includes.main')

@push('title')

<title>Vendors</title>

@endpush


@php
   $vendors = App\Models\Vendor::all();
@endphp

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="row p-4 mt-4">
                                <div class="col-xl-12 col-md-12">
                                    <div class="d-flex mt-3">
                                        <h2>
                                            Vendors
                                        </h2>
                                    </div>
                                    <div class="mt-4">
                                        <table id="datatablesSimple">
  <thead>
    <tr>
      
      <th scope="col"><h4>Sr. No</h4></th>
      <th scope="col"><h4>Vendor Name</h4></th>
      <th scope="col"><h4>Phone No.</h4></th>
      <th scope="col"><h4>Email</h4></th>
      <th scope="col"><h4>Address</h4></th>
      <th scope="col"><h4>Status</h4></th>
      <th scope="col"><h4>Action</h4></th>
    </tr>
  </thead>
  <tbody>
    @foreach($vendors as $vendor)
    <tr>

       <td><h5>{{ $vendor->v_id }}</h5></td>
      <td><h5>{{ $vendor->full_name }}</h5></td>
      <td><h5>+91 {{ $vendor->phone }}</h5></td>
       <td><h5></h5>{{ $vendor->email }}</td>
        <td><h5>{{ $vendor->address }}</h5></td>
        <td>

          @php 
            $statusClass = match($vendor->status){
              'unverified' => 'text-bg-danger',
              'verified' => 'text-bg-success',
            }

          @endphp
          <h5><span class="badge {{$statusClass}}">{{ $vendor->status }}</span></h5>
        </td>

     
      <td>
      
       <a href="{{ route('vendor.verify', $vendor->v_id) }}" class="btn btn-success" title="Verify"><i class="fa-solid fa-check"></i></a>
       <a href="{{ route('vendor.unverify', $vendor->v_id) }}" class="btn btn-danger" title="Unverify"><i class="fa-solid fa-xmark"></i></a>
        </td>
    </tr>

    <!--<tr>

       <td><h5>2</h5></td>
      <td><h5>Rohan Patel</h5></td>
      <td><h5>+91 9823456710</h5></td>
       <td><h5>rohan.patel12@gmail.com</h5></td>
        <td><h5>145 Navrangpura Street, Ahmedabad, India</h5></td>
        <td><h5>
          <span class="badge text-bg-danger">inactive</span>
        </h5></td>

     
      <td>
      
       <a href="{{url('vendor/order-detail')}}" class="btn btn-danger"><i class="fa-solid fa-xmark"></i></a>
        </td>
    </tr>


     <tr>

       <td><h5>3</h5></td>
      <td><h5>Neha Kapoor</h5></td>
      <td><h5>+91 9812345678</h5></td>
       <td><h5>Strawsberry113@yahho.com</h5></td>
        <td><h5>78 MG Road, Bengaluru, India</h5></td>
        <td><h5>
          <span class="badge text-bg-success">Active</span>
        </h5></td>

     
      <td>
    
      <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-danger"><i class="fa-solid fa-xmark"></i></a>
        </td>
    </tr>

    <tr>

       <td><h5>4</h5></td>
      <td><h5>Priya Mehta</h5></td>
      <td><h5>+64 9898765432</h5></td>
       <td><h5>	priya@gmail.com</h5></td>
        <td><h5>23 Satellite Road, Ahmedabad, India</h5></td>
        <td><h5>
          <span class="badge text-bg-success">Active</span>
        </h5></td>

     
      <td>
      <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-danger"><i class="fa-solid fa-xmark"></i></a>
        </td>
    </tr>

    <tr>

       <td><h5>5</h5></td>
      <td><h5>Karan Shah</h5></td>
      <td><h5>+64 9871234567</h5></td>
       <td><h5>Shah.Ghoston@yahoo.com</h5></td>
        <td><h5>67 Linking Road, Mumbai, India</h5></td>
        <td><h5>
          <span class="badge text-bg-danger">Inactive</span>
        </h5></td>

     
      <td>
      
      
       <a href="{{url('vendor/order-detail')}}" class="btn btn-danger"><i class="fa-solid fa-xmark"></i></a>
        </td>
    </tr>

    <tr>

       <td><h5>6</h5></td>
      <td><h5>Rahul Desai</h5></td>
      <td><h5>+64 9845612378</h5></td>
       <td><h5>Rahul.lonely@gmail.com</h5></td>
        <td><h5>54 CG Road, Ahmedabad, India</h5></td>
        <td><h5>
          <span class="badge text-bg-success">Active</span>
        </h5></td>

     
      <td>
      
        <a href="#" class="btn btn-success"><i class="fa-solid fa-check"></i></a>
       <a href="{{url('vendor/order-detail')}}" class="btn btn-danger"><i class="fa-solid fa-xmark"></i></a>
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

                 
