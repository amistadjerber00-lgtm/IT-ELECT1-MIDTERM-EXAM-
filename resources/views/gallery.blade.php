@extends('layout')
@section('title', 'Gallery')

@section('content')
<div class="container py-5">

 
  <div class="text-center mb-5">
    <p class="text-muted fs-5">
      Through these photos lies my escape — the calm waves, the quiet streets, and the beauty of nature that remind me to slow down and breathe.  
      Each image reflects a piece of who I am: free, grounded, and always seeking moments of peace in life’s simple places.
    </p>
  </div>

 
  <div class="row g-4 justify-content-center align-items-stretch">
    @for ($i = 1; $i <= 15; $i++)
      <div class="col-md-4 col-sm-6 d-flex align-items-stretch">
        <div class="card border-0 shadow-sm w-100 overflow-hidden">
          <img src="{{ asset('images/photo'.$i.'.jpg') }}" 
               class="card-img-top img-fluid gallery-img" 
               alt="Photo {{ $i }}">
        </div>
      </div>
    @endfor
  </div>
</div>

<style>
  
  .gallery-img {
    width: 100%;
    height: 320px; 
    object-fit: cover; 
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .gallery-img:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
  }

  .card {
    border-radius: 15px;
    overflow: hidden;
  }
</style>
@endsection

