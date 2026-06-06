@extends('Main_layout')

@section('title')
Courses
@endsection

@section('content')

<div class="col-12" style="background-color:white;padding:15px">

    <div class="card">

        <div class="card-header">

            <h3 class="card-title" style="text-align:center;float:none">

                Courses Data

                @if(Auth::user()->role == 'admin')
                    <a class="btn btn-sm btn-info"
                       href="{{ route('training_courses.create') }}">
                        Add New
                    </a>
                @endif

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
                            <th>Price</th>
                            <th>First</th>
                            <th>End</th>
                            <th>Notes</th>
                            <th>Added</th>
                            <th>Update</th>
                            <th>Controller</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($data as $info)

                            <tr>

                                <td>{{ $info->course_name }}</td>

                                <td>{{ $info->price * 1 }}</td>

                                <td>{{ $info->start_date }}</td>

                                <td>{{ $info->end_date }}</td>

                                <td>{{ $info->notes }}</td>

                                <td>{{ $info->created_at }}</td>

                                <td>{{ $info->updated_at }}</td>

                                <td style="width:15%; vertical-align: middle;">

                                    <a href="{{ route('training_courses.details', $info->id) }}"
                                       class="btn btn-sm btn-primary btn-block"
                                       style="display:block;width:100%;margin-bottom:4px;color:white;background-color:rgb(79,85,156);">
                                        <i class="fas fa-users"></i>
                                        Students
                                    </a>

                                    @if(Auth::user()->role == 'admin')

                                        <a href="{{ route('training_courses.edit', $info->id) }}"
                                           class="btn btn-sm btn-success btn-block"
                                           style="display:block;width:100%;margin-bottom:4px;color:white;">
                                            <i class="fas fa-edit"></i>
                                            Edit
                                        </a>

                                        <a href="{{ route('training_courses.destroy', $info->id) }}"
                                           class="btn btn-sm btn-danger btn-block"
                                           style="display:block;width:100%;"
                                           onclick="return confirm('Are you sure?')">
                                            <i class="fas fa-trash"></i>
                                            Delete
                                        </a>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <p style="text-align:center;color:brown;margin-top:10px">
                    Sorry there is no data to display
                </p>

            @endif

        </div>

    </div>

</div>

@endsection