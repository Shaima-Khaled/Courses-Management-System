@extends('Main_layout')

@section('title')
Contact Us
@endsection

@section('content')

<div class="col-md-12">

    <div class="card shadow-lg border-0">

        <div class="card-body text-center p-5">

            <h1 class="mb-3">
                <i class="fas fa-headset text-primary"></i>
                Contact Us
            </h1>

            <p class="text-muted">
                We are always ready to answer your questions and help you with courses, registrations and certificates.
            </p>

            <hr>

            <div class="row mt-4">

                <div class="col-md-3 mb-4">
                    <div class="card border-left-primary shadow h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-phone fa-3x text-primary mb-3"></i>
                            <h5>Phone</h5>
                            <p>+967 777777777</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card border-left-success shadow h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-envelope fa-3x text-success mb-3"></i>
                            <h5>Email</h5>
                            <p>info@courses.com</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card border-left-warning shadow h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-map-marker-alt fa-3x text-warning mb-3"></i>
                            <h5>Address</h5>
                            <p>Taiz - Yemen</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card border-left-danger shadow h-100 py-3">
                        <div class="card-body text-center">
                            <i class="fas fa-clock fa-3x text-danger mb-3"></i>
                            <h5>Working Hours</h5>
                            <p>24 hours</p>
                        </div>
                    </div>
                </div>

            </div>

            <div class="alert alert-info mt-4">
                <i class="fas fa-info-circle"></i>
                For any inquiries about courses, registration, certificates, or technical support, please contact us through the information above.
            </div>

        </div>

    </div>

</div>

@endsection