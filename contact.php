<?php
// Initialize message variables
$alert_message = '';
$alert_type = '';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Include the database configuration file
    include 'config/db.php';

    // Get and sanitize form data
    // Using mysqli_real_escape_string to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Prepare an insert statement to prevent SQL injection
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, phone, message) VALUES (?, ?, ?, ?)");
    
    // Check if the statement was prepared successfully
    if ($stmt) {
        // Bind variables to the prepared statement as parameters
        $stmt->bind_param("ssss", $name, $email, $phone, $message);

        // Execute the prepared statement
        if ($stmt->execute()) {
            // Success message
            $alert_message = "Message sent successfully! Our team will contact you shortly.";
            $alert_type = "success";
        } else {
            // Error message
            $alert_message = "Error: Could not send message. Please try again later.";
            $alert_type = "error";
        }

        // Close statement
        $stmt->close();
    } else {
        // Error message if statement preparation fails
        $alert_message = "Error: Database error. Please try again later.";
        $alert_type = "error";
    }

    // Close connection
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Yashgoyat Manpower Solutions</title>
    </head>
<body class="bg-white">

<?php include 'navbar.php'; ?>

<main>

    <section class="relative h-[60vh] flex items-center justify-center text-white">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1556742502-ec7c0e9f34b1?q=80&w=1974&auto=format&fit=crop" alt="Business team in a meeting" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gray-900 bg-opacity-60"></div>
        </div>
        <div class="relative z-10 text-center" data-aos="zoom-in">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight">Contact Us</h1>
            <p class="mt-4 text-lg md:text-xl text-gray-200 max-w-2xl mx-auto">
                Let's Build Your Workforce Together. We're here to help with any questions.
            </p>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            
            <?php if (!empty($alert_message)): ?>
            <div class="mb-12">
                <div class="<?php echo $alert_type === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700'; ?> border px-4 py-3 rounded-lg relative" role="alert">
                    <strong class="font-bold"><?php echo $alert_type === 'success' ? 'Success!' : 'Error!'; ?></strong>
                    <span class="block sm:inline"><?php echo $alert_message; ?></span>
                </div>
            </div>
            <?php endif; ?>

            <div class="grid lg:grid-cols-2 gap-16">

                <div data-aos="fade-right">
                    <h2 class="text-3xl font-bold text-gray-800">Get In Touch</h2>
                    <p class="mt-4 text-gray-600">
                        Feel free to reach out to us through any of the following methods. Our team is available to assist you from Monday to Saturday, 9 AM to 6 PM.
                    </p>
                    <div class="mt-12 space-y-8">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-[#FF671F] text-white p-4 rounded-full">
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-xl font-semibold text-gray-800">Our Address</h3>
                                <p class="text-gray-600">123 Business Lane, Suite 100, New Delhi, 110001, India</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-[#FF671F] text-white p-4 rounded-full">
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-xl font-semibold text-gray-800">Phone Number</h3>
                                <p class="text-gray-600">+91 123 456 7890</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="flex-shrink-0 bg-[#FF671F] text-white p-4 rounded-full">
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-xl font-semibold text-gray-800">Email Address</h3>
                                <p class="text-gray-600">contact@yashgoyatmanpower.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-2xl" data-aos="fade-left">
                    <h2 class="text-3xl font-bold text-gray-800 mb-6">Send Us a Message</h2>
                    <form action="contact.php" method="POST" class="space-y-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
                            <input type="text" id="name" name="name" required class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#FF671F] focus:border-[#FF671F]">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                            <input type="email" id="email" name="email" required class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#FF671F] focus:border-[#FF671F]">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#FF671F] focus:border-[#FF671F]">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                            <textarea id="message" name="message" rows="5" required class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#FF671F] focus:border-[#FF671F]"></textarea>
                        </div>
                        <div>
                            <button type="submit" class="w-full bg-[#FF671F] text-white font-bold py-3 px-6 rounded-lg hover:bg-orange-600 transition-colors duration-300 flex items-center justify-center text-lg">
                                Send Message
                                <svg class="w-5 h-5 ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" /></svg>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <section class="py-20" data-aos="fade-up">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                 <h2 class="text-3xl font-bold text-gray-800">Our Location</h2>
                 <p class="mt-2 text-gray-600">Visit us at our head office for a personal consultation.</p>
            </div>
            <div class="rounded-2xl shadow-2xl overflow-hidden">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.328019946401!2d77.2167213150824!3d28.61996598242279!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd5b347d4ab7%3A0x1e277884b3f3f6d!2sIndia%20Gate!5e0!3m2!1sen!2sin!4v1673887532143!5m2!1sen!2sin" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

</main>

<?php include 'footer.php'; ?>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        once: true,
        duration: 800,
        easing: 'ease-out-cubic'
    });
</script>

</body>
</html>