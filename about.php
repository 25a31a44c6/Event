<?php
// about.php - Dynamic About page with database stats
require_once 'config.php';

// Fetch real statistics from database
$stats_query = "SELECT 
                    (SELECT COUNT(*) FROM events) as total_events,
                    (SELECT COUNT(DISTINCT user_id) FROM registrations) as total_participants,
                    (SELECT COUNT(*) FROM users) as total_users,
                    (SELECT COUNT(DISTINCT event_id) FROM registrations) as active_events
                FROM DUAL";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// If no data yet, use default values
if (!$stats) {
    $stats = [
        'total_events' => 32,
        'total_participants' => 4200,
        'total_users' => 1500,
        'active_events' => 15
    ];
}

// Get current year for copyright
$current_year = date('Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About · CollegeFête</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #f8fafc; display: flex; flex-direction: column; min-height: 100vh; }
        nav { background: #0b2b40; padding: 1rem 2rem; display: flex; flex-wrap: wrap; gap: 2rem; align-items: center; justify-content: space-between; }
        nav .logo { font-size: 1.7rem; font-weight: 700; color: #f5c542; }
        nav .nav-links { display: flex; gap: 2rem; flex-wrap: wrap; }
        nav a { color: #ecfdf5; text-decoration: none; font-weight: 500; border-bottom: 2px solid transparent; transition: 0.2s; }
        nav a:hover, nav a.active { border-bottom-color: #f5c542; color: #f5c542; }
        nav a.active { color: #f5c542; }
        main { flex: 1; max-width: 950px; width: 90%; margin: 2.5rem auto; }
        footer { background: #0f172a; color: #cbd5e1; text-align: center; padding: 1.8rem; margin-top: 2rem; }
        h1 { color: #0b2b40; font-size: 2.4rem; }
        .about-card { background: white; border-radius: 2rem; padding: 2.5rem; box-shadow: 0 12px 30px rgba(0,20,0,0.02); margin-top: 1.5rem; }
        .milestone { display: flex; gap: 1.2rem; margin: 2rem 0; flex-wrap: wrap; }
        .milestone-item { background: #ecf7fa; border-radius: 2rem; padding: 1.5rem; flex: 1 1 160px; text-align: center; transition: transform 0.3s; }
        .milestone-item:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .number { font-size: 2.2rem; font-weight: 800; color: #b76e2e; }
        .quote { font-style: italic; border-left: 6px solid #f5c542; padding-left: 1.8rem; margin: 2rem 0; background: #f9f5e8; padding: 1.5rem; border-radius: 1rem; }
        .team-section { margin-top: 2rem; padding: 1rem; background: #f0f7fa; border-radius: 1.5rem; }
        .user-welcome { background: #e6f3f5; padding: 0.5rem 1rem; border-radius: 2rem; color: #0b2b40; }
        @media (max-width: 600px) { nav { flex-direction: column; text-align: center; } }
    </style>
</head>
<body>
    <nav>
        <span class="logo">🎓 CollegeFête</span>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="event-registration.php">Event registration</a>
            <a href="about.php" class="active">About</a>
            <a href="services.php">Services</a>
            <a href="contact.php">ContactUs</a>
        </div>
        <?php if(isset($_SESSION['user_name'])): ?>
            <span class="user-welcome">👋 <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        <?php endif; ?>
    </nav>
    
    <main>
        <h1>🧑‍🏫 About CollegeFête</h1>
        <div class="about-card">
            <p style="font-size: 1.3rem; margin-bottom: 1.5rem;">We're a student-run collective making event registration seamless for every campus club & department.</p>
            
            <p>Started in 2022 by three engineering students who were tired of messy google forms and lost registrations. Today CollegeFête is the central hub for <?php echo $stats['total_events']; ?>+ college events, <?php echo $stats['active_events']; ?> active fests and <?php echo number_format($stats['total_participants']); ?>+ participants.</p>
            
            <div class="milestone">
                <div class="milestone-item">
                    <span class="number"><?php echo $stats['total_events']; ?>+</span><br>
                    events hosted
                </div>
                <div class="milestone-item">
                    <span class="number"><?php echo number_format($stats['total_participants']/1000, 1); ?>k</span><br>
                    active users
                </div>
                <div class="milestone-item">
                    <span class="number"><?php echo $stats['active_events']; ?></span><br>
                    clubs onboard
                </div>
            </div>
            
            <div class="quote">
                “One platform, zero confusion — that's our promise.” — founders
                <div style="margin-top: 1rem; font-size: 0.9rem; color: #666;">
                    <?php 
                    // Get founder names from database (if you have a founders table)
                    $founders_query = "SELECT fullname FROM users WHERE id IN (1,2,3)";
                    $founders_result = mysqli_query($conn, $founders_query);
                    if($founders_result && mysqli_num_rows($founders_result) > 0) {
                        $founders = [];
                        while($f = mysqli_fetch_assoc($founders_result)) {
                            $founders[] = $f['fullname'];
                        }
                        echo "✨ " . implode(", ", $founders);
                    }
                    ?>
                </div>
            </div>
            
            <p style="margin-top: 1.5rem;">Our team is spread across CSE, design & business, but we all love building tools that make college life easier. The platform is free for all recognized college events.</p>
            
            <div class="team-section">
                <h3 style="color: #0b2b40; margin-bottom: 1rem;">🌱 Latest team members</h3>
                <ul style="list-style: none; display: flex; gap: 1rem; flex-wrap: wrap;">
                    <?php
                    // Fetch recent users as "team members"
                    $team_query = "SELECT fullname, created_at FROM users ORDER BY id DESC LIMIT 4";
                    $team_result = mysqli_query($conn, $team_query);
                    while($member = mysqli_fetch_assoc($team_result)) {
                        echo "<li style='background: white; padding: 0.5rem 1rem; border-radius: 2rem; box-shadow: 0 2px 5px rgba(0,0,0,0.05);'>";
                        echo "👤 " . htmlspecialchars($member['fullname']);
                        echo "</li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </main>
    
    <footer>
        © <?php echo $current_year; ?> CollegeFête — student first, always.
        <br>
        <small style="color: #64748b;">v2.0 · running on LAMP stack</small>
    </footer>
</body>
</html>