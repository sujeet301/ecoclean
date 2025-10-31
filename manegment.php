 
<?php
session_start();
include 'connection.php';

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// If management updates status (clean / not_clean)
if (isset($_POST['update_status'])) {
    $id     = $_POST['complaint_id'];
    $status = $_POST['status'];

    if ($status == "Clean") {
        $conn->query("UPDATE city SET clean=1, not_clean=0 WHERE id=$id");
    } elseif ($status == "Not Clean") {
        $conn->query("UPDATE city SET clean=0, not_clean=1 WHERE id=$id");
    }
}

// Fetch complaints by status
$processing = $conn->query("SELECT * FROM city WHERE clean=0 AND not_clean=0 ORDER BY date DESC");
$completed  = $conn->query("SELECT * FROM city WHERE clean=1 OR not_clean=1 ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>EcoClean - Waste Management Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #2E7D32;
      --secondary-color: #43A047;
      --accent-color: #66BB6A;
      --light-color: #E8F5E9;
      --dark-color: #1B5E20;
      --text-light: #f5f5f5;
      --text-dark: #333;
      --bg-light: #fafafa;
      --bg-dark: #121212;
      --card-light: #ffffff;
      --card-dark: #1e1e1e;
      --shadow-light: 0 10px 30px rgba(0, 0, 0, 0.1);
      --shadow-dark: 0 10px 30px rgba(0, 0, 0, 0.3);
      --transition: all 0.3s ease;
    }

    .dark-mode {
      --primary-color: #4CAF50;
      --secondary-color: #388E3C;
      --accent-color: #8BC34A;
      --light-color: #1B5E20;
      --text-light: #333;
      --text-dark: #f5f5f5;
      --bg-light: #121212;
      --bg-dark: #fafafa;
      --card-light: #1e1e1e;
      --card-dark: #ffffff;
      --shadow-light: 0 10px 30px rgba(0, 0, 0, 0.3);
      --shadow-dark: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      transition: var(--transition);
    }

    body {
      font-family: 'Poppins', sans-serif;
      line-height: 1.6;
      background-color: var(--bg-light);
      color: var(--text-dark);
      overflow-x: hidden;
    }

    h1, h2, h3, h4 {
      font-family: 'Montserrat', sans-serif;
      font-weight: 700;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Theme Toggle */
    .theme-toggle {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1001;
      background: var(--card-light);
      width: 60px;
      height: 30px;
      border-radius: 30px;
      display: flex;
      align-items: center;
      padding: 5px;
      cursor: pointer;
      box-shadow: var(--shadow-light);
    }

    .theme-toggle .toggle-thumb {
      width: 22px;
      height: 22px;
      border-radius: 50%;
      background: var(--primary-color);
      position: absolute;
      transition: transform 0.3s ease;
    }

    .theme-toggle.dark .toggle-thumb {
      transform: translateX(30px);
    }

    .theme-toggle i {
      font-size: 14px;
      z-index: 2;
      margin: 0 5px;
    }

    .theme-toggle .fa-sun {
      color: #FFD700;
    }

    .theme-toggle .fa-moon {
      color: #f5f5f5;
      margin-left: auto;
    }

    /* Navbar */
    .navbar {
      background: var(--primary-color);
      color: var(--text-light);
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 1.2rem 0;
    }
    
    .navbar .container {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .navbar .logo {
      font-size: 1.8rem;
      font-weight: 800;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .navbar .logo i {
      font-size: 2.2rem;
      color: #FFD700;
    }

    .navbar .logo span {
      background: linear-gradient(45deg, #FFD700, #FFFFFF);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-weight: 900;
    }

    .navbar ul {
      list-style: none;
      display: flex;
      gap: 2.5rem;
    }

    .navbar ul li a {
      text-decoration: none;
      color: var(--text-light);
      font-weight: 600;
      position: relative;
      padding: 5px 0;
    }

    .navbar ul li a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 3px;
      background: var(--text-light);
      border-radius: 3px;
      transition: width 0.3s ease;
    }

    .navbar ul li a:hover::after {
      width: 100%;
    }

    .login-btn {
      background: var(--text-light);
      color: var(--primary-color);
      padding: 0.7rem 1.5rem;
      border-radius: 30px;
      font-weight: bold;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .login-btn:hover {
      background: var(--dark-color);
      color: var(--text-light);
      transform: translateY(-3px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    /* Sidebar */
    .sidebar {
      width: 240px;
      background: linear-gradient(180deg, var(--primary-color), var(--dark-color));
      color: white;
      display: flex;
      flex-direction: column;
      padding: 25px 20px;
      box-shadow: 2px 0 10px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      z-index: 1000;
      transform: translateX(-100%);
    }
    .sidebar.open { transform: translateX(0); }
    .sidebar .close-btn {
      align-self: flex-end;
      font-size: 22px;
      cursor: pointer;
      margin-bottom: 20px;
      background: none;
      border: none;
      color: white;
      transition: 0.2s;
    }
    .sidebar .close-btn:hover { color: var(--accent-color); transform: scale(1.2); }
    .sidebar h2 {
      font-size: 16px;
      margin-bottom: 12px;
      cursor: pointer;
      padding: 12px;
      border-radius: 8px;
      transition: 0.3s;
    }
    .sidebar h2:hover, .sidebar h2.active {
      background: var(--accent-color);
      color: white;
      transform: translateX(5px);
    }

    .sidebar-footer {
      margin-top: auto;
      padding-top: 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Top bar */
    .topbar {
      width: 100%;
      background: var(--primary-color);
      color: white;
      padding: 15px 20px;
      font-size: 18px;
      font-weight: bold;
      display: flex;
      align-items: center;
      justify-content: center;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 999;
    }
    .menu-btn {
      font-size: 22px;
      cursor: pointer;
      background: none;
      border: none;
      color: white;
      position: absolute;
      left: 20px;
    }
    .topbar .title {
      flex-grow: 1;
      text-align: center;
    }

    /* Content */
    .content {
      flex: 1;
      padding: 80px 30px 30px 30px; /* space for topbar */
      margin-left: 0; /* sidebar starts closed */
      transition: margin-left 0.3s ease;
      width: 100%;
    }
    .content.expanded { margin-left: 240px; }
    .content h1 { margin-bottom: 20px; color: var(--primary-color); }

    /* Card style */
    .card {
      background: var(--card-light);
      padding: 20px;
      border-radius: 12px;
      box-shadow: var(--shadow-light);
      margin-bottom: 30px;
      animation: fadeIn 0.6s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { padding: 12px; text-align: center; }
    th { background: var(--primary-color); color: white; font-weight: 600; }
    tr:nth-child(even) { background: var(--light-color); }
    tr:hover { background: color-mix(in srgb, var(--light-color) 80%, transparent); }

    select, button {
      padding: 6px 10px;
      border-radius: 6px;
      border: 1px solid #ccc;
      font-size: 14px;
      background: var(--bg-light);
      color: var(--text-dark);
    }
    button {
      background: var(--primary-color);
      color: white;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover { background: var(--dark-color); transform: scale(1.05); }

    .complaint-img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid #ddd;
    }
    
    .logout-btn {
      background: #e74c3c;
      color: white;
      padding: 10px 15px;
      border-radius: 5px;
      text-decoration: none;
      display: inline-block;
      text-align: center;
      width: 100%;
    }
    
    .logout-btn:hover {
      background: #c0392b;
    }
  </style>
  <script>
    function toggleSidebar() {
      document.querySelector(".sidebar").classList.toggle("open");
      document.querySelector(".content").classList.toggle("expanded");
    }
    function closeSidebar() {
      document.querySelector(".sidebar").classList.remove("open");
      document.querySelector(".content").classList.remove("expanded");
    }
    function showSection(section) {
      document.getElementById("processing").style.display = "none";
      document.getElementById("completed").style.display = "none";
      document.getElementById(section).style.display = "block";

      document.getElementById("btn-processing").classList.remove("active");
      document.getElementById("btn-completed").classList.remove("active");
      document.getElementById("btn-" + section).classList.add("active");
      
      // Close sidebar after selection on mobile
      if (window.innerWidth < 992) {
        closeSidebar();
      }
    }
    window.onload = function() { showSection("processing"); }
  </script>
</head>
<body>
  <!-- Theme Toggle -->
  <div class="theme-toggle" id="theme-toggle">
    <i class="fas fa-sun"></i>
    <i class="fas fa-moon"></i>
    <div class="toggle-thumb"></div>
  </div>

  <!-- Navbar -->
  <nav class="navbar">
    <div class="container">
      <button class="menu-btn" onclick="toggleSidebar()">☰</button>
      <div class="logo">
        <i class="fas fa-leaf"></i> <span>EcoClean</span>
      </div>
      <ul>
        <li><a href="https://ecoclean.ct.ws/">Main Site</a></li>
        <li><a onclick="showSection('processing')">Pending Complaints</a></li>
        <li><a onclick="showSection('completed')">Completed Complaints</a></li>
      </ul>
      <a href="logout.php" class="login-btn">Logout (<?php echo $_SESSION['username']; ?>)</a>
    </div>
  </nav>

  <!-- Sidebar -->
  <div class="sidebar">
    <button class="close-btn" onclick="closeSidebar()">×</button>
    <h2 id="btn-processing" onclick="showSection('processing')">Pending Complaints</h2>
    <h2 id="btn-completed" onclick="showSection('completed')">Completed Complaints</h2>
    
    <div class="sidebar-footer">
      <a href="logout.php" class="logout-btn">Logout (<?php echo $_SESSION['username'] . "-" .$_SESSION['role']; ?>)</a>
    </div>
  </div>

  <!-- Main content -->
  <div class="content">
    <h1>Complaints Dashboard</h1>

    <!-- Processing complaints -->
    <div id="processing" class="card">
      <h2>Pending Complaints</h2>
      <?php if ($processing && $processing->num_rows > 0): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>City</th>
          <th>Landmark</th>
          <th>Mobile</th>
          <th>Date</th>
          <th>Description</th>
          <th>Image</th>
          <th>Action</th>
        </tr>
        <?php while($row = $processing->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['city']) ?></td>
            <td><?= htmlspecialchars($row['landmark']) ?></td>
            <td><?= $row['mobile'] ?></td>
            <td><?= $row['date'] ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td>
              <?php if (!empty($row['image'])): ?>
                <img class="complaint-img" src="data:image/jpeg;base64,<?= base64_encode($row['image']) ?>" alt="Complaint Image">
              <?php else: ?> No Image <?php endif; ?>
            </td>
            <td>
              <form method="POST">
                <input type="hidden" name="complaint_id" value="<?= $row['id'] ?>">
                <select name="status">
                  <option value="Pending">Pending</option>
                  <option value="Clean">Clean</option>
                  <option value="Not Clean">Not Clean</option>
                </select>
                <button type="submit" name="update_status">Update</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </table>
      <?php else: ?>
        <p>No pending complaints found.</p>
      <?php endif; ?>
    </div>

    <!-- Completed complaints -->
    <div id="completed" class="card" style="display:none;">
      <h2>Completed Complaints</h2>
      <?php if ($completed && $completed->num_rows > 0): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>City</th>
          <th>Landmark</th>
          <th>Mobile</th>
          <th>Date</th>
          <th>Description</th>
          <th>Image</th>
          <th>Status</th>
        </tr>
        <?php while($row = $completed->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['city']) ?></td>
            <td><?= htmlspecialchars($row['landmark']) ?></td>
            <td><?= $row['mobile'] ?></td>
            <td><?= $row['date'] ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td>
              <?php if (!empty($row['image'])): ?>
                <img class="complaint-img" src="data:image/jpeg;base64,<?= base64_encode($row['image']) ?>" alt="Complaint Image">
              <?php else: ?> No Image <?php endif; ?>
            </td>
            <td><?= $row['clean'] ? "✅ Clean" : "❌ Not Clean" ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
      <?php else: ?>
        <p>No completed complaints found.</p>
      <?php endif; ?>
    </div>
  </div>

  <script>
    // Theme Toggle Functionality
    const themeToggle = document.getElementById('theme-toggle');
    themeToggle.addEventListener('click', () => {
      document.body.classList.toggle('dark-mode');
      themeToggle.classList.toggle('dark');
      
      // Save theme preference to localStorage
      if (document.body.classList.contains('dark-mode')) {
        localStorage.setItem('theme', 'dark');
      } else {
        localStorage.setItem('theme', 'light');
      }
    });
    
    // Check for saved theme preference
    if (localStorage.getItem('theme') === 'dark') {
      document.body.classList.add('dark-mode');
      themeToggle.classList.add('dark');
    }
  </script>
</body>
</html>