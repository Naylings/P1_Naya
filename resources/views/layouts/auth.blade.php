@extends('index')
@section('body')
<div class="container-fluid bg-body-tertiary dark__bg-gray-1200 min-vh-100 d-flex align-items-center py-3">
  <div class="bg-holder bg-auth-card-overlay" style="background-image:url({{ asset('assets/img/bg/37.png') }});"></div>
  <div class="row flex-center position-relative g-0 w-100">
    <div class="col-11 col-sm-10 col-xl-9">
      <div class="card border border-translucent auth-card">
        <div class="card-body p-0">
          <div class="row g-0">
            <!--left-->
            <div class="col-12 col-md-5 col-lg-4 bg-body-highlight dark__bg-gray-1100 rounded-start-3 position-relative overflow-hidden d-flex flex-column">
              <div class="bg-holder" style="background-image:url({{ asset('assets/img/bg/38.png') }});"></div>
              <div class="position-relative px-3 px-lg-4 py-4 flex-grow-1 d-flex flex-column  text-center text-md-start">
                <div>
                  <h3 class="mb-2 text-body-emphasis fs-7 fs-lg-6">Phoenix Authentication</h3>
                  <p class="text-body-tertiary mb-3 fs-9 fs-lg-8">Give yourself some hassle-free development process with the uniqueness of Phoenix!</p>
                  <ul class="list-unstyled mb-0 w-max-content mx-auto mx-md-0">
                    <li class="d-flex align-items-center mb-2">
                      <span class="uil uil-check-circle text-success me-2 fs-9"></span>
                      <span class="text-body-tertiary fw-semibold fs-9">Fast</span>
                    </li>
                    <li class="d-flex align-items-center mb-2">
                      <span class="uil uil-check-circle text-success me-2 fs-9"></span>
                      <span class="text-body-tertiary fw-semibold fs-9">Simple</span>
                    </li>
                    <li class="d-flex align-items-center">
                      <span class="uil uil-check-circle text-success me-2 fs-9"></span>
                      <span class="text-body-tertiary fw-semibold fs-9">Responsive</span>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="position-relative z-n1 d-none d-xl-block text-center pb-3">
                <img class="auth-title-box-img d-dark-none" src="{{ asset('assets/img/spot-illustrations/auth.png') }}" alt="" style="max-height: 250px; width: auto; object-fit: contain;" />
                <img class="auth-title-box-img d-light-none" src="{{ asset('assets/img/spot-illustrations/auth-dark.png') }}" alt="" style="max-height: 250px; width: auto; object-fit: contain;" />
              </div>
            </div>
            
            <!--right-->
            <div class="col-12 col-md-7 col-lg-8 d-flex align-items-center">
              <div class=" w-100 px-4 px-lg-5 py-4">
                @yield('form')
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection