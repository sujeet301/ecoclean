 <?php
include 'connection.php';

$message = "";
if (isset($_POST['submit_complaint'])) {
    $name          = $_POST['name'];
    $city          = $_POST['city'];
    $landmark      = $_POST['landmark'];
    $mobile        = $_POST['mobile'];
    $date          = $_POST['date'];
    $description   = $_POST['description'];

    // Handle image upload
    $image = NULL;
    if (!empty($_FILES['image']['tmp_name'])) {
        $image = file_get_contents($_FILES['image']['tmp_name']);
    }

    $stmt = $conn->prepare("INSERT INTO city 
    (name, city, landmark, mobile, date, description, image, clean, not_clean) 
    VALUES (?, ?, ?, ?, ?, ?, ?, 0, 0)");

    $stmt->bind_param("sssissb", $name, $city, $landmark, $mobile, $date, $description, $null);

    // For BLOB
    $stmt->send_long_data(6, $image);
    if ($stmt->execute()) {
        $message = "✅ Complaint submitted successfully! Our team will address it within 24 hours.";
    } else {
        $message = "❌ Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoClean - Smart Waste Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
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

        .section-title {
            text-align: center;
            font-size: 2.8rem;
            margin-bottom: 3rem;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 15px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
            border-radius: 5px;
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
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.7rem;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .login-btn:hover {
            background: var(--dark-color);
            color: var(--text-light);
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80') no-repeat center center/cover;
            min-height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero-content h1 {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.5);
        }

        .hero-content p {
            font-size: 1.4rem;
            margin-bottom: 2.5rem;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-cta {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-btn {
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .cta-primary {
            background: var(--primary-color);
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .cta-primary:hover {
            background: var(--dark-color);
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
        }

        .cta-secondary {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .cta-secondary:hover {
            background: white;
            color: var(--primary-color);
            transform: translateY(-5px);
        }

        /* Stats Section */
        .stats {
            padding: 80px 0;
            background: var(--light-color);
            text-align: center;
        }

        .stats-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 30px;
            margin-top: 50px;
        }

        .stat-box {
            background: var(--card-light);
            padding: 30px;
            border-radius: 15px;
            box-shadow: var(--shadow-light);
            width: 220px;
            transition: transform 0.3s ease;
        }

        .stat-box:hover {
            transform: translateY(-10px);
        }

        .stat-box i {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .stat-box h3 {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .stat-box p {
            color: var(--text-dark);
            font-weight: 500;
        }

        /* About Section */
        .about {
            padding: 100px 0;
            background: var(--bg-light);
        }

        .about-content {
            display: flex;
            align-items: center;
            gap: 50px;
            flex-wrap: wrap;
        }

        .about-text {
            flex: 1;
            min-width: 300px;
        }

        .about-text h2 {
            margin-bottom: 25px;
        }

        .about-text p {
            margin-bottom: 20px;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .about-image {
            flex: 1;
            min-width: 300px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }

        .about-image:hover img {
            transform: scale(1.05);
        }

        /* Services Section */
        .services {
            padding: 100px 0;
            background: var(--light-color);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .service-card {
            background: var(--card-light);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-img {
            height: 200px;
            overflow: hidden;
        }

        .service-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .service-card:hover .service-img img {
            transform: scale(1.1);
        }

        .service-content {
            padding: 25px;
        }

        .service-content h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .service-content p {
            margin-bottom: 20px;
        }

        /* Complaint Form Section */
        .form-section {
            padding: 100px 0;
            background: var(--bg-light);
        }

        .form-wrapper {
            max-width: 800px;
            margin: auto;
            background: var(--card-light);
            padding: 40px;
            border-radius: 20px;
            box-shadow: var(--shadow-light);
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .form-header p {
            color: var(--text-dark);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .input-group input,
        .input-group textarea,
        .input-group select {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            background: var(--bg-light);
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .input-group input:focus,
        .input-group textarea:focus,
        .input-group select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.2);
        }

        .input-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .submit-btn {
            width: 100%;
            background: var(--primary-color);
            color: var(--text-light);
            border: none;
            padding: 18px;
            cursor: pointer;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .submit-btn:hover {
            background: var(--dark-color);
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .msg {
            text-align: center;
            margin-bottom: 30px;
            padding: 15px;
            border-radius: 10px;
            font-weight: 600;
        }

        .msg.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .msg.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* FAQ Section */
        .faq {
            padding: 100px 0;
            background: var(--light-color);
        }

        .accordion {
            max-width: 800px;
            margin: 50px auto 0;
        }

        .accordion-item {
            background: var(--card-light);
            border-radius: 10px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
        }

        .accordion-header {
            padding: 20px;
            background: var(--primary-color);
            color: var(--text-light);
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
        }

        .accordion-content {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }

        .accordion-content.active {
            padding: 20px;
            max-height: 500px;
        }

        /* Contact Section */
        .contact {
            padding: 100px 0;
            background: var(--bg-light);
        }

        .contact-container {
            display: flex;
            gap: 50px;
            flex-wrap: wrap;
        }

        .contact-info {
            flex: 1;
            min-width: 300px;
        }

        .contact-info h2 {
            margin-bottom: 30px;
            color: var(--primary-color);
        }

        .contact-detail {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .contact-detail i {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-right: 15px;
            width: 30px;
        }

        .contact-form {
            flex: 1;
            min-width: 300px;
        }

        /* Footer */
        .footer {
            background: var(--primary-color);
            color: var(--text-light);
            padding: 60px 0 30px;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-col h3 {
            font-size: 1.5rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-col h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--text-light);
        }

        .footer-col p {
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 15px;
        }

        .footer-col ul li a {
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .footer-col ul li a:hover {
            color: var(--accent-color);
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: var(--text-light);
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: var(--text-light);
            color: var(--primary-color);
            transform: translateY(-5px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Animations */
        .animate-up {
            transform: translateY(50px);
            opacity: 0;
            transition: transform 0.8s ease, opacity 0.8s ease;
        }

        .animate-up.appear {
            transform: translateY(0);
            opacity: 1;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .navbar .container {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }

            .navbar ul {
                flex-direction: column;
                gap: 1rem;
                width: 100%;
                padding-bottom: 1rem;
            }

            .hero-content h1 {
                font-size: 3rem;
            }

            .section-title {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .hero-content p {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .form-wrapper {
                padding: 25px;
            }
            
            .about-content, .contact-container {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .cta-btn {
                width: 100%;
                text-align: center;
            }
            
            .stat-box {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Theme Toggle -->
    <div class="theme-toggle" id="theme-toggle">
        <i class="fas fa-sun"></i>
        <i class="fas fa-moon"></i>
        <div class="toggle-thumb"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="logo">
                <i class="fas fa-leaf"></i> <span>EcoClean</span>
            </div>
            <ul>
                <li><a href="#hero">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#complaint">Report Issue</a></li>
                <li><a href="#faq">FAQ</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <a href="login.php" class="login-btn">Management Login</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero" id="hero">
        <div class="hero-content">
            <h1 class="animate-up">Together for a Cleaner, Greener Planet</h1>
            <p class="animate-up">Join thousands of citizens making their communities cleaner and healthier every day</p>
            <div class="hero-cta animate-up">
                <a href="#complaint" class="cta-btn cta-primary">Report an Issue</a>
                <a href="#services" class="cta-btn cta-secondary">Our Services</a>
            </div>
        </div>
    </header>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <h2 class="section-title">Our Impact in Numbers</h2>
            <div class="stats-container">
                <div class="stat-box animate-up">
                    <i class="fas fa-trash-alt"></i>
                    <h3>15,872</h3>
                    <p>Complaints Resolved</p>
                </div>
                <div class="stat-box animate-up">
                    <i class="fas fa-city"></i>
                    <h3>42</h3>
                    <p>Cities Served</p>
                </div>
                <div class="stat-box animate-up">
                    <i class="fas fa-users"></i>
                    <h3>56,491</h3>
                    <p>Active Users</p>
                </div>
                <div class="stat-box animate-up">
                    <i class="fas fa-truck"></i>
                    <h3>98%</h3>
                    <p>Response Rate</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container">
            <h2 class="section-title">About EcoClean</h2>
            <div class="about-content">
                <div class="about-text animate-up">
                    <h2>We're Revolutionizing Waste Management</h2>
                    <p>EcoClean is a comprehensive waste management initiative that leverages technology and community participation to create cleaner, healthier urban environments. Our platform connects citizens with municipal services to address waste management issues efficiently.</p>
                    <p>Founded in 2018, we've grown from a small pilot project to serving over 40 cities with a team of dedicated environmental professionals and cutting-edge technology solutions.</p>
                    <p>Our mission is to reduce urban pollution through timely intervention, community education, and efficient resource allocation. We believe that clean cities are the foundation of healthy, prosperous communities.</p>
                </div>
                <div class="about-image animate-up">
                    <img src="https://images.unsplash.com/photo-1587334274527-ba54f0b5a357?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="EcoClean Team">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="services-grid">
                <div class="service-card animate-up">
                    <div class="service-img">
                        <img src="https://images.unsplash.com/photo-1550147760-44c9966d6bc7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Garbage Collection">
                    </div>
                    <div class="service-content">
                        <h3>Regular Waste Collection</h3>
                        <p>Efficient scheduling of garbage pickup services with dedicated routes and timely collection to prevent overflow and littering.</p>
                    </div>
                </div>
                <div class="service-card animate-up">
                    <div class="service-img">
                        <img src="https://images.unsplash.com/photo-1581578021517-5d87abf562c7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Recycling Program">
                    </div>
                    <div class="service-content">
                        <h3>Recycling Programs</h3>
                        <p>Comprehensive recycling initiatives with separate collection streams for paper, plastic, glass, and electronic waste.</p>
                    </div>
                </div>
                <div class="service-card animate-up">
                    <div class="service-img">
                        <img src="https://images.unsplash.com/photo-1596466596120-2a8e4b5d1a51?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Hazardous Waste">
                    </div>
                    <div class="service-content">
                        <h3>Hazardous Waste Disposal</h3>
                        <p>Specialized handling and disposal of hazardous materials including chemicals, batteries, and medical waste.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Complaint Form Section -->
    <section class="form-section" id="complaint">
        <div class="container">
            <div class="form-header animate-up">
                <h2>Report a Waste Management Issue</h2>
                <p>Help us keep your community clean by reporting problems you encounter</p>
            </div>
            <?php if($message): ?>
            <div class="msg <?= strpos($message, '✅') !== false ? 'success' : 'error' ?> animate-up">
                <?= $message ?>
            </div>
            <?php endif; ?>
            <div class="form-wrapper animate-up">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <div class="input-group">
                            <label for="name">Your Full Name</label>
                            <input type="text" id="name" name="name" placeholder="Enter your full name" required>
                        </div>
                        <div class="input-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city" placeholder="Enter your city" required>
                        </div>
                        <div class="input-group">
                            <label for="landmark">Nearest Landmark</label>
                            <input type="text" id="landmark" name="landmark" placeholder="e.g., City Hall, Main Square, Shopping Mall" required>
                        </div>
                        <div class="input-group">
                            <label for="mobile">Mobile Number</label>
                            <input type="tel" id="mobile" name="mobile" placeholder="Enter your mobile number" required>
                        </div>
                        <div class="input-group">
                            <label for="date">Date of Incident</label>
                            <input type="date" id="date" name="date" required>
                        </div>
                        <div class="input-group">
                            <label for="issue-type">Type of Issue</label>
                            <select id="issue-type">
                                <option value="">Select issue type</option>
                                <option value="overflow">Garbage Overflow</option>
                                <option value="missed">Missed Collection</option>
                                <option value="illegal">Illegal Dumping</option>
                                <option value="hazardous">Hazardous Waste</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="input-group">
                        <label for="description">Describe the Issue in Detail</label>
                        <textarea id="description" name="description" placeholder="Please provide specific details about the issue, including the exact location and any other relevant information" rows="5" required></textarea>
                    </div>
                    <div class="input-group">
                        <label for="image">Upload Photos (optional but helpful)</label>
                        <input type="file" id="image" name="image" accept="image/*" multiple>
                    </div>
                    <button type="submit" name="submit_complaint" class="submit-btn">Submit Report</button>
                </form>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq" id="faq">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions</h2>
            <div class="accordion">
                <div class="accordion-item animate-up">
                    <div class="accordion-header">
                        How long does it take to resolve a complaint? <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-content">
                        <p>Most complaints are addressed within 24-48 hours. The exact time depends on the nature and severity of the issue. Emergency situations like hazardous waste spills are prioritized and typically handled within a few hours.</p>
                    </div>
                </div>
                <div class="accordion-item animate-up">
                    <div class="accordion-header">
                        Can I report issues anonymously? <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-content">
                        <p>Yes, you can choose to report issues anonymously. However, providing your contact information allows us to update you on the status of your complaint and may help if we need additional information to resolve the issue.</p>
                    </div>
                </div>
                <div class="accordion-item animate-up">
                    <div class="accordion-header">
                        What types of waste issues can I report? <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-content">
                        <p>You can report various issues including overflowing bins, missed collections, illegal dumping, broken bins, hazardous waste concerns, and any other waste-related problems in public spaces.</p>
                    </div>
                </div>
                <div class="accordion-item animate-up">
                    <div class="accordion-header">
                        How can I track my complaint status? <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="accordion-content">
                        <p>After submitting a complaint, you'll receive a reference number. You can use this number to track your complaint status through our website or by contacting our customer service team.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <h2 class="section-title">Get In Touch</h2>
            <div class="contact-container">
                <div class="contact-info animate-up">
                    <h2>Contact Information</h2>
                    <div class="contact-detail">
                        <i class="fas fa-phone"></i>
                        <p>+91 8750212473</p>
                    </div>
                    <div class="contact-detail">
                        <i class="fas fa-envelope"></i>
                        <p>support@ecoclean.com</p>
                    </div>
                    <div class="contact-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>123 Green Avenue, Eco City, EC 12345</p>
                    </div>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="contact-form animate-up">
                    <h2>Send us a Message</h2>
                    <form>
                        <div class="input-group">
                            <input type="text" placeholder="Your Name" required>
                        </div>
                        <div class="input-group">
                            <input type="email" placeholder="Your Email" required>
                        </div>
                        <div class="input-group">
                            <textarea placeholder="Your Message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-container">
                <div class="footer-col">
                    <h3>EcoClean</h3>
                    <p>Transforming waste management through technology and community participation for cleaner, healthier cities.</p>
                </div>
                <div class="footer-col">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="#hero">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#complaint">Report Issue</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="#">Residential Waste Collection</a></li>
                        <li><a href="#">Commercial Waste Solutions</a></li>
                        <li><a href="#">Recycling Programs</a></li>
                        <li><a href="#">Hazardous Waste Disposal</a></li>
                        <li><a href="#">Community Cleanup Events</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter for updates and tips on waste management.</p>
                    <form>
                        <div class="input-group">
                            <input type="email" placeholder="Enter your email" required>
                        </div>
                        <button type="submit" class="submit-btn">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2024 EcoClean Waste Management. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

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
        
        // FAQ Accordion
        const accordionHeaders = document.querySelectorAll('.accordion-header');
        accordionHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const content = header.nextElementSibling;
                content.classList.toggle('active');
                
                const icon = header.querySelector('i');
                if (content.classList.contains('active')) {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-up');
                } else {
                    icon.classList.remove('fa-chevron-up');
                    icon.classList.add('fa-chevron-down');
                }
            });
        });
        
        // Scroll Animation
        const animateElements = document.querySelectorAll('.animate-up');
        
        function checkScroll() {
            animateElements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.3;
                
                if (elementPosition < screenPosition) {
                    element.classList.add('appear');
                }
            });
        }
        
        // Initial check and scroll event listener
        window.addEventListener('scroll', checkScroll);
        window.addEventListener('load', checkScroll);
        
        // Form date validation - cannot select future dates
        const dateInput = document.getElementById('date');
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('max', today);
    </script>
</body>
</html