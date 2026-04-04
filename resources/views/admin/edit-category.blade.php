@extends('admin.includes.main')

@push('title')

<title>Edit Category</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                       
                             <div class="card p-4 mt-5">
                       

                        <div class="row">
                            <div class="col-xl-8 col-md-8">
                                <h2>Edit Category</h2>
                                
                                <div class="row mt-3">
                                <form method="POST" action="{{url('admin/edit-category',$category->c_id)}}">
                                    @csrf
                                    @method('PUT')

                                                    <div class="mb-3">
                                <label class="form-label"><h4>Parent Category:</h4></label>
                            <select class="form-select" name="p_c_id" >
                                <option value="0"> Select parent Category</option>

                                    @foreach( $p_category as $cat)
                                        <option @if($cat->c_id ==$category->p_c_id)
                                          selected 
                                        @endif value="{{$cat->c_id}}">{{$cat->c_name}}</option>
                                    @endforeach

                                
                                
                                
                                
                                
                                
                                </select>
                            </div>

                                    <div class="col-lg-12 my-4">
                                        <label class="form-label"><h4>Category Name:</h4></label>
                                         <input type="text" name="c_name" class="form-control"  value="{{ $category->c_name}}">


                                        
                                    
                                    
                                        </div>

                                    <div class="row">
                                    <div class="col-lg-12 my-4">
                                        <label class="form-label"><h4>Commision (%):</h4></label>
                                         <input type="text" name="c_commision" class="form-control"  value="{{ $category->c_commision}}">
                                        
                                       
                                    </div>

                                    
                                    <div class="col-lg-3">
                                        <button class="btn btn-primary mt-4" type="submit"><h5>Edit Category</h5></button>
                                    </div>
                                    </form>



                                </div>

                            </div>
                           

                </main>

                



@endsection

                 
