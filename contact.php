<?php
// contact.php - Dynamic Contact page with message storage
require_once 'config.php';

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject'] ?? 'General Inquiry');
    $message = sanitize($_POST['message']);
    
    // Validation
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = "Please fill in all required fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Please enter a valid email address";
    } else {
        // Insert into database
        $insert_query = "INSERT INTO contact_messages (name, email, subject, message, user_id) 
                        VALUES ('$name', '$email', '$subject', '$message', " . 
                        (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "NULL") . ")";
        
        if (mysqli_query($conn, $insert_query)) {
            $success_message = "Thank you! Your message has been sent. We'll reply within 12 hours.";
            
            // Optional: Send email notification (if configured)
            // mail($email, "Thank you for contacting CollegeFête", "We received your message...");
        } else {
            $error_message = "Failed to send message. Please try again.";
        }
    }
}

// Fetch contact information from database (if you have a settings table)
$contact_info_query = "SELECT * FROM contact_info WHERE id = 1";
$contact_info_result = mysqli_query($conn, $contact_info_query);
$contact_info = mysqli_fetch_assoc($contact_info_result);

// Default contact info if not in database
if (!$contact_info) {
    $contact_info = [
        'address' => 'Student Activity Center, Room 203, North Campus',
        'email' => 'hello@collegefete.edu',
        'phone' => '+91 98765 43210',
        'social' => '@collegefete (insta & telegram)',
        'partnerships_email' => 'partnerships@collegefete.edu',
        'response_time' => '12h'
    ];
}

// Get current user info if logged in
$user_name = '';
$user_email = '';
if (isset($_SESSION['user_id'])) {
    $user_query = "SELECT fullname, email FROM users WHERE id = " . $_SESSION['user_id'];
    $user_result = mysqli_query($conn, $user_query);
    if ($user_row = mysqli_fetch_assoc($user_result)) {
        $user_name = $user_row['fullname'];
        $user_email = $user_row['email'];
    }
}

