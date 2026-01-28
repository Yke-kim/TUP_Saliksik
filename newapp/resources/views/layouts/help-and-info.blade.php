@extends('layouts.app')

@section('title', 'Help and Info')

@section('content')
  <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Help and Information</title>
  <link rel="stylesheet" href="styles.css"> <!-- your CSS file -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>

  <!-- Header -->
  <header class="help-header">
    <h1>Help and Information</h1>
    <div class="search-box">
      <input type="text" placeholder="Search keywords: register account, full-text requests, etc.">
      <button><i class="fa fa-search"></i></button>
    </div>
  </header>

  <!-- Help Sections -->
  <main class="help-container">
    <a href="#" class="help-card">
      <i class="fa fa-question-circle"></i>
      <h3>Frequently Asked Questions</h3>
    </a>

    <a href="#" class="help-card">
      <i class="fa fa-archive"></i>
      <h3>Resources</h3>
    </a>

    <a href="#" class="help-card">
      <i class="fa fa-play-circle"></i>
      <h3>Webinars Replays</h3>
    </a>

    <a href="#" class="help-card">
      <i class="fa fa-users"></i>
      <h3>Testimonials</h3>
    </a>
  </main>

</body>
</html>
@endsection
