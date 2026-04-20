@extends('Main_layout')

@section('title')
    Edit cousre
@endsection

@section('content')
    <div class="col-md-12">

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

        <div class="card-body" style=  "background-color:white;padding:15px">
            <table id="example2" class="table table-bordered table-hover">
                <tr>
                    <td> Name Course</td>
                    <td> {{ $data['course_name'] }} </td>
                </tr>

                <tr>
                    <td> Price</td>
                    <td> {{ $data['price'] * 1 }} </td>
                </tr>
                <tr>
                    <td> Start Date</td>
                    <td> {{ $data['start_date'] }} </td>
                </tr>
                <tr>
                    <td> End Date</td>
                    <td> {{ $data['end_date'] }} </td>
                </tr>
                <tr>
                    <td> Notes</td>
                    <td> {{ $data['notes'] }} </td>
                </tr>
                <tr>
                    <td> Number of students registered for the course</td>
                    <td> {{ $data['StudentCounter'] * 1 }} </td>
                </tr>

                <tr>

                    <td colspan="2">
                        <a href="{{ route('training_courses.AddStudentToTrainingCourses', $data['id']) }}" class="button"
                            style="background-color:green; color:white; padding:10px;margin:2px">Add Student Of Course</a>
                    </td>
                </tr>

            </table>


            @if (
                @isset($training_courses_enrolments) and
                    !@empty($training_courses_enrolments) and
                    count($training_courses_enrolments) > 0)
                <table id="example2" class="table table-bordered table-hover">
                    <thead>
                        <tr>

                            <th> Name Student</th>
                            <th>Registration Date </th>
                            <th> Added</th>


                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($training_courses_enrolments as $info)
                            <tr>
                                <td>{{ $info->student_name }}</td>
                                <td> {{ $info->enrolments_date }}</td>

                                <td>{{ $info->created_at }}</td>

                                <td style="width:15%; vertical-align: middle;">
                                    <a href="{{ route('certificate.download', $info->id) }}"
                                        class="btn btn-sm btn-info btn-block" target="_blank"
                                        style="display: block; width: 100%; margin-bottom: 5px; color: white;">
                                        <i class="fas fa-certificate"></i> Certificate
                                    </a>

                                    <a href="{{ route('training_courses.DeleteStudentFromTrainingCourses', $info->id) }}"
                                        class="btn btn-sm btn-danger btn-block" style="display: block; width: 100%;">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif


        </div>



    </div>
@endsection
