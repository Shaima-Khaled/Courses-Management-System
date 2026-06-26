@extends('Main_layout')

@section('title')
    Add Student
@endsection

@section('content')
    <div class="col-md-12">

        @if (Session::has('error'))
            <div class="alert alert-error" role="alert" style="background-color:red">
                {{ Session::get('error') }}
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data" action="{{ route('students.store') }}"
            style="width:80%;margin:0 auto;background-color:white">
            @csrf
            <div class="card-body">

                <div class="form-group">
                    <label for="name">Student Name</label>
                    <input autofocus type="text" name="name" class="form-control" id="name"
                        value="{{ old('name') }}"
                        oninput="this.value=this.value.replace(/[^A-Za-z\u0600-\u06FF\s]/g,'');">
                    @error('name')
                        <span style="color:red">{{ $message }}</span>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}">

                    @error('email')
                        <span style="color:red">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" class="form-control" id="password">

                    @error('password')
                        <span style="color:red">{{ $message }}</span>
                    @enderror
                </div>



                <div class="form-group">

                    <label>Student Country</label>
                    <select name="country_id" id="country_id" class="form-control">
                        <option value="">Select Country</option>
                        @if (!@empty($countries))
                            @foreach ($countries as $info)
                                <option value="{{ $info->id }}">{{ $info->name }}</option>
                            @endforeach
                        @endif
                    </select>

                    @error('country_id')
                        <span style="color:red">{{ $message }}</span>
                    @enderror


                </div>


                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="address" name="address" class="form-control" id="address" value="{{ old('address') }}">
                </div>


                <div class="form-group">
                    <label for="nationalID">NationalID</label>
                    <input type="number" name="nationalID" class="form-control" id="nationalID"
                        value="{{ old('nationalID') }}">
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="number" name="phone" class="form-control" id="phone" value="{{ old('phone') }}">
                </div>




                <div class="form-group">
                    <label for="notes">Notes</label>
                    <input type="notes" name="notes" class="form-control" id="notes" value="{{ old('notes') }}">
                </div>

                <div class="form-group">
                    <label>Activation Status</label>
                    <select name="active" id="active" class="form-control">
                        <option value="">Select state</option>
                        <option value="1" @if (old('active') == 1) selected @endif> Activated</option>
                        <option value="0" @if (old('active') == 0 and old('active') != '') selected @endif>Disabled</option>
                    </select>

                    @error('active')
                        <span style="color:red">{{ $message }}</span>
                    @enderror

                </div>

                <div class="form-group">
                    <label for="address">Image</label>
                    <input type="file" name="photo" class="form-control" id="photo">
                </div>


                <div class="form-group" style="text-align:center">
                    <button type="submit" class="btn btn-primary">Add Student</button>
                </div>
            </div>

        </form>
    </div>
@endsection
