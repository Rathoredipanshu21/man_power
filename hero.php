<?php
// Connect to the database. Make sure the path is correct.
include 'config/db.php'; 

// --- Fetch images and their associated text from the database ---
$result = $conn->query("SELECT image_path, headline, description FROM hero_images ORDER BY id DESC");
$slides = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $slides[] = $row;
    }
} else {
    // Provide a default slide if the database is empty to prevent a blank screen
    $slides[] = [
        'image_path' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80',
        'headline' => 'Default Headline',
        'description' => ''
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinematic Hero Section</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@300;400&display=swap');
        
        body { 
            margin: 0; 
            background-color: #000; 
            font-family: 'Roboto', sans-serif; 
            color: #fff; 
            overflow-x: hidden; 
        }

        .hero-container { 
            width: 100%; 
            height: 100vh;
            position: relative; 
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 0 8%; /* Increased padding for better spacing */
            box-sizing: border-box;
        }

        .main-image-container { 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
        }

        .main-image { 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            opacity: 0; 
            transition: opacity 1.5s ease-in-out; 
            transform-origin: center center; 
        }

        .main-image.active { 
            opacity: 1; 
            animation: kenBurns 12s infinite; 
        }

        @keyframes kenBurns { 
            0% { transform: scale(1) translate(0, 0); } 
            50% { transform: scale(1.1) translate(-2%, 2%); } 
            100% { transform: scale(1) translate(0, 0); } 
        }
        
        .hero-container::after { 
            content: ''; 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            /* Enhanced gradient for better text readability */
            background: linear-gradient(to right, rgba(0,0,0,0.85) 10%, rgba(0,0,0,0) 70%); 
            z-index: 1; 
        }
        
        .film-strip { 
            position: absolute; 
            top: 50%; 
            right: 2%; 
            transform: translateY(-50%); 
            width: 100px; 
            height: 60vh; 
            overflow: hidden; 
            z-index: 2; 
        }

        .thumbnail-track { 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            transition: transform 1s cubic-bezier(0.65, 0, 0.35, 1); 
        }

        .thumbnail-img { 
            width: 100%; 
            height: 12vh; 
            object-fit: cover; 
            margin-bottom: 10px; 
            border-radius: 4px; 
            border: 2px solid transparent; 
            opacity: 0.5; 
            transition: opacity 0.5s, border-color 0.5s; 
        }

        .thumbnail-img.current { 
            opacity: 1; 
            border-color: #fff; 
        }

        .hero-text-wrapper {
            position: relative;
            z-index: 2;
            max-width: 45%; /* Adjusted for better balance on large screens */
            height: 300px; 
            text-align: left;
        }

        .hero-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            opacity: 0;
            transform: translateY(25px);
            transition: opacity 1.2s ease-out, transform 1.2s ease-out;
        }
        
        .hero-content.active { 
            opacity: 1; 
            transform: translateY(0);
        }

        .hero-content h1 { 
            font-family: 'Playfair Display', serif; 
            /* Fluid typography: scales from 2rem to 3.5rem */
            font-size: clamp(2rem, 5vw, 3.5rem); 
            margin: 0 0 1rem 0; 
            text-shadow: 0 4px 15px rgba(0,0,0,0.7); 
            line-height: 1.2; 
        }

        .hero-content p { 
            /* Fluid typography: scales from 0.9rem to 1.1rem */
            font-size: clamp(0.9rem, 1.5vw, 1.1rem);
            font-weight: 300; 
            margin: 0;
            line-height: 1.6; 
            max-width: 500px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.7);
            color: rgba(255, 255, 255, 0.85);
        }

        /* --- Fully Responsive Styles --- */

        /* Laptops / Small Desktops */
        @media (max-width: 1200px) {
            .hero-text-wrapper { max-width: 55%; }
            .hero-container { padding: 0 6%; }
        }

        /* Tablets */
        @media (max-width: 992px) {
            .hero-text-wrapper { max-width: 65%; }
            .film-strip { width: 80px; }
            .thumbnail-img { height: 10vh; }
        }

        /* Small Tablets / Large Phones */
        @media (max-width: 768px) {
            .film-strip { display: none; }
            .hero-text-wrapper { max-width: 85%; }
            .hero-container { padding: 0 8%; }
            /* Darken gradient on smaller screens where text covers more of the image */
            .hero-container::after {
                background: linear-gradient(to right, rgba(0,0,0,0.9) 20%, rgba(0,0,0,0) 80%);
            }
        }

        /* Small Phones */
        @media (max-width: 480px) {
            .hero-text-wrapper { max-width: 95%; }
            .hero-container { padding: 0 5%; }
            .hero-content h1 { line-height: 1.3; }
            .hero-content p { line-height: 1.5; }
        }
    </style>
</head>
<body>
    <div class="hero-container">
        <div class="main-image-container">
            <?php foreach ($slides as $index => $slide): ?>
                <img src="<?php echo htmlspecialchars($slide['image_path']); ?>" class="main-image<?php if ($index === 0) echo ' active'; ?>" alt="Main Showcase">
            <?php endforeach; ?>
        </div>
        
        <div class="film-strip">
            <div class="thumbnail-track">
                <?php foreach ($slides as $index => $slide): ?>
                    <img src="<?php echo htmlspecialchars($slide['image_path']); ?>" class="thumbnail-img<?php if ($index === 0) echo ' current'; ?>" alt="Thumbnail">
                <?php endforeach; ?>
            </div>
        </div>

        <div class="hero-text-wrapper">
            <?php foreach ($slides as $index => $slide): ?>
                <div class="hero-content<?php if ($index === 0) echo ' active'; ?>">
                    <h1 style="color:#fff"><?php echo htmlspecialchars($slide['headline']); ?></h1>
                    <p><?php echo htmlspecialchars($slide['description']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainImages = document.querySelectorAll('.main-image');
            const heroContents = document.querySelectorAll('.hero-content');
            const thumbnails = document.querySelectorAll('.thumbnail-img');
            const thumbnailTrack = document.querySelector('.thumbnail-track');
            const filmStrip = document.querySelector('.film-strip');
            
            if (mainImages.length <= 1) { // Stop animation if only one image
                if(filmStrip) filmStrip.style.display = 'none';
                return;
            };

            let currentIndex = 0;

            function showContent(index) {
                mainImages.forEach((img, i) => img.classList.toggle('active', i === index));
                heroContents.forEach((content, i) => content.classList.toggle('active', i === index));

                // Only manage thumbnails if they are visible
                if (thumbnails.length > 0 && filmStrip && getComputedStyle(filmStrip).display !== 'none') {
                    thumbnails.forEach((thumb, i) => thumb.classList.toggle('current', i === index));
                    
                    const thumbnailHeight = thumbnails[0].offsetHeight + 10; // Image height + margin
                    const filmStripHeight = filmStrip.offsetHeight;
                    
                    // Center the active thumbnail in the film strip
                    const offset = (filmStripHeight / 2) - (thumbnailHeight / 2) - (index * thumbnailHeight);
                    thumbnailTrack.style.transform = `translateY(${offset}px)`;
                }
            }

            function nextContent() {
                currentIndex = (currentIndex + 1) % mainImages.length;
                showContent(currentIndex);
            }

            showContent(0);
            setInterval(nextContent, 7000); // Change slide every 7 seconds
        });
    </script>
</body>
</html>