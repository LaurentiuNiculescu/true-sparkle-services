<?php
error_reporting(0); // Hides server warnings that break the layout

$reviewFile = __DIR__ . '/reviews.json';
$reviews = [];
$review_success = false; // Tells the page if the review worked

// Create database if it doesn't exist
if (!file_exists($reviewFile)) {
    @file_put_contents($reviewFile, json_encode([]));
    @chmod($reviewFile, 0666);
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    $name = strip_tags($_POST['name']);
    $rating = (int)$_POST['rating'];
    $text = strip_tags($_POST['review']);
    $date = date("d M Y");

    // Get current data
    $currentData = @file_get_contents($reviewFile);
    $reviews = json_decode($currentData, true);
    if (!is_array($reviews)) $reviews = [];

    // Add new review to the top
    array_unshift($reviews, ['name' => $name, 'rating' => $rating, 'text' => $text, 'date' => $date]);
    $reviews = array_slice($reviews, 0, 50); // Keep only last 50 reviews

    // Save to file and trigger success message
    if (@file_put_contents($reviewFile, json_encode($reviews))) {
        $review_success = true;
    }
}

// Load reviews for display
if (file_exists($reviewFile)) {
    $currentData = @file_get_contents($reviewFile);
    $reviews = json_decode($currentData, true);
    if (!is_array($reviews)) $reviews = [];
}

