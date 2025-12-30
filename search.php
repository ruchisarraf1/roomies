<?php  
// search.php
include 'includes/db_connect.php';

$location = $_GET['location'] ?? '';

if (!$location) {
  header("Location: index.php");
  exit;
}

$rooms_query = $conn->query("SELECT * FROM rooms WHERE location LIKE '%$location%'");
$hostels_query = $conn->query("SELECT * FROM hostels WHERE location LIKE '%$location%'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Results - Roomies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8fafc;
      font-family: 'Poppins', sans-serif;
    }

    /*  Search Bar */
    .search-bar {
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 30px 0;
      gap: 10px;
    }
    .search-bar input {
      width: 45%;
      border-radius: 25px;
      padding: 10px 20px;
      border: 1px solid #ccc;
      outline: none;
    }
    .search-bar button, .search-bar a {
      border-radius: 25px;
      padding: 10px 25px;
      font-weight: 500;
    }

    h2.section-title {
      font-weight: 700;
      color: #198754;
      margin-bottom: 25px;
      text-align: center;
    }

    .section-header {
      position: sticky;
      top: 0;
      z-index: 10;
      background: #f8fafc;
      padding: 15px 0;
      text-align: center;
    }

    .section-header h3 {
      color: #198754;
      font-weight: 700;
      font-size: 1.8rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    /*  Card Layout */
    .cards-wrapper {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
      padding-bottom: 40px;
    }

    .card {
      width: 330px;
      border: none;
      border-radius: 15px;
      overflow: hidden;
      background: #fff;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    }

    .card img {
      height: 220px;
      object-fit: cover;
      width: 100%;
    }

    .card-body {
      padding: 18px;
    }

    .card-title {
      font-size: 1.1rem;
      font-weight: 600;
      color: #222;
    }

    .price-text {
      color: #555;
      font-size: 0.95rem;
      margin-top: 4px;
      margin-bottom: 6px;
    }

    .facilities {
      font-size: 0.9rem;
      color: #444;
    }

    .view-btn {
      width: 100%;
      border-radius: 12px;
      font-weight: 500;
      background-color: #0d6efd;
      color: white;
    }

    .view-btn:hover {
      background-color: #0b5ed7;
    }

    .section-bg {
      background: #eef5f3;
      border-radius: 20px;
      padding: 40px 20px;
      margin: 40px 0;
    }

    .back-top {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background-color: #198754;
      color: white;
      border: none;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      cursor: pointer;
      box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    }

    .back-top:hover {
      background-color: #157347;
    }

    @media (max-width: 768px) {
      .search-bar input {
        width: 80%;
      }
    }
  </style>
</head>
<body>

<div class="container">
  <!--  Search Bar -->
  <form class="search-bar" action="search.php" method="GET">
    <input type="text" name="location" placeholder="Search location..." value="<?= htmlspecialchars($location) ?>">
    <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
    <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-house"></i> Home</a>
  </form>

  <h2 class="section-title">Search Results for “<?= htmlspecialchars($location) ?>”</h2>

  <!--  Rooms Section -->
  <?php if ($rooms_query->num_rows > 0): ?>
  <div class="section-bg">
    <div class="section-header">
      <h3>🏠 Rooms</h3>
    </div>
    <div class="cards-wrapper">
      <?php while ($room = $rooms_query->fetch_assoc()): ?>
        <div class="card">
          <img src="assets/css/images/<?= htmlspecialchars($room['image'] ?? 'no-image.jpg') ?>" alt="Room Image">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($room['name']) ?></h5>
            <p class="price-text"><?= htmlspecialchars($room['location']) ?> • Rs<?= htmlspecialchars(number_format($room['price'])) ?>/month</p>
            <p class="facilities"><strong>Facilities:</strong> <?= htmlspecialchars($room['facilities']) ?></p>
            <a href="room_details.php?id=<?= $room['id'] ?>" class="btn view-btn mt-2">View Details</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
  <?php endif; ?>

  <!--  Hostels Section -->
  <?php if ($hostels_query->num_rows > 0): ?>
  <div class="section-bg">
    <div class="section-header">
      <h3>🏩 Hostels</h3>
    </div>
    <div class="cards-wrapper">
      <?php while ($hostel = $hostels_query->fetch_assoc()): ?>
        <div class="card">
          <img src="assets/css/images/<?= htmlspecialchars($hostel['image'] ?? 'no-image.jpg') ?>" alt="Hostel Image">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($hostel['name']) ?></h5>
            <p class="price-text"><?= htmlspecialchars($hostel['location']) ?> • Rs<?= htmlspecialchars(number_format($hostel['price'])) ?>/month</p>
            <p class="facilities"><strong>Facilities:</strong> <?= htmlspecialchars($hostel['facilities']) ?></p>
            <a href="hostel_details.php?id=<?= $hostel['id'] ?>" class="btn view-btn mt-2">View Details</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
  <?php endif; ?>

  <?php if ($rooms_query->num_rows == 0 && $hostels_query->num_rows == 0): ?>
    <p class="text-muted text-center mt-4">No results found for this location.</p>
  <?php endif; ?>
</div>


</body>
</html>
