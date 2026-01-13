@extends('layouts.auth')

@section('form')
<div class="text-center mb-7">
  <a class="d-flex flex-center text-decoration-none mb-4">
    <div class="d-flex align-items-center fw-bolder fs-3 d-inline-block">
      <img src="{{ asset('assets/img/icons/logo.png') }}" alt="phoenix" width="58" />
    </div>
  </a>
  <h3 class="text-body-highlight">Sign Up</h3>
  <p class="text-body-tertiary">Create your account today</p>
</div>

<form>
  <div class="mb-3 text-start">
    <label class="form-label" for="name">Name</label>
    <input class="form-control" id="name" type="text" placeholder="Name" />
  </div>

  <div class="mb-3 text-start">
    <label class="form-label" for="email">Email address</label>
    <input class="form-control" id="email" type="email" placeholder="name@example.com" />
  </div>

  <div class="row g-3 mb-3">
    <div class="col-sm-6">
      <label class="form-label" for="password">Password</label>
      <div class="position-relative" data-password="data-password">
        <input
          class="form-control form-icon-input pe-6"
          id="password"
          type="password"
          placeholder="Password"
          data-password-input="data-password-input"
        />
        <button
            class="btn px-3 py-0 position-absolute top-50 end-0 translate-middle-y fs-7 text-body-tertiary"
          data-password-toggle="data-password-toggle"
          type="button"
          style="height: auto;"
        >
          <span class="uil uil-eye show"></span>
          <span class="uil uil-eye-slash hide"></span>
        </button>
      </div>
    </div>

    <div class="col-sm-6">
      <label class="form-label" for="confirmPassword">Confirm Password</label>
      <div class="position-relative" data-password="data-password">
        <input
          class="form-control form-icon-input pe-6"
          id="confirmPassword"
          type="password"
          placeholder="Confirm Password"
          data-password-input="data-password-input"
        />
        <button
          class="btn px-3 py-0 position-absolute top-50 end-0 translate-middle-y fs-7 text-body-tertiary"
          data-password-toggle="data-password-toggle"
          type="button"
          style="height: auto;"
        >
          <span class="uil uil-eye show"></span>
          <span class="uil uil-eye-slash hide"></span>
        </button>
      </div>
    </div>
  </div>

  <div class="form-check mb-3">
    <input class="form-check-input" id="termsService" type="checkbox" />
    <label class="form-label fs-9 text-transform-none" for="termsService">
      I accept the <a href="#!">terms</a> and <a href="#!">privacy policy</a>
    </label>
  </div>

  <a  href="{{ route('admin.home') }}">
  <button class="btn btn-primary w-100 mb-3" >
    Sign up
  </button></a>

  <div class="text-center">
    <a class="fs-9 fw-bold" href="{{ route('login') }}">
      Sign in to an existing account
    </a>
  </div>
</form>
@endsection
