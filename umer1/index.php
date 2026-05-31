<?php require_once 'config/config.php'; require_once 'config/data.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- PRIMARY SEO -->
    <title><?= SEO_TITLE ?></title>
    <meta name="description" content="<?= SEO_DESC ?>">
    <meta name="keywords" content="<?= SEO_KEYWORDS ?>">
    <meta name="author" content="<?= FOUNDER ?>">
    <meta name="robots" content="index, follow, max-image-preview:large">

    <!-- GEO TARGETING -->
    <meta name="geo.region" content="PK">
    <meta name="geo.placename" content="Lahore, Pakistan">
    <meta name="geo.position" content="31.5204;74.3587">

    <link rel="canonical" href="<?= SITE_URL ?>/">

    <!-- OPEN GRAPH -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= SEO_TITLE ?>">
    <meta property="og:description" content="<?= SEO_DESC ?>">
    <meta property="og:url" content="<?= SITE_URL ?>/">
    <meta property="og:site_name" content="<?= BRAND_NAME ?>">
    <meta property="og:image" content="<?= SITE_URL ?>/<?= PROFILE_IMG ?>">

    <!-- TWITTER -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= SEO_TITLE ?>">
    <meta name="twitter:description" content="<?= SEO_DESC ?>">
    <meta name="twitter:image" content="<?= SITE_URL ?>/<?= PROFILE_IMG ?>">

    <meta name="theme-color" content="#06060f">

    <!-- STRUCTURED DATA -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ProfessionalService",
      "name": "<?= BRAND_NAME ?>",
      "image": "<?= SITE_URL ?>/<?= PROFILE_IMG ?>",
      "description": "<?= SEO_DESC ?>",
      "url": "<?= SITE_URL ?>",
      "telephone": "<?= WHATSAPP ?>",
      "email": "<?= EMAIL ?>",
      "founder": { "@type": "Person", "name": "<?= FOUNDER ?>", "jobTitle": "Web Developer & Designer" },
      "address": { "@type": "PostalAddress", "addressLocality": "Lahore", "addressCountry": "PK" },
      "areaServed": ["Pakistan","Worldwide","United States","United Kingdom","UAE"],
      "sameAs": ["<?= SOCIALS['github'] ?>","<?= SOCIALS['linkedin'] ?>","<?= SOCIALS['twitter'] ?>","<?= SOCIALS['instagram'] ?>"]
    }
    </script>

    <!-- FONTS + ICONS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="<?= CSS ?>">
</head>
<body>

    <!-- Loader -->
    <div class="loader" id="loader">
        <div class="loader-ring"></div>
        <span class="loader-text">UMERIX</span>
    </div>

    <!-- Animated Background -->
    <div class="bg-animation">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
        <canvas id="particles"></canvas>
    </div>

    <div class="scroll-progress" id="scrollProgress"></div>

    <?php
        include 'includes/navbar.php';
        include 'includes/hero.php';
        include 'includes/about.php';
        include 'includes/skills.php';
        include 'includes/services.php';
        include 'includes/projects.php';
        include 'includes/experience.php';
        include 'includes/stats.php';
        include 'includes/testimonials.php';
        include 'includes/contact.php';
    ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <h3 class="logo-text"><?= BRAND_NAME ?></h3>
                <p><?= TAGLINE ?></p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4>Follow Me</h4>
                <div class="social-icons">
                    <a href="<?= SOCIALS['github'] ?>" aria-label="GitHub"><i class="fab fa-github"></i></a>
                    <a href="<?= SOCIALS['linkedin'] ?>" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="<?= SOCIALS['twitter'] ?>" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="<?= SOCIALS['instagram'] ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= BRAND_NAME ?>. Designed & Developed by <?= FOUNDER ?>.</p>
        </div>
    </footer>

    <button class="back-to-top" id="backToTop" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>

    <script src="<?= JS ?>"></script>
</body>
</html>
<?php
// Sahi absolute path check karne ke liye __DIR__ use karein
$filePath = __DIR__ . '/data/content.json'; 

if (file_exists($filePath)) {
    $jsonData = file_get_contents($filePath);
    $content = json_decode($jsonData, true);
} else {
    // Agar file na mile toh yeh message screen par dikhega aur error nahi aayegi
    $content = null;
    echo "<div style='color: red; padding: 10px; background: #fff0f0; border: 1px solid red;'>";
    echo "<strong>Error:</strong> 'content.json' file nahi mili!<br>";
    echo "Sahi Location: Aapki file is folder mein honi chahiye: <code>" . __DIR__ . "</code>";
    echo "</div>";
}
?>