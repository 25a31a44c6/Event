<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!-- ========== EVENT-REGISTRATION.HTML ========== -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register · CollegeFete</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #f1f5f9; }
        .navbar { background: #1e3a8a; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
        .logo { font-size: 1.8rem; font-weight: 700; color: white; }
        .logo i { color: #fbbf24; margin-right:6px; }
        .nav-links { display: flex; gap: 2rem; }
        .nav-links a { color: #e0f2fe; text-decoration: none; font-weight: 500; }
        .nav-links a:hover { color: #fde047; }
        .container { max-width: 1100px; margin: 2rem auto; padding: 0 2rem; }
        .page-title { background: white; border-radius: 30px; padding: 1.5rem 2rem; margin-bottom: 2rem; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
        .reg-grid { display: flex; flex-wrap: wrap; gap: 2rem; }
        .event-list { flex: 2; min-width: 280px; background: white; border-radius: 2rem; padding: 2rem; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .reg-form { flex: 1.5; min-width: 280px; background: white; border-radius: 2rem; padding: 2rem; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .event-item { display: flex; align-items: center; gap: 1rem; border-bottom: 1px solid #e2e8f0; padding: 1.2rem 0; }
        .event-item:last-child { border: 0; }
        .event-detail h3 { font-size: 1.3rem; color:#0f172a; }
        .event-detail p { color:#475569; }
        .price { font-weight: 700; color:#1e3a8a; margin-left: auto; }
        .form-group { margin-bottom: 1.4rem; }
        .form-group label { display: block; font-weight: 500; margin-bottom: 0.3rem; color:#1e293b; }
        .form-group input, .form-group select { width: 100%; padding: 0.8rem 1rem; border: 1px solid #cbd5e1; border-radius: 40px; font-size: 1rem; background: #f8fafc; }
        .form-group input:focus { outline: 2px solid #2563eb; }
        .btn-reg { background: #1e3a8a; color: white; width:100%; padding: 0.9rem; border-radius: 40px; font-weight: 700; border: none; font-size: 1.2rem; cursor: pointer; transition: 0.2s; }
        .btn-reg:hover { background: #2563eb; }
        .footer { background: #1e293b; color: #cbd5e1; text-align: center; padding: 1.5rem; margin-top: 3rem; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><i class="fas fa-graduation-cap"></i> CAMPUS CONNECT</div>
        <div class="nav-links">
            <a href="index.html">Home</a>
            <a href="event-registration.html" style="color:#fde047;">Events</a>
            <a href="about.html">About</a>
            <a href="services.html">Services</a>
            <a href="contact.html">Contact</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-title">
            <h1><i class="fas fa-pen" style="color:#2563eb;"></i> event registration · choose your experience</h1>
        </div>

        <div class="reg-grid">
            <!-- left: list of events -->
            <div class="event-list">
                <h2 style="margin-bottom:1.5rem;">🔥 available events</h2>
                <div class="event-item">
                    <i class="fas fa-laptop-code" style="font-size:2rem; color:#2563eb;"></i>
                    <div class="event-detail">
                        <h3>Hackathon 3.0</h3>
                        <p>April 15, 9am – 9pm · 4 members</p>
                    </div>
                    <span class="price">₹150</span>
                </div>
                <div class="event-item">
                    <i class="fas fa-drum" style="font-size:2rem; color:#b45309;"></i>
                    <div class="event-detail">
                        <h3>Pro night: DJ Nakul</h3>
                        <p>April 16, 7pm · open crowd</p>
                    </div>
                    <span class="price">₹200</span>
                </div>
                <div class="event-item">
                    <i class="fas fa-chess-queen" style="font-size:2rem; color:#7e22ce;"></i>
                    <div class="event-detail">
                        <h3>Battle of Bands</h3>
                        <p>April 17, 4pm · per team</p>
                    </div>
                    <span class="price">₹300</span>
                </div>
                <div class="event-item">
                    <i class="fas fa-robot" style="font-size:2rem; color:#059669;"></i>
                    <div class="event-detail">
                        <h3>Robowar (Robotics)</h3>
                        <p>April 15-16 · team of 3</p>
                    </div>
                    <span class="price">₹250</span>
                </div>
            </div>

            <!-- right: registration form -->
            <div class="reg-form">
                <h2 style="margin-bottom:1.5rem;">📋 register here</h2>
                <form onsubmit="alert('✅ registration request sent (demo)'); return false;">
                    <div class="form-group">
                        <label>full name</label>
                        <input type="text" placeholder="e.g. Aditya Sharma" required>
                    </div>
                    <div class="form-group">
                        <label>email (college id)</label>
                        <input type="email" placeholder="aditya@college.edu" required>
                    </div>
                    <div class="form-group">
                        <label>select event</label>
                        <select>
                            <option>Hackathon 3.0</option>
                            <option>Pro night DJ</option>
                            <option>Battle of Bands</option>
                            <option>Robowar</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>number of tickets</label>
                        <input type="number" min="1" max="5" value="1">
                    </div>
                    <button type="submit" class="btn-reg"><i class="fas fa-check-circle"></i> proceed to payment</button>
                </form>
                <p style="margin-top:1.2rem; font-size:0.9rem; color:#475569;"><i class="fas fa-shield-alt"></i> dummy form — no real transaction</p>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>© 2025 Campus Connect · for queries: <a href="contact.html">helpdesk</a></p>
    </footer>
</body>
</html>