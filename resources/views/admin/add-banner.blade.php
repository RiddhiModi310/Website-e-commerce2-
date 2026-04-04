@extends('admin.includes.main')

@push('title')

<title>Add Baaner</title>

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
                                <h2>Add Website Banner</h2>

                               
                                   

   <div class="row mt-3">
     
    <div class="col-lg-12">
        <form method="POST" action="{{ url('admin/add-banner') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label"><h4>Banner Image: <div class="form-text">* Required Size (1900x650) Pixel</div></h4></label>
                <input type="file" name="banner" class="form-control">

                @error("banner")
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label"><h4>Alt Text:</h4></label> 
                <input type="text" name="alt" class="form-control" placeholder="furniture banner">

                @error("alt")
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-3">
                <button class="btn btn-primary" type="submit">Add Banner</button>
            </div>

        </form>
    </div>
</div>
                                </div>
                            

</div>
</div>
                </main>

                



@endsection

                 
