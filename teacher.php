<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Adaptive Mentor Counsellor Portal</title>
    <style>
        /* Common CSS styling similar to student view */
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
            color: #e88d59;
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
	    font-size: 25px;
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

	.dashboard-metrics {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }

        .metric-card {
            background: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            padding: 20px;
            width: 250px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .metric-card:hover {
            transform: scale(1.05);
        }

        .metric-card h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

	
	.table-container {
            overflow-x: auto;
            margin: 20px 0;
        }

        table {
            width: 100%;
            margin: auto;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: linear-gradient(135deg, #1c1f87, #3a3cc5);
            color: white;
            font-weight: bold;
        }

        tr:hover {
            background-color: #f1f9ff;
        }

	/* Cards for Student Profiles */
        .student-profiles {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .student-card {
            background: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            padding: 20px;
            width: 300px;
            transition: transform 0.3s ease;
        }

        .student-card:hover {
            transform: scale(1.05);
        }

        .student-card h3 {
            color: #1c1f87;
            margin-bottom: 10px;
        }

        .student-info {
            margin: 5px 0;
            font-size: 0.95rem;
        }
 /* Notifications */
.notification-panel {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    max-width: 900px;
    margin: auto;
    text-align: center;
}

.notification-panel h2 {
    color: #1c1f87;
    margin-bottom: 15px;
}

.notification-table {
    width: 100%;
    border-collapse: collapse;
    background-color: #ffffff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    border-radius: 8px;
    overflow: hidden;
}

.notification-table th, .notification-table td {
    padding: 15px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

.notification-table th {
    background: linear-gradient(135deg, #1c1f87, #3a3cc5);
    color: white;
    font-weight: bold;
}

.notification-table tr:nth-child(even) {
    background-color: #f1f9ff;
}

.notification-table tr:hover {
    background-color: #e3f2fd;
}

.time-badge {
    font-size: 0.85rem;
    color: white;
    background: #f6a06e;
    padding: 5px 10px;
    border-radius: 5px;
    font-weight: bold;
}


/* Footer Styling */
        footer {
            background-color: #0e1156;
            color: white;
            text-align: center;
            padding: 20px;
            width: 100%;
	    position: relative;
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

        /* Home Page Background Image */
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
            <h1>Adaptive Mentor</h1>
        </div>
        <ul>
            <li><a href="#" onclick="showTab('home')">Home</a></li>
            <li><a href="#" onclick="showTab('dashboard')">Dashboard</a></li>
            <li><a href="#" onclick="showTab('progress')">Progress</a></li>
            <li><a href="#" onclick="showTab('student')">Student Profiles</a></li>
	    <li><a href="#" onclick="showTab('notification')">Notifications</a></li>
	    <li><a href="#" onclick="showTab('logout')">Logout</a></li>
        </ul>
    </nav>
<div id="home" class="container active home">
        <h1 style="color: #edbb99;">Welcome Counsellor</h1>
        <h3 style="color: #edbb99;">Manage your classes, student progress, and resources with Adaptive Mentor.</h3>
    </div>

    <!-- Dashboard Overview Section -->
<div id="dashboard" class="container">
    <header><h1>Dashboard Overview</h1></header>
    <div class="dashboard-metrics">

        <!-- Total Students -->
        <div class="metric-card">
            <h3>Total Students</h3>
            <p>
                <?php
                    $query = "SELECT COUNT(*) as total FROM students";
                    $result = $conn->query($query);
                    $row = $result->fetch_assoc();
                    echo $row['total'];
                ?>
            </p>
        </div>

        <!-- Average Progress -->
        <div class="metric-card">
            <h3>Average Progress</h3>
            <p>
                <?php
                    $query = "SELECT AVG(progress) as avg FROM students WHERE progress IS NOT NULL";
                    $result = $conn->query($query);
                    $row = $result->fetch_assoc();
                    echo round($row['avg'], 1) . "%";
                ?>
            </p>
        </div>

        <!-- Available Courses (considered all as active) -->
        <div class="metric-card">
            <h3>Available Courses</h3>
            <p>
                <?php
                    $query = "SELECT COUNT(*) as total FROM courses";
                    $result = $conn->query($query);
                    $row = $result->fetch_assoc();
                    echo $row['total'];
                ?>
            </p>
        </div>

        <!-- Upcoming Event (Static for now) -->
        <div class="metric-card">
            <h3>Upcoming Event</h3>
            <p>Project Exhibition - June 15</p>
        </div>

    </div>
</div>

<!-- Progress Report Section -->
    <div id="progress" class="container">
        <header><h1>Progress Report</h1></header>
        <section class="progress-table">
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>Progress (%)</th>
                    <th>Last Activity</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
        <?php
        $query = "SELECT * FROM student_progress";
        $result = $conn->query($query);

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['student_name']}</td>
                <td>{$row['class_name']}</td>
                <td>{$row['progress_percentage']}%</td>
                <td>{$row['last_activity']}</td>
                <td>{$row['remarks']}</td>
            </tr>";
        }
        ?>
   	 </tbody>        
    </table>
    </section>
    </div>

<!-- Student Profiles Section -->
    <div id="student" class="container">
    <header><h1>Student Profiles</h1></header>
    <div class="student-profiles" id="studentCards">
        <!-- Student cards will be loaded here -->
    </div>
</div>



<!-- Notification Panel -->
<div id="notification" class="container">
    <h1>Notifications</h1>
    <div class="notification-panel">
        <h2>Student Assistance Requests</h2>
            <table class="notification-table">
    <?php include 'get_notifications_table.php'; ?>
</table>
    </div>
</div>


<!-- Logout Section -->
    		<div id="logout" class="container">
        		<h1>Logout</h1>
        		<p>You have been logged out successfully. <a href="#">Login Again</a></p>
    		</div>



    <footer>
        <p>&copy; 2024 Adaptive Mentor. All rights reserved.</p>
        <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
    </footer>

    <script>

fetch('get_students1.php')
        .then(response => response.text())
        .then(data => {
            document.getElementById('studentCards').innerHTML = data;
        })
        .catch(error => {
            console.error('Error loading student profiles:', error);
        });


        function showTab(tab) {
            const tabs = document.querySelectorAll('.container');
            tabs.forEach(t => t.classList.remove('active'));
            document.getElementById(tab).classList.add('active');
        }
    </script>
</body>
</html>