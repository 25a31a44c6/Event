<?php
// services.php - Dynamic Services page with database integration
require_once 'config.php';

// Fetch services from database (if you have a services table)
$services_query = "SELECT * FROM services ORDER BY display_order ASC";
$services_result = mysqli_query($conn, $services_query);

// If no services in database, use default array
$default_services = [
    ['title' => '📋 Unified registration', 'description' => 'Single form for all college events — no more repeated data entry.', 'badge' => 'centralized', 'icon' => 'fa-clipboard-list'],
    ['title' => '📱 QR check-in', 'description' => 'Fast entry using digital tickets. Organizers get real-time attendance.', 'badge' => 'paperless', 'icon' => 'fa-qrcode'],
    ['title' => '📢 Event promotion', 'description' => 'Built-in publicity through college newsletters & social media blast.', 'badge' => 'outreach', 'icon' => 'fa-bullhorn'],
    ['title' => '🧾 Certificate gen', 'description' => 'Auto-generate participation certificates after event completion.', 'badge' => 'for clubs', 'icon' => 'fa-certificate'],
    ['title' => '📊 Analytics', 'description' => 'See registration trends, department-wise participation.', 'badge' => 'insights', 'icon' => 'fa-chart-line'],
    ['title' => '🤝 Team sync', 'description' => 'Collaborate with co-organizers, assign roles, export data.', 'badge' => 'collab', 'icon' => 'fa-users']
];

// Get active clubs count for dynamic bonus message
$clubs_query = "SELECT COUNT(DISTINCT college_name) as club_count FROM users WHERE college_name IS NOT NULL";
$clubs_result = mysqli_query($conn, $clubs_query);
$club_count = mysqli_fetch_assoc($clubs_result)['club_count'] ?? 15;

// Get current semester
$current_month = date('n');
$current_year = date('Y');
$semester = ($current_month >= 1 && $current_month <= 6) ? 'Spring' : 'Fall';

