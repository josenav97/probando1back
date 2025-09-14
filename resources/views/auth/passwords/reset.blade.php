@extends('layouts.app')

@push('styles')
<style>
  :root {
    --activit-primary: #F87E0F;
    --activit-dark-grey: #7c7c7c;
  }

  /* Oculta la barra superior de Laravel solo en esta vista */
  nav.navbar {
    display: none !important;
  }

  body {
    background: #f9f9f9;
  }

  .activit-card {
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
  }

  .activit-card-header {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--activit-primary);
    text-align: center;
    margin-bottom: 1.25rem;
  }

  .form-control {
    border-radius: 8px;
    padding: 0.75rem 1rem;
  }
  .form-control:focus {
    border-color: var(--activit-primary);
    box-shadow: 0 0 0 0.2rem rgba(248, 126, 15, 0.25);
  }

  .btn-activit {
    background: var(--activit-primary);
    color: #ffffff;
    font-weight: 700;
    font-size: 16px;
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    width: 100%;
    transition: background 0.2s ease-in-out;
  }
  .btn-activit:hover {
    background: #e46f0d;
    color: #ffffff;
  }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-center align-items-center py-5">
  <div class="col-12 col-sm-10 col-md-8 col-lg-6">
    <div class="activit-card p-4">
      <div class="activit-card-header">
        {{ __('Reset Password') }}
      </div>

      <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        {{-- Email (solo lectura) --}}
        <div class="mb-3">
          <label for="email" class="form-label">{{ __('Email Address') }}</label>
          <input
            id="email"
            type="email"
            class="form-control @error('email') is-invalid @enderror"
            name="email"
            value="{{ $email ?? old('email') }}"
            readonly
          >
          @error('email')
            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        {{-- New password --}}
        <div class="mb-3">
          <label for="password" class="form-label">{{ __('Password') }}</label>
          <input
            id="password"
            type="password"
            class="form-control @error('password') is-invalid @enderror"
            name="password"
            required
            autocomplete="new-password"
          >
          @error('password')
            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        {{-- Confirm password --}}
        <div class="mb-4">
          <label for="password-confirm" class="form-label">{{ __('Confirm Password') }}</label>
          <input
            id="password-confirm"
            type="password"
            class="form-control"
            name="password_confirmation"
            required
            autocomplete="new-password"
          >
        </div>

        <div class="d-grid">
          <button type="submit" class="btn-activit">{{ __('Reset Password') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
