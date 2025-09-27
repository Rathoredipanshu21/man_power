<?php
// --- DATABASE & UPLOAD CONFIGURATION ---
include 'config/db.php'; 
$upload_dir = 'uploads/';

// --- DATA FETCHING LOGIC ---
$testimonials = [];
$result = $conn->query("SELECT * FROM testimonials ORDER BY created_at DESC");
while ($row = $result->fetch_assoc()) {
    $testimonials[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>What Our Clients Say</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .testimonial-card { transition: transform 0.5s ease, opacity 0.5s ease, filter 0.5s ease; }
        .testimonial-card.active { transform: scale(1); opacity: 1; filter: blur(0); }
        .testimonial-card.prev, .testimonial-card.next { transform: scale(0.8); opacity: 0.4; filter: blur(4px); }
        .testimonial-card.prev { transform: translateX(-50%) scale(0.8); }
        .testimonial-card.next { transform: translateX(50%) scale(0.8); }
    </style>
</head>
<body class="bg-white">

<section class="py-20 md:py-24 relative overflow-hidden">
    <div class="container mx-auto px-4">
        <header class="text-center mb-16" data-aos="fade-up">
            <span class="font-semibold text-[#FF671F] uppercase tracking-wider">Testimonials</span>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mt-2">Trusted by Industry Leaders</h2>
            <p class="mt-4 max-w-2xl mx-auto text-gray-600">Here's what our partners have to say about our commitment to excellence and reliability.</p>
        </header>

        <?php if (!empty($testimonials)): ?>
        <div id="testimonial-container" class="relative h-96 flex items-center justify-center">
            <!-- Testimonials will be dynamically inserted here -->
        </div>
        <div class="flex justify-center mt-8 space-x-3" id="testimonial-dots">
            <!-- Dots will be dynamically inserted here -->
        </div>
        <?php else: ?>
            <p class="text-center text-gray-500">No client testimonials are available at the moment.</p>
        <?php endif; ?>
    </div>
</section>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ once: true, duration: 800 });

    const testimonialsData = <?= json_encode($testimonials) ?>;
    const uploadDir = '<?= $upload_dir ?>';
    let currentIndex = 0;
    let intervalId;

    const container = document.getElementById('testimonial-container');
    const dotsContainer = document.getElementById('testimonial-dots');

    function createTestimonialCard(testimonial, index) {
        const card = document.createElement('div');
        card.className = 'testimonial-card absolute w-full max-w-2xl text-center flex flex-col items-center justify-center p-8';
        card.dataset.index = index;

        const imageSrc = testimonial.image_path ? `${uploadDir}${testimonial.image_path}` : 'https://via.placeholder.com/120?text=Client';

        card.innerHTML = `
            <img class="w-24 h-24 rounded-full object-cover shadow-lg border-4 border-white" src="${imageSrc}" alt="${testimonial.client_name}">
            <p class="text-xl text-gray-700 mt-6 italic">"${testimonial.review}"</p>
            <div class="mt-4">
                <h3 class="font-bold text-lg text-gray-900">${testimonial.client_name}</h3>
                <p class="font-medium text-[#FF671F]">${testimonial.company_name}</p>
            </div>
        `;
        return card;
    }

    function updateCarousel() {
        const cards = container.querySelectorAll('.testimonial-card');
        const dots = dotsContainer.querySelectorAll('.dot');
        
        cards.forEach((card, index) => {
            card.classList.remove('active', 'prev', 'next');
            let newIndex = (index - currentIndex + testimonialsData.length) % testimonialsData.length;
            
            if (newIndex === 0) {
                card.classList.add('active');
            } else if (newIndex === 1) {
                card.classList.add('next');
            } else if (newIndex === testimonialsData.length - 1) {
                card.classList.add('prev');
            } else {
                 card.style.opacity = '0';
                 card.style.transform = 'scale(0.7)';
            }
        });

        dots.forEach((dot, index) => {
            dot.classList.toggle('bg-[#FF671F]', index === currentIndex);
            dot.classList.toggle('bg-gray-300', index !== currentIndex);
        });
    }

    function showNext() {
        currentIndex = (currentIndex + 1) % testimonialsData.length;
        updateCarousel();
    }
    
    function startCarousel() {
        intervalId = setInterval(showNext, 3000); // Changed to 3 seconds for a better feel
    }

    function stopCarousel() {
        clearInterval(intervalId);
    }
    
    if(testimonialsData.length > 0) {
        testimonialsData.forEach((testimonial, index) => {
            const card = createTestimonialCard(testimonial, index);
            container.appendChild(card);

            const dot = document.createElement('button');
            dot.className = 'dot w-3 h-3 rounded-full transition-colors';
            dot.dataset.index = index;
            dot.addEventListener('click', () => {
                currentIndex = index;
                updateCarousel();
                stopCarousel();
                startCarousel();
            });
            dotsContainer.appendChild(dot);
        });

        updateCarousel();
        startCarousel();

        container.addEventListener('mouseenter', stopCarousel);
        container.addEventListener('mouseleave', startCarousel);
    }
</script>

</body>
</html>