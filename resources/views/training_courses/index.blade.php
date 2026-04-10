@extends('Main_layout')

@section('title')
    Courses
@endsection

@section('content')



    <div class="col-12" style=  "background-color:white;padding:15px">
        <div class="card ">
            <div class="card-header">
                <h3 class="card-title"style="text-align:center;float:none">Courses Data
                    <a class="btn btn-sm btn-info " href="{{ route('training_courses.create') }}"> Add New</a>
                </h3>

                @if (Session::has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ Session::get('success') }}
                    </div>
                @endif



                @if (Session::has('error'))
                    <div class="alert alert-error" role="alert" style="background-color:rgb(192, 83, 83)">
                        {{ Session::get('error') }}
                    </div>
                @endif
            </div>

            <div class="card-body table-responsive p-0" style="height: 300px;">
                @if (@isset($data) and !@empty($data) and count($data) > 0)
                    <table id="example2" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 200px">Course Name</th>
                                <th> Price</th>
                                <th>First </th>
                                <th>End </th>
                                <th>Notes</th>
                                <th> Added</th>
                                <th>Update</th>
                                <th>Controller </th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($data as $info)
                                <tr>
                                    <td>{{ $info->course_name }}</td>
                                    <td> {{ $info->price*1 }}</td>
                                    <td>{{ $info->start_date }} </td>
                                    <td>{{ $info->end_date }} </td>
                                 
                                    <td>{{ $info->notes }} </td>

                                  
                                    <td>{{ $info->created_at }}</td>
                                    <td>{{ $info->updated_at }}</td>
                                    <td style="width:15%">



                                        <a href="{{ route('training_courses.edit', $info->id) }}" class="button"
                                            style="background-color:green; color:white; padding:10px;margin:2px">Edit</a>
                                        {{-- <a href="{{ route('courses.destroy' ,$info->id) }}" class="button" style="background-color:green; color:white; padding:10px">Edit</a> --}}
                                        <a href="{{ route('training_courses.destroy', $info->id) }}" class="button"
                                            style="background-color:red; color:white; padding:10px;margin:2px">Delete</a><br><br>
                                            <a href="{{ route('training_courses.details', $info->id) }}" class="button"
                                            style="background-color:rgb(79, 85, 156); color:white; padding:10px">Students</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p style='text-align:center; color:brown; margin-top:10px'>Sorry there is no data to display</p>
                @endif
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>


@endsection
