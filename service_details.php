<?php
// --- DATABASE & UPLOAD CONFIGURATION ---
// Make sure this path is correct for your file structure.
include 'config/db.php';
$upload_dir = 'uploads/';

// --- DATA FETCHING LOGIC (No changes needed here) ---
if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    header("Location: services.php");
    exit();
}
$service_id = (int)$_GET['id'];

// Fetch the main service details
$stmt = $conn->prepare("SELECT name, description FROM services WHERE id = ?");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();

if (!$service) {
    header("Location: services.php");
    exit();
}

// Fetch all images for the main service
$stmt_img = $conn->prepare("SELECT image_path FROM images WHERE service_id = ?");
$stmt_img->bind_param("i", $service_id);
$stmt_img->execute();
$images_result = $stmt_img->get_result();
$service['images'] = [];
while ($row = $images_result->fetch_assoc()) {
    $service['images'][] = $upload_dir . $row['image_path'];
}
// Prepare images for the new hero section
$hero_image1 = $service['images'][0] ?? null;
$hero_image2 = $service['images'][1] ?? null;


// Fetch all sub-services and their corresponding images
$stmt_sub = $conn->prepare("
    SELECT ss.id, ss.name, ss.description, i.image_path
    FROM sub_services ss
    LEFT JOIN images i ON ss.id = i.sub_service_id
    WHERE ss.service_id = ?
    ORDER BY ss.id ASC
");
$stmt_sub->bind_param("i", $service_id);
$stmt_sub->execute();
$result = $stmt_sub->get_result();
$sub_services_map = [];
while ($row = $result->fetch_assoc()) {
    $sub_id = $row['id'];
    if (!isset($sub_services_map[$sub_id])) {
        $sub_services_map[$sub_id] = [
            'name' => $row['name'],
            'description' => $row['description'],
            'images' => []
        ];
    }
    if ($row['image_path']) {
        $sub_services_map[$sub_id]['images'][] = $upload_dir . $row['image_path'];
    }
}
$sub_services = array_values($sub_services_map);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($service['name']) ?> Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #fff;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <section class="min-h-screen bg-gray-50 flex items-center">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div class="p-8 text-center lg:text-left" data-aos="fade-right">
                    <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 tracking-tight">
                        <?= htmlspecialchars($service['name']) ?>
                    </h1>
                    <div class="w-24 h-1.5 bg-[#FF671F] my-6 mx-auto lg:mx-0"></div>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        <?= nl2br(htmlspecialchars($service['description'])) ?>
                    </p>
                </div>

                <div class="p-8 h-[70vh]" data-aos="fade-left">
                    <?php if ($hero_image1): ?>
                        <div class="relative w-full h-full">
                            <?php if ($hero_image2): // If two images exist, create a collage ?>
                                <div class="absolute w-[70%] h-[70%] top-0 left-0 rounded-2xl shadow-2xl overflow-hidden">
                                    <img src="<?= htmlspecialchars($hero_image1) ?>" alt="<?= htmlspecialchars($service['name']) ?> 1" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-500 ease-in-out">
                                </div>
                                <div class="absolute w-[70%] h-[70%] bottom-0 right-0 rounded-2xl shadow-2xl overflow-hidden border-4 border-white">
                                    <img src="<?= htmlspecialchars($hero_image2) ?>" alt="<?= htmlspecialchars($service['name']) ?> 2" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-500 ease-in-out">
                                </div>
                            <?php else: // If only one image exists, display it fully ?>
                                <div class="w-full h-full rounded-2xl shadow-2xl overflow-hidden">
                                     <img src="<?= htmlspecialchars($hero_image1) ?>" alt="<?= htmlspecialchars($service['name']) ?>" class="w-full h-full object-cover transform hover:scale-110 transition-transform duration-500 ease-in-out">
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: // Fallback if no images are uploaded ?>
                        <div class="w-full h-full rounded-2xl bg-gray-200 flex items-center justify-center">
                            <p class="text-gray-500">Service Image</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($sub_services)): ?>
    <section class="py-16 md:py-24">
        <div class="container mx-auto px-4">
            <header class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800">What This Service <span class="text-[#FF671F]">Includes</span></h2>
                <p class="mt-4 text-gray-600 max-w-xl mx-auto">A step-by-step look at the dedicated features of this service. Click on any feature to see more details.</p>
            </header>

            <div class="relative wrap overflow-hidden p-10 h-full">
                <div class="border-2-2 absolute border-opacity-20 border-gray-700 h-full border" style="left: 50%"></div>

                <?php foreach ($sub_services as $index => $sub): ?>
                    <?php if ($index % 2 == 0): // Even items on the left ?>
                    <div class="mb-8 flex justify-between items-center w-full right-timeline">
                        <div class="order-1 w-5/12"></div>
                        <div class="z-20 flex items-center order-1 bg-[#FF671F] shadow-xl w-8 h-8 rounded-full">
                            <h1 class="mx-auto font-semibold text-lg text-white"><?= $index + 1 ?></h1>
                        </div>
                        <div class="order-1 bg-white rounded-lg shadow-xl w-5/12 px-6 py-4 cursor-pointer hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 open-modal-btn" 
                             data-aos="fade-right"
                             data-name="<?= htmlspecialchars($sub['name']) ?>"
                             data-description="<?= htmlspecialchars($sub['description']) ?>"
                             data-images='<?= json_encode($sub['images']) ?>'>
                            <img src="<?= $sub['images'][0] ?? 'https://via.placeholder.com/400x200?text=Feature' ?>" class="w-full h-40 object-cover rounded-md mb-4 pointer-events-none" alt="<?= htmlspecialchars($sub['name']) ?>">
                            <h3 class="font-bold text-gray-800 text-xl pointer-events-none"><?= htmlspecialchars($sub['name']) ?></h3>
                            <p class="text-sm leading-snug tracking-wide text-gray-600 text-opacity-100 mt-2 pointer-events-none"><?= htmlspecialchars($sub['description']) ?></p>
                        </div>
                    </div>
                    <?php else: // Odd items on the right ?>
                    <div class="mb-8 flex justify-between flex-row-reverse items-center w-full left-timeline">
                        <div class="order-1 w-5/12"></div>
                        <div class="z-20 flex items-center order-1 bg-[#FF671F] shadow-xl w-8 h-8 rounded-full">
                           <h1 class="mx-auto text-white font-semibold text-lg"><?= $index + 1 ?></h1>
                        </div>
                        <div class="order-1 bg-white rounded-lg shadow-xl w-5/12 px-6 py-4 cursor-pointer hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 open-modal-btn" 
                             data-aos="fade-left"
                             data-name="<?= htmlspecialchars($sub['name']) ?>"
                             data-description="<?= htmlspecialchars($sub['description']) ?>"
                             data-images='<?= json_encode($sub['images']) ?>'>
                            <img src="<?= $sub['images'][0] ?? 'https://via.placeholder.com/400x200?text=Feature' ?>" class="w-full h-40 object-cover rounded-md mb-4 pointer-events-none" alt="<?= htmlspecialchars($sub['name']) ?>">
                            <h3 class="font-bold text-gray-800 text-xl pointer-events-none"><?= htmlspecialchars($sub['name']) ?></h3>
                            <p class="text-sm leading-snug tracking-wide text-gray-600 text-opacity-100 mt-2 pointer-events-none"><?= htmlspecialchars($sub['description']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <div id="subServiceModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-70 backdrop-blur-sm p-4 opacity-0 pointer-events-none transition-opacity duration-300">
        <div id="modalContent" class="bg-white rounded-xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col transform scale-95 transition-transform duration-300">
            <div class="flex justify-between items-center p-4 border-b">
                <h2 id="modal-name" class="text-2xl font-bold text-gray-800"></h2>
                <button id="closeModalBtn" class="text-gray-500 hover:text-red-600 text-3xl leading-none">&times;</button>
            </div>
            
            <div class="p-6 overflow-y-auto">
                <div id="modal-images" class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                    </div>
                <p id="modal-description" class="text-gray-700 leading-relaxed"></p>
            </div>
        </div>
    </div>
<?php include 'footer.php'; ?>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800,
            easing: 'ease-out-cubic'
        });

        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('subServiceModal');
            if (!modal) return; // Exit if modal not found
            
            const modalContent = document.getElementById('modalContent');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const modalName = document.getElementById('modal-name');
            const modalDescription = document.getElementById('modal-description');
            const modalImagesContainer = document.getElementById('modal-images');
            const openModalButtons = document.querySelectorAll('.open-modal-btn');

            const openModal = () => {
                modal.classList.remove('opacity-0', 'pointer-events-none');
                modalContent.classList.remove('scale-95');
                document.body.style.overflow = 'hidden'; // Prevent background scrolling
            };
            
            const closeModal = () => {
                modal.classList.add('opacity-0', 'pointer-events-none');
                modalContent.classList.add('scale-95');
                document.body.style.overflow = 'auto'; // Restore scrolling
            };

            openModalButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const name = button.dataset.name;
                    const description = button.dataset.description;
                    const images = JSON.parse(button.dataset.images);

                    modalName.textContent = name;
                    modalDescription.innerHTML = description.replace(/\n/g, '<br>');
                    
                    modalImagesContainer.innerHTML = ''; // Clear previous images
                    if (images && images.length > 0) {
                        images.forEach(src => {
                            const imgContainer = document.createElement('div');
                            imgContainer.className = 'overflow-hidden rounded-lg shadow-md';
                            const img = document.createElement('img');
                            img.src = src;
                            img.alt = name;
                            img.className = 'w-full h-48 object-cover transform hover:scale-110 transition-transform duration-300';
                            imgContainer.appendChild(img);
                            modalImagesContainer.appendChild(imgContainer);
                        });
                    } else {
                        modalImagesContainer.innerHTML = '<p class="text-gray-500 col-span-full">No images available for this sub-service.</p>';
                    }

                    openModal();
                });
            });

            closeModalBtn.addEventListener('click', closeModal);
            
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeModal();
                }
            });
        });
    </script>
</body>
</html>