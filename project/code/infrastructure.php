<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infrastructure</title>
    <link rel="stylesheet" href="../static/css/style.css">
    <link rel="stylesheet" href="https://cloudflare.com">
</head>
<body>
    
    <div class="top-bar">
    <img src="../static/image/logo.jpg" alt="College Logo" class="logo">

    <div class="college-info">
        <h1 class="college-name">Kamla Nehru College for Women, Phagwara</h1>
        <p class="college-tagline">
            Established in 1965 reaccredited A++ grade by NAAC. College with Potential for excellence Phase 2 status conferred by UGC. Star College by DST, Govt. of India.
    </div>

        <div class="phone-number">
            <i class="fa-solid fa-phone"></i> Phone: +91-7814533315
        </div>
    </div>


    <nav class="nav-links-container">

        <a href="../code/home.php" class="nav-link">Home</a>
        <a href="../code/about.php" class="nav-link">About</a>
        <div class="dropdown">
            <a href="#" class="nav-link">Academics</a>

            <div class="dropdown-menu">
                <a href="#">Courses Offered</a>
                <a href="#">Faculty Profiles</a>
                <a href="#">Academic Calendar</a>
                <a href="#">Syllabus</a>
                <a href="#">Admissions</a>
            </div>
        </div>
        <a href="../code/infrastructure.php" class="nav-link">Infrastructure</a>
        <a href="../code/register.php" class="nav-link">Register</a>
        <a href="../backend/index.php" class="nav-link">Login</a>
    </nav>

    <div class="infrastructure-grid">
        
        <div class="about-card">
            <img src="../static/image/auditorium.jpg" alt="Auditorium">
            <div class="card-content">
                <h3><i class="fas fa-theater-masks"></i> Auditorium</h3>
                <div class="vision-mission-padding">
                    <p>A spacious and fully air-conditioned auditorium equipped with modern audio-visual systems for seminars, cultural events, and guest lectures.</p>
                </div>
            </div>
        </div>

        <div class="about-card">
            <img src="../static/image/canteen.jpg" alt="Cafeteria">
            <div class="card-content">
                <h3><i class="fas fa-utensils"></i> Cafeteria</h3>
                <div class="vision-mission-padding">
                    <p>A hygienic and lively campus canteen offering a variety of nutritious meals, healthy snacks, and beverages for students and staff.</p>
                </div>
            </div>
        </div>

        <div class="about-card">
            <img src="../static/image/gym.jpg" alt="Gymnasium">
            <div class="card-content">
                <h3><i class="fas fa-dumbbell"></i> Gymnasium</h3>
                <div class="vision-mission-padding">
                    <p>A fully equipped fitness center with modern workout machines and training gear to promote student health and physical well-being.</p>
                </div>
            </div>
        </div>

        <div class="about-card">
            <img src="../static/image/hall.jpg" alt="Main Hall">
            <div class="card-content">
                <h3><i class="fas fa-building"></i> Main Hall</h3>
                <div class="vision-mission-padding">
                    <p>An expansive multi-purpose hall suitable for indoor activities, academic examinations, large gatherings, and cultural exhibitions.</p>
                </div>
            </div>
        </div>

        <div class="about-card">
            <img src="../static/image/heritage.jpg" alt="Heritage Site">
            <div class="card-content">
                <h3><i class="fas fa-monument"></i> Heritage</h3>
                <div class="vision-mission-padding">
                    <p>Our beautiful heritage site within the campus that reflects our rich history, deep-rooted legacy, and foundational values.</p>
                </div>
            </div>
        </div>

        <div class="about-card">
            <img src="../static/image/hostel.jpg" alt="Hostel">
            <div class="card-content">
                <h3><i class="fas fa-bed"></i> Hostel</h3>
                <div class="vision-mission-padding">
                    <p>Safe and comfortable residential accommodation providing a home-away-from-home experience with 24/7 security and essential amenities.</p>
                </div>
            </div>
        </div>

        <div class="about-card">
            <img src="../static/image/lab.jpg" alt="Audio Visual Lab">
            <div class="card-content">
                <h3><i class="fas fa-laptop-code"></i> Audio Visual Lab</h3>
                <div class="vision-mission-padding">
                    <p>A high-tech Audio Visual Lab integrated with advanced computing systems, interactive digital screens, and advanced multimedia tools.</p>
                </div>
            </div>
        </div>

        <div class="about-card">
            <img src="../static/image/library.jpg" alt="Library">
            <div class="card-content">
                <h3><i class="fas fa-book"></i> Library</h3>
                <div class="vision-mission-padding">
                    <p>A vast repository of knowledge featuring a comprehensive collection of books, academic research journals, and modern e-library access nodes.</p>
                </div>
            </div>
        </div>

        <div class="about-card">
            <img src="../static/image/stadium.jpg" alt="Stadium">
            <div class="card-content">
                <h3><i class="fas fa-running"></i> Stadium</h3>
                <div class="vision-mission-padding">
                    <p>A grand outdoor sports complex and stadium designed to host track and field events, football matches, and extensive athletic tournaments.</p>
                </div>
            </div>
        </div>
        <div class="about-card">
            <img src="../static/image/seminar.jpg" alt="Seminar Hall">
            <div class="card-content">
                <h3><i class="fas fa-users"></i> Seminar Hall</h3>
                <div class="vision-mission-padding">
                    <p>A well-structured seminar hall equipped with modern presentation tools, projectors, and comfortable seating for academic discussions and workshops.</p>
                </div>
            </div>
        </div>

    </div>


    <footer>
        <p>&copy; <?php echo date("Y"); ?> Kamla Nehru College for Women. All Rights Reserved.</p>
    </footer>

</body>
</html>
