@extends('layout')
@section('title', 'About Me')

@section('content')
<div class="container py-5">
  <div class="text-center mb-5">
    <h1 class="fw-bold text-primary">Jerber Biadnes Amistad</h1>
    <p class="text-muted fs-5 mb-1">Maribago, Lapu-Lapu City, Cebu</p>
    <p class="text-muted mb-0">📞 0915-391-6396 | ✉️ amistadjerber@gmail.com</p>
  </div>

 
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <h4 class="text-primary mb-3"><i class="bi bi-person-lines-fill"></i> Personal Information</h4>
      <div class="ms-3">
        <p><strong>Age:</strong> 20 years old</p>
        <p><strong>Birthdate:</strong> May 26, 2005</p>
        <p><strong>Civil Status:</strong> Single</p>
        <p><strong>Religion:</strong> Roman Catholic</p>
        <p><strong>Languages:</strong> Cebuano, Tagalog, English</p>
        <p><strong>Current Address:</strong> Looc, Maribago, Lapu-Lapu City, 6015 Cebu, Philippines</p>
      </div>
    </div>
  </div>

  
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
      <h4 class="text-primary mb-3"><i class="bi bi-mortarboard-fill"></i> Educational Background</h4>
      <ul class="list-group list-group-flush mt-3">
        <li class="list-group-item">
          <strong>Tertiary:</strong> University of Cebu Lapu-Lapu and Mandaue  
          <br><span class="text-muted">A.C. Cortes Avenue, Mandaue City (2023 – Present)</span>
        </li>
        <li class="list-group-item">
          <strong>Secondary:</strong> Asian Learning Center Inc.  
          <br><span class="text-muted">Pajo, Lapu-Lapu City, Cebu (2022 – 2023)</span>
        </li>
        <li class="list-group-item">
          <strong>Secondary:</strong> Marigondon National High School  
          <br><span class="text-muted">Marigondon, Lapu-Lapu City (2020 – 2021)</span>
        </li>
        <li class="list-group-item">
          <strong>Primary:</strong> Maribago Elementary School  
          <br><span class="text-muted">Datag, Maribago, Lapu-Lapu City (2016 – 2017)</span>
        </li>
      </ul>
    </div>
  </div>

  
  <div class="card border-0 shadow-sm mb-5">
    <div class="card-body">
      <h4 class="text-primary mb-3"><i class="bi bi-award-fill"></i> Certification</h4>
      <p class="mt-2 mb-0">
        <strong>National Certificate II in Computer Systems Servicing</strong> — July 2022
      </p>
    </div>
  </div>
</div>
@endsection