$current_year = date('Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ContactUs · CollegeFête</title>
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
        main { flex: 1; max-width: 900px; width: 90%; margin: 2.5rem auto; }
        footer { background: #0f172a; color: #cbd5e1; text-align: center; padding: 1.8rem; margin-top: 2rem; }
        h1 { color: #0b2b40; margin-bottom: 1.5rem; }
        .contact-row { display: flex; flex-wrap: wrap; gap: 2rem; margin: 1rem 0; }
        .contact-info { background: white; border-radius: 2rem; padding: 2rem; flex: 1 1 260px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); }
        .contact-form { background: white; border-radius: 2rem; padding: 2rem; flex: 2 1 360px; box-shadow: 0 10px 25px rgba(0,0,0,0.03); }
        .form-group { margin-bottom: 1.5rem; }
        input, textarea, select { width: 100%; padding: 0.8rem 1.2rem; border: 1.5px solid #d4e0e8; border-radius: 1.5rem; font-size: 1rem; transition: 0.2s; }
        input:focus, textarea:focus, select:focus { outline: none; border-color: #0b2b40; box-shadow: 0 0 0 3px rgba(11,43,64,0.1); }
        .btn { background: #0b2b40; color: white; border: none; padding: 0.8rem 2.5rem; border-radius: 40px; font-weight: 600; cursor: pointer; font-size: 1rem; transition: 0.2s; }
        .btn:hover { background: #1f4a60; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(11,43,64,0.2); }
        .contact-detail { margin: 1.2rem 0; display: flex; align-items: center; gap: 1rem; padding: 0.5rem; border-radius: 1rem; transition: 0.2s; }
        .contact-detail:hover { background: #f0f9ff; }
        .alert { padding: 1rem; border-radius: 1rem; margin-bottom: 1.5rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .social-links { display: flex; gap: 1rem; margin-top: 1.5rem; }
        .social-links a { color: #0b2b40; font-size: 1.5rem; text-decoration: none; }
        .map-placeholder { background: #e2e8f0; height: 120px; border-radius: 1rem; margin: 1.5rem 0; display: flex; align-items: center; justify-content: center; color: #475569; }
        @media (max-width: 600px) { nav { flex-direction: column; text-align: center; } }
    </style>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <nav>
        <span class="logo">🎓 CollegeFête</span>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="event-registration.php">Event registration</a>
            <a href="about.php">About</a>
            <a href="services.php">Services</a>
            <a href="contact.php" class="active">ContactUs</a>
        </div>
        <?php if(isset($_SESSION['user_name'])): ?>
            <span class="user-welcome">👋 <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        <?php endif; ?>
    </nav>
    
    <main>
        <h1><i class="fas fa-envelope" style="color: #0b2b40;"></i> Contact Us</h1>
        
        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="contact-row">
            <div class="contact-info">
                <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-map-marker-alt" style="color: #f5c542;"></i> Campus Office
                </h3>
                
                <div class="contact-detail">
                    <i class="fas fa-map-pin" style="font-size: 1.3rem; width: 2rem; color: #0b2b40;"></i>
                    <span><?php echo htmlspecialchars($contact_info['address']); ?></span>
                </div>
                
                <div class="contact-detail">
                    <i class="fas fa-envelope" style="font-size: 1.3rem; width: 2rem; color: #0b2b40;"></i>
                    <span><?php echo htmlspecialchars($contact_info['email']); ?></span>
                </div>
                
                <div class="contact-detail">
                    <i class="fas fa-phone-alt" style="font-size: 1.3rem; width: 2rem; color: #0b2b40;"></i>
                    <span><?php echo htmlspecialchars($contact_info['phone']); ?> (10am–5pm)</span>
                </div>
                
                <div class="contact-detail">
                    <i class="fab fa-instagram" style="font-size: 1.3rem; width: 2rem; color: #0b2b40;"></i>
                    <span><?php echo htmlspecialchars($contact_info['social']); ?></span>
                </div>
                
                <hr style="margin: 1.8rem 0; opacity: 0.3;">
                
                <p style="display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-handshake" style="color: #f5c542;"></i>
                    <strong>For clubs / sponsorship:</strong>
                </p>
                <p style="margin-top: 0.3rem; background: #ecf7fa; padding: 0.5rem 1rem; border-radius: 2rem;">
                    <?php echo htmlspecialchars($contact_info['partnerships_email']); ?>
                </p>

                <div class="social-links">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-telegram"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>

                <div class="map-placeholder">
                    <i class="fas fa-map" style="margin-right: 0.5rem;"></i> 📍 Google Maps integration (API key needed)
                </div>
            </div>
            
            <div class="contact-form">
                <h3 style="margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fas fa-pen" style="color: #f5c542;"></i> Drop a message
                </h3>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your full name *" 
                               value="<?php echo htmlspecialchars($user_name); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your email *" 
                               value="<?php echo htmlspecialchars($user_email); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <select name="subject">
                            <option value="General Inquiry">📋 General Inquiry</option>
                            <option value="Registration Help">🎟️ Registration Help</option>
                            <option value="Partnership">🤝 Partnership / Sponsorship</option>
                            <option value="Technical Issue">⚙️ Technical Issue</option>
                            <option value="Feedback">💬 Feedback</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <textarea name="message" rows="4" placeholder="Your message... *" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn">
                        <i class="fas fa-paper-plane"></i> Send message
                    </button>
                    
                    <p style="margin-top: 1rem; font-size: 0.85rem; color: #64748b;">
                        <i class="fas fa-lock"></i> We'll respond within <?php echo $contact_info['response_time']; ?>
                    </p>
                </form>
            </div>
        </div>

        <!-- Quick Stats -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap; justify-content: center;">
            <div style="background: white; padding: 1rem; border-radius: 2rem; flex: 1; text-align: center;">
                <i class="fas fa-clock" style="color: #0b2b40;"></i>
                <br><strong>Avg. response</strong><br>2.5 hours
            </div>
            <div style="background: white; padding: 1rem; border-radius: 2rem; flex: 1; text-align: center;">
                <i class="fas fa-users" style="color: #0b2b40;"></i>
                <br><strong>Active now</strong><br>3 support staff
            </div>
            <div style="background: white; padding: 1rem; border-radius: 2rem; flex: 1; text-align: center;">
                <i class="fas fa-message" style="color: #0b2b40;"></i>
                <br><strong>Messages today</strong><br>
                <?php
                $today_messages = "SELECT COUNT(*) as count FROM contact_messages WHERE DATE(created_at) = CURDATE()";
                $today_result = mysqli_query($conn, $today_messages);
                $today_count = mysqli_fetch_assoc($today_result)['count'] ?? 0;
                echo $today_count;
                ?>
            </div>
        </div>
    </main>
    
    <footer>
        © <?php echo $current_year; ?> CollegeFête — we reply within <?php echo $contact_info['response_time']; ?>.
        <br>
        <small style="color: #64748b;">📬 messages are stored securely in our database</small>
    </footer>
</body>
</html>