<?php
$statusMessage = "";
$statusType = "";

if (isset($_GET["status"])) {
    if ($_GET["status"] === "success") {
        $statusMessage = "Thank you! Your travel inquiry has been received. We’ll contact you soon.";
        $statusType = "success";
    } elseif ($_GET["status"] === "error") {
        $statusMessage = "Something went wrong while submitting your inquiry. Please try again.";
        $statusType = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WanderNest - Travel Packages & Tours</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #020617;
            --bg-soft: #0b1220;
            --accent: #22c55e;
            --accent-alt: #38bdf8;
            --accent-soft: rgba(34, 197, 94, 0.08);
            --text-main: #f9fafb;
            --text-muted: #9ca3af;
            --card-bg: #020617;
            --border-subtle: #1f2937;
            --danger: #f97373;
            --success: #22c55e;
        }

        body {
            font-family: "Poppins", Arial, sans-serif;
            background: radial-gradient(circle at top, #082f49, #020617 60%);
            color: var(--text-main);
            min-height: 100vh;
        }

        /* Navbar */
        header {
            background: rgba(15, 23, 42, 0.9);
            border-bottom: 1px solid rgba(148, 163, 184, 0.25);
            backdrop-filter: blur(18px);
            padding: 14px 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .logo span {
            background: linear-gradient(90deg, #22c55e, #38bdf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        nav a {
            color: var(--text-muted);
            margin-left: 24px;
            text-decoration: none;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: color 0.2s, transform 0.2s;
        }

        nav a:hover {
            color: var(--accent-alt);
            transform: translateY(-1px);
        }

        .cta-btn {
            background: linear-gradient(135deg, #22c55e, #38bdf8);
            padding: 8px 18px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 14px;
            color: #022c22;
            border: none;
            font-weight: 600;
            box-shadow: 0 12px 30px rgba(34, 197, 94, 0.4);
        }

        /* Hero Section */
        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr);
            gap: 30px;
            padding: 50px;
            padding-bottom: 30px;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 42px;
            line-height: 1.2;
            margin-bottom: 16px;
        }

        .highlight {
            background: linear-gradient(90deg, #22c55e, #38bdf8, #eab308);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-text p {
            margin-bottom: 22px;
            color: var(--text-muted);
            max-width: 520px;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-primary {
            background: var(--accent);
            border: none;
            padding: 10px 24px;
            border-radius: 999px;
            color: #022c22;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 10px 25px rgba(34, 197, 94, 0.4);
        }

        .btn-primary:hover {
            opacity: 0.96;
            transform: translateY(-1px);
        }

        .btn-ghost {
            background: transparent;
            border-radius: 999px;
            padding: 9px 20px;
            border: 1px solid rgba(148, 163, 184, 0.6);
            color: var(--text-main);
            font-size: 14px;
            cursor: pointer;
        }

        .btn-ghost:hover {
            background: rgba(15, 23, 42, 0.9);
        }

        .hero-meta {
            margin-top: 16px;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            color: var(--text-muted);
            font-size: 13px;
        }

        .hero-meta span {
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(148, 163, 184, 0.35);
        }

        .hero-img {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-card {
            width: 280px;
            height: 360px;
            border-radius: 32px;
            background: radial-gradient(circle at top, #38bdf8, #020617 55%);
            position: relative;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.7);
            overflow: hidden;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .hero-pill {
            align-self: flex-start;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 11px;
            background: rgba(15, 23, 42, 0.9);
            color: var(--text-muted);
            border: 1px solid rgba(148, 163, 184, 0.4);
        }

        .hero-location {
            text-align: center;
            margin-top: 22px;
            font-size: 20px;
            font-weight: 600;
        }

        .hero-shadow {
            width: 110%;
            height: 110px;
            background: radial-gradient(circle, rgba(15, 23, 42, 0.95), transparent);
            border-radius: 50%;
            position: absolute;
            bottom: -40px;
            left: -10px;
        }

        .hero-tag {
            font-size: 13px;
            background: rgba(15, 23, 42, 0.9);
            padding: 8px 10px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(148, 163, 184, 0.4);
        }

        .hero-tag span {
            font-size: 12px;
            color: var(--text-muted);
        }

        .hero-tag strong {
            color: #facc15;
        }

        /* Section titles */
        .section-title {
            text-align: center;
            margin: 10px 0 4px;
            font-size: 26px;
        }

        .section-subtitle {
            text-align: center;
            margin-bottom: 20px;
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Packages */
        .packages-wrapper {
            padding: 0 50px 40px;
        }

        .packages {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 22px;
        }

        .package-card {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.96), #020617);
            border-radius: 18px;
            padding: 16px;
            border: 1px solid var(--border-subtle);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.8);
            display: flex;
            flex-direction: column;
            gap: 8px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s;
        }

        .package-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.95);
            border-color: rgba(56, 189, 248, 0.8);
        }

        .package-tag {
            font-size: 11px;
            padding: 4px 9px;
            border-radius: 999px;
            display: inline-block;
            background: rgba(56, 189, 248, 0.1);
            color: #7dd3fc;
            margin-bottom: 4px;
        }

        .package-image {
            width: 100%;
            height: 180px;
            border-radius: 12px;
            background: radial-gradient(circle at top, #38bdf8, #0f172a 55%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 15px;
            color: #e0f2fe;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .package-card h3 {
            font-size: 17px;
        }

        .package-card p {
            font-size: 13px;
            color: var(--text-muted);
        }

        .package-meta {
            font-size: 12px;
            color: var(--text-muted);
        }

        .price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 8px;
        }

        .price-row .price {
            font-weight: 600;
            font-size: 16px;
            color: #facc15;
        }

        .price-row .badge {
            font-size: 11px;
            background: #022c22;
            color: #a7f3d0;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .package-card button {
            margin-top: 10px;
            border: none;
            background: linear-gradient(135deg, #22c55e, #38bdf8);
            color: #022c22;
            padding: 8px 0;
            border-radius: 999px;
            font-size: 13px;
            cursor: pointer;
            font-weight: 600;
        }

        .package-card button:hover {
            opacity: 0.97;
        }

        /* Info sections */
        .info-section {
            padding: 24px 50px 40px;
        }

        .info-inner {
            max-width: 980px;
            margin: 0 auto;
            background: rgba(15, 23, 42, 0.92);
            border-radius: 20px;
            border: 1px solid var(--border-subtle);
            box-shadow: 0 18px 35px rgba(15, 23, 42, 0.9);
            padding: 24px 26px 26px;
        }

        .info-inner h2 {
            margin-bottom: 10px;
        }

        .info-inner p {
            color: var(--text-muted);
            margin-bottom: 8px;
            line-height: 1.7;
            font-size: 14px;
        }

        .info-inner ul {
            margin-left: 18px;
            color: var(--text-muted);
            font-size: 14px;
        }

        .info-inner ul li {
            margin-bottom: 4px;
        }

        /* Contact / Inquiry */
        .contact-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) minmax(0, 1fr);
            gap: 22px;
            margin-top: 10px;
        }

        .contact-info p {
            color: var(--text-muted);
            margin-bottom: 8px;
            font-size: 14px;
        }

        .contact-info strong {
            color: var(--text-main);
        }

        form label {
            display: block;
            margin-bottom: 4px;
            font-size: 13px;
        }

        form input, form textarea, form select {
            width: 100%;
            padding: 9px;
            border-radius: 10px;
            border: 1px solid rgba(148, 163, 184, 0.5);
            margin-bottom: 10px;
            font-size: 13px;
            background: rgba(15, 23, 42, 0.9);
            color: var(--text-main);
        }

        form input:focus, form textarea:focus, form select:focus {
            outline: none;
            border-color: var(--accent-alt);
            box-shadow: 0 0 0 1px rgba(56, 189, 248, 0.6);
        }

        form button {
            background: linear-gradient(135deg, #22c55e, #38bdf8);
            border: none;
            padding: 9px 20px;
            border-radius: 999px;
            font-size: 14px;
            cursor: pointer;
            font-weight: 600;
            color: #022c22;
            box-shadow: 0 10px 25px rgba(34, 197, 94, 0.6);
        }

        form button:hover {
            opacity: 0.96;
        }

        /* Status message */
        .status {
            max-width: 980px;
            margin: 0 auto 16px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 13px;
        }

        .status.success {
            background: rgba(22, 163, 74, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.7);
            color: #bbf7d0;
        }

        .status.error {
            background: rgba(248, 113, 113, 0.12);
            border: 1px solid rgba(248, 113, 113, 0.7);
            color: #fecaca;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 16px;
            background: #020617;
            color: var(--text-muted);
            font-size: 13px;
            border-top: 1px solid var(--border-subtle);
            margin-top: 10px;
        }

        @media (max-width: 900px) {
            header {
                padding: 10px 18px;
            }

            .hero {
                grid-template-columns: 1fr;
                padding: 26px 18px 16px;
            }

            .hero-text h1 {
                font-size: 32px;
            }

            .packages-wrapper, .info-section {
                padding: 10px 18px 24px;
            }

            .info-inner {
                padding: 18px 16px 20px;
            }

            .contact-grid {
                grid-template-columns: 1fr;
            }

            nav a {
                margin-left: 12px;
                font-size: 12px;
            }
        }

        @media (max-width: 600px) {
            .hero-text p {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="logo">Wander<span>Nest</span></div>
        <nav>
            <a href="#home">Home</a>
            <a href="#packages">Packages</a>
            <a href="#about">Why Us</a>
            <a href="#contact">Enquiry</a>
        </nav>
        <button class="cta-btn" onclick="document.getElementById('contact').scrollIntoView({behavior:'smooth'})">
            Plan a Trip
        </button>
    </header>

    <!-- HERO -->
    <section class="hero" id="home">
        <div class="hero-text">
            <h1>
                Curated <span class="highlight">Travel Packages</span><br />
                for Your Next Escape.
            </h1>
            <p>
                From Himalayan treks to beachside sunsets in Goa and luxury escapes in Bali,
                WanderNest designs hassle-free trips so you can just show up and enjoy.
            </p>
            <div class="hero-buttons">
                <button class="btn-primary" onclick="document.getElementById('packages').scrollIntoView({behavior:'smooth'})">
                    View Packages
                </button>
                <button class="btn-ghost" onclick="document.getElementById('contact').scrollIntoView({behavior:'smooth'})">
                    Get a Custom Quote
                </button>
            </div>
            <div class="hero-meta">
                <span>Handpicked Stays</span>
                <span>End-to-End Support</span>
                <span>EMI Options Available</span>
            </div>
        </div>
        <div class="hero-img">
            <div class="hero-card">
                <div class="hero-pill">Featured • Summer '25</div>
                <div class="hero-location">Maldives Honeymoon Escape</div>
                <div class="hero-shadow"></div>
                <div class="hero-tag">
                    <div>
                        <div style="font-size:12px;">4N / 5D • Maldives</div>
                        <span>Water villa • Airport transfers • Breakfast</span>
                    </div>
                    <strong>From ₹89,999</strong>
                </div>
            </div>
        </div>
    </section>

    <!-- PACKAGES -->
    <section class="packages-wrapper" id="packages">
        <h2 class="section-title">Popular Packages</h2>
        <p class="section-subtitle">Handcrafted experiences for friends, couples and families.</p>

        <div class="packages">
            <div class="package-card">
                <span class="package-tag">Hills • Budget</span>
                <div class="package-image">Manali Getaway</div>
                <h3>Manali Snow Escape</h3>
                <p>
                    4N / 5D from Delhi. Comfortable stay, Volvo bus, local sightseeing
                    & Solang Valley adventures.
                </p>
                <div class="package-meta">Ideal for: Friends, couples • Best time: Oct–Feb</div>
                <div class="price-row">
                    <span class="price">From ₹11,999 / person</span>
                    <span class="badge">Most Booked</span>
                </div>
                <button onclick="scrollToEnquiry('Manali Snow Escape')">Enquire Now</button>
            </div>

            <div class="package-card">
                <span class="package-tag">Beach • Party</span>
                <div class="package-image">Goa Vibes</div>
                <h3>Goa Beach & Party Tour</h3>
                <p>
                    3N / 4D stay near Baga beach, airport transfers, North & South Goa tours
                    and optional water sports.
                </p>
                <div class="package-meta">Ideal for: College trips, friends • Best time: Nov–Mar</div>
                <div class="price-row">
                    <span class="price">From ₹9,499 / person</span>
                    <span class="badge">Trending</span>
                </div>
                <button onclick="scrollToEnquiry('Goa Beach & Party Tour')">Enquire Now</button>
            </div>

            <div class="package-card">
                <span class="package-tag">International • Luxury</span>
                <div class="package-image">Bali Retreat</div>
                <h3>Bali Culture & Beaches</h3>
                <p>
                    5N / 6D trip covering Ubud, Kuta & Nusa Penida. Private transfers, breakfasts
                    and guided tours included.
                </p>
                <div class="package-meta">Ideal for: Honeymoon & couples • Best time: Apr–Oct</div>
                <div class="price-row">
                    <span class="price">From ₹69,999 / person</span>
                    <span class="badge">Limited Slots</span>
                </div>
                <button onclick="scrollToEnquiry('Bali Culture & Beaches')">Enquire Now</button>
            </div>

            <div class="package-card">
                <span class="package-tag">Spiritual • Family</span>
                <div class="package-image">Char Dham Yatra</div>
                <h3>Char Dham Yatra</h3>
                <p>
                    9N / 10D pilgrimage covering Yamunotri, Gangotri, Kedarnath & Badrinath with
                    experienced tour guides.
                </p>
                <div class="package-meta">Ideal for: Families & groups • Best time: May–Oct</div>
                <div class="price-row">
                    <span class="price">From ₹34,999 / person</span>
                    <span class="badge">New</span>
                </div>
                <button onclick="scrollToEnquiry('Char Dham Yatra')">Enquire Now</button>
            </div>
        </div>
    </section>

    <!-- WHY US -->
    <section class="info-section" id="about">
        <div class="info-inner">
            <h2>Why Travel with WanderNest?</h2>
            <p>
                We are a travel-first team obsessed with smooth itineraries, reliable vendors
                and honest pricing. No hidden costs, no last-minute surprises.
            </p>
            <p>Here’s how we make your trip better:</p>
            <ul>
                <li>End-to-end planning – stays, transport, activities & local experiences</li>
                <li>On-ground support team available on call throughout your trip</li>
                <li>Customisable packages based on your budget and vibe</li>
                <li>Curated stays – homestays, villas, hostels & boutique hotels</li>
            </ul>
        </div>
    </section>

    <!-- STATUS MESSAGE (after form submit) -->
    <?php if (!empty($statusMessage)): ?>
        <div class="info-section" style="padding-top: 0;">
            <div class="status <?php echo htmlspecialchars($statusType); ?>">
                <?php echo htmlspecialchars($statusMessage); ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- CONTACT / ENQUIRY -->
    <section class="info-section" id="contact">
        <div class="info-inner">
            <h2>Plan Your Trip</h2>
            <div class="contact-grid">
                <div class="contact-info">
                    <p>
                        Share your basic details and preferred destination with us. Our travel experts
                        will send you a customised itinerary and best possible quote.
                    </p>
                    <p><strong>Email:</strong> hello@wandernest.in</p>
                    <p><strong>Phone:</strong> +91-98765-43210</p>
                    <p><strong>Office:</strong> Indiranagar, Bengaluru, India</p>
                    <p style="margin-top: 10px;">
                        <strong>Note:</strong> This enquiry form is connected to our MySQL database
                        using PHP and securely stores your trip details.
                    </p>
                </div>
                <div>
                    <form action="process_inquiry.php" method="POST">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required placeholder="Your full name" />

                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="you@example.com" />

                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone" required placeholder="+91-XXXXXXXXXX" />

                        <label for="destination">Preferred Destination / Package</label>
                        <input type="text" id="destination" name="destination" required placeholder="e.g., Bali, Goa, Manali Snow Escape" />

                        <label for="travelers">No. of Travelers</label>
                        <input type="number" id="travelers" name="travelers" min="1" required placeholder="e.g., 2" />

                        <label>Travel Dates</label>
                        <div style="display:flex; gap:10px; flex-wrap:wrap;">
                            <input type="date" name="start_date" required />
                            <input type="date" name="end_date" required />
                        </div>

                        <label for="message">Anything specific we should know?</label>
                        <textarea id="message" name="message" rows="4" placeholder="Budget, hotel type, activities, etc."></textarea>

                        <button type="submit">Submit Enquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        © <?php echo date("Y"); ?> WanderNest Travel Co. All rights reserved.
    </footer>

    <script>
        function scrollToEnquiry(packageName) {
            const destInput = document.getElementById('destination');
            if (destInput) {
                destInput.value = packageName;
            }
            document.getElementById('contact').scrollIntoView({behavior: 'smooth'});
        }
    </script>
</body>
</html>
