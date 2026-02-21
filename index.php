<?php
// index.php - Dynamic Homepage with database integration
require_once 'config.php';

// Fetch upcoming events from database
$upcoming_query = "SELECT * FROM events 
                   WHERE event_date >= CURDATE() 
                   ORDER BY event_date ASC 
                   LIMIT 3";
$upcoming_result = mysqli_query($conn, $upcoming_query);

// Fetch featured/highlighted event
$featured_query = "SELECT e.*, COUNT(r.id) as registrations 
                   FROM events e 
                   LEFT JOIN registrations r ON e.id = r.event_id 
                   WHERE e.event_date >= CURDATE() 
                   GROUP BY e.id 
                   ORDER BY e.event_date ASC 
                   LIMIT 1";
$featured_result = mysqli_query($conn, $featured_query);
$featured_event = mysqli_fetch_assoc($featured_result);

// Get total registrations count for stats
$stats_query = "SELECT 
                    (SELECT COUNT(*) FROM events) as total_events,
                    (SELECT COUNT(*) FROM users) as total_users,
                    (SELECT COUNT(*) FROM registrations) as total_registrations
                FROM DUAL";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Calculate days until featured event
$days_until = 0;
if ($featured_event && isset($featured_event['event_date'])) {
    $event_date = new DateTime($featured_event['event_date']);
    $today = new DateTime();
    $interval = $today->diff($event_date);
    $days_until = $interval->days;
}

