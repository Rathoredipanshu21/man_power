<?php
// --- DATABASE CONFIGURATION ---
// Make sure this path is correct for your file structure.
include 'config/db.php';
$upload_dir = 'uploads/';

// --- DATA FETCHING LOGIC ---
$services_data = [];
// Fetch each service along with ONE of its images to act as a thumbnail.
$result = $conn->query("
    SELECT 
        s.id, 
        s.name, 
        s.description, 
        (SELECT i.image_path FROM images i WHERE i.service_id = s.id LIMIT 1) as image_path
    FROM services s 
    ORDER BY s.created_at DESC
");

while ($row = $result->fetch_assoc()) {
    $services_data[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #fff;
        }
    </style>
</head>
<body>

    <div class="container mx-auto px-4 py-12 md:py-20">

        <header class="text-center mb-12 md:mb-16" data-aos="fade-down">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 tracking-tight">
                Our <span class="text-[#FF671F]">Expert</span> Services
            </h1>
            <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                Providing comprehensive solutions tailored to meet your every need. Explore what we have to offer.
            </p>
        </header>

        <main class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">
            <?php if (empty($services_data)): ?>
                <div class="col-span-full text-center bg-gray-50 p-12 rounded-2xl shadow-lg" data-aos="fade-up">
                    <h2 class="text-2xl font-semibold text-gray-700">No Services Available</h2>
                    <p class="text-gray-500 mt-2">Please check back later for our list of services.</p>
                </div>
            <?php else: ?>
                <?php foreach($services_data as $index => $service): ?>
                <a href="service_details.php?id=<?= htmlspecialchars($service['id']) ?>" 
                   class="group block bg-white rounded-2xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-all duration-300 ease-in-out hover:shadow-2xl"
                   data-aos="fade-up" 
                   data-aos-delay="<?= $index * 100 ?>">
                    
                    <div class="relative h-56">
                        <img class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110" 
                             src="<?= $service['image_path'] ? htmlspecialchars($upload_dir . $service['image_path']) : 'https://via.placeholder.com/400x300?text=Service' ?>" 
                             alt="<?= htmlspecialchars($service['name']) ?>">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($service['name']) ?></h3>
                        <p class="text-gray-600 mt-2 text-sm leading-relaxed">
                            <?= htmlspecialchars(substr($service['description'], 0, 100)) . (strlen($service['description']) > 100 ? '...' : '') ?>
                        </p>
                        <div class="mt-4 flex items-center text-[#FF671F] font-semibold">
                            <span>View Details</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>

    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 700,
            easing: 'ease-out-cubic',
        });
    </script>

</body>
</html>