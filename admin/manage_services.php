<?php
// --- DATABASE & UPLOAD CONFIGURATION ---
include '../config/db.php';
$upload_dir = '../uploads/';

// Ensure the upload directory exists
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// --- HELPER FUNCTION TO DELETE IMAGES ---
function delete_images($conn, $image_ids, $upload_dir) {
    if (empty($image_ids)) return;
    $ids_placeholder = implode(',', array_fill(0, count($image_ids), '?'));
    $types = str_repeat('i', count($image_ids));
    
    // First, get the file paths to delete from the server
    $stmt_select = $conn->prepare("SELECT image_path FROM images WHERE id IN ($ids_placeholder)");
    $stmt_select->bind_param($types, ...$image_ids);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    while ($row = $result->fetch_assoc()) {
        $file_path = $upload_dir . $row['image_path'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    $stmt_select->close();

    // Then, delete the records from the database
    $stmt_delete = $conn->prepare("DELETE FROM images WHERE id IN ($ids_placeholder)");
    $stmt_delete->bind_param($types, ...$image_ids);
    $stmt_delete->execute();
    $stmt_delete->close();
}


// --- FORM SUBMISSION LOGIC (POST REQUEST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'] ?? null;
    $conn->begin_transaction();

    try {
        // --- ACTION: CREATE OR UPDATE SERVICE ---
        if ($action === 'create' || $action === 'update') {
            $serviceName = $_POST['service_name'];
            $serviceDesc = $_POST['service_description'];

            // UPDATE existing service
            if ($action === 'update' && !empty($_POST['service_id'])) {
                $service_id = $_POST['service_id'];
                $stmt = $conn->prepare("UPDATE services SET name = ?, description = ? WHERE id = ?");
                $stmt->bind_param("ssi", $serviceName, $serviceDesc, $service_id);
                $stmt->execute();
                $last_service_id = $service_id;
            } 
            // CREATE new service
            else {
                $stmt = $conn->prepare("INSERT INTO services (name, description) VALUES (?, ?)");
                $stmt->bind_param("ss", $serviceName, $serviceDesc);
                $stmt->execute();
                $last_service_id = $stmt->insert_id;
            }

            // 1. Handle Main Service Image Deletions
            if (!empty($_POST['delete_images'])) {
                delete_images($conn, $_POST['delete_images'], $upload_dir);
            }

            // 2. Handle Main Service Image Uploads
            if (isset($_FILES['service_images']) && !empty($_FILES['service_images']['name'][0])) {
                foreach ($_FILES['service_images']['name'] as $key => $name) {
                    $tmp_name = $_FILES['service_images']['tmp_name'][$key];
                    $unique_name = uniqid() . '-' . basename($name);
                    move_uploaded_file($tmp_name, $upload_dir . $unique_name);
                    
                    $stmt_img = $conn->prepare("INSERT INTO images (image_path, service_id) VALUES (?, ?)");
                    $stmt_img->bind_param("si", $unique_name, $last_service_id);
                    $stmt_img->execute();
                }
            }

            // 3. Handle Sub-Service Deletions
            if (!empty($_POST['delete_sub_services'])) {
                $sub_ids_to_delete = explode(',', $_POST['delete_sub_services']);
                $ids_placeholder = implode(',', array_fill(0, count($sub_ids_to_delete), '?'));
                $types = str_repeat('i', count($sub_ids_to_delete));

                // Find and delete images associated with these sub-services first
                $stmt_img_select = $conn->prepare("SELECT id FROM images WHERE sub_service_id IN ($ids_placeholder)");
                $stmt_img_select->bind_param($types, ...$sub_ids_to_delete);
                $stmt_img_select->execute();
                $result = $stmt_img_select->get_result();
                $image_ids_to_delete = [];
                while($row = $result->fetch_assoc()) {
                    $image_ids_to_delete[] = $row['id'];
                }
                if(!empty($image_ids_to_delete)) {
                    delete_images($conn, $image_ids_to_delete, $upload_dir);
                }

                // Now delete the sub-services themselves
                $stmt_sub_del = $conn->prepare("DELETE FROM sub_services WHERE id IN ($ids_placeholder)");
                $stmt_sub_del->bind_param($types, ...$sub_ids_to_delete);
                $stmt_sub_del->execute();
            }

            // 4. Handle Sub-Service Create/Update
            if (isset($_POST['sub_service_name']) && is_array($_POST['sub_service_name'])) {
                foreach ($_POST['sub_service_name'] as $index => $sub_name) {
                    if (empty($sub_name)) continue;

                    $sub_desc = $_POST['sub_service_description'][$index];
                    $sub_id = $_POST['sub_service_id'][$index] ?? null;

                    // Update existing sub-service
                    if (!empty($sub_id)) {
                        $stmt_sub = $conn->prepare("UPDATE sub_services SET name = ?, description = ? WHERE id = ?");
                        $stmt_sub->bind_param("ssi", $sub_name, $sub_desc, $sub_id);
                        $stmt_sub->execute();
                        $last_sub_service_id = $sub_id;
                    } 
                    // Create new sub-service
                    else {
                        $stmt_sub = $conn->prepare("INSERT INTO sub_services (service_id, name, description) VALUES (?, ?, ?)");
                        $stmt_sub->bind_param("iss", $last_service_id, $sub_name, $sub_desc);
                        $stmt_sub->execute();
                        $last_sub_service_id = $stmt_sub->insert_id;
                    }

                    // Handle Sub-Service Image Uploads
                    if (isset($_FILES['sub_service_images']) && isset($_FILES['sub_service_images']['name'][$index])) {
                        foreach ($_FILES['sub_service_images']['name'][$index] as $key => $name) {
                            if (empty($name)) continue;
                            $tmp_name = $_FILES['sub_service_images']['tmp_name'][$index][$key];
                            $unique_name = uniqid() . '-' . basename($name);
                            move_uploaded_file($tmp_name, $upload_dir . $unique_name);

                            $stmt_sub_img = $conn->prepare("INSERT INTO images (image_path, sub_service_id) VALUES (?, ?)");
                            $stmt_sub_img->bind_param("si", $unique_name, $last_sub_service_id);
                            $stmt_sub_img->execute();
                        }
                    }
                }
            }
        }

        // --- ACTION: DELETE SERVICE ---
        if ($action === 'delete_service') {
            $service_id = $_POST['id_to_delete'];
            
            // 1. Find all associated sub-services
            $stmt_find_subs = $conn->prepare("SELECT id FROM sub_services WHERE service_id = ?");
            $stmt_find_subs->bind_param("i", $service_id);
            $stmt_find_subs->execute();
            $result = $stmt_find_subs->get_result();
            $sub_service_ids = [];
            while ($row = $result->fetch_assoc()) {
                $sub_service_ids[] = $row['id'];
            }

            // 2. Find all images (main and sub-service) to delete
            $image_ids_to_delete = [];
            $stmt_find_imgs = $conn->prepare("SELECT id FROM images WHERE service_id = ?");
            $stmt_find_imgs->bind_param("i", $service_id);
            $stmt_find_imgs->execute();
            $img_result = $stmt_find_imgs->get_result();
            while ($row = $img_result->fetch_assoc()) {
                $image_ids_to_delete[] = $row['id'];
            }

            if (!empty($sub_service_ids)) {
                 $ids_placeholder = implode(',', array_fill(0, count($sub_service_ids), '?'));
                 $types = str_repeat('i', count($sub_service_ids));
                 $stmt_find_sub_imgs = $conn->prepare("SELECT id FROM images WHERE sub_service_id IN ($ids_placeholder)");
                 $stmt_find_sub_imgs->bind_param($types, ...$sub_service_ids);
                 $stmt_find_sub_imgs->execute();
                 $sub_img_result = $stmt_find_sub_imgs->get_result();
                 while ($row = $sub_img_result->fetch_assoc()) {
                    $image_ids_to_delete[] = $row['id'];
                }
            }
            
            // 3. Delete images (files and DB records)
            if (!empty($image_ids_to_delete)) {
                delete_images($conn, $image_ids_to_delete, $upload_dir);
            }

            // 4. Delete sub-services
            if (!empty($sub_service_ids)) {
                $stmt_del_subs = $conn->prepare("DELETE FROM sub_services WHERE service_id = ?");
                $stmt_del_subs->bind_param("i", $service_id);
                $stmt_del_subs->execute();
            }

            // 5. Delete the main service
            $stmt_del_service = $conn->prepare("DELETE FROM services WHERE id = ?");
            $stmt_del_service->bind_param("i", $service_id);
            $stmt_del_service->execute();
        }

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
        die("Error processing form: " . $e->getMessage());
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}


// --- DATA FETCHING LOGIC (GET REQUEST) ---
$services_data = [];

// Step 1: Fetch all images and map them
$images_map = ['service' => [], 'sub_service' => []];
$image_result = $conn->query("SELECT id, image_path, service_id, sub_service_id FROM images");
while ($img = $image_result->fetch_assoc()) {
    $image_data = ['id' => $img['id'], 'path' => $upload_dir . $img['image_path']];
    if ($img['service_id']) {
        $images_map['service'][$img['service_id']][] = $image_data;
    } elseif ($img['sub_service_id']) {
        $images_map['sub_service'][$img['sub_service_id']][] = $image_data;
    }
}

// Step 2: Fetch all sub-services and map them
$sub_services_map = [];
$sub_service_result = $conn->query("SELECT id, service_id, name, description FROM sub_services");
while ($sub = $sub_service_result->fetch_assoc()) {
    $sub['images'] = $images_map['sub_service'][$sub['id']] ?? [];
    $sub_services_map[$sub['service_id']][] = $sub;
}

// Step 3: Fetch all main services and build the final data structure
$service_result = $conn->query("SELECT id, name, description FROM services ORDER BY created_at DESC");
while ($service = $service_result->fetch_assoc()) {
    $service['images'] = $images_map['service'][$service['id']] ?? [];
    $service['sub_services'] = $sub_services_map[$service['id']] ?? [];
    $services_data[] = $service;
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f1f5f9; }
        .modal { transition: opacity 0.25s ease; }
        .modal-content { transition: transform 0.25s ease; }
        .image-preview-container { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 0.75rem; }
        .img-preview-wrapper { position: relative; }
        .delete-img-btn {
            position: absolute; top: -8px; right: -8px;
            background-color: #ef4444; color: white;
            border-radius: 50%; width: 24px; height: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: bold; line-height: 1;
            cursor: pointer; border: 2px solid white;
            transition: transform 0.2s;
        }
        .delete-img-btn:hover { transform: scale(1.1); }
    </style>
</head>
<body>

    <div class="container mx-auto p-4 md:p-8">
        
        <header class="flex justify-between items-center mb-8" data-aos="fade-down">
            <h1 class="text-3xl font-bold text-gray-800">Manage Services</h1>
            <button id="addServiceBtn" class="bg-blue-600 text-white p-3 rounded-full shadow-lg hover:bg-blue-700 transition transform hover:scale-110 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            </button>
        </header>

        <div id="servicesContainer" class="space-y-8">
            <?php if (empty($services_data)): ?>
                <div class="text-center bg-white p-12 rounded-2xl shadow-lg" data-aos="fade-up">
                    <h2 class="text-2xl font-semibold text-gray-700">No Services Found</h2>
                    <p class="text-gray-500 mt-2">Click the '+' button to add your first service.</p>
                </div>
            <?php else: ?>
                <?php foreach($services_data as $service): ?>
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden" data-aos="fade-up" id="service-<?= $service['id'] ?>">
                    <div class="p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900"><?= htmlspecialchars($service['name']) ?></h2>
                                <p class="text-gray-600 mt-2"><?= htmlspecialchars($service['description']) ?></p>
                            </div>
                            <div class="flex-shrink-0 flex items-center gap-2 ml-4">
                                <button class="edit-service-btn text-blue-600 hover:text-blue-800 p-2 rounded-full hover:bg-blue-100 transition" data-service='<?= htmlspecialchars(json_encode($service), ENT_QUOTES, 'UTF-8') ?>'>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" /></svg>
                                </button>
                                <button class="delete-btn text-red-600 hover:text-red-800 p-2 rounded-full hover:bg-red-100 transition" data-id="<?= $service['id'] ?>" data-type="service">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm4 0a1 1 0 012 0v6a1 1 0 11-2 0V8z" clip-rule="evenodd" /></svg>
                                </button>
                            </div>
                        </div>
                        
                        <?php if (!empty($service['images'])): ?>
                        <div class="flex flex-wrap gap-4 mt-4">
                            <?php foreach($service['images'] as $image): ?>
                                <img src="<?= htmlspecialchars($image['path']) ?>" alt="Service Image" class="w-32 h-24 object-cover rounded-lg shadow-md">
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($service['sub_services'])): ?>
                    <div class="bg-gray-50 p-6 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">Sub-Services</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <?php foreach($service['sub_services'] as $sub_service): ?>
                            <div class="bg-white p-4 rounded-lg shadow-md" data-aos="fade-up" data-aos-delay="100">
                                <h4 class="font-bold text-gray-800"><?= htmlspecialchars($sub_service['name']) ?></h4>
                                <p class="text-sm text-gray-500 mt-1"><?= htmlspecialchars($sub_service['description']) ?></p>
                                <?php if (!empty($sub_service['images'])): ?>
                                <div class="flex flex-wrap gap-2 mt-3">
                                    <?php foreach($sub_service['images'] as $image): ?>
                                        <img src="<?= htmlspecialchars($image['path']) ?>" alt="Sub-Service Image" class="w-20 h-16 object-cover rounded-md">
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div id="serviceModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 opacity-0 pointer-events-none">
        <div class="modal-content bg-white w-11/12 md:max-w-3xl mx-auto rounded-xl shadow-2xl p-6 md:p-8 transform -translate-y-10">
            <div class="flex justify-between items-center mb-6">
                <h2 id="modalTitle" class="text-2xl font-bold text-gray-800">Add New Service</h2>
                <button class="close-modal-btn text-gray-500 hover:text-gray-800 text-3xl leading-none">&times;</button>
            </div>
            
            <form id="serviceForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST" enctype="multipart/form-data" class="space-y-6 max-h-[80vh] overflow-y-auto pr-2">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="service_id" id="service_id">
                
                <div>
                    <label for="service_name" class="block text-sm font-medium text-gray-700">Service Name</label>
                    <input type="text" name="service_name" id="service_name" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                </div>
                <div>
                    <label for="service_description" class="block text-sm font-medium text-gray-700">Service Description</label>
                    <textarea name="service_description" id="service_description" rows="3" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                 <div>
                    <label class="block text-sm font-medium text-gray-700">Service Images</label>
                    <div id="existing_service_images" class="image-preview-container"></div>
                    <input type="file" name="service_images[]" id="service_images" multiple class="mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                <hr class="my-6">

                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-700">Sub-Services</h3>
                    <button type="button" id="addMoreSubService" class="text-sm font-medium text-blue-600 hover:text-blue-800">+ Add More</button>
                </div>
                <div id="subServicesContainer" class="space-y-4">
                    </div>
                <input type="hidden" name="delete_sub_services" id="delete_sub_services">

                <div class="flex justify-end pt-4 border-t mt-6">
                    <button type="button" class="cancel-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-md mr-2 hover:bg-gray-300">Cancel</button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Save Service</button>
                </div>
            </form>
        </div>
    </div>
    
    <div id="subServiceTemplate" class="hidden p-4 border border-gray-200 rounded-lg space-y-4 relative bg-gray-50">
        <input type="hidden" name="sub_service_id[]" class="sub_service_id_input">
        <button type="button" class="absolute top-2 right-2 text-red-500 hover:text-red-700 text-2xl leading-none remove-sub-service">&times;</button>
        <div>
            <label class="block text-sm font-medium text-gray-700">Sub-Service Name</label>
            <input type="text" name="sub_service_name[]" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Sub-Service Description</label>
            <textarea name="sub_service_description[]" rows="2" class="mt-1 block w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Sub-Service Images</label>
            <div class="image-preview-container existing-sub-images"></div>
            <input type="file" name="sub_service_images[new_0][]" multiple class="sub-service-file-input mt-2 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
        </div>
    </div>

    <div id="deleteModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 opacity-0 pointer-events-none">
        <div class="modal-content bg-white w-11/12 max-w-sm mx-auto rounded-xl shadow-2xl p-8 text-center transform -translate-y-10">
            <h3 class="text-xl font-bold text-gray-800">Are you sure?</h3>
            <p class="text-gray-600 my-4">This action cannot be undone. All related data will be permanently deleted.</p>
            <form id="deleteForm" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <input type="hidden" name="action" id="deleteAction">
                <input type="hidden" name="id_to_delete" id="id_to_delete">
                <div class="flex justify-center gap-4 mt-6">
                    <button type="button" class="cancel-delete-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-300">Cancel</button>
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 600 });

        const serviceModal = document.getElementById('serviceModal');
        const deleteModal = document.getElementById('deleteModal');
        const serviceForm = document.getElementById('serviceForm');
        let subServiceCounter = 0;
        let subServicesToDelete = [];

        // --- MODAL CONTROLS ---
        const openModal = (modal) => {
            modal.classList.remove('opacity-0', 'pointer-events-none');
            modal.querySelector('.modal-content').classList.remove('-translate-y-10');
        };
        const closeModal = (modal) => {
            modal.classList.add('opacity-0', 'pointer-events-none');
            modal.querySelector('.modal-content').classList.add('-translate-y-10');
        };

        // --- IMAGE & SUB-SERVICE TEMPLATING ---
        const createImagePreview = (image, container) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'img-preview-wrapper';
            wrapper.innerHTML = `
                <img src="${image.path}" class="w-24 h-20 object-cover rounded-lg shadow-md">
                <button type="button" class="delete-img-btn" data-id="${image.id}">&times;</button>
                <input type="hidden" name="existing_images[]" value="${image.id}">
            `;
            container.appendChild(wrapper);
            wrapper.querySelector('.delete-img-btn').addEventListener('click', (e) => {
                const imgId = e.target.dataset.id;
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'delete_images[]';
                hiddenInput.value = imgId;
                serviceForm.appendChild(hiddenInput);
                wrapper.remove();
            });
        };

        const addSubServiceField = (subService = null) => {
            const container = document.getElementById('subServicesContainer');
            const template = document.getElementById('subServiceTemplate');
            const newField = template.cloneNode(true);
            newField.removeAttribute('id');
            newField.classList.remove('hidden');

            const fileInput = newField.querySelector('.sub-service-file-input');
            const index = subService ? subService.id : `new_${subServiceCounter++}`;
            fileInput.name = `sub_service_images[${index}][]`;

            if (subService) {
                newField.querySelector('.sub_service_id_input').value = subService.id;
                newField.querySelector('[name="sub_service_name[]"]').value = subService.name;
                newField.querySelector('[name="sub_service_description[]"]').value = subService.description;
                const imageContainer = newField.querySelector('.existing-sub-images');
                if (subService.images) {
                    subService.images.forEach(img => createImagePreview(img, imageContainer));
                }
            }
            container.appendChild(newField);
        };

        // --- EVENT LISTENERS ---
        document.getElementById('addServiceBtn').addEventListener('click', () => {
            serviceForm.reset();
            document.getElementById('modalTitle').textContent = 'Add New Service';
            document.getElementById('formAction').value = 'create';
            document.getElementById('service_id').value = '';
            document.getElementById('subServicesContainer').innerHTML = '';
            document.getElementById('existing_service_images').innerHTML = '';
            subServicesToDelete = [];
            document.getElementById('delete_sub_services').value = '';
            openModal(serviceModal);
        });

        document.getElementById('servicesContainer').addEventListener('click', e => {
            const editBtn = e.target.closest('.edit-service-btn');
            if (editBtn) {
                const serviceData = JSON.parse(editBtn.dataset.service);
                serviceForm.reset();
                
                // Populate main service fields
                document.getElementById('modalTitle').textContent = 'Edit Service';
                document.getElementById('formAction').value = 'update';
                document.getElementById('service_id').value = serviceData.id;
                document.getElementById('service_name').value = serviceData.name;
                document.getElementById('service_description').value = serviceData.description;
                
                // Populate main images
                const mainImgContainer = document.getElementById('existing_service_images');
                mainImgContainer.innerHTML = '';
                if(serviceData.images) serviceData.images.forEach(img => createImagePreview(img, mainImgContainer));

                // Populate sub-services
                const subContainer = document.getElementById('subServicesContainer');
                subContainer.innerHTML = '';
                subServicesToDelete = [];
                document.getElementById('delete_sub_services').value = '';
                if(serviceData.sub_services) serviceData.sub_services.forEach(sub => addSubServiceField(sub));

                openModal(serviceModal);
            }

            const deleteBtn = e.target.closest('.delete-btn');
            if(deleteBtn) {
                const id = deleteBtn.dataset.id;
                const type = deleteBtn.dataset.type;
                document.getElementById('id_to_delete').value = id;
                document.getElementById('deleteAction').value = 'delete_service';
                openModal(deleteModal);
            }
        });

        document.querySelectorAll('.close-modal-btn, .cancel-btn').forEach(btn => {
            btn.addEventListener('click', () => closeModal(serviceModal));
        });

        document.querySelector('.cancel-delete-btn').addEventListener('click', () => {
            closeModal(deleteModal);
        });

        document.getElementById('addMoreSubService').addEventListener('click', () => addSubServiceField());

        document.getElementById('subServicesContainer').addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('remove-sub-service')) {
                const subServiceBlock = e.target.closest('.border');
                const subServiceId = subServiceBlock.querySelector('.sub_service_id_input').value;
                if (subServiceId) {
                    subServicesToDelete.push(subServiceId);
                    document.getElementById('delete_sub_services').value = subServicesToDelete.join(',');
                }
                subServiceBlock.remove();
            }
        });
    </script>
</body>
</html>