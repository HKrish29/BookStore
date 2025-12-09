<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Team - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f5f5f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 15px 0; }
        .navbar-brand { color: white !important; font-weight: 700; font-size: 1.5rem; }
        .navbar a { color: white !important; margin: 0 15px; text-decoration: none; }
        .team-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 80px 0; text-align: center; }
        .team-header h1 { font-size: 3rem; font-weight: 800; margin-bottom: 20px; }
        .team-section { max-width: 1200px; margin: 60px auto; padding: 0 20px; }
        .team-member { background: white; border-radius: 20px; padding: 30px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .team-member:hover { transform: translateY(-10px); box-shadow: 0 15px 40px rgba(0,0,0,0.15); }
        .member-photo { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 5px solid #667eea; margin-bottom: 20px; }
        .member-name { font-size: 1.8rem; font-weight: 700; color: #1f2937; margin-bottom: 5px; }
        .member-role { font-size: 1.2rem; color: #667eea; font-weight: 600; margin-bottom: 15px; }
        .member-bio { color: #6b7280; line-height: 1.8; margin-bottom: 20px; }
        .member-social a { color: #667eea; margin: 0 10px; font-size: 1.5rem; transition: color 0.3s; }
        .member-social a:hover { color: #764ba2; }
        .about-section { background: white; border-radius: 20px; padding: 40px; margin-bottom: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand"><i class="fas fa-book"></i> BookStore</a>
            <div>
                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                <a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart</a>
                <a href="team.php"><i class="fas fa-users"></i> Team</a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="team-header">
        <h1><i class="fas fa-users"></i> Meet Our Team</h1>
        <p style="font-size: 1.2rem;">The brilliant minds behind BookStore</p>
    </div>

    <!-- Team Section -->
    <div class="team-section">
        <!-- About Section -->
        <div class="about-section">
            <h2 class="mb-4"><i class="fas fa-info-circle"></i> About BookStore Team</h2>
            <p style="font-size: 1.1rem; line-height: 1.8; color: #4b5563;">
                We are a passionate team of book lovers and tech enthusiasts dedicated to bringing the best reading experience to India. 
                Our mission is to make quality books accessible to everyone through our innovative online platform. 
                With years of combined experience in e-commerce, literature, and technology, we've built BookStore to be India's premier online bookstore.
            </p>
        </div>

        <!-- Team Members -->
        <div class="row">
            <!-- Team Member 1 -->
            <div class="col-md-6">
                <div class="team-member text-center">
                    <img src="https://ui-avatars.com/api/?name=Rahul+Sharma&size=150&background=667eea&color=fff&bold=true" alt="Rahul Sharma" class="member-photo">
                    <h3 class="member-name">Rahul Sharma</h3>
                    <p class="member-role">Founder & CEO</p>
                    <p class="member-bio">
                        Rahul is a visionary entrepreneur with a passion for books and technology. 
                        He founded BookStore with the mission to revolutionize online book shopping in India. 
                        With 10+ years in e-commerce, he leads our team with innovation and dedication.
                    </p>
                    <div class="member-social">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="col-md-6">
                <div class="team-member text-center">
                    <img src="https://ui-avatars.com/api/?name=Priya+Patel&size=150&background=764ba2&color=fff&bold=true" alt="Priya Patel" class="member-photo">
                    <h3 class="member-name">Priya Patel</h3>
                    <p class="member-role">Chief Technology Officer</p>
                    <p class="member-bio">
                        Priya is a tech wizard who ensures our platform runs smoothly. 
                        With a Masters in Computer Science and 8 years of experience in tech startups, 
                        she architected our entire system to deliver the best user experience.
                    </p>
                    <div class="member-social">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                        <a href="#"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="col-md-6">
                <div class="team-member text-center">
                    <img src="https://ui-avatars.com/api/?name=Amit+Kumar&size=150&background=16a34a&color=fff&bold=true" alt="Amit Kumar" class="member-photo">
                    <h3 class="member-name">Amit Kumar</h3>
                    <p class="member-role">Head of Operations</p>
                    <p class="member-bio">
                        Amit manages our vast inventory and ensures timely delivery to customers across India. 
                        His expertise in logistics and supply chain management has been crucial to our success.
                        He oversees our network of warehouses and delivery partners.
                    </p>
                    <div class="member-social">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="col-md-6">
                <div class="team-member text-center">
                    <img src="https://ui-avatars.com/api/?name=Sneha+Reddy&size=150&background=f59e0b&color=fff&bold=true" alt="Sneha Reddy" class="member-photo">
                    <h3 class="member-name">Sneha Reddy</h3>
                    <p class="member-role">Marketing Director</p>
                    <p class="member-bio">
                        Sneha leads our marketing efforts and connects us with book lovers nationwide. 
                        Her creative campaigns and social media strategies have helped us grow rapidly. 
                        She's passionate about promoting reading culture in India.
                    </p>
                    <div class="member-social">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fas fa-envelope"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values Section -->
        <div class="about-section mt-5">
            <h2 class="mb-4"><i class="fas fa-heart"></i> Our Values</h2>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5><i class="fas fa-book-reader text-primary"></i> Promote Reading</h5>
                    <p>We believe in the power of books to transform lives and society.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5><i class="fas fa-users text-success"></i> Customer First</h5>
                    <p>Our customers are at the heart of everything we do.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5><i class="fas fa-rocket text-warning"></i> Innovation</h5>
                    <p>We constantly innovate to improve the book buying experience.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
