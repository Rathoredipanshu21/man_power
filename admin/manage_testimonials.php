<?php
// --- DATABASE & UPLOAD CONFIGURATION ---
include '../config/db.php'; 
$upload_dir = '../uploads/';

// Ensure the upload directory exists
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// --- FORM SUBMISSION LOGIC (POST REQUEST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ACTION: DELETE TESTIMONIAL
    if (isset($_POST['action']) && $_POST['action'] == 'delete') {
        $id_to_delete = $_POST['testimonial_id'];

        // 1. Get the image path to delete the file
        $stmt_select = $conn->prepare("SELECT image_path FROM testimonials WHERE id = ?");
        $stmt_select->bind_param("i", $id_to_delete);
        $stmt_select->execute();
        $result = $stmt_select->get_result();
        $row = $result->fetch_assoc();

        if ($row && !empty($row['image_path'])) {
            $file_to_delete = $upload_dir . $row['image_path'];
            if (file_exists($file_to_delete)) {
                unlink($file_to_delete); // Delete the image file
            }
        }

        // 2. Delete the record from the database
        $stmt_delete = $conn->prepare("DELETE FROM testimonials WHERE id = ?");
        $stmt_delete->bind_param("i", $id_to_delete);
        $stmt_delete->execute();
    }

    // ACTION: ADD OR EDIT TESTIMONIAL
    else {
        $client_name = $_POST['client_name'];
        $company_name = $_POST['company_name'];
        $review = $_POST['review'];
        $action = $_POST['action'];
        $testimonial_id = $_POST['testimonial_id'] ?? null;
        $image_path = null;

        // Handle file upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
            // If editing, delete the old photo first
            if ($action == 'edit') {
                $stmt_select = $conn->prepare("SELECT image_path FROM testimonials WHERE id = ?");
                $stmt_select->bind_param("i", $testimonial_id);
                $stmt_select->execute();
                $result = $stmt_select->get_result();
                $row = $result->fetch_assoc();
                if ($row && !empty($row['image_path'])) {
                    $file_to_delete = $upload_dir . $row['image_path'];
                    if (file_exists($file_to_delete)) {
                        unlink($file_to_delete);
                    }
                }
            }
            $file_name = uniqid() . '-' . basename($_FILES["photo"]["name"]);
            $target_file = $upload_dir . $file_name;
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $image_path = $file_name;
            }
        }
        
        if ($action == 'add') {
            $stmt = $conn->prepare("INSERT INTO testimonials (client_name, company_name, review, image_path) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $client_name, $company_name, $review, $image_path);
        } 
        else if ($action == 'edit') {
            if ($image_path) { // If a new image was uploaded
                $stmt = $conn->prepare("UPDATE testimonials SET client_name=?, company_name=?, review=?, image_path=? WHERE id=?");
                $stmt->bind_param("ssssi", $client_name, $company_name, $review, $image_path, $testimonial_id);
            } else { // If no new image was uploaded
                $stmt = $conn->prepare("UPDATE testimonials SET client_name=?, company_name=?, review=? WHERE id=?");
                $stmt->bind_param("sssi", $client_name, $company_name, $review, $testimonial_id);
            }
        }
        $stmt->execute();
    }
    
    // Redirect to prevent form resubmission on refresh
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// --- DATA FETCHING LOGIC (GET REQUEST) ---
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
    <title>Admin - Manage Testimonials</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; }
        .dropdown { position: relative; display: inline-block; }
        .dropdown-content { display: none; position: absolute; right: 0; background-color: #f9f9f9; min-width: 100px; box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2); z-index: 1; border-radius: 0.5rem; }
        .dropdown-content button, .dropdown-content form button { color: black; padding: 12px 16px; text-decoration: none; display: block; width: 100%; text-align: left; }
        .dropdown-content button:hover, .dropdown-content form button:hover { background-color: #f1f1f1; }
        .dropdown:hover .dropdown-content { display: block; }
    </style>
</head>
<body>

    <div class="container mx-auto p-4 md:p-8">
        
        <header class="flex justify-between items-center mb-8" data-aos="fade-down">
            <h1 class="text-3xl font-bold text-gray-800">Manage Testimonials</h1>
            <button id="addTestimonialBtn" class="bg-[#FF671F] text-white p-3 rounded-full shadow-lg hover:bg-orange-600 transition transform hover:scale-110 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            </button>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if (empty($testimonials)): ?>
                <p class="col-span-full text-center text-gray-500">No testimonials found. Click '+' to add one.</p>
            <?php else: ?>
                <?php foreach($testimonials as $testimonial): ?>
                <div class="bg-white rounded-xl shadow-lg p-6 flex flex-col relative" data-aos="fade-up">
                    <div class="dropdown absolute top-4 right-4">
                        <button class="text-gray-500 hover:text-gray-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" /></svg>
                        </button>
                        <div class="dropdown-content">
                            <button class="edit-btn" 
                                data-id="<?= $testimonial['id'] ?>" 
                                data-name="<?= htmlspecialchars($testimonial['client_name']) ?>" 
                                data-company="<?= htmlspecialchars($testimonial['company_name']) ?>" 
                                data-review="<?= htmlspecialchars($testimonial['review']) ?>"
                                data-image="<?= $testimonial['image_path'] ? htmlspecialchars($upload_dir . $testimonial['image_path']) : '' ?>">
                                Edit
                            </button>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this testimonial? This action cannot be undone.');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="testimonial_id" value="<?= $testimonial['id'] ?>">
                                <button type="submit" class="text-red-600">Delete</button>
                            </form>
                        </div>
                    </div>

                    <div class="flex-grow pr-8">
                        <p class="text-gray-600 italic">"<?= htmlspecialchars($testimonial['review']) ?>"</p>
                    </div>
                    <div class="mt-4 flex items-center pt-4 border-t border-gray-100">
                        <img class="w-12 h-12 rounded-full object-cover mr-4" src="<?= $testimonial['image_path'] ? htmlspecialchars($upload_dir . $testimonial['image_path']) : 'https://via.placeholder.com/100?text=Client' ?>" alt="<?= htmlspecialchars($testimonial['client_name']) ?>">
                        <div>
                            <p class="font-bold text-gray-800"><?= htmlspecialchars($testimonial['client_name']) ?></p>
                            <p class="text-sm text-gray-500"><?= htmlspecialchars($testimonial['company_name']) ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div id="testimonialModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 p-4 opacity-0 pointer-events-none transition-opacity duration-300">
        <div class="bg-white w-full max-w-lg mx-auto rounded-xl shadow-2xl p-6 transform -translate-y-10 transition-transform duration-300">
            <div class="flex justify-between items-center mb-6">
                <h2 id="modalTitle" class="text-2xl font-bold text-gray-800">Add New Testimonial</h2>
                <button id="closeModalBtn" class="text-gray-500 hover:text-gray-800 text-3xl">&times;</button>
            </div>
            
            <form id="testimonialForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" id="modalAction" value="add">
                <input type="hidden" name="testimonial_id" id="modalTestimonialId">
                
                <div>
                    <label for="client_name" class="block text-sm font-medium text-gray-700">Client Name</label>
                    <input type="text" name="client_name" id="client_name" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#FF671F] focus:border-[#FF671F]" required>
                </div>
                <div>
                    <label for="company_name" class="block text-sm font-medium text-gray-700">Company Name</label>
                    <input type="text" name="company_name" id="company_name" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#FF671F] focus:border-[#FF671F]" required>
                </div>
                <div>
                    <label for="review" class="block text-sm font-medium text-gray-700">Review</label>
                    <textarea name="review" id="review" rows="4" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#FF671F] focus:border-[#FF671F]" required></textarea>
                </div>
                <div>
                    <label for="photo" class="block text-sm font-medium text-gray-700">Client Photo (Optional)</label>
                    <div id="imagePreviewContainer" class="hidden mt-2 flex items-center">
                        <img id="imagePreview" src="" alt="Current Image" class="w-16 h-16 rounded-full object-cover">
                        <span class="ml-4 text-sm text-gray-500">Current image. Upload a new one to replace it.</span>
                    </div>
                    <input type="file" name="photo" id="photo" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-[#FF671F] hover:file:bg-orange-100">
                </div>
                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-[#FF671F] text-white px-6 py-2 rounded-md hover:bg-orange-600 transition-colors">Save Testimonial</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 600 });
        
        const modal = document.getElementById('testimonialModal');
        const modalContent = modal.querySelector('.transform');
        const addBtn = document.getElementById('addTestimonialBtn');
        const closeBtn = document.getElementById('closeModalBtn');
        const editBtns = document.querySelectorAll('.edit-btn');
        const form = document.getElementById('testimonialForm');

        const modalTitle = document.getElementById('modalTitle');
        const modalAction = document.getElementById('modalAction');
        const modalTestimonialId = document.getElementById('modalTestimonialId');
        const clientNameInput = document.getElementById('client_name');
        const companyNameInput = document.getElementById('company_name');
        const reviewInput = document.getElementById('review');
        const imagePreviewContainer = document.getElementById('imagePreviewContainer');
        const imagePreview = document.getElementById('imagePreview');
        const photoInput = document.getElementById('photo');

        const openModal = () => {
            modal.classList.remove('opacity-0', 'pointer-events-none');
            modalContent.classList.remove('-translate-y-10');
        };

        const closeModal = () => {
            modal.classList.add('opacity-0', 'pointer-events-none');
            modalContent.classList.add('-translate-y-10');
        };

        // Open modal for ADDING a new testimonial
        addBtn.addEventListener('click', () => {
            form.reset();
            modalTitle.textContent = 'Add New Testimonial';
            modalAction.value = 'add';
            modalTestimonialId.value = '';
            imagePreviewContainer.classList.add('hidden');
            openModal();
        });

        // Open modal for EDITING an existing testimonial
        editBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const company = btn.dataset.company;
                const review = btn.dataset.review;
                const image = btn.dataset.image;

                form.reset();
                modalTitle.textContent = 'Edit Testimonial';
                modalAction.value = 'edit';
                modalTestimonialId.value = id;
                clientNameInput.value = name;
                companyNameInput.value = company;
                reviewInput.value = review;
                
                if (image) {
                    imagePreview.src = image;
                    imagePreviewContainer.classList.remove('hidden');
                } else {
                    imagePreviewContainer.classList.add('hidden');
                }
                openModal();
            });
        });

        closeBtn.addEventListener('click', closeModal);
    </script>
</body>
</html>