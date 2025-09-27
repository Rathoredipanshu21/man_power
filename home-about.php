<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Yashgoyat Manpower Solution</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc; /* A very light gray for a soft touch */
        }
        :root {
            --primary-color: #FF671F;
        }
        .btn-primary {
            background-color: var(--primary-color);
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-primary:hover {
            background-color: #e65c1a;
            transform: translateY(-3px);
            box-shadow: 0 7px 14px rgba(0,0,0,0.1);
        }
        /* A subtle background pattern for texture */
        .pattern-bg {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e2e8f0' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-white">

    <!-- Stylish About Us Section -->
    <section class="relative overflow-hidden py-20 sm:py-28">
        <div class="absolute inset-0 pattern-bg"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-16 gap-y-12 items-center">

                <!-- Text Content -->
                <div class="text-center lg:text-left" data-aos="fade-right">
                    <span class="font-bold uppercase tracking-wider text-sm" style="color: var(--primary-color);">
                        The Right Team For The Right Job
                    </span>
                    <h2 class="mt-4 text-4xl sm:text-5xl font-extrabold text-gray-900 tracking-tight">
                        Your Trusted Partner in Professional Manpower Solutions
                    </h2>
                    <p class="mt-6 text-lg text-gray-600 leading-relaxed">
                       <span style="color:#FF671F">YASHGOYAT MANPOWER SOLUTION</span>  is dedicated to elevating your business by providing a reliable, skilled, and professional workforce. We meticulously match the right talent to your specific needs, ensuring seamless integration and optimal productivity.
                    </p>
                    
                    <!-- Stats Section -->
                    <div class="mt-10 grid grid-cols-2 gap-8 text-center">
                        <div data-aos="fade-up" data-aos-delay="100">
                            <p class="text-5xl font-extrabold" style="color: var(--primary-color);">5+</p>
                            <p class="mt-2 text-sm font-semibold text-gray-600 tracking-wide">YEARS OF EXPERIENCE</p>
                        </div>
                        <div data-aos="fade-up" data-aos-delay="200">
                             <p class="text-5xl font-extrabold" style="color: var(--primary-color);">478+</p>
                             <p class="mt-2 text-sm font-semibold text-gray-600 tracking-wide">HAPPY CLIENTS</p>
                        </div>
                    </div>

                    <div class="mt-12" data-aos="fade-up" data-aos-delay="300">
                        <a href="#" class="btn-primary text-white font-bold py-4 px-10 rounded-full text-lg inline-block">
                           Learn More About Us
                        </a>
                    </div>
                </div>
                
                <!-- Visuals & Image Composition -->
                <div class="relative h-[500px]" data-aos="fade-left">
                     <!-- Decorative Background Shape -->
                    <div class="absolute top-0 right-0 h-full w-5/6 bg-gray-100 rounded-3xl"></div>
                    
                    <img src="Assets/manpower.jpg" alt="Team Collaboration" class="absolute top-8 left-0 w-3/4 rounded-2xl shadow-2xl transition-transform duration-300 hover:scale-105" data-aos="fade-up" data-aos-delay="200">
                    
                    <img src="Assets/man2.jpg" alt="Skilled Worker" class="absolute bottom-8 right-0 w-1/2 rounded-2xl shadow-2xl transition-transform duration-300 hover:scale-105" data-aos="fade-down" data-aos-delay="300">
                    
                     <div class="absolute bottom-24 -left-8 bg-white p-4 rounded-full shadow-2xl border-4 border-white transition-transform duration-300 hover:scale-110" data-aos="zoom-in" data-aos-delay="400">
                        <div class="w-24 h-24 flex items-center justify-center bg-gray-900 rounded-full">
                            <i class="fas fa-users text-4xl text-white"></i>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 900,
            once: true,
            offset: 50,
        });
    </script>
</body>

