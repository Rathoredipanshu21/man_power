<?php
// Include your database configuration file
include 'config/db.php';

// --- START OF CORRECTIONS ---

// 1. ADDED CONNECTION CHECK: Immediately check if the database connection was successful.
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// 2. IMAGE PATH CONFIGURATION: Define the base path to your images.
// IMPORTANT: Change 'uploads/' to the actual folder where you store your client images.
$imageBasePath = 'uploads/'; 

// --- END OF CORRECTIONS ---

// Fetch client data from the database
$clients = [];
// Updated query to match your screenshot columns exactly
$sql = "SELECT `id`, `client_name`, `company_name`, `location`, `review`, `image_path`, `created_at` FROM `testimonials` WHERE 1 ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

// --- ADDED ROBUST ERROR CHECKING ---
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $clients[] = [
            'id' => $row['id'],
            'name' => $row['client_name'],
            'industry' => $row['company_name'],
            'location' => $row['location'],
            'testimonial' => $row['review'],
            // Correctly constructs the full image path
            'image' => $imageBasePath . $row['image_path'], 
            'partnershipYear' => date('Y', strtotime($row['created_at'])),
        ];
    }
} else {
    // If the query fails, show the specific MySQL error message
    die("SQL Query Failed: " . mysqli_error($conn));
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Constellation of Partners</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom Font & Base Styling */
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Roboto:wght@300;400&display=swap');

        :root {
            /* NEW: Updated theme color to the requested saffron/orange */
            --theme-color-primary: #FF671F; 
        }
        
        /* Keyframe Animations (No changes here) */
        @keyframes float {
          0%, 100% { transform: translateY(0px); }
          50% { transform: translateY(-15px); }
        }
        .animate-float {
          animation: float 6s ease-in-out infinite;
        }
        @keyframes pulse-slow {
          0%, 100% { transform: scale(1); opacity: 0.5; }
          50% { transform: scale(1.05); opacity: 0.8; }
        }
        .animate-pulse-slow {
          animation: pulse-slow 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        @keyframes pulse-slower {
            0%, 100% { transform: scale(1); opacity: 0.3; }
            50% { transform: scale(1.03); opacity: 0.5; }
        }
        .animate-pulse-slower {
            animation: pulse-slower 5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            animation-delay: 0.5s;
        }
        @keyframes load {
            0% { width: 0%; }
            100% { width: 100%; }
        }
        .animate-load {
            animation: load 1s ease-out forwards;
        }
        
        /* NEW: Updated Animated Grid Background for light theme */
        .animated-grid {
            background-image:
                linear-gradient(to right, rgba(255, 103, 31, 0.1) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 103, 31, 0.1) 1px, transparent 1px);
            background-size: 40px 40px;
        }
    </style>
</head>
<body class="bg-white">

<section class="relative flex flex-col items-center justify-center min-h-screen w-full bg-white text-gray-800 overflow-hidden py-20 px-4">
    <div class="absolute inset-0 z-0 h-full w-full">
        <div class="animated-grid absolute inset-0 h-full w-full"></div>
        </div>
    
    <div id="booting-overlay" class="absolute inset-0 z-50 bg-white transition-opacity duration-1000 flex items-center justify-center opacity-100">
        <div class="text-center">
            <p class="text-[var(--theme-color-primary)] font-mono">[INITIALIZING DISPLAY_v3.1...]</p>
            <div class="w-64 h-1 bg-orange-200/50 mt-2 overflow-hidden rounded-full">
                <div class="h-1 bg-[var(--theme-color-primary)] animate-load rounded-full"></div>
            </div>
        </div>
    </div>

    <div id="main-content" class="relative z-10 w-full max-w-7xl mx-auto transition-opacity duration-1000 opacity-0">
        <header class="text-center mb-16">
            <div class="inline-flex items-center justify-center bg-gray-100/50 border border-orange-500/30 rounded-full px-6 py-2 mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-[var(--theme-color-primary)] mr-3"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                <span class="text-sm font-medium text-gray-600 tracking-wider uppercase">Strategic Alliances</span>
            </div>
            <h1 class="text-4xl md:text-6xl font-bold text-gray-900 leading-tight">
                Our Constellation of Partners
            </h1>
            <p class="mt-4 max-w-3xl mx-auto text-gray-600 text-lg">
                We collaborate with industry leaders and innovators to push the boundaries of what's possible.
            </p>
        </header>

        <main class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
            <div class="lg:col-span-1 order-2 lg:order-1">
                <div id="client-detail-panel" class="relative z-20 w-full max-w-md rounded-lg bg-gray-50/60 p-6 backdrop-blur-md border border-orange-400/30 shadow-lg">
                    <div class="flex flex-col space-y-6">
                        <h2 id="client-name" class="text-3xl font-bold text-gray-900 tracking-wide h-9"></h2>
                        <div class="h-px bg-gradient-to-r from-orange-500/50 to-transparent"></div>
                        
                        <div class="info-block">
                            <div class="flex items-start space-x-3">
                                <div class="mt-1 flex-shrink-0 text-[var(--theme-color-primary)]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect><line x1="16" x2="16" y1="2" y2="6"></line><line x1="8" x2="8" y1="2" y2="6"></line><line x1="3" x2="21" y1="10" y2="10"></line><path d="M15 14h.01"></path><path d="M11 14h.01"></path><path d="M7 14h.01"></path><path d="M15 18h.01"></path><path d="M11 18h.01"></path><path d="M7 18h.01"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold uppercase tracking-wider text-orange-600/80">Industry</p>
                                    <p id="client-industry" class="text-base text-gray-700"></p>
                                </div>
                            </div>
                        </div>
                        <div class="info-block">
                             <div class="flex items-start space-x-3">
                                <div class="mt-1 flex-shrink-0 text-[var(--theme-color-primary)]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold uppercase tracking-wider text-orange-600/80">Location</p>
                                    <p id="client-location" class="text-base text-gray-700"></p>
                                </div>
                            </div>
                        </div>
                        <div class="info-block">
                             <div class="flex items-start space-x-3">
                                <div class="mt-1 flex-shrink-0 text-[var(--theme-color-primary)]">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"></rect><line x1="16" x2="16" y1="2" y2="6"></line><line x1="8" x2="8" y1="2" y2="6"></line><line x1="3" x2="21" y1="10" y2="10"></line></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold uppercase tracking-wider text-orange-600/80">Partners Since</p>
                                    <p id="client-year" class="text-base text-gray-700"></p>
                                </div>
                            </div>
                        </div>
                        <div class="info-block">
                             <div class="flex items-start space-x-3">
                                <div class="mt-1 flex-shrink-0 text-[var(--theme-color-primary)]">
                                     <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold uppercase tracking-wider text-orange-600/80">Testimonial</p>
                                    <p id="client-testimonial" class="text-base text-gray-700"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 order-1 lg:order-2 min-h-[500px] md:min-h-[600px] relative">
                <div class="absolute inset-0 flex items-center justify-center" style="perspective: 1000px;">
                    <div id="carousel-container" class="relative w-48 h-48 md:w-64 md:h-64 transition-transform duration-1000 ease-in-out" style="transform-style: preserve-3d;">
                        </div>

                    <div class="absolute inset-0">
                        <div class="relative w-full h-full flex items-center justify-center">
                            <div class="absolute bottom-[20%] w-48 h-8 bg-gray-200 rounded-t-lg border-t-2 border-x-2 border-orange-500/30 shadow-[0_0_20px_rgba(255,103,31,0.2)]">
                                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-4 h-4 bg-[var(--theme-color-primary)] rounded-full animate-pulse"></div>
                            </div>

                            <div id="hologram-cone" class="absolute bottom-[calc(20%+2rem)] w-48 h-48 bg-gradient-to-t from-orange-400/40 to-transparent transition-all duration-500 ease-in-out" style="clip-path: polygon(20% 100%, 80% 100%, 100% 0, 0 0);"></div>

                            <div class="absolute top-[25%] z-10">
                                <div id="hologram-display" class="relative w-48 h-48 md:w-64 md:h-64 transition-all duration-700 ease-in-out">
                                    <img id="active-client-img" src="" alt="Active client logo" class="w-full h-full object-contain p-4 bg-black/5 rounded-full backdrop-blur-sm border-2 border-black/10 animate-float" />
                                    <div class="absolute inset-0 border-2 border-orange-400/50 rounded-full animate-pulse-slow"></div>
                                    <div class="absolute inset-2 border border-orange-400/30 rounded-full animate-pulse-slower"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- Data and State ---
    const clientsData = <?php echo json_encode($clients); ?>;
    if (!clientsData || clientsData.length === 0) {
        console.error("No client data found from PHP.");
        const mainContent = document.getElementById('main-content');
        mainContent.innerHTML = `<div class="text-center"><h2 class="text-2xl text-orange-500 font-bold">No Client Testimonials to Display</h2><p class="text-gray-600 mt-2">The database query returned no results. Please add clients to the \`testimonials\` table.</p></div>`;
        
        // Hide booting overlay and show the message
        setTimeout(() => {
            document.getElementById('booting-overlay').style.opacity = '0';
            document.getElementById('booting-overlay').style.pointerEvents = 'none';
            mainContent.style.opacity = '1';
        }, 1500);
        return;
    }

    let activeIndex = 0;
    let isChanging = false;
    let autoCycleInterval;

    // --- DOM Elements ---
    const carouselContainer = document.getElementById('carousel-container');
    const hologramDisplay = document.getElementById('hologram-display');
    const hologramCone = document.getElementById('hologram-cone');
    const activeClientImg = document.getElementById('active-client-img');
    const clientNameEl = document.getElementById('client-name');
    const clientIndustryEl = document.getElementById('client-industry');
    const clientLocationEl = document.getElementById('client-location');
    const clientYearEl = document.getElementById('client-year');
    const clientTestimonialEl = document.getElementById('client-testimonial');
    const infoBlocks = document.querySelectorAll('.info-block');

    // --- Core Functions ---

    /** Typewriter Effect */
    function typeWriter(element, text, speed = 50) {
        let i = 0;
        element.innerHTML = '';
        function type() {
            if (i < text.length) {
                element.innerHTML += text.charAt(i);
                i++;
                setTimeout(type, speed);
            }
        }
        type();
    }

    /** Update Client Details Panel */
    function updateDetails(client) {
        // Hide info blocks before updating
        infoBlocks.forEach(block => {
            block.style.opacity = '0';
            block.style.transform = 'translateX(1rem)';
        });

        // Trigger typewriter for the name
        typeWriter(clientNameEl, client.name);
        
        // Update other text content
        clientIndustryEl.textContent = client.industry;
        clientLocationEl.textContent = client.location;
        clientYearEl.textContent = client.partnershipYear;
        clientTestimonialEl.textContent = `"${client.testimonial}"`;
        
        // Staggered reveal for info blocks
        infoBlocks.forEach((block, index) => {
            setTimeout(() => {
                block.style.transition = 'opacity 500ms ease-out, transform 500ms ease-out';
                block.style.opacity = '1';
                block.style.transform = 'translateX(0)';
            }, 200 + index * 100);
        });
    }

    /** Change the active client */
    function selectClient(index) {
        if (index === activeIndex || isChanging) return;
        
        isChanging = true;
        
        // Start transition effect on hologram
        hologramDisplay.style.opacity = '0';
        hologramDisplay.style.transform = 'scale(0.5) rotate(-45deg)';
        hologramCone.style.opacity = '0';

        // Update carousel rotation
        const angleStep = 360 / clientsData.length;
        carouselContainer.style.transform = `rotateY(${-index * angleStep}deg)`;

        // Hide the newly selected carousel item and show the old one
        const carouselItems = carouselContainer.children;
        Array.from(carouselItems).forEach((item, i) => {
            const img = item.querySelector('img');
            if (i === index) {
                img.style.opacity = '0'; // Hide the one that will be in the center
            } else {
                img.style.opacity = '0.3'; // Show all others
            }
        });

        setTimeout(() => {
            activeIndex = index;
            const newClient = clientsData[activeIndex];

            // Update the main display image
            activeClientImg.src = newClient.image;
            activeClientImg.alt = `${newClient.name} logo`;
            
            // Update the details panel
            updateDetails(newClient);

            // End transition effect
            hologramDisplay.style.opacity = '1';
            hologramDisplay.style.transform = 'scale(1) rotate(0deg)';
            hologramCone.style.opacity = '1';

            isChanging = false;
        }, 700); // Should match CSS transition duration

        // Reset auto-cycle timer
        resetAutoCycle();
    }
    
    /** Build the 3D carousel items */
    function buildCarousel() {
        const numClients = clientsData.length;
        const angleStep = 360 / numClients;
        const zTranslate = 300; // Radius of the carousel

        clientsData.forEach((client, index) => {
            const angle = index * angleStep;
            
            const item = document.createElement('div');
            item.className = 'absolute w-full h-full cursor-pointer';
            item.style.transform = `rotateY(${angle}deg) translateZ(${zTranslate}px)`;
            item.onclick = () => selectClient(index);

            const img = document.createElement('img');
            img.src = client.image;
            img.alt = client.name;
            const initialOpacity = index === activeIndex ? '0' : '0.3';
            img.className = 'w-full h-full object-contain bg-black/5 p-2 rounded-full backdrop-blur-sm transition-all duration-300';
            img.style.opacity = initialOpacity;
            
            item.appendChild(img);
            carouselContainer.appendChild(item);
        });
    }

    /** Auto-cycle functionality */
    function startAutoCycle() {
        autoCycleInterval = setInterval(() => {
            const nextIndex = (activeIndex + 1) % clientsData.length;
            selectClient(nextIndex);
        }, 5000);
    }

    function resetAutoCycle() {
        clearInterval(autoCycleInterval);
        startAutoCycle();
    }

    // --- Initialization ---
    function init() {
        buildCarousel();
        updateDetails(clientsData[activeIndex]);
        activeClientImg.src = clientsData[activeIndex].image;
        
        setTimeout(() => {
            document.getElementById('booting-overlay').style.opacity = '0';
            document.getElementById('booting-overlay').style.pointerEvents = 'none';
            document.getElementById('main-content').style.opacity = '1';
            startAutoCycle();
        }, 1500);
    }

    init();
});
</script>

</body>
</html>