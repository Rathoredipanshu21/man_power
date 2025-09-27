<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            /* --- Revamped Color Palette --- */
            --primary-accent: #FF671F; /* Saffron/Orange */
            --primary-accent-hover: #e65c19;
            --sidebar-bg: #111827; /* Dark Gray/Almost Black */
            --sidebar-link-color: #9ca3af; /* Lighter Gray for text */
            --sidebar-link-hover-bg: rgba(255, 255, 255, 0.05);
            --main-bg: #f3f4f6; /* Soft Light Gray */
            --text-light: #ffffff;
            --text-dark: #1f2937;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--main-bg);
            color: var(--text-dark);
        }

        /* --- Stylish Scrollable Sidebar --- */
        .sidebar {
            background: var(--sidebar-bg);
            transition: min-width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-nav {
            flex-grow: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-nav::-webkit-scrollbar { width: 6px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        .sidebar-nav::-webkit-scrollbar-thumb:hover { background-color: rgba(255, 255, 255, 0.4); }

        .sidebar-header .logo-text { transition: opacity 0.3s ease-in-out; }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.85rem 1rem;
            color: var(--sidebar-link-color);
            font-weight: 500;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            margin: 0.25rem 0;
            white-space: nowrap;
        }

        .sidebar-link:hover {
            background-color: var(--sidebar-link-hover-bg);
            color: var(--text-light);
            transform: translateX(5px);
        }

        .sidebar-link.active {
            background: var(--primary-accent);
            color: var(--text-light);
            font-weight: 600;
            box-shadow: 0 4px 15px -3px rgba(255, 103, 31, 0.4);
        }
        
        .sidebar-link i {
            width: 2.5rem;
            text-align: center;
            font-size: 1.1rem;
            transition: transform 0.3s ease, color 0.3s ease;
        }
        
        .sidebar-link.active i {
            color: var(--text-light);
        }

        .sidebar-link:hover i { transform: scale(1.1); }

        /* --- Collapsed Sidebar State --- */
        .sidebar.collapsed { min-width: 5.5rem; width: 5.5rem; }
        .sidebar.collapsed .logo-text,
        .sidebar.collapsed .link-text,
        .sidebar.collapsed .sidebar-footer p { display: none; }
        .sidebar.collapsed .sidebar-header,
        .sidebar.collapsed .sidebar-link { justify-content: center; }

        /* --- Main Content Area --- */
        #main-content-wrapper { height: 100vh; overflow-y: auto; }
        
        #content-frame {
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 0.75rem;
            background-color: white;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
        }
        
        /* --- Header Buttons --- */
        .header-btn {
            background-color: #fff;
            color: var(--text-dark);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .header-btn:hover {
            transform: translateY(-2px) scale(1.05);
            background-color: var(--primary-accent);
            color: #fff;
            box-shadow: 0 7px 20px rgba(255, 103, 31, 0.3);
        }
    </style>
</head>
<body class="flex h-screen">

    <aside id="sidebar" class="sidebar w-64 min-w-[16rem] flex-shrink-0 p-4">
        <div class="sidebar-header flex items-center justify-start py-4 mb-4 flex-shrink-0">
            <a href="#" class="flex items-center text-2xl font-bold text-white">
                <i class="fas fa-rocket mr-3 text-3xl" style="color: var(--primary-accent);"></i>
                <span class="logo-text">AdminPanel</span>
            </a>
        </div>

        <nav class="sidebar-nav">
           <ul>
            <li>
                <a href="dashboard.php" class="sidebar-link active" target="content-frame">
                    <i class="fas fa-tachometer-alt"></i><span class="link-text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="hero_banner.php" class="sidebar-link" target="content-frame">
                    <i class="fas fa-images"></i><span class="link-text">Site Banners</span>
                </a>
            </li>
            <li>
                <a href="manage_services.php" class="sidebar-link" target="content-frame">
                    <i class="fas fa-briefcase"></i><span class="link-text">Manage Services</span>
                </a>
            </li>
            <li>
                <a href="manage_testimonials.php" class="sidebar-link" target="content-frame">
                    <i class="fas fa-comment-dots"></i><span class="link-text">Testimonials</span>
                </a>
            </li>
            <li>
                <a href="admin_messages.php" class="sidebar-link" target="content-frame">
                    <i class="fas fa-inbox"></i><span class="link-text">Contact Inbox</span>
                </a>
            </li>
            <li class="px-4 py-2">
                <hr class="border-t border-gray-700">
            </li>
            <li>
                <a href="logout.php" class="sidebar-link hover:bg-red-600">
                    <i class="fas fa-sign-out-alt"></i><span class="link-text">Log Out</span>
                </a>
            </li>
           </ul>
        </nav>

        <div class="sidebar-footer mt-auto text-center text-gray-500 text-xs flex-shrink-0 pt-4">
            <p>&copy; <?php echo date("Y"); ?> Yashgoyat Solutions</p>
        </div>
    </aside>

    <div id="main-content-wrapper" class="flex-1 flex flex-col">
        <header class="p-4 flex items-center justify-between space-x-3 bg-transparent backdrop-blur-sm sticky top-0 z-10">
            <div class="flex items-center space-x-3">
                <button id="menu-toggle" class="header-btn flex items-center justify-center">
                   <i class="fas fa-bars"></i>
                </button>
                <button id="fullscreen-toggle" class="header-btn flex items-center justify-center">
                   <i id="fullscreen-icon" class="fas fa-expand"></i>
                </button>
            </div>
        </header>

        <main class="flex-1 p-6 pt-2">
             <div class="h-full">
                <iframe id="content-frame" name="content-frame" src="dashboard.php"></iframe>
            </div>
        </main>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const menuToggle = document.getElementById('menu-toggle');
        const fullscreenToggle = document.getElementById('fullscreen-toggle');
        const fullscreenIcon = document.getElementById('fullscreen-icon');
        const links = document.querySelectorAll('.sidebar-link');

        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });

        links.forEach(link => {
            link.addEventListener('click', function() {
                if(this.href.includes('logout.php')) return;
                links.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            });
        });

        function toggleFullScreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => console.error(`Fullscreen error: ${err.message}`));
            } else if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }

        function updateFullscreenIcon() {
            fullscreenIcon.className = document.fullscreenElement ? 'fas fa-compress' : 'fas fa-expand';
        }

        fullscreenToggle.addEventListener('click', toggleFullScreen);
        document.addEventListener('fullscreenchange', updateFullscreenIcon);
    </script>
</body>
</html>