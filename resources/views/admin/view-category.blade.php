@extends('admin.includes.main')

@push('title')

<title>View Category</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="card p-4 mt-5">
                            @session('msg')
                           <div class="alert alert-success"> {{session('msg')}}</div>
                            @endsession
                            <div class="row">
                                <div class="col-xl-12 col-md-12">
                                    <div class="d-flex">
                                        <h3>View Categories</h3>
</div>
<div class="mt-4">
                       <table id="datatablesSimple">
    <thead class="table-light">
        <tr>
           
            <th><h3>Sr. No.</h3></th>
            <th><h3>Parent Category</h3></th>
            <th><h3>Category Name</h3></th>
            <th><h3>Commision (%)</h3></th>
            <th><h3>Action</h3></th>
             
            
        </tr>
    </thead>
    
    <tbody>

    @foreach($category as $cat)

        <!-- ROW 1 -->
        <tr>
            

            <td><h5>
                {{ $cat->c_id }}
            </td></h5>
            <td><h5>
               @if( $cat->parentCategory )
               
               {{ $cat->parentCategory->c_name }}
               @else{{ '-' }}

               @endif
            </td></h5>
            <td><h5>
               {{ $cat->c_name }}
            </td></h5>
            <td><h5>
               {{ $cat->c_commision }}
            </td></h5>


           
            <td><h5>
                <a href="{{url('admin/edit-category',$cat->c_id)}}" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i></a>

                <form method="POST" action="{{url('admin/delete-category', $cat->c_id)}}" class="d-inline">

                    @csrf

                    @method('DELETE')
                <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i></button>

                </form>
            </h5></td>
           
            
        </tr>


        @endforeach

       
    
</tbody>

</table>

                    
                  </div>
                       
</div>
</div>
</div>
</div>
                       
                </main>

                



@endsection

                 
