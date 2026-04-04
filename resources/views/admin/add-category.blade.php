@extends('admin.includes.main')

@push('title')

<title>Add Category</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                       
                             <div class="card p-4 mt-5">
                       
                            

                        <div class="row">
                            <div class="col-xl-8 col-md-8">

                             @session('msg')
                                 <div class="alert alert-success">{{session('msg')}}</div>
                                     
                                @endsession
                                <h2>Add Category</h2>

                               <!-- @session('msg')
                                 <div class="alert alert-success">{{session('msg')}}</div>
                                     
                                @endsession-->
                                   

   <div class="row mt-3">
     
    <div class="col-lg-12">
        <form method="POST" action="{{ url('admin/add-category') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label"><h4>Parent Category:</h4></label>
               <select class="form-select" name="p_c_id" >
                <option value="0"> Select parent Category</option>
                @foreach ($category as $cat)


                
                <option value="{{$cat->c_id}}"> {{ $cat->c_name }} </option>
                 @endforeach
                
                
                
                </select>
            </div>

             <div class="mb-3">
                <label class="form-label"><h4>Category Name:</h4></label>
                <input type="text" name="c_name" class="form-control" placeholder="Electronics">

                @error("c_name")
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>


            <div class="mb-3">
                <label class="form-label"><h4>Commission (%):</h4></label> 
                <input type="text" name="c_commision" class="form-control" placeholder="20%">

                @error("c_commision")
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-3">
                <button class="btn btn-primary" type="submit">Add Category</button>
            </div>

        </form>
    </div>
</div>
                                </div>
                            

</div>
</div>
                </main>

                



@endsection

                 
