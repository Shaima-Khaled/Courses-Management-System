@extends('Main_layout')

@section('title')
    Edit Course
@endsection

@section('content')
    <div class="col-md-12">

        @if (Session::has('error'))
            <div class="alert alert-error" role="alert" style="background-color:red">
                {{ Session::get('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('courses.update', $data['id']) }}"
            style="width:80%;margin:0 auto;background-color:white">
            @csrf
            <div class="card-body">
                
                <div class="form-group">
                    <label for="name">Course Name</label>
                    <input autofocus type="text" name="name" class="form-control" id="name"
                        value="{{ old('name', $data['name']) }}"
                        oninput="this.value=this.value.replace(/[^A-Za-z0-9\u0600-\u06FF\s+#.-]/g,'');">
                    @error('name')
                        <span style="color:red">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Activation Status</label>
                    <select name="active" id="active" class="form-control">
                        <option value="">Select state</option>
                        <option value="1" @if (old('active', $data['active']) == 1) selected @endif> Activated</option>
                        <option value="0" @if (old('active', $data['active']) == 0) selected @endif>Disabled</option>
                    </select>

                    @error('name')
                        <span style="color:red">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-group" style="text-align:center">
                    <button type="submit" class="btn btn-primary">Update Course</button>
                </div>
            </div>





        </form>
    </div>
@endsection
