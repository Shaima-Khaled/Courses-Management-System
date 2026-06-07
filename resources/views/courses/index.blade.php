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

                    @if (Auth::user()->role == 'admin')
                        <a class="btn btn-sm btn-info" href="{{ route('courses.create') }}">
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
                                <th>Course Name</th>
                                <th>Activation Status</th>
                                <th>Added Date</th>
                                <th>Update Date</th>

                                @if (Auth::user()->role == 'admin')
                                    <th>Controller</th>
                                @endif

                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($data as $info)
                                <tr>

                                    <td>{{ $info->name }}</td>

                                    <td>
                                        @if ($info->active == 1)
                                            Active
                                        @else
                                            No active
                                        @endif
                                    </td>

                                    <td>{{ $info->created_at }}</td>
                                    <td>{{ $info->updated_at }}</td>

                                    @if (Auth::user()->role == 'admin')
                                        <td style="width:15%; vertical-align: middle;">

                                            <a href="{{ route('courses.edit', $info->id) }}"
                                                class="btn btn-sm btn-success btn-block"
                                                style="display:block;width:100%;margin-bottom:5px;color:white;">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>

                                            <a href="{{ route('courses.destroy', $info->id) }}"
                                                class="btn btn-sm btn-danger btn-block" style="display:block;width:100%;"
                                                onclick="return confirm('Are you sure you want to delete this course?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>

                                        </td>
                                    @endif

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
