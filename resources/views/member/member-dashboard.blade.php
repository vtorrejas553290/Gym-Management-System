<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/member-dashboard.css') }}">
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2 class="logo">GymBro</h2>

        <a class="active" href="#">Dashboard</a>
        <a href="#">My Membership</a>
        <a href="#">My Schedule</a>
        <a href="#">Personal Trainers</a>
        <a href="#">My Trainer</a>
        <a href="#">Progress</a>
        <a href="#">Payments</a>
        <a href="#">Profile</a>
    </aside>

    <!-- Main Content -->
    <main class="main">

        <!-- Header -->
        <div class="header">
            <div>
                <h1>Welcome back, Member!</h1>
                <p>Here’s your fitness overview</p>
            </div>

            <div class="user-box">
                <div>
                    <strong>User</strong>
                    <p>vincent@example.com</p>
                </div>
                <span class="badge">Member</span>
            </div>
        </div>

        <!-- Cards -->
        <div class="cards">

            <div class="card">
                <h4>Current Plan</h4>
                <h2>Premium</h2>
                <small>3 Months</small>
            </div>

            <div class="card">
                <h4>Remaining Days</h4>
                <h2>68</h2>
                <small>Until renewal</small>
            </div>

            <div class="card">
                <h4>Sessions This Week</h4>
                <h2>4</h2>
                <small>2 remaining</small>
            </div>

            <div class="card">
                <h4>Assigned Trainer</h4>
                <h2>Mike Chen</h2>
                <small>Fitness Specialist</small>
            </div>

        </div>

        <!-- Membership -->
        <div class="membership">
            <div>
                <h3>Premium Membership</h3>
                <p>3 Months Plan - Active</p>
                <small>Jan 10, 2026 - Apr 10, 2026 | 68 days left</small>
            </div>

            <button>View Details</button>
        </div>

        <!-- Sessions -->
        <div class="section">
            <h3>Upcoming Sessions</h3>

            <div class="session">
                <div>
                    <strong>Personal Training</strong>
                    <p>with Mike Chen</p>
                </div>
                <div class="time">
                    Monday, Apr 6<br>10:00 AM - 1 hour
                </div>
            </div>

            <div class="session">
                <div>
                    <strong>HIIT Class</strong>
                    <p>with Sarah Johnson</p>
                </div>
                <div class="time">
                    Tuesday, Apr 7<br>6:00 PM - 45 mins
                </div>
            </div>

            <div class="session">
                <div>
                    <strong>Yoga Session</strong>
                    <p>with Emma Wilson</p>
                </div>
                <div class="time">
                    Wednesday, Apr 8<br>7:00 AM - 1 hour
                </div>
            </div>

        </div>

        <!-- Actions -->
        <div class="actions">

            <div class="action-box">
                <h4>Book a Session</h4>
                <p>Schedule new training</p>
            </div>

            <div class="action-box">
                <h4>Track Progress</h4>
                <p>View your achievements</p>
            </div>

            <div class="action-box">
                <h4>Make Payment</h4>
                <p>Renew membership</p>
            </div>

        </div>

    </main>
</div>

</body>
</html>