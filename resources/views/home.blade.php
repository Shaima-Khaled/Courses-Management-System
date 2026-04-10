@extends('Main_layout')
@section('title')
Main
@endsection

@section('breadcrumb')
<div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Main</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('home') }}">Main</a></li>
              <li class="breadcrumb-item active">View</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    @endsection
@section('content')
<div style=" background-size: cover;height:600px; width:95%; margin:0 auto; background-image:url('{{ asset("admin/dist/img/photo2.png") }}');"></div>
@endsection


