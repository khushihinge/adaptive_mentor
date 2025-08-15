<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Adaptive Mentor Student Portal</title>
    <style>
        /* Inherit common CSS from the admin view */
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
	    overflow-x: hidden;
            font-family: Arial, sans-serif;
            background-color: white;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        nav {
            color: #ADD8E6;
            background-color: #0e1156;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
        }
        .logo img {
            height: 40px;
            width: 40px;
            margin-right: 10px;
        }
        .logo h1 {
            color: white;
            margin: 0;
            font-size: 1.5rem;
        }
        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            display: flex;
        }
        nav ul li {
            display: inline;
            margin-right: 15px;
        }
        nav ul li a {
            color: #f6a06e;
            text-decoration: none;
            padding: 10px 20px;
        }
        nav ul li a:hover {
            background-color: #aed6f1;
            color: black;
        }

        .container {
            padding: 2rem;
            display: none;
            position: relative;
            z-index: 1;
            flex: 1;
        }

        .active {
            display: block;
        }

        h1, h2 {
            color: #0e1156;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            padding: 1rem;
            margin: 1rem 0;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .btn {
            background-color: #0e1156;
            color: #f5b892;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn:hover {
            background-color: #f5b892;
            color: #0e1156;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        footer {
            background-color: #0e1156;
            color: white;
            text-align: center;
            padding: 20px;
            position: relative;
            width: 100%;
            font-size: 0.75rem;
        }
        footer p {
            margin: 0;
            font-size: 0.9rem;
        }
        footer a {
            color: #eb984e;
            text-decoration: none;
        }
        footer a:hover {
            color: #aed6f1;
        }

        .home.active {
            background-image: url('am5.png');
            background-size: cover;
            background-position: center;
            color: #edbb99;
            height: calc(100vh - 130px);
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            flex-direction: column;
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo">
            <img src="logo4.jpg" alt="Logo">
            <h1 style="color: #e88d59;">Adaptive Mentor</h1>
        </div>
        <ul>
            <li><a href="#" onclick="showTab('home')">Home</a></li>
            <li><a href="#" onclick="showTab('courses')">My Courses</a></li>
            <li><a href="#" onclick="showTab('progress')">Progress</a></li>
            <li><a href="#" onclick="showTab('resources')">Resources</a></li>
            <li><a href="#" onclick="showTab('logout')">Logout</a></li>
        </ul>
    </nav>

    <div id="home" class="container active home">
        <h1 style="color: #edbb99;">Welcome Student</h1>
        <h3 style="color: #edbb99;">Explore your courses and track your learning journey on Adaptive Mentor.</h3>
    </div>

    <div id="courses" class="container">
        <h1>My Courses</h1>
        <div class="card">
            <h2>Web Development Basics</h2>
            <p>Progress: 60%</p>
           <a class="btn" href="wdb_course/unit1/index.html">Continue Learning</a>

        </div>
        <div class="card">
            <h2>Introduction to Data Science</h2>
            <p>Progress: 45%</p>
           <a class="btn" href="ids_course/unit1/index.html">Continue Learning</a>


        </div>
        <div class="card">
            <h2>Design Fundamentals</h2>
            <p>Progress: 20%</p>
           <a class="btn" href="df_course/unit1/index.html">Continue Learning</a>


        </div>
    </div>

    <div id="progress" class="container">
        <h1>My Progress</h1>
        <div class="card">
            <h2>Overall Course Completion</h2>
            <p>You have completed 55% of your courses.</p>
            <a href="report.php" class="btn">View Detailed Report</a>
        </div>
    </div>

    <div id="resources" class="container">
        <h1>Learning Resources</h1>
        <div class="card">
            <h2>Web Development Guide</h2>
            <p>Additional materials and project files to enhance your learning.</p>
            <a href="https://www.infobooks.org/free-pdf-books/computers/web-development/" target="_blank">
                <button class="btn">Download</button>
            </a>
        </div>
        <div class="card">
            <h2>Data Science Handbook</h2>
            <p>Practice datasets and exercises to master your skills.</p>
            <a href="https://archive.org/details/the-data-science-handbook" target="_blank">
                <button class="btn">Download</button>
            </a>
        </div>
        <div class="card">
            <h2>Design Fundamentals Notes</h2>
            <p>Key design concepts and exercises to build strong fundamentals.</p>
            <a href="https://pergatory.mit.edu/resources/FUNdaMENTALs%20Book%20pdf/FUNdaMENTALs%20Topic%201.PDF" target="_blank">
                <button class="btn">Download</button>
            </a>
        </div>
    </div>

    <div id="logout" class="container">
        <h1>Logout</h1>
        <p>You have been logged out successfully. <a href="#">Login Again</a></p>
    </div>

    <footer>
        <p>&copy; 2024 Adaptive Mentor. All rights reserved.</p>
        <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
    </footer>

    <script>
        function showTab(tab) {
            const tabs = document.querySelectorAll('.container');
            tabs.forEach(t => {
                t.classList.remove('active');
                if (t.id !== 'home') {
                    t.style.backgroundImage = 'none';
                }
            });
            document.getElementById(tab).classList.add('active');
        }
    </script>

</body>
</html>
