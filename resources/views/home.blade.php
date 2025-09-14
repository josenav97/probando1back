@extends('layouts.app')

@push('styles')
<style>
  :root{
      --activit-primary:#F87E0F;
      --activit-dark:#7c7c7c;
  }
  nav.navbar{display:none!important;}
  body{background:#f9f9f9;}
  .activit-card{
      background:#fff;
      border-radius:18px;
      box-shadow:0 6px 18px rgba(0,0,0,.05);
      padding:2.5rem 2rem;
      max-width:600px;
      margin:6rem auto;
      text-align:center;
  }
  /* Logo más grande y con menos separación */
  .activit-logo{
      width:220px;          /* antes 120 */
      margin-bottom:-3rem; /* antes 1.5rem */
  }
  .activit-card h1{
      color:var(--activit-primary);
      font-size:2rem;       /* ligeramente mayor */
      font-weight:700;
      margin-bottom:1rem;   /* menos espacio con el párrafo */
  }
  .activit-card p{color:var(--activit-dark);margin-bottom:2rem;}
  .btn-activit{background:var(--activit-primary);color:#fff;font-weight:700;font-size:16px;padding:12px 24px;border:none;border-radius:8px;transition:background .2s ease-in-out;text-decoration:none;display:inline-block;}
  .btn-activit:hover{background:#e46f0d;color:#fff;}
</style>
@endpush

@section('content')
<div class="activit-card">
    <img src="https://activit.me/images/logo.png" alt="Activit Logo" class="activit-logo">

    @if(session('status'))
        <h1>Password reset successfully!</h1>
        <p>{{ session('status') }}</p>
        <p>Open the Activit app and log in with your new password.</p>
    @else
        <h1>Welcome to Activit</h1>
        <p>You are logged in! Explore or create activities from the mobile app.</p>
    @endif
</div>

<script>
    window.Echo.private('chat-root.{{ auth()->user()->id ?? 0 }}')
         .listen('SendMessageEvent', data => console.log(data));
</script>
@endsection