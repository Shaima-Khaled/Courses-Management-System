@extends('Main_layout')

@section('title')
    Add Student of Course
@endsection

@section('content')
    <div class="col-md-12">

        @if (Session::has('error'))
            <div class="alert alert-error" role="alert" style="background-color:red">
                {{ Session::get('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('training_courses.DOAddStudentToTrainingCourses',$data['id']) }}"
            style="width:80%;margin:0 auto;background-color:white">
            @csrf
            <div class="card-body">

                <div class="form-group">

                    <label> Data Students</label>
                    <select name="StudentID" id="StudentID" class="form-control">
                        <option value="">Select Student</option>
                        @if (!@empty($Students))
                            @foreach ($Students as $info)
                                <option value="{{ $info->id }}" @if (old('StudentID ' == $info->id)) selected @endif>
                                    {{ $info->name }}</option>
                            @endforeach
                        @endif
                    </select>

                    @error('StudentID')
                        <span style="color:red">{{ $message }}</span>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="enrolments_date">Data of registration for the course</label>
                        <input type="date" name="enrolments_date" value="@php
                            echo date("Y-m-d");
                        @endphp" class="form-control" id="enrolments_date"
                            value="{{ old('enrolments_date') }}">
                        @error('enrolments_date')
                            <span style="color:red">{{ $message }}</span>
                        @enderror
                </div>                
                

                <div class="form-group" style="text-align:center">
                    <button type="submit" class="btn btn-primary">Add Student of Course</button>
                    <a href="{{ route('training_courses.details', $data['id']) }}" class="button"
                            style="background-color:rgb(169, 73, 41); color:white; padding:10px;margin:2px">  Cancel </a>
                </div>
            </div>


        </form>
    </div>
@endsection