$current_year = date('Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CollegeFête | Home</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- shared base styles (applied to all pages) -->
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        body { background: #f8fafc; display: flex; flex-direction: column; min-height: 100vh; }
        nav { background: #0b2b40; padding: 1rem 2rem; display: flex; flex-wrap: wrap; gap: 2rem; align-items: center; justify-content: space-between; box-shadow: 0 4px 12px rgba(0,20,10,0.1); }
        nav .logo { font-size: 1.7rem; font-weight: 700; color: #f5c542; letter-spacing: -0.5px; }
        nav .nav-links { display: flex; gap: 2rem; flex-wrap: wrap; }
        nav a { color: #ecfdf5; text-decoration: none; font-weight: 500; transition: 0.2s; padding: 0.3rem 0; border-bottom: 2px solid transparent; }
        nav a:hover, nav a.active { border-bottom-color: #f5c542; color: #f5c542; }
        nav a.active { color: #f5c542; }
        .user-welcome { background: #e6f3f5; padding: 0.5rem 1rem; border-radius: 2rem; color: #0b2b40; font-size: 0.9rem; }
        main { flex: 1; max-width: 1200px; width: 90%; margin: 2.5rem auto; }
        footer { background: #0f172a; color: #cbd5e1; text-align: center; padding: 1.8rem; font-size: 0.95rem; margin-top: 2rem; }
        h1 { font-size: 2.5rem; font-weight: 700; color: #0b2b40; margin-bottom: 0.5rem; }
        .card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 2rem; margin: 2rem 0; }
        .card { background: white; border-radius: 1.5rem; padding: 2rem 1.5rem; box-shadow: 0 8px 20px rgba(0,40,20,0.06); transition: 0.2s; border: 1px solid rgba(0,0,0,0.02); }
        .card:hover { transform: translateY(-5px); box-shadow: 0 18px 30px -8px rgba(11,43,64,0.12); }
        .btn { display: inline-block; background: #0b2b40; color: white; border: none; padding: 0.7rem 2rem; border-radius: 40px; font-weight: 600; font-size: 1rem; cursor: pointer; text-decoration: none; transition: 0.15s; border: 1px solid #0b2b40; }
        .btn:hover { background: #1a4b60; border-color: #1a4b60; }
        .btn-outline { background: transparent; color: #0b2b40; border: 1.5px solid #0b2b40; }
        .btn-outline:hover { background: #eef4f7; }
        hr { margin: 2rem 0; border: 1px solid #dce7ef; }
        .highlight { color: #b76e2e; font-weight: 600; }
        .hero { background: linear-gradient(145deg, #e5f0f5, #ffffff); padding: 2.5rem 2rem; border-radius: 2rem; margin-bottom: 2rem; }
        .event-preview { display: flex; gap: 2rem; flex-wrap: wrap; align-items: center; }
        .event-preview img { width: 100%; max-width: 280px; border-radius: 1.2rem; box-shadow: 0 12px 25px -8px #0b2b4050; }
        .stats-bar { display: flex; gap: 2rem; margin: 1rem 0; flex-wrap: wrap; }
        .stat-item { background: white; padding: 0.8rem 1.5rem; border-radius: 2rem; box-shadow: 0 2px 8px rgba(0,0,0,0.03); }
        .countdown { background: #f5c542; color: #0b2b40; padding: 0.3rem 1rem; border-radius: 2rem; display: inline-block; font-weight: 600; }
        @media (max-width: 600px) { nav { flex-direction: column; text-align: center; } }
    </style>
</head>
<body>
    <nav>
        <span class="logo">🎓 CollegeFête</span>
        <div class="nav-links">
            <a href="index.php" class="active">Home</a>
            <a href="event-registration.php">Event registration</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="contact.php">ContactUs</a>
        </div>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <?php if(isset($_SESSION['user_name'])): ?>
                <span class="user-welcome">
                    <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                </span>
                <a href="logout.php" style="color: #f5c542; text-decoration: none; font-size: 0.9rem;">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            <?php else: ?>
                <a href="login.php" style="color: #f5c542; text-decoration: none;">Login</a>
                <a href="register.php" style="background: #f5c542; color: #0b2b40; padding: 0.4rem 1rem; border-radius: 2rem; text-decoration: none; font-weight: 600;">Register</a>
            <?php endif; ?>
        </div>
    </nav>
    
    <main>
        <div class="hero">
            <h1>Where campus comes alive ✨</h1>
            <p style="font-size: 1.2rem; max-width: 600px; margin: 1rem 0 2rem;">
                Your hub for tech fests, cultural nights, workshops & college meets. 
                <?php echo $stats['total_users']; ?>+ students already registered!
            </p>
            
            <div class="stats-bar">
                <span class="stat-item"><i class="fas fa-calendar"></i> <?php echo $stats['total_events']; ?> events</span>
                <span class="stat-item"><i class="fas fa-users"></i> <?php echo $stats['total_users']; ?> users</span>
                <span class="stat-item"><i class="fas fa-ticket"></i> <?php echo $stats['total_registrations']; ?> registrations</span>
            </div>
            
            <div style="margin-top: 2rem;">
                <a href="event-registration.php" class="btn" style="margin-right: 1rem;">
                    <i class="fas fa-ticket-alt"></i> Register now
                </a>
                <a href="about.php" class="btn btn-outline">
                    <i class="fas fa-info-circle"></i> Explore events
                </a>
            </div>
        </div>

        <?php if($featured_event): ?>
        <div class="event-preview">
            <div style="flex: 1;">
                <span class="countdown">
                    <i class="fas fa-clock"></i> 
                    <?php echo $days_until; ?> days until <?php echo htmlspecialchars($featured_event['event_name']); ?>
                </span>
                
                <h2 style="margin-top: 1rem;">🔥 Featured: <?php echo htmlspecialchars($featured_event['event_name']); ?></h2>
                <p style="margin: 0.8rem 0; line-height: 1.6;">
                    <?php echo htmlspecialchars($featured_event['description']); ?><br>
                    <span class="highlight">
                        <?php echo $featured_event['registrations'] ?? 0; ?> registrations so far · 
                        ₹<?php echo $featured_event['price']; ?> entry
                    </span>
                </p>
                
                <?php if($days_until <= 7 && $days_until > 0): ?>
                    <span style="background: #ff4444; color: white; padding: 0.3rem 1rem; border-radius: 2rem; display: inline-block; margin: 1rem 0;">
                        ⚡ Early bird closes in <?php echo $days_until; ?> days!
                    </span>
                <?php endif; ?>
                
                <a href="event-registration.php?event=<?php echo $featured_event['id']; ?>" style="font-weight: 600; color:#0b2b40; display: inline-block; margin-top: 1rem;">
                    <i class="fas fa-arrow-right"></i> Secure your spot
                </a>
            </div>
            <div style="flex: 0 0 280px; background: #37799e; border-radius: 1.2rem; padding: 2rem; text-align: center; color: #f5c542; font-weight: bold;">
                <i class="fas fa-calendar-alt" style="font-size: 4rem;"></i>
                <p style="margin-top: 1rem;"><?php echo date('M d, Y', strtotime($featured_event['event_date'])); ?></p>
            </div>
        </div>
        <?php endif; ?>

        <hr>

        <h2><i class="fas fa-bolt" style="color: #f5c542;"></i> What's happening</h2>
        <div class="card-grid">
            <?php 
            if($upcoming_result && mysqli_num_rows($upcoming_result) > 0):
                while($event = mysqli_fetch_assoc($upcoming_result)): 
            ?>
            <div class="card">
                <h3>
                    <?php if($event['event_name'] == 'Hackathon 3.0'): ?>💻
                    <?php elseif($event['event_name'] == 'Pro Night: DJ Nakul'): ?>🎵
                    <?php elseif($event['event_name'] == 'Battle of Bands'): ?>🎸
                    <?php elseif($event['event_name'] == 'Robowar'): ?>🤖
                    <?php else: ?>🎉
                    <?php endif; ?>
                    <?php echo htmlspecialchars($event['event_name']); ?>
                </h3>
                <p><?php echo htmlspecialchars($event['description']); ?></p>
                <p style="margin-top: 0.5rem;">
                    <span class="highlight">
                        <i class="fas fa-calendar"></i> <?php echo date('M d', strtotime($event['event_date'])); ?>
                    </span>
                </p>
                <p><small>₹<?php echo $event['price']; ?> · <?php echo $event['max_participants']; ?> spots</small></p>
                <a href="event-registration.php?event_id=<?php echo $event['id']; ?>" style="display: inline-block; margin-top: 1rem; color: #0b2b40; text-decoration: underline;">
                    Register →
                </a>
            </div>
            <?php 
                endwhile;
            else: 
            ?>
            <!-- Fallback static cards if no events in database -->
            <div class="card">
                <h3>🎤 Cultural night</h3>
                <p>Battle of bands, dance, drama & more. 15th April</p>
                <span class="highlight">200+ registrations</span>
            </div>
            <div class="card">
                <h3>🤖 Robotics workshop</h3>
                <p>Hands-on with Arduino & ROS. 18th April</p>
                <span class="highlight">free for CS/EC</span>
            </div>
            <div class="card">
                <h3>📈 Startup pitch</h3>
                <p>IIT alumni jury · win ₹50k seed. 20th April</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Quick CTA for newsletter (optional) -->
        <div style="background: #e5f0f5; border-radius: 2rem; padding: 2rem; margin-top: 2rem; text-align: center;">
            <h3 style="color: #0b2b40;">📧 Get event updates</h3>
            <p style="margin: 1rem 0;">Subscribe to receive reminders about new events & deadlines</p>
            <form style="display: flex; gap: 1rem; max-width: 500px; margin: 0 auto; flex-wrap: wrap; justify-content: center;">
                <input type="email" placeholder="Your email" style="flex: 1; min-width: 250px; padding: 0.8rem 1.5rem; border-radius: 40px; border: 1px solid #ccc;">
                <button type="submit" class="btn" onclick="event.preventDefault(); alert('Newsletter subscription demo - feature coming soon!');">Subscribe</button>
            </form>
        </div>
    </main>
    
    <footer>
        <i class="fas fa-copyright"></i> <?php echo $current_year; ?> CollegeFête — official college event platform. 
        <?php if(isset($_SESSION['user_id'])): ?>
            <br><small>Logged in as <?php echo htmlspecialchars($_SESSION['user_name']); ?></small>
        <?php endif; ?>
        <br><small style="color: #64748b;">v2.0 · <?php echo $stats['total_events']; ?> active events</small>
    </footer>
</body>
</html>