<?php   
session_start();
include 'includes/header.php'; 
?>     

<!-- Hero Section -->
<header class="hero-section d-flex align-items-center text-white" 
        style="background: url('assets/css/images/background.jpg') no-repeat center center/cover; min-height: 100vh; position: relative;">

  <!-- Hero Content -->
  <div class="container text-center">
    <h1 class="display-3 fw-bold mb-3 text-shadow">
      Find your dream home today.
    </h1>
    <p class="lead mb-4 text-shadow">
      Roomies helps you discover the best rooms and hostels matching your lifestyle and budget.
    </p>

    <!-- Search Bar -->
    <form action="search.php" method="GET" class="d-flex justify-content-center mt-4">
      <input 
        type="text" 
        name="location" 
        class="form-control w-50 rounded-pill me-2 shadow" 
        placeholder="🔍 Search by location..." 
        required>
      <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Search</button>
    </form>

    <!-- Explore Buttons -->
    <div class="mt-4">
      <a href="rooms.php" class="btn btn-light rounded-pill px-4 me-2 shadow">Explore Rooms</a>
      <a href="hostels.php" class="btn btn-outline-light rounded-pill px-4 shadow">Explore Hostels</a>
    </div>
  </div>
</header>

<!-- Testimonials Section -->
<section id="testimonials" class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">What Our Users Say</h2>
    <div class="row">
      <div class="col-md-4">
        <div class="card shadow-sm p-4">
          <p>"Roomies made it so easy to find a hostel in my budget. Highly recommend!"</p>
          <h6 class="fw-bold">– Sita Sharma</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm p-4">
          <p>"Found the perfect room within a day."</p>
          <h6 class="fw-bold">– Ram Karki</h6>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-sm p-4">
          <p>"Best platform for students looking for affordable hostels."</p>
          <h6 class="fw-bold">– Anisha Thapa</h6>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- About Us Section -->
<section id="about" class="py-5">
  <div class="container text-center">
    <h2 class="fw-bold mb-4">About Us</h2>
    <p class="lead">
      Welcome to <strong>Roomies</strong> – your trusted platform for finding the best rooms and hostels that match your lifestyle and budget.
    </p>
    <div class="row mt-4">
      <div class="col-md-6">
        <h4>Our Mission</h4>
        <p>To make searching and booking rooms/hostels simple, transparent, and reliable.</p>
      </div>
      <div class="col-md-6">
        <h4>Why Choose Us?</h4>
        <ul class="list-unstyled">
          <li>✔ Easy booking system</li>
          <li>✔ User-friendly dashboard</li>
          <li>✔ Supportive team to assist you</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 bg-dark text-white text-center">
  <div class="container">
    <h2 class="fw-bold mb-3">Contact Us</h2>
    <p class="lead"> +977-9800000000</p>
  </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">
  <p class="mb-0">© 2025 Roomies. All rights reserved.</p>
</footer>

<!-- Custom CSS -->
<style>
.text-shadow {
  text-shadow: 2px 2px 10px rgba(0,0,0,0.7);
}
.hero-section .btn {
  transition: all 0.3s ease-in-out;
}
.hero-section .btn:hover {
  transform: translateY(-3px);
}
</style>