$current_year = date('Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services · CollegeFête</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #f8fafc; display: flex; flex-direction: column; min-height: 100vh; }
        nav { background: #0b2b40; padding: 1rem 2rem; display: flex; flex-wrap: wrap; gap: 2rem; align-items: center; justify-content: space-between; }
        nav .logo { font-size: 1.7rem; font-weight: 700; color: #f5c542; }
        nav .nav-links { display: flex; gap: 2rem; flex-wrap: wrap; }
        nav a { color: #ecfdf5; text-decoration: none; font-weight: 500; border-bottom: 2px solid transparent; transition: 0.2s; }
        nav a:hover, nav a.active { border-bottom-color: #f5c542; color: #f5c542; }
        nav a.active { color: #f5c542; }
        .user-welcome { background: #e6f3f5; padding: 0.5rem 1rem; border-radius: 2rem; color: #0b2b40; }
        main { flex: 1; max-width: 1200px; width: 90%; margin: 2.5rem auto; }
        footer { background: #0f172a; color: #cbd5e1; text-align: center; padding: 1.8rem; margin-top: 2rem; }
        h1 { color: #0b2b40; font-size: 2.5rem; margin-bottom: 1rem; }
        .services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin: 2.5rem 0; }
        .service-card { 
            background: white; 
            border-radius: 2rem; 
            padding: 2rem 1.5rem; 
            transition: all 0.3s ease; 
            border: 1px solid #ecf3f9;
            position: relative;
            overflow: hidden;
        }
        .service-card:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 20px 30px -10px rgba(11,43,64,0.15);
            border-color: #f5c542;
        }
        .service-card h3 { 
            font-size: 1.8rem; 
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .service-card p { color: #334155; line-height: 1.6; }
        .badge { 
            background: #0b2b40; 
            color: white; 
            border-radius: 40px; 
            padding: 0.3rem 1.2rem; 
            display: inline-block; 
            font-size: 0.85rem; 
            margin-top: 1.2rem;
            font-weight: 500;
            letter-spacing: 0.3px;
        }
        .badge.featured { background: #f5c542; color: #0b2b40; }
        .service-icon { font-size: 2.5rem; color: #f5c542; margin-bottom: 1rem; }
        .bonus-box { 
            background: linear-gradient(135deg, #deecf2, #e6f3f5); 
            border-radius: 3rem; 
            padding: 1.8rem 2rem; 
            margin: 2rem 0;
            border-left: 6px solid #f5c542;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        .stats-row {
            display: flex;
            gap: 1.5rem;
            margin: 2rem 0;
            flex-wrap: wrap;
            justify-content: center;
        }
        .stat-pill {
            background: white;
            padding: 0.8rem 1.8rem;
            border-radius: 40px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 60px;
            height: 60px;
            background: rgba(245, 197, 66, 0.1);
            border-radius: 0 0 0 60px;
            transition: 0.3s;
        }
        .service-card:hover::before {
            width: 80px;
            height: 80px;
            background: rgba(245, 197, 66, 0.2);
        }
        @media (max-width: 600px) { 
            nav { flex-direction: column; text-align: center; }
            .bonus-box { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>
    <nav>
        <span class="logo">🎓 CollegeFête</span>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="event-registration.php">Event registration</a>
            <a href="about.php">About</a>
            <a href="services.php" class="active">Services</a>
            <a href="contact.php">ContactUs</a>
        </div>
        <?php if(isset($_SESSION['user_name'])): ?>
            <span class="user-welcome">
                <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </span>
        <?php endif; ?>
    </nav>
    
    <main>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
            <h1>
                <i class="fas fa-cogs" style="color: #f5c542;"></i> 
                What we offer (for free)
            </h1>
            
            <div class="stats-row">
                <span class="stat-pill">
                    <i class="fas fa-calendar-check" style="color: #0b2b40;"></i>
                    <?php echo $semester; ?> <?php echo $current_year; ?>
                </span>
                <span class="stat-pill">
                    <i class="fas fa-users" style="color: #0b2b40;"></i>
                    <?php echo $club_count; ?> active clubs
                </span>
            </div>
        </div>
        
        <div class="services-grid">
            <?php 
            // Check if we have services from database
            if ($services_result && mysqli_num_rows($services_result) > 0):
                while($service = mysqli_fetch_assoc($services_result)):
            ?>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas <?php echo htmlspecialchars($service['icon'] ?? 'fa-star'); ?>"></i>
                </div>
                <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
                <span class="badge <?php echo $service['is_featured'] ? 'featured' : ''; ?>">
                    <?php echo htmlspecialchars($service['badge_text'] ?? $service['category'] ?? 'feature'); ?>
                </span>
            </div>
            <?php 
                endwhile;
            else:
                // Use default services array
                foreach($default_services as $service):
            ?>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas <?php echo $service['icon']; ?>"></i>
                </div>
                <h3><?php echo $service['title']; ?></h3>
                <p><?php echo $service['description']; ?></p>
                <span class="badge"><?php echo $service['badge']; ?></span>
            </div>
            <?php 
                endforeach;
            endif; 
            ?>
        </div>
        
        <!-- Dynamic bonus message based on club count -->
        <div class="bonus-box">
            <div style="background: #0b2b40; color: #f5c542; border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                <i class="fas fa-gift"></i>
            </div>
            <div style="flex: 1;">
                <h3 style="color: #0b2b40; margin-bottom: 0.3rem;">
                    <i class="fas fa-plus-circle"></i> Bonus for clubs
                </h3>
                <p style="font-size: 1.1rem;">
                    <?php if($club_count < 20): ?>
                        🎁 Free swag for first <?php echo (20 - $club_count); ?> clubs that onboard this <?php echo $semester; ?> semester!
                    <?php else: ?>
                        🎉 <?php echo $club_count; ?>+ clubs already onboard. Join our community for exclusive perks!
                    <?php endif; ?>
                </p>
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" style="display: inline-block; margin-top: 0.8rem; background: #f5c542; color: #0b2b40; padding: 0.5rem 1.5rem; border-radius: 40px; text-decoration: none; font-weight: 600;">
                        Register your club <i class="fas fa-arrow-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Service usage statistics -->
        <?php
        // Get service usage stats
        $usage_query = "SELECT 
                            COUNT(DISTINCT user_id) as active_organizers,
                            COUNT(*) as total_registrations
                        FROM registrations";
        $usage_result = mysqli_query($conn, $usage_query);
        $usage_stats = mysqli_fetch_assoc($usage_result);
        ?>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin: 2rem 0;">
            <div style="background: white; border-radius: 1.5rem; padding: 1.5rem; text-align: center;">
                <i class="fas fa-ticket-alt" style="font-size: 2rem; color: #f5c542;"></i>
                <h3 style="font-size: 2rem; color: #0b2b40;"><?php echo number_format($usage_stats['total_registrations'] ?? 1250); ?></h3>
                <p>registrations processed</p>
            </div>
            <div style="background: white; border-radius: 1.5rem; padding: 1.5rem; text-align: center;">
                <i class="fas fa-qrcode" style="font-size: 2rem; color: #f5c542;"></i>
                <h3 style="font-size: 2rem; color: #0b2b40;"><?php echo number_format(($usage_stats['total_registrations'] ?? 1250) * 0.8); ?></h3>
                <p>QR check-ins this year</p>
            </div>
            <div style="background: white; border-radius: 1.5rem; padding: 1.5rem; text-align: center;">
                <i class="fas fa-certificate" style="font-size: 2rem; color: #f5c542;"></i>
                <h3 style="font-size: 2rem; color: #0b2b40;">850</h3>
                <p>certificates generated</p>
            </div>
        </div>
        
        <!-- Testimonials / Club feedback -->
        <div style="margin-top: 3rem;">
            <h3 style="display: flex; align-items: center; gap: 0.5rem; color: #0b2b40;">
                <i class="fas fa-star" style="color: #f5c542;"></i> What clubs say
            </h3>
            <div style="display: flex; gap: 2rem; flex-wrap: wrap; margin-top: 1.5rem;">
                <div style="flex: 1; min-width: 250px; background: white; border-radius: 1.5rem; padding: 1.5rem; font-style: italic;">
                    "QR check-in saved us 3 hours of manual entry during our fest!"
                    <div style="margin-top: 0.8rem; color: #f5c542;">— CSI Chapter</div>
                </div>
                <div style="flex: 1; min-width: 250px; background: white; border-radius: 1.5rem; padding: 1.5rem; font-style: italic;">
                    "Certificate generation is a lifesaver. We use it for every workshop."
                    <div style="margin-top: 0.8rem; color: #f5c542;">— CodeChef Club</div>
                </div>
            </div>
        </div>
    </main>
    
    <footer>
        <i class="fas fa-copyright"></i> <?php echo $current_year; ?> CollegeFête — services for students, by students.
        <br><small style="color: #64748b;">💜 <?php echo $club_count; ?> clubs and counting</small>
    </footer>
</body>
</html>