// Calculate SEO Star Rating
$reviewCount = count($reviews);
$ratingSum = 0;
foreach ($reviews as $r) { $ratingSum += (int)$r['rating']; }
$averageRating = ($reviewCount > 0) ? round($ratingSum / $reviewCount, 1) : 5;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f2e46">
    
    <title>True Sparkle Services | Cleaning Services Manchester, Wythenshawe & Sale</title>
    <meta name="description" content="Professional domestic & commercial cleaning in Manchester, Wythenshawe, Sale & Baguley. End of Tenancy, Deep Cleans, Carpet & Oven cleaning. Fully insured, DBS-checked. Book online!">
    <meta name="keywords" content="cleaners Manchester, Wythenshawe cleaning services, end of tenancy cleaning Sale, deep clean Baguley, carpet cleaner M22, office cleaning Manchester Airport, True Sparkle Services">
    <meta name="author" content="True Sparkle Services">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://truesparkleservices.co.uk">

    <meta name="geo.region" content="GB-MAN">
    <meta name="geo.placename" content="Manchester">
    <meta name="geo.position" content="53.3797;-2.2511">
    <meta name="ICBM" content="53.3797, -2.2511">

    <meta property="og:locale" content="en_GB">
    <meta property="og:type" content="business.business">
    <meta property="og:title" content="True Sparkle Services | Manchester's Trusted Cleaning Experts">
    <meta property="og:description" content="Satisfaction guaranteed or your sparkle back! Serving Manchester, Wythenshawe, Sale & Airport areas. Book your deep clean today.">
    <meta property="og:url" content="https://truesparkleservices.co.uk">
    <meta property="og:site_name" content="True Sparkle Services">
    <meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/images/bg-room.jpg">
    <meta property="og:image:alt" content="Bright Clean Living Room by True Sparkle Services">

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "CleaningService",
      "name": "True Sparkle Services",
      "image": "<?php echo get_template_directory_uri(); ?>/images/truesparkle.jpg",
      "@id": "https://truesparkleservices.co.uk",
      "url": "https://truesparkleservices.co.uk",
      "telephone": "+447960115920",
      "email": "info@truesparklemanchester.co.uk",
      "priceRange": "Â£Â£",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "M22 5DE Area",
        "addressLocality": "Wythenshawe",
        "addressRegion": "Manchester",
        "postalCode": "M22 5DE",
        "addressCountry": "GB"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 53.3797,
        "longitude": -2.2511
      },
      "areaServed": [
        { "@type": "City", "name": "Manchester" },
        { "@type": "City", "name": "Wythenshawe" },
        { "@type": "City", "name": "Sale" },
        { "@type": "City", "name": "Baguley" },
        { "@type": "Place", "name": "Manchester Airport" }
      ],
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
        "opens": "08:00",
        "closes": "20:00"
      },
      "sameAs": [
        "https://www.facebook.com/profile.php?id=61585174253124",
        "https://instagram.com/TrueSparkleServices"
      ]
    }
    </script>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-blue: #0f2e46; 
            --accent-blue: #2c88d9;  
            --white: #ffffff;
            --light-gray: #f4f8fb;
            --text-dark: #333;
            --glass-bg: rgba(255, 255, 255, 0.95);
            --gold: #FFD700;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--light-gray);
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .fade-in { animation: fadeIn 1s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .content-wrapper {
            background: var(--glass-bg);
            margin: 40px 5%;
            border-radius: 15px;
            padding: 60px 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            backdrop-filter: blur(5px);
        }

        .section-title {
            text-align: center;
            color: var(--primary-blue);
            margin-bottom: 50px;
            font-size: 2.5rem;
        }

        .btn {
            background-color: var(--accent-blue);
            color: var(--white);
            padding: 10px 25px;
            border: none;
            border-radius: 25px;
            font-size: 0.95rem;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
            display: inline-block;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            font-weight: 600;
        }
        .btn:hover { background-color: var(--primary-blue); transform: translateY(-2px); }
        .btn-buy { background-color: #27ae60; margin-top: 10px; }
        .btn-buy:hover { background-color: #219150; }
        
        /* VIP BUTTON STYLE */
        .btn-vip { 
            background: linear-gradient(45deg, #FFD700, #ffec8b, #FFD700); 
            color: #000; 
            font-weight: 800; 
            box-shadow: 0 4px 15px rgba(255, 215, 0, 0.4);
        }
        .btn-vip:hover { transform: scale(1.05); box-shadow: 0 6px 20px rgba(255, 215, 0, 0.6); }

        header {
            background-color: rgba(255, 255, 255, 0.98);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
        }
        
        .logo-container {
            display: flex; 
            align-items: center; 
            font-weight: bold; 
            font-size: 1.5rem; 
            color: var(--accent-blue);
            flex-shrink: 0;
        }
        
        nav { margin-left: auto; padding-left: 50px; } 
        nav ul { display: flex; list-style: none; gap: 2rem; }
        nav a { text-decoration: none; color: var(--primary-blue); font-weight: 600; transition: 0.3s; white-space: nowrap; }
        nav a:hover { color: var(--accent-blue); }

        .hero {
            background: linear-gradient(rgba(15, 46, 70, 0.85), rgba(15, 46, 70, 0.95));
            color: var(--white);
            padding: 120px 5%;
            text-align: center;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .hero h1 { font-size: 3rem; margin-bottom: 20px; }

        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        .card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            border: 1px solid #eee;
            display: flex; flex-direction: column; position: relative;
            cursor: pointer;
        }
        .card:hover { box-shadow: 0 15px 30px rgba(44, 136, 217, 0.2); transform: translateY(-5px); }
        
        .card-header { background: var(--primary-blue); color: var(--white); padding: 15px; text-align: center; }
        .card-body { padding: 20px; text-align: center; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        
        /* Product Image Style */
        .card-img { 
            width: 100%; 
            height: 200px; 
            object-fit: contain; 
            padding: 10px; 
            background: #f9f9f9; 
            cursor: zoom-in;
            transition: transform 0.3s;
        }
        .card-img:hover { transform: scale(1.05); }

        .price-tag { font-size: 1.4rem; color: var(--accent-blue); font-weight: bold; margin: 10px 0; }
        
        /* CEO IMAGE */
       /* UPDATED TEAM IMAGE STYLE */
.team-img { 
    width: 100%;             /* Fills the entire width of the container */
    height: 500px;           /* Sets a tall, professional portrait height */
    object-fit: cover;       /* Ensures the image covers the area without stretching */
    border-radius: 10px;     /* Slight rounded corners to match the card */
    margin: 0 auto 20px;     /* Spacing below the image */
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    display: block;
}

        .contact-section-wrapper {
            background: var(--primary-blue); color: var(--white); margin: 30px 5%; border-radius: 15px; padding: 60px 40px; position: relative; overflow: hidden;
        }
        .contact-container { display: flex; flex-wrap: wrap; gap: 40px; }
        .contact-info, .contact-form-wrapper { flex: 1; min-width: 300px; }
        .contact-form input, .contact-form textarea, .contact-form select {
            width: 100%; padding: 12px; margin-bottom: 15px; border: none; border-radius: 5px;
        }
        @keyframes flyAway {
            0% { transform: translate(0, 0) scale(1); opacity: 1; }
            20% { transform: translate(-10px, 10px) scale(0.9); }
            50% { opacity: 1; }
            100% { transform: translate(100px, -200px) scale(0); opacity: 0; }
        }
        .btn-sending { pointer-events: none; background-color: transparent !important; box-shadow: none !important; color: transparent !important; }
        .flying-envelope { position: absolute; top: 50%; left: 50%; font-size: 2rem; color: var(--white); z-index: 99; animation: flyAway 1.2s ease-in forwards; display: none; }
        .success-message { display: none; text-align: center; padding: 40px; border: 2px dashed var(--accent-blue); border-radius: 10px; background: rgba(255,255,255,0.1); }
        .social-links a { color: var(--white); font-size: 2rem; margin-right: 15px; transition: 0.3s; }
        .social-links a:hover { color: var(--accent-blue); transform: scale(1.2); }

        .map-wrapper { width: 100%; height: 450px; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border: 2px solid #eee; }
        .map-wrapper iframe { width: 100%; height: 100%; border: 0; }

        footer {
            background: #0a1f30;
            color: #ccc;
            text-align: center;
            padding: 40px 20px;
            margin-top: 40px;
        }
        .footer-policies {
            margin-top: 20px;
            font-size: 0.9rem;
        }
        .footer-policies a {
            color: #aaa;
            text-decoration: none;
            margin: 0 10px;
            transition: 0.3s;
        }
        .footer-policies a:hover { color: var(--white); }
        
        .alpha-credit { margin-top: 15px; font-size: 0.85rem; opacity: 0.8; }
        .alpha-credit a { color: #fff; text-decoration: none; border-bottom: 1px dotted #777; transition: 0.3s; }
        .alpha-credit a:hover { color: var(--accent-blue); border-bottom: 1px solid var(--accent-blue); }

        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); backdrop-filter: blur(5px); }
        .modal-content { background: var(--white); margin: 5% auto; padding: 40px; border-radius: 15px; width: 90%; max-width: 800px; animation: fadeIn 0.4s; position: relative; max-height: 90vh; overflow-y: auto; }
        .close-modal { float: right; font-size: 28px; font-weight: bold; cursor: pointer; color: #aaa; }
        .close-modal:hover { color: #000; }
        
        /* Policy Content Styles */
        .policy-content h2 { color: var(--primary-blue); margin-bottom: 20px; border-bottom: 2px solid var(--accent-blue); padding-bottom: 10px; }
        .policy-content h3 { color: var(--accent-blue); margin-top: 20px; margin-bottom: 10px; }
        .policy-content p, .policy-content li { margin-bottom: 10px; line-height: 1.6; color: #333; }
        .policy-content ul { padding-left: 20px; }

        #lightboxModal {
            display: none; 
            position: fixed; 
            z-index: 20000; 
            left: 0; 
            top: 0; 
            width: 100%; 
            height: 100%; 
            background-color: rgba(0,0,0,0.95);
            justify-content: center;
            align-items: center;
        }
        #lightboxModal img {
            max-width: 90%;
            max-height: 90vh;
            border-radius: 5px;
            box-shadow: 0 0 20px rgba(255,255,255,0.2);
            animation: zoomIn 0.3s;
        }
        #lightboxModal .close-modal {
            position: absolute;
            top: 20px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
        }
        @keyframes zoomIn {
            from {transform:scale(0.8); opacity: 0;} 
            to {transform:scale(1); opacity: 1;}
        }
        
        .chatbot-toggler { position: fixed; bottom: 30px; right: 35px; height: 50px; width: 50px; display: flex; cursor: pointer; align-items: center; justify-content: center; border-radius: 50%; background: var(--accent-blue); transition: all 0.2s ease; z-index: 9999; border: none; }
        .chatbot-toggler span { color: #fff; position: absolute; }
        .chatbot-toggler span:last-child, body.show-chatbot .chatbot-toggler span:first-child { opacity: 0; }
        body.show-chatbot .chatbot-toggler span:last-child { opacity: 1; }
        .chatbot { position: fixed; right: 35px; bottom: 90px; width: 350px; background: #fff; border-radius: 15px; overflow: hidden; opacity: 0; pointer-events: none; transform: scale(0.5); transform-origin: bottom right; transition: all 0.1s ease; box-shadow: 0 0 128px 0 rgba(0,0,0,0.1), 0 32px 64px -48px rgba(0,0,0,0.5); z-index: 9999; }
        body.show-chatbot .chatbot { opacity: 1; pointer-events: auto; transform: scale(1); }
        .chatbot header { background: var(--primary-blue); padding: 16px 0; text-align: center; color: #fff; position: relative; }
        .chatbot header h2 { font-size: 1.4rem; }
        .chatbot header span { position: absolute; right: 15px; top: 50%; cursor: pointer; transform: translateY(-50%); display: none; }
        .chatbot .chatbox { overflow-y: auto; height: 350px; padding: 15px 20px 70px; }
        .chatbot :where(.chatbox, textarea)::-webkit-scrollbar { width: 6px; }
        .chatbot :where(.chatbox, textarea)::-webkit-scrollbar-track { background: #fff; border-radius: 25px; }
        .chatbot :where(.chatbox, textarea)::-webkit-scrollbar-thumb { background: #ccc; border-radius: 25px; }

        .chatbox .chat { display: flex; list-style: none; }
        .chatbox .outgoing { margin: 20px 0; justify-content: flex-end; }
        .chatbox .incoming span { width: 32px; height: 32px; color: #fff; align-self: flex-end; background: var(--accent-blue); text-align: center; line-height: 32px; border-radius: 4px; margin: 0 10px 7px 0; }
        .chatbox .chat p { white-space: pre-wrap; padding: 12px 16px; border-radius: 10px 10px 0 10px; max-width: 75%; color: #fff; font-size: 0.95rem; background: var(--accent-blue); }
        .chatbox .incoming p { border-radius: 10px 10px 10px 0; color: #000; background: #f2f2f2; }
        .chatbot .chat-input { display: flex; gap: 5px; position: absolute; bottom: 0; width: 100%; background: #fff; padding: 3px 20px; border-top: 1px solid #ddd; }
        .chat-input textarea { height: 55px; width: 100%; border: none; outline: none; resize: none; padding: 15px 15px 15px 0; font-size: 0.95rem; }
        .chat-input span { align-self: flex-end; color: var(--accent-blue); cursor: pointer; height: 55px; display: flex; align-items: center; visibility: hidden; font-size: 1.35rem; }
        .chat-input textarea:valid ~ span { visibility: visible; }
        .quick-options { margin-top: 10px; display: flex; flex-wrap: wrap; gap: 5px; }
        .quick-btn { background: #f0f0f0; border: 1px solid #ddd; padding: 5px 10px; border-radius: 15px; font-size: 0.8rem; cursor: pointer; transition: 0.2s; }
        .quick-btn:hover { background: var(--accent-blue); color: #fff; }

        @media (max-width: 768px) {
            header { flex-direction: column; gap: 1rem; padding: 1rem; }
            nav { margin-left: 0; padding-left: 0; width: 100%; }
            nav ul { justify-content: center; flex-wrap: wrap; gap: 1rem; font-size: 0.9rem; }
            .content-wrapper { padding: 40px 20px; margin: 20px 2%; }
            .map-wrapper { height: 300px; }
            .hero h1 { font-size: 2rem; }
            .team-img { width: 250px; height: 250px; }
            .chatbot { right: 0; bottom: 0; height: 100%; border-radius: 0; width: 100%; }
            .chatbot .chatbox { height: 90%; }
            .chatbot header span { display: block; }
            .footer-policies a { display: block; margin: 10px 0; }
        }
.review-card { background: #fff; padding: 20px; border-radius: 10px; border: 1px solid #eee; margin-bottom: 15px; }
.stars { color: #FFD700; letter-spacing: 2px; font-size:1.2rem;}
.star-rating { display: flex; flex-direction: row-reverse; justify-content: center; gap: 5px; font-size: 2rem; margin-bottom: 20px; }
.star-rating input { display: none; }
.star-rating label { color: #ccc; cursor: pointer; }
.star-rating input:checked ~ label, .star-rating label:hover, .star-rating label:hover ~ label { color: #FFD700; }
.reviewer-name { font-weight: bold; color: #0f2e46; margin-top: 10px; display: block; }
.review-date { font-size: 0.75rem; color: #999; float: right; }

.success-banner {
    background: #e8f5e9;
    color: #2e7d32;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    border: 2px solid #a5d6a7;
    margin-bottom: 20px;
    animation: fadeIn 0.5s ease-in;
}
.success-banner h3 { color: #1b5e20; margin-bottom: 10px; font-size: 1.5rem; }
    </style>
</head>
<body style="background-image: url('<?php echo get_template_directory_uri(); ?>/images/bg-room.jpg');">

    <header>
        <div class="logo-container">
            <img src="<?php echo get_template_directory_uri(); ?>/images/truesparkle.jpg" alt="True Sparkle Logo" style="height: 50px; width: auto; margin-right: 10px;">
            True Sparkle Services
        </div>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#products">Products</a></li>
                <li><a href="#membership" style="color: var(--gold); font-weight:800;">VIP Club</a></li>
                <li><a href="#team">Team</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#areas-covered">Areas</a></li>
            </ul>
        </nav>
    </header>

    <section id="home" class="hero fade-in">
        <h1>Manchester's Trusted Cleaning Experts</h1>
        <p>Satisfaction guaranteed or your sparkle back!</p>
        <a href="#services" class="btn">View Services</a>
        <a href="#contact" class="btn" style="background: transparent; border: 2px solid white; margin-left: 10px;">Get Quote</a>
    </section>

    <div class="content-wrapper fade-in">
        <section class="why-us">
            <h2 class="section-title">ðŸ’Ž Why Choose Us?</h2>
            <div class="grid-container" style="text-align: center;">
                <div class="card">
                    <div style="padding: 30px;">
                        <i class="fas fa-shield-alt" style="font-size:2.5rem; color:var(--accent-blue); margin-bottom:15px;"></i>
                        <h3>Fully Insured</h3>
                        <p>Fully insured & DBS-checked staff.</p>
                    </div>
                </div>
                <div class="card">
                    <div style="padding: 30px;">
                        <i class="fas fa-leaf" style="font-size:2.5rem; color:var(--accent-blue); margin-bottom:15px;"></i>
                        <h3>Eco-Friendly</h3>
                        <p>Safe, eco-friendly products available.</p>
                    </div>
                </div>
                <div class="card">
                    <div style="padding: 30px;">
                        <i class="fas fa-clock" style="font-size:2.5rem; color:var(--accent-blue); margin-bottom:15px;"></i>
                        <h3>Flexible</h3>
                        <p>Evenings & weekends available.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="content-wrapper" id="team">
        <section>
            <h2 class="section-title">Meet Our Team</h2>
            <div class="grid-container" style="justify-content: center; max-width: 900px; margin: 0 auto;">
                <div class="card">
                    <div class="card-body">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/alinaniculescu.png" alt="Alina Sorina Niculescu" class="team-img" loading="lazy">
                        <h3>Alina Sorina Niculescu</h3>
                        <p style="color: var(--accent-blue); font-weight: bold; font-size: 1.1rem;">CEO</p>
                        <p style="font-size: 0.9rem; margin-top: 10px;">With passion and dedication, ensuring every home in Manchester sparkles to perfection.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="content-wrapper" id="membership">
        <section>
            <h2 class="section-title" style="color: var(--gold);">ðŸ‘‘ VIP Membership Club</h2>
            <div class="card" style="border: 3px solid var(--gold); box-shadow: 0 10px 40px rgba(255, 215, 0, 0.2); max-width: 700px; margin: 0 auto; text-align: center; position: relative; overflow: visible !important;">
                
                <div style="position: absolute; top: -15px; right: -15px; background: #ff0000; color: white; padding: 10px 25px; border-radius: 50px; font-weight: 900; font-size: 1rem; box-shadow: 0 5px 15px rgba(0,0,0,0.3); z-index: 100; border: 3px solid white; text-transform: uppercase;">
                    BEST VALUE
                </div>

                <div class="card-header" style="background: var(--primary-blue);">
                    <h3 style="color: var(--gold); font-size: 1.5rem;">5+1 FREE Deep Cleaning</h3>
                </div>
                
                <div class="card-body" style="padding: 40px;">
                    <div class="price-tag" style="font-size: 2.5rem; color: var(--primary-blue);">Â£450</div>
                    <p style="font-size: 1rem; color: #666; margin-bottom: 20px;">Pay for 5 Deep Cleans, Get 1 FREE!</p>
                    
                    <ul style="list-style: none; text-align: left; max-width: 400px; margin: 0 auto 30px auto;">
                        <li style="margin-bottom: 10px;"><i class="fas fa-check-circle" style="color: #27ae60; margin-right: 10px;"></i> Valid for 6 Months</li>
                        <li style="margin-bottom: 10px;"><i class="fas fa-check-circle" style="color: #27ae60; margin-right: 10px;"></i> Bookings every 3-4 weeks</li>
                        <li style="margin-bottom: 10px;"><i class="fas fa-check-circle" style="color: #27ae60; margin-right: 10px;"></i> Includes Priority Booking</li>
                        <li style="margin-bottom: 10px;"><i class="fas fa-check-circle" style="color: #27ae60; margin-right: 10px;"></i> <strong>True Sparkle VIP Card</strong> Included</li>
                    </ul>

                    <a href="https://buy.stripe.com/5kQdR25H72jfbAnbWB5EY0l" class="btn btn-vip" target="_blank" style="padding: 15px 40px; font-size: 1.1rem; border-radius: 50px;">
                        <i class="fas fa-crown"></i> Join VIP Club Now
                    </a>
                    
                    <p style="margin-top: 15px; font-size: 0.85rem; color: #888;">*Activation starts immediately after payment.</p>
                </div>
            </div>
        </section>
    </div>

    <div class="content-wrapper" id="services">
        <section class="services">
            <h2 class="section-title">Our Services</h2>
            <div class="grid-container" id="services-container">
                </div>
        </section>
    </div>

    <div class="content-wrapper" id="products">
        <section>
            <h2 class="section-title">Products We Use & Sell</h2>
            <div class="grid-container">

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product1.jpg" class="card-img" alt="BrilGrill Oven Cleaner" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>BrilGrill Oven Cleaner</h3>
                        <p style="font-size:0.9rem; color:#666;">Alkaline degreasing detergent for ovens, hoods, and grills. Removes carbonized residues.</p>
                        <div class="price-tag">Â£12.50</div>
                        <a href="https://buy.stripe.com/5kQ4gs2uVcXTcEr2m15EY0b" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product2.jpg" class="card-img" alt="Degreaser Plus" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>Degreaser Plus</h3>
                        <p style="font-size:0.9rem; color:#666;">Universal heavy-duty degreaser. Removes stubborn grease from all washable surfaces.</p>
                        <div class="price-tag">Â£13.50</div>
                        <a href="https://buy.stripe.com/4gMbIUc5v5vr47Ve4J5EY0a" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product3.jpg" class="card-img" alt="ShinyFridge Cleaner" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>ShinyFridge Sanitizer</h3>
                        <p style="font-size:0.9rem; color:#666;">Cleans, sanitizes, and removes odors from the inside of your refrigerator.</p>
                        <div class="price-tag">Â£14.50</div>
                        <a href="https://buy.stripe.com/bJe4gsfhH6zveMzgcR5EY09" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product4.jpg" class="card-img" alt="SaverDish" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>SaverDish Degreaser</h3>
                        <p style="font-size:0.9rem; color:#666;">A powerful degreaser specifically for dishwashers.</p>
                        <div class="price-tag">Â£11.50</div>
                        <a href="https://buy.stripe.com/00w4gsfhH0b7fQD0dT5EY08" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product5.jpg" class="card-img" alt="BrilSteel Polish" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>BrilSteel Polish</h3>
                        <p style="font-size:0.9rem; color:#666;">Detergent and polish for stainless steel. Removes dirt and oxidation without scratching.</p>
                        <div class="price-tag">Â£14.00</div>
                        <a href="https://buy.stripe.com/14A3co0mNe1XfQD9Ot5EY07" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product6.jpg" class="card-img" alt="BrilCaf Descaler" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>BrilCaf Descaler</h3>
                        <p style="font-size:0.9rem; color:#666;">Sanitizing descaler specifically designed for coffee machines.</p>
                        <div class="price-tag">Â£14.00</div>
                        <a href="https://buy.stripe.com/8x27sEglLe1X47V7Gl5EY06" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product7.jpg" class="card-img" alt="SplendidGlass" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>Splendivetro (Split)</h3>
                        <p style="font-size:0.9rem; color:#666;">Brilliant action cleaner for glass and mirrors. Streak-free shine.</p>
                        <div class="price-tag">Â£13.50</div>
                        <a href="https://buy.stripe.com/dRm9AM2uVe1X9sff8N5EY05" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product8.jpg" class="card-img" alt="Mobilbrill Polish" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>Mobilbrill Polish</h3>
                        <p style="font-size:0.9rem; color:#666;">Gentle multi-surface polish and cleaner. Perfect for furniture and delicate surfaces.</p>
                        <div class="price-tag">Â£13.50</div>
                        <a href="https://buy.stripe.com/dRm5kw6LbcXTeMzbWB5EY04" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product9.jpg" class="card-img" alt="WCBRILL" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>WCBRILL</h3>
                        <p style="font-size:0.9rem; color:#666;">Concentrated descaling disinfectant with whitening action for toilets.</p>
                        <div class="price-tag">Â£14.50</div>
                        <a href="https://buy.stripe.com/14AeV62uV2jf9sf1hX5EY03" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product10.jpg" class="card-img" alt="BrilBath" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>BrilBath</h3>
                        <p style="font-size:0.9rem; color:#666;">Anti-limescale spray detergent. Brilliance and protection for bathroom surfaces.</p>
                        <div class="price-tag">Â£12.50</div>
                        <a href="https://buy.stripe.com/aFadR2fhH3njgUH6Ch5EY02" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product11.jpg" class="card-img" alt="Turbodrain" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>Turbodrain</h3>
                        <p style="font-size:0.9rem; color:#666;">Super concentrated granular drain unblocker. Clears drains in 5 minutes.</p>
                        <div class="price-tag">Â£16.50</div>
                        <a href="https://buy.stripe.com/7sYaEQ8TjbTPawjbWB5EY01" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

                <div class="card">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/product12.jpg" class="card-img" alt="Smellaway" loading="lazy" onclick="viewImage(this.src); event.stopPropagation();">
                    <div class="card-body">
                        <h3>Smellaway</h3>
                        <p style="font-size:0.9rem; color:#666;">Odor remover for pipes and drains. Eliminates bad smells biologically.</p>
                        <div class="price-tag">Â£15.00</div>
                        <a href="https://buy.stripe.com/3cI00c1qRe1XdIvf8N5EY00" class="btn btn-buy" target="_blank"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                    </div>
                </div>

            </div>
        </section>
    </div>

<div class="content-wrapper" id="reviews">
    <section>
        <h2 class="section-title">What Our Clients Say</h2>
        
        <div class="grid-container" style="margin-bottom: 40px;">
            <?php if (!empty($reviews)): ?>
                <?php foreach (array_slice($reviews, 0, 5) as $review): ?>
                    <div class="review-card">
                        <span class="review-date"><?php echo htmlspecialchars($review['date']); ?></span>
                        <div class="stars"><?php echo str_repeat('â˜…', (int)$review['rating']); ?></div>
                        <p style="font-style: italic;">"<?php echo htmlspecialchars($review['text']); ?>"</p>
                        <span class="reviewer-name"><?php echo htmlspecialchars($review['name']); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: #888; width: 100%;">No reviews yet. Be the first to leave one!</p>
            <?php endif; ?>
        </div>

        <div style="max-width: 550px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 15px; border: 1px solid #eee;">
            
            <?php if ($review_success): ?>
                <div class="success-banner">
                    <i class="fas fa-check-circle" style="font-size: 3rem; margin-bottom: 10px;"></i>
                    <h3>Thank you for your review!</h3>
                    <p>Your feedback helps us keep Manchester sparkling.</p>
                </div>
                <script>
                    // Prevents the form from submitting again if you refresh
                    if ( window.history.replaceState ) {
                        window.history.replaceState( null, null, window.location.href );
                    }
                </script>
            <?php else: ?>
                <h3 style="text-align: center; margin-bottom: 20px;">Leave a Review</h3>
                <form action="" method="POST">
                    <input type="hidden" name="submit_review" value="1">
                    <div class="star-rating">
                        <input type="radio" id="s5" name="rating" value="5" required /><label for="s5">â˜…</label>
                        <input type="radio" id="s4" name="rating" value="4" /><label for="s4">â˜…</label>
                        <input type="radio" id="s3" name="rating" value="3" /><label for="s3">â˜…</label>
                        <input type="radio" id="s2" name="rating" value="2" /><label for="s2">â˜…</label>
                        <input type="radio" id="s1" name="rating" value="1" /><label for="s1">â˜…</label>
                    </div>
                    <input type="text" name="name" placeholder="Your Name" required style="width:100%; padding:12px; margin-bottom:15px; border:1px solid #ddd; border-radius:5px;">
                    <textarea name="review" placeholder="Your experience..." required style="width:100%; padding:12px; height:100px; border:1px solid #ddd; border-radius:5px; margin-bottom:15px;"></textarea>
                    <button type="submit" class="btn" style="width: 100%;">Post Review</button>
                </form>
            <?php endif; ?>

        </div>
    </section>
</div>

    <div id="contact" class="contact-section-wrapper">
        <h2 class="section-title" style="color: white; margin-bottom: 30px;">Book Today!</h2>
        <div class="contact-container">
            <div class="contact-info">
                <h3>Contact Details</h3>
                <p><i class="fas fa-phone-alt"></i> +44 07960 115920</p>
                <p><i class="fas fa-envelope"></i> info@truesparklemanchester.co.uk</p>
                <br>
                <h3>Follow Us</h3>
                <div class="social-links">
                    <a href="https://instagram.com/TrueSparkleServices" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.facebook.com/profile.php?id=61585174253124" target="_blank"><i class="fab fa-facebook"></i></a>
                    <a href="https://wa.me/447960115920" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="contact-form-wrapper">
                <form class="contact-form" id="bookingForm" action="https://api.web3forms.com/submit" method="POST">
                    <input type="hidden" name="access_key" value="{your api here}">
                    
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <input type="tel" name="phone" placeholder="Phone Number">
                    <select name="service" id="serviceSelect">
                        <option>Select Service...</option>
                        <option>Standard Home Clean</option>
                        <option>Deep Clean</option>
                        <option>End of Tenancy</option>
                        <option>Office Cleaning</option>
                    </select>
                    <textarea name="message" rows="5" placeholder="Message / Preferred Date"></textarea>
                    
                    <div style="position: relative; width: 100%;">
                        <button type="submit" class="btn" id="sendBtn" style="width: 100%; border: 2px solid white;">Send Message</button>
                        <i class="fas fa-envelope flying-envelope" id="flyingEnvelope"></i>
                    </div>
                </form>

                <div class="success-message" id="successMsg">
                    <i class="fas fa-check-circle"></i>
                    <h3>Message Sent!</h3>
                    <p>Thank you for contacting True Sparkle Services.</p>
                    <p>One of our team members will get in touch with you shortly.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="content-wrapper fade-in" id="areas-covered">
        <section>
            <h2 class="section-title">Areas We Cover</h2>
            <p style="text-align: center; margin-bottom: 30px;">Serving Wythenshawe, Sale, Baguley, Manchester Airport & Surrounding Areas.</p>
            <div class="map-wrapper">
                <iframe 
                    src="https://maps.google.com/maps?q=M22%205DE&t=&z=12&ie=UTF8&iwloc=&output=embed" 
                    frameborder="0" 
                    scrolling="no" 
                    marginheight="0" 
                    marginwidth="0"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>
            </div>
        </section>
    </div>

    <footer>
        <div style="margin-bottom: 20px;">
            <img src="<?php echo get_template_directory_uri(); ?>/images/truesparkle.jpg" alt="True Sparkle Logo" style="height: 120px; width: auto;">
        </div>
        <p>Â© 2025 True Sparkle Services. All rights reserved.</p>
        
        <div class="footer-policies">
            <a href="#" onclick="openPolicy('privacyModal'); return false;">Privacy Policy</a> | 
            <a href="#" onclick="openPolicy('healthModal'); return false;">Health & Safety</a> | 
            <a href="#" onclick="openPolicy('envModal'); return false;">Environmental Policy</a> | 
            <a href="#" onclick="openPolicy('riskModal'); return false;">Risk Assessment</a>
        </div>

        <div class="alpha-credit">
            Site by <a href="https://www.alphaitsolutions.uk" target="_blank">Alpha IT Solutions</a>
        </div>
    </footer>

    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('serviceModal')">Ã—</span>
            <h2 id="modalTitle" style="color: var(--primary-blue); margin-bottom: 10px;"></h2>
            <h3 id="modalPrice" style="color: var(--accent-blue); margin-bottom: 20px;"></h3>
            <p id="modalDesc" style="margin-bottom: 20px;"></p>
            <ul id="modalList" style="margin-bottom: 30px; margin-left: 20px;"></ul>
            <a id="modalBuyBtn" href="#" class="btn btn-buy" target="_blank" style="width:100%; text-align:center;">
                <i class="fas fa-credit-card"></i> Pay Now (Stripe)
            </a>
        </div>
    </div>

    <div id="lightboxModal" class="modal" onclick="this.style.display='none'">
        <span class="close-modal">Ã—</span>
        <img id="modalImage" onclick="event.stopPropagation();">
    </div>

    <div id="privacyModal" class="modal policy-modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('privacyModal')">Ã—</span>
            <div class="policy-content">
                <h2>TrueSparkle Services - Privacy Policy (GDPR)</h2>
                <p>TrueSparkle Services is committed to protecting the privacy and personal data of our clients, staff, and partners. This Privacy Policy explains how we collect, use, store, and protect personal information in accordance with the UK General Data Protection Regulation (GDPR).</p>
                
                <h3>1. Information We Collect</h3>
                <ul>
                    <li>Name, Address, Email address, Phone number</li>
                    <li>Payment information</li>
                    <li>Property access instructions (if provided)</li>
                    <li>Service history and communication records</li>
                </ul>

                <h3>2. How We Use Your Data</h3>
                <ul>
                    <li>To provide cleaning services and manage bookings.</li>
                    <li>To process payments and improve services.</li>
                    <li>To maintain safety and comply with legal obligations.</li>
                </ul>

                <h3>3. Legal Basis for Processing</h3>
                <ul>
                    <li><strong>Contract:</strong> To deliver agreed services.</li>
                    <li><strong>Legitimate Interest:</strong> To manage operations.</li>
                    <li><strong>Legal Obligation:</strong> For tax and insurance.</li>
                </ul>

                <h3>4. Data Sharing & Security</h3>
                <p>We do not sell data. We only share data with service providers (e.g., payment processors) or legal authorities if required. We store data using encrypted systems.</p>

                <h3>5. Data Retention</h3>
                <p>Client records: up to 6 years (legal requirement). Financial records: 6 years (HMRC).</p>

                <h3>6. Your Rights</h3>
                <p>You have the right to access, correct, delete, or restrict your data. Contact us to make a request.</p>

                <h3>Contact Us</h3>
                <p>Email: info@truesparklemanchester.co.uk<br>Phone: 07960115920</p>
                <p><em>Review Date: 09.01.2027</em></p>
            </div>
        </div>
    </div>

    <div id="healthModal" class="modal policy-modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('healthModal')">Ã—</span>
            <div class="policy-content">
                <h2>TrueSparkle Services - Health & Safety Policy</h2>
                <p>TrueSparkle Services is committed to providing a safe, healthy, and supportive working environment for all employees, clients, contractors, and visitors.</p>
                
                <h3>1. Responsibilities</h3>
                <ul>
                    <li><strong>Employer:</strong> Provide training, PPE, risk assessments, and safe equipment.</li>
                    <li><strong>Employee:</strong> Follow safety instructions, use PPE, report hazards, and work safely.</li>
                </ul>

                <h3>2. Hazards & Control Measures</h3>
                <ul>
                    <li><strong>Slips/Trips:</strong> Use wet floor signs, wear non-slip shoes.</li>
                    <li><strong>Chemicals:</strong> Follow COSHH, read labels, never mix products.</li>
                    <li><strong>Manual Handling:</strong> Bend knees, avoid heavy lifting.</li>
                    <li><strong>Electrical:</strong> Inspect cables, avoid water near sockets.</li>
                </ul>

                <h3>3. PPE (Personal Protective Equipment)</h3>
                <p>Includes gloves, masks, aprons, and non-slip footwear.</p>

                <h3>4. Accidents & Emergencies</h3>
                <p>Report all accidents immediately. In case of emergency, call 07960115920 or emergency services.</p>
                
                <p><em>Review Date: 10.01.2026</em></p>
            </div>
        </div>
    </div>

    <div id="envModal" class="modal policy-modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('envModal')">Ã—</span>
            <div class="policy-content">
                <h2>TrueSparkle Services - Environmental Policy</h2>
                <p>TrueSparkle Services is committed to operating in an environmentally responsible manner to reduce impact and promote sustainability.</p>
                
                <h3>Our Commitments</h3>
                <ul>
                    <li>Use biodegradable, non-toxic cleaning products.</li>
                    <li>Use microfibre cloths and reusable materials to minimize waste.</li>
                    <li>Reduce single-use plastics and ensure correct recycling.</li>
                    <li>Turn off equipment when not in use to save energy.</li>
                    <li>Plan routes efficiently to reduce fuel consumption.</li>
                </ul>

                <h3>Training & Clients</h3>
                <p>Staff receive training on sustainable methods. We encourage clients to choose eco-friendly options.</p>
                
                <p><em>Review Date: 09.01.2027</em></p>
            </div>
        </div>
    </div>

    <div id="riskModal" class="modal policy-modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal('riskModal')">Ã—</span>
            <div class="policy-content">
                <h2>TrueSparkle Services - Risk Assessment Policy</h2>
                <p>The purpose of this policy is to identify, evaluate, and control risks associated with cleaning operations to protect everyone involved.</p>
                
                <h3>Risk Assessment Steps</h3>
                <ol>
                    <li><strong>Identify Hazards:</strong> Slips, chemicals, manual handling, lone working.</li>
                    <li><strong>Determine Who is Harmed:</strong> Employees, clients, visitors.</li>
                    <li><strong>Evaluate & Control:</strong> Implement PPE, COSHH, safe lifting, lone worker procedures.</li>
                    <li><strong>Record Findings:</strong> Document hazards and actions.</li>
                    <li><strong>Review:</strong> Annually or after incidents.</li>
                </ol>

                <h3>Monitoring</h3>
                <p>We monitor effectiveness through site checks, staff feedback, and incident reports.</p>
                
                <p><em>Review Date: 09.01.2027</em></p>
            </div>
        </div>
    </div>

    <button class="chatbot-toggler">
        <span class="material-symbols-outlined">mode_comment</span>
        <span class="material-symbols-outlined">close</span>
    </button>
    <div class="chatbot">
        <header>
            <h2>Sparkle Assistant</h2>
            <span class="close-btn material-symbols-outlined">close</span>
        </header>
        <ul class="chatbox">
            <li class="chat incoming">
                <span class="material-symbols-outlined">smart_toy</span>
                <p>Hi! ðŸ‘‹ I'm your virtual assistant. How can I help you sparkle today?</p>
            </li>
            <li class="chat incoming">
                <div class="quick-options">
                    <button class="quick-btn" onclick="handleQuickOption('prices')">See Prices</button>
                    <button class="quick-btn" onclick="handleQuickOption('area')">Areas Covered</button>
                    <button class="quick-btn" onclick="handleQuickOption('book')">Book Now</button>
                </div>
            </li>
        </ul>
        <div class="chat-input">
            <textarea placeholder="Type a message..." required></textarea>
            <span id="send-btn" class="material-symbols-outlined">send</span>
        </div>
    </div>

    <script>
        function viewImage(src) {
            const modal = document.getElementById('lightboxModal');
            const modalImg = document.getElementById('modalImage');
            modal.style.display = "flex"; 
            modalImg.src = src;
        }

        function openPolicy(modalId) {
            document.getElementById(modalId).style.display = "block";
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = "none";
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = "none";
            }
        }

        const servicesData = [
            { id: 1, title: "Standard Home Clean", price: "Â£45 (2 hours)", desc: "Keep your home fresh and tidy.", details: ["Dusting", "Vacuuming", "Kitchen", "Bathroom"], stripeLink: "https://buy.stripe.com/3cI8wId9z0b79sff8N5EY0c" },
            { id: 2, title: "Deep Clean", price: "Â£90 (4 hours)", desc: "Thorough top-to-bottom clean.", details: ["Inside windows", "Skirting boards", "Limescale", "Deep dust"], stripeLink: "https://buy.stripe.com/4gMfZac5v3nj0VJd0F5EY0d" },
            { id: 3, title: "End of Tenancy Clean", price: "from Â£120", desc: "Guaranteed to pass inspection.", details: ["Full sanitization", "Oven included", "Guarantee receipt"], stripeLink: "https://buy.stripe.com/5kQ4gs4D35vr9sf5yd5EY0e" },
            { id: 4, title: "Office Cleaning", price: "Â£25/hour", desc: "Productive spotless office.", details: ["Desks", "Bins", "Kitchen", "Restrooms"], stripeLink: "https://buy.stripe.com/7sYfZa9Xn1fb33RbWB5EY0k" },
            { id: 5, title: "Carpet & Upholstery", price: "from Â£30/room", desc: "Remove stains and odors.", details: ["Hot water extraction", "Stain treatment", "Fast drying"], stripeLink: "https://buy.stripe.com/aFaeV60mNe1X33Rf8N5EY0j" },
            { id: 6, title: "Oven Cleaning", price: "Â£25", desc: "Like-new oven cleaning.", details: ["Racks soaked", "Glass cleaned", "Non-caustic"], stripeLink: "https://buy.stripe.com/6oUeV63yZ5vr33RaSx5EY0i" },
            { id: 7, title: "Window Cleaning", price: "Â£20/house", desc: "Inside windows streak-free.", details: ["Glass", "Frames", "Sills"], stripeLink: "https://buy.stripe.com/14AaEQ2uV6zv5bZ0dT5EY0g" },
            { id: 8, title: "After-Party Clean-Up", price: "from Â£60", desc: "We handle the mess.", details: ["Rubbish", "Surfaces", "Floors"], stripeLink: "https://buy.stripe.com/dRm14g1qRf61cEr6Ch5EY0f" }
        ];

        const container = document.getElementById('services-container');
        servicesData.forEach(service => {
            const card = document.createElement('div');
            card.className = 'card';
            
            card.innerHTML = `
                <div class="card-header"><h3>${service.title}</h3></div>
                <div class="card-body">
                    <div class="price-tag">${service.price}</div>
                    <button class="btn" onclick="openModal(${service.id}); event.stopPropagation();">Details</button>
                    <a href="${service.stripeLink}" class="btn btn-buy" target="_blank" onclick="event.stopPropagation();"><i class="fas fa-credit-card"></i> Book & Pay</a>
                </div>
            `;
            container.appendChild(card);
        });

        // Contact Form Animation Logic + Submission Handling
        const form = document.getElementById('bookingForm');
        const sendBtn = document.getElementById('sendBtn');
        const envelope = document.getElementById('flyingEnvelope');
        const successMsg = document.getElementById('successMsg');

        if(form){
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                sendBtn.innerHTML = "Sending...";
                sendBtn.classList.add('btn-sending');
                envelope.style.display = 'block';
                // Simply animate envelope away
                setTimeout(() => {
                    const formData = new FormData(form);
                    fetch('https://api.web3forms.com/submit', {
                        method: 'POST',
                        body: formData
                    }).then(async (response) => {
                        if (response.status === 200) {
                            form.style.display = 'none';
                            successMsg.style.display = 'block';
                            envelope.style.display = 'none';
                        } else {
                            console.log(response);
                            sendBtn.innerHTML = "Error!";
                        }
                    }).catch(error => {
                        console.log(error);
                        sendBtn.innerHTML = "Error!";
                    });
                }, 1000);
            });
        }

        // Modal Logic for Services
        function openModal(id) {
            const service = servicesData.find(s => s.id === id);
            const modal = document.getElementById("serviceModal");
            
            document.getElementById('modalTitle').innerText = service.title;
            document.getElementById('modalPrice').innerText = service.price;
            document.getElementById('modalDesc').innerText = service.desc;
            document.getElementById('modalBuyBtn').href = service.stripeLink;
            
            const list = document.getElementById('modalList');
            list.innerHTML = '';
            service.details.forEach(item => {
                const li = document.createElement('li');
                li.innerText = item;
                list.appendChild(li);
            });
            modal.style.display = "block";
        }

        const chatbotToggler = document.querySelector(".chatbot-toggler");
        const closeBtn = document.querySelector(".close-btn");
        const chatbox = document.querySelector(".chatbox");
        const chatInput = document.querySelector(".chat-input textarea");
        const chatSendBtn = document.querySelector("#send-btn");

        const createChatLi = (message, className) => {
            const chatLi = document.createElement("li");
            chatLi.classList.add("chat", className);
            let chatContent = className === "outgoing" ? `<p></p>` : `<span class="material-symbols-outlined">smart_toy</span><p></p>`;
            chatLi.innerHTML = chatContent;
            chatLi.querySelector("p").textContent = message;
            return chatLi;
        }

        const handleChat = () => {
            const userMessage = chatInput.value.trim();
            if(!userMessage) return;

            // Append user message
            chatbox.appendChild(createChatLi(userMessage, "outgoing"));
            chatInput.value = "";
            chatbox.scrollTo(0, chatbox.scrollHeight);

            // Simulate thinking delay
            setTimeout(() => {
                const incomingChatLi = createChatLi("Thinking...", "incoming");
                chatbox.appendChild(incomingChatLi);
                chatbox.scrollTo(0, chatbox.scrollHeight);
                generateResponse(incomingChatLi, userMessage);
            }, 600);
        }

        // Basic Bot Logic
        const generateResponse = (chatElement, msg) => {
            const messageElement = chatElement.querySelector("p");
            const lowerMsg = msg.toLowerCase();
            
            let response = "I'm not sure about that. Please contact us on WhatsApp for more details!";
            
            if(lowerMsg.includes("price") || lowerMsg.includes("cost")) {
                response = "Our standard clean starts at Â£45 (2 hours). Deep cleans are Â£90. You can see full prices in the Services section.";
            } else if (lowerMsg.includes("area") || lowerMsg.includes("cover") || lowerMsg.includes("location")) {
                response = "We cover Wythenshawe, Sale, Baguley, Manchester Airport and surrounding areas.";
            } else if (lowerMsg.includes("book") || lowerMsg.includes("appointment")) {
                response = "You can book using the form below, or call us directly at +44 7960 115920.";
            } else if (lowerMsg.includes("hello") || lowerMsg.includes("hi")) {
                response = "Hello! ðŸ‘‹ How can I help you today?";
            }

            messageElement.textContent = response;
        }

        const handleQuickOption = (type) => {
            let msg = "";
            if(type === 'prices') msg = "What are your prices?";
            if(type === 'area') msg = "What areas do you cover?";
            if(type === 'book') msg = "I want to book a clean.";
            
            chatInput.value = msg;
            handleChat();
        }

        chatSendBtn.addEventListener("click", handleChat);
        chatbotToggler.addEventListener("click", () => document.body.classList.toggle("show-chatbot"));
        closeBtn.addEventListener("click", () => document.body.classList.remove("show-chatbot"));
    </script>
</body>
</html>
