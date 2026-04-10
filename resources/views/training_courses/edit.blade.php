@extends('Main_layout')

@section('title')
    Edit cousre 
@endsection

@section('content')
    <div class="col-md-12">

        @if (Session::has('error'))
            <div class="alert alert-error" role="alert" style="background-color:red">
                {{ Session::get('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('training_courses.update',$data['id']) }}"
            style="width:80%;margin:0 auto;background-color:white">
            @csrf
            <div class="card-body">



                <div class="form-group">

                    <label>Custom Course</label>
                    <select name="courseID" id="courseID" class="form-control">
                        <option value="">Select Course</option>
                        @if (!@empty($Courses))
                            @foreach ($Courses as $info)
                                <option value="{{ $info->id }}" @if (old('courseID', $data['courseID'] == $info->id)) selected @endif>
                                    {{ $info->name }}</option>
                            @endforeach
                        @endif
                    </select>

                    @error('courseID')
                        <span style="color:red">{{ $message }}</span>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="price">Price Course</label>
                    <input type="price" name="price" class="form-control"
                        oninput="this.value=this.value.replace(/[^0-9.]/g,'');" id="price" value="{{ old('price',$data['price']*1) }}">
                    @error('price')
                        <span style="color:red">{{ $message }}</span>
                    @enderror

                </div>


                <div class="form-group">
                    <label for="start_date">Course start date/label>
                        <input type="date" name="start_date" class="form-control" id="start_date"
                            value="{{ old('start_date',$data['start_date']) }}">
                        @error('start_date')
                            <span style="color:red">{{ $message }}</span>
                        @enderror
                </div>

                <div class="form-group">
                    <label for="end_date">Course end date/label>
                        <input type="date" name="end_date" class="form-control" id="end_date"
                            value="{{ old('end_date',$data['end_date']) }}">
                        @error('end_date')
                            <span style="color:red">{{ $message }}</span>
                        @enderror
                </div>

                <div class="form-group">
                    <label for="notes">Notes</label>
                    <input type="notes" name="notes" class="form-control" id="notes" value="{{ old('notes',$data['notes']) }}">

                    @error('notes')
                        <span style="color:red">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group" style="text-align:center">
                    <button type="submit" class="btn btn-primary">Edit Course</button>
                </div>
            </div>


        </form>
    </div>
@endsection
