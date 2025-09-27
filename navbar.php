<?php
// Include your database configuration file
include 'config/db.php';

// --- Fetch Services and Sub-Services for the Menus ---

// 1. Fetch all main services
$services_query = "SELECT id, name FROM services ORDER BY name ASC";
$services_result = $conn->query($services_query);
$services = [];
if ($services_result) {
    while ($row = $services_result->fetch_assoc()) {
        $services[] = $row;
    }
}

// 2. Fetch all sub-services and group them by their parent service_id
$sub_services_query = "SELECT service_id, name FROM sub_services ORDER BY name ASC";
$sub_services_result = $conn->query($sub_services_query);
$sub_services_grouped = [];
if ($sub_services_result) {
    while ($row = $sub_services_result->fetch_assoc()) {
        $sub_services_grouped[$row['service_id']][] = $row;
    }
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yashgoyat Manpower Solution</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        .nav-link { position: relative; }
        .active-link { position: relative; color: #FF671F; }
        .active-link::after, .nav-link:not(.no-underline)::after {
            content: ''; position: absolute; bottom: -6px; left: 0; width: 100%; height: 3px;
            background-color: #FF671F; border-radius: 2px; transform: scaleX(0);
            transition: transform 0.3s ease-in-out;
        }
        .active-link::after { transform: scaleX(1); }
        .nav-link:hover::after { transform: scaleX(1); }
        .mega-menu {
            display: none; opacity: 0; transition: opacity 0.3s ease-out, transform 0.3s ease-out;
            transform: translateY(10px);
        }
        .mega-menu.show { display: flex; opacity: 1; transform: translateY(0); }
    </style>
</head>

<body>

    <header class="sticky top-0 z-50">
        <!-- Top contact bar -->
        <div class="text-white py-2 px-4 sm:px-6 lg:px-8" style="background-color: #FF671F;">
            <div class="max-w-7xl mx-auto flex justify-between items-center text-sm">
                <div class="flex items-center space-x-4 md:space-x-6">
                    <div class="hidden md:flex items-center space-x-2">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Delhi , India , 110001</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-phone"></i>
                        <a href="tel:+919296308653" class="hover:text-gray-200 transition-colors">+91 9711811254</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="#" aria-label="Facebook" class="hover:scale-125 transition-transform"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram" class="hover:scale-125 transition-transform"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter" class="hover:scale-125 transition-transform"><i class="fa-brands fa-twitter"></i></a>
                </div>
            </div>
        </div>

        <!-- Main Navigation -->
        <nav class="bg-white/90 backdrop-blur-sm shadow-md relative">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">

                    <!-- Logo -->
                    <div class="flex-shrink-0">
                        <a href="index.php" class="flex items-center space-x-2">
                            <img class="h-14 w-auto" src="assets/logo.png" alt="Yashgoyat Manpower Logo">
                            <span class="font-bold text-sm sm:text-base lg:text-xl text-gray-800 tracking-wide">Yashgoyat Manpower</span>
                        </a>
                    </div>

                    <!-- Desktop Menu & Download Button -->
                    <div class="hidden lg:flex lg:items-center lg:space-x-8">
                        <a href="index.php" class="nav-link font-medium text-gray-500 hover:text-[#FF671F] transition-colors">HOME</a>
                        <a href="about.php" class="nav-link font-medium text-gray-500 hover:text-[#FF671F] transition-colors">ABOUT US</a>
                        
                        <!-- Services Mega Menu -->
                        <div class="relative" id="services-menu-container">
                            <button id="services-menu-button" class="nav-link no-underline font-medium text-gray-500 hover:text-[#FF671F] transition-colors flex items-center gap-2">
                                SERVICES <i class="fa-solid fa-chevron-down text-xs"></i>
                            </button>
                            <div id="mega-menu-panel" class="mega-menu absolute -left-1/2 mt-4 w-max bg-white rounded-lg shadow-2xl overflow-hidden border border-gray-100">
                                <div class="w-64 bg-white py-2">
                                    <?php foreach ($services as $service): ?>
                                        <a href="service_details.php?id=<?= $service['id'] ?>" class="main-service-item flex items-center justify-between px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-orange-500 hover:text-white transition-colors duration-200" data-service-id="<?= $service['id'] ?>">
                                            <?= htmlspecialchars($service['name']) ?>
                                            <i class="fa-solid fa-chevron-right text-xs"></i>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                                <div id="sub-services-panel" class="w-64 bg-gray-50 p-2"></div>
                            </div>
                        </div>
                       
                        <a href="contact.php" class="nav-link font-medium text-gray-500 hover:text-[#FF671F] transition-colors">CONTACT US</a>
                        
                        <!-- UPDATED: Download Company Profile Button -->
                        <a href="Assets/Yashgoyat.pdf" download class="ml-4 inline-flex items-center justify-center px-5 py-3 text-base font-semibold text-white bg-[#FF671F] border border-transparent rounded-full shadow-lg hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-all duration-300 transform hover:scale-105">
                            <i class="fa-solid fa-download mr-2"></i>
                            Download 
                        </a>
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="flex lg:hidden">
                        <button id="menu-open-btn" class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-orange-500" aria-expanded="false">
                            <span class="sr-only">Open main menu</span>
                            <i class="fa-solid fa-bars text-3xl"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu Panel -->
            <div id="mobile-menu" class="hidden lg:hidden">
                <div class="px-2 pt-2 pb-3 space-y-2 sm:px-3">
                    <a href="index.php" class="block px-3 py-2 rounded-md text-base font-medium text-white" style="background-color: #FF671F;">HOME</a>
                    <a href="about.php" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-200 hover:text-gray-900">ABOUT US</a>
                    <div>
                        <button id="mobile-services-toggle" class="w-full flex justify-between items-center px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-200 hover:text-gray-900">
                            <span>SERVICES</span>
                            <i id="mobile-chevron" class="fas fa-chevron-down transition-transform duration-300"></i>
                        </button>
                        <div id="mobile-services-list" class="hidden pl-4 mt-1 space-y-1 border-l-2 border-orange-300 ml-3">
                            <?php foreach ($services as $service): ?>
                                <a href="service_details.php?id=<?= $service['id'] ?>" class="block px-3 py-2 rounded-md text-sm font-medium text-gray-500 hover:bg-gray-200 hover:text-gray-900">
                                    <?= htmlspecialchars($service['name']) ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                   
                    <a href="contact.php" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 hover:bg-gray-200 hover:text-gray-900">CONTACT US</a>
                    
                    <!-- UPDATED: Download Company Profile Button for Mobile -->
                    <div class="border-t border-gray-200 my-2"></div>
                    <a href="Assets/Yashgoyat.pdf" download class="block w-full text-center px-4 py-3 rounded-lg text-base font-medium text-white bg-[#FF671F] hover:bg-orange-600 transition-colors shadow-md">
                        <i class="fa-solid fa-download mr-2"></i>
                        Download 
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            
            // Mobile menu toggle
            const menuBtn = document.getElementById('menu-open-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                const isExpanded = menuBtn.getAttribute('aria-expanded') === 'true';
                menuBtn.setAttribute('aria-expanded', !isExpanded);
            });

            // Desktop Mega Menu
            const menuContainer = document.getElementById('services-menu-container');
            const megaMenuPanel = document.getElementById('mega-menu-panel');
            const mainServiceItems = document.querySelectorAll('.main-service-item');
            const subServicesPanel = document.getElementById('sub-services-panel');
            const subServicesData = <?= json_encode($sub_services_grouped) ?>;
            let menuTimeout;

            menuContainer.addEventListener('mouseenter', () => { clearTimeout(menuTimeout); megaMenuPanel.classList.add('show'); });
            menuContainer.addEventListener('mouseleave', () => { menuTimeout = setTimeout(() => megaMenuPanel.classList.remove('show'), 200); });

            mainServiceItems.forEach(item => {
                item.addEventListener('mouseenter', () => {
                    mainServiceItems.forEach(i => i.classList.remove('bg-orange-500', 'text-white'));
                    item.classList.add('bg-orange-500', 'text-white');
                    const serviceId = item.getAttribute('data-service-id');
                    const relatedSubServices = subServicesData[serviceId] || [];
                    
                    if (relatedSubServices.length > 0) {
                        subServicesPanel.innerHTML = relatedSubServices.map(sub => 
                            `<a href="#" class="block px-4 py-2 text-sm text-gray-600 hover:bg-gray-200 rounded-md transition-colors">${sub.name}</a>`
                        ).join('');
                    } else {
                        subServicesPanel.innerHTML = '<p class="p-4 text-sm text-gray-500">No specific options.</p>';
                    }
                });
            });

            // Mobile Services Accordion
            const mobileServicesToggle = document.getElementById('mobile-services-toggle');
            const mobileServicesList = document.getElementById('mobile-services-list');
            const mobileChevron = document.getElementById('mobile-chevron');

            mobileServicesToggle.addEventListener('click', () => {
                mobileServicesList.classList.toggle('hidden');
                mobileChevron.classList.toggle('rotate-180');
            });
        });
    </script>
</body>
