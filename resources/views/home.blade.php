@extends('layout')
@section('title', 'Home')

@section('content')
<div class="text-center my-5">
  <h1 class="display-4 fw-bold text-primary">Welcome to Laravel!</h1>
  <p class="lead text-muted mb-4">
    Laravel is a modern open-source PHP framework that simplifies web development
    through elegant syntax, built-in tools, and a strong MVC (Model–View–Controller) structure.
  </p>
  <img src="https://laravel.com/img/logomark.min.svg" width="120" class="my-3" alt="Laravel Logo">
</div>

<div class="container">
  <h2 class="text-center text-primary fw-semibold mt-5 mb-3">✨ What is Laravel?</h2>
  <p class="text-center text-secondary fs-5">
    Laravel is one of the most popular PHP frameworks used for building web applications quickly and efficiently.
    It provides developers with a clean and elegant syntax, making coding both enjoyable and productive.
  </p>

  <div class="row text-center mt-4">
    <div class="col-md-4 mb-4">
      <div class="card border-0 shadow-sm p-3 h-100">
        <h5>🧱 MVC Architecture</h5>
        <p>Laravel organizes your code into <strong>Models</strong>, <strong>Views</strong>, and <strong>Controllers</strong> for clarity and reusability.</p>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card border-0 shadow-sm p-3 h-100">
        <h5>⚙️ Artisan CLI</h5>
        <p>The <strong>Artisan</strong> command-line tool helps automate repetitive tasks such as creating controllers, migrations, and models.</p>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card border-0 shadow-sm p-3 h-100">
        <h5>🧩 Blade Templates</h5>
        <p><strong>Blade</strong> is Laravel’s powerful templating engine that makes building dynamic web pages easy and clean.</p>
      </div>
    </div>
  </div>

  <h2 class="text-center text-primary fw-semibold mt-5 mb-3">⚙️ How to Set Up Laravel</h2>
  <p class="text-center text-secondary fs-5">
    You can install and run Laravel in just a few steps. Here’s a simple guide to get started:
  </p>

  <div class="card shadow-sm border-0 p-4 my-4">
    <ol class="fs-6 text-secondary">
      <li class="mb-3">
        <strong>Install PHP and Composer</strong>  
        <br>Make sure <code>PHP (v8.2 or higher)</code> and <code>Composer</code> are installed on your computer.
      </li>
      <li class="mb-3">
        <strong>Create a New Laravel Project</strong>  
        <br>Run this command in your terminal:  
        <code>composer create-project laravel/laravel my-project</code>
      </li>
      <li class="mb-3">
        <strong>Navigate to Your Project Folder</strong>  
        <br><code>cd my-project</code>
      </li>
      <li class="mb-3">
        <strong>Run the Development Server</strong>  
        <br>Use Herd (recommended) or run:  
        <code>php artisan serve</code>  
        This will start your Laravel app at <code>http://localhost:8000</code>.
      </li>
      <li class="mb-3">
        <strong>Open in Browser</strong>  
        <br>Visit <code>http://localhost:8000</code> or <code>http://yourproject.test</code> to see the Laravel welcome page!
      </li>
    </ol>
  </div>

  <h2 class="text-center text-primary fw-semibold mt-5 mb-3">🚀 Why Choose Laravel?</h2>
  <p class="text-center text-secondary fs-5 mb-5">
    Laravel makes web development faster, safer, and more efficient.  
    With built-in features like authentication, database migrations, and clean routing, it’s the go-to framework for both beginners and professionals.
  </p>
</div>
@endsection

