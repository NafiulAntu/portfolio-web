<?php
// File upload handling
$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}
$uploadError = '';
$uploadSuccess = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media'])) {
    $file = $_FILES['media'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $uploadError = 'Upload error (code ' . $file['error'] . ').';
    } else {
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/webm', 'video/ogg'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed)) {
            $uploadError = 'Invalid file type. Allowed: jpg, png, gif, mp4, webm, ogg.';
        } elseif ($file['size'] > 20 * 1024 * 1024) {
            $uploadError = 'File too large. Max 20MB.';
        } else {
            $name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($file['name']));
            $target = $uploadDir . '/' . time() . '_' . $name;
            if (move_uploaded_file($file['tmp_name'], $target)) {
                $uploadSuccess = 'Uploaded successfully.';
            } else {
                $uploadError = 'Failed to move uploaded file.';
            }
        }
    }
}
$uploads = [];
foreach (scandir($uploadDir) as $f) {
    if ($f === '.' || $f === '..') continue;
    $uploads[] = 'uploads/' . $f;
}

// Portfolio data with categories
$portfolio_items = [
    [
        'title' => 'Project One',
        'description' => 'A web application built with PHP and JavaScript.',
        'image' => 'https://via.placeholder.com/400x300',
        'link' => '#',
        'category' => 'Web Development'
    ],
    [
        'title' => 'Project Two',
        'description' => 'A responsive portfolio website using Tailwind CSS.',
        'image' => 'https://via.placeholder.com/400x300',
        'link' => '#',
        'category' => 'UI/UX Design'
    ],
    [
        'title' => 'Project Three',
        'description' => 'A machine learning model for data analysis.',
        'image' => 'https://via.placeholder.com/400x300',
        'link' => '#',
        'category' => 'Data Science'
    ]
];
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        crimson: '#A51C30',
                        'crimson-dark': '#8B1727'
                    }
                }
            }
        }
    </script>
    <style>
        .hero-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://via.placeholder.com/1920x600');
            background-size: cover;
            background-position: center;
        }
        .dark .bg-gray-50 { background-color: #1f2937; }
        .dark .bg-white { background-color: #374151; }
        .dark .text-gray-900 { color: #e5e7eb; }
        .dark .text-gray-600 { color: #9ca3af; }
        .dark .bg-gray-100 { background-color: #4b5563; }
        .dark .text-gray-500 { color: #d1d5db; }
        .dark .bg-gray-800 { background-color: #111827; }
        .dark .border { border-color: #4b5563; }
        .portfolio-item { transition: transform 0.3s ease, opacity 0.3s ease; }
        .portfolio-item.hidden { display: none; }
        .dropdown-menu { display: none; }
        .dropdown-menu.active { display: block; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen flex flex-col transition-colors duration-300">
    <!-- Header -->
    <header class="bg-white shadow-sm sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="index.php" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-crimson text-white rounded flex items-center justify-center font-semibold">PF</div>
                    <div class="hidden sm:block">
                        <div class="font-bold">My Portfolio</div>
                        <div class="text-xs text-gray-500">A Professional Showcase</div>
                    </div>
                </a>
                <nav class="flex gap-6 items-center">
                    <a href="#home" class="text-gray-600 hover:text-gray-800">Home</a>
                    <a href="#portfolio" class="text-gray-600 hover:text-gray-800">Portfolio</a>
                    <a href="#about" class="text-gray-600 hover:text-gray-800">About</a>
                    <a href="#contact" class="text-gray-600 hover:text-gray-800">Contact</a>
                    <!-- Dropdown Menu -->
                    <div class="relative dropdown">
                        <button id="menuBtn" class="text-gray-600 hover:text-gray-800 flex items-center gap-2" aria-label="Open menu">
                            Menu
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div id="dropdownMenu" class="dropdown-menu absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg z-50">
                            <div class="py-2">
                                <div class="px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100">Dashboard</div>
                                <a href="dashboard.php#overview" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Overview</a>
                                <a href="dashboard.php#analytics" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Analytics</a>
                            </div>
                            <div class="py-2">
                                <div class="px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100">Register</div>
                                <a href="register.php#user" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">User</a>
                                <a href="register.php#admin" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Admin</a>
                            </div>
                            <div class="py-2">
                                <div class="px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100">Login</div>
                                <a href="login.php#user" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">User Login</a>
                                <a href="login.php#admin" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Admin Login</a>
                            </div>
                            <div class="py-2">
                                <div class="px-4 py-2 text-sm font-semibold text-gray-900 dark:text-gray-100">Daraz</div>
                                <a href="https://nafiulantu.github.io/daraz/" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Products</a>
                                <a href="https://nafiulantu.github.io/daraz/" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">Categories</a>
                            </div>
                        </div>
                    </div>
                    <button id="themeToggle" class="p-2 rounded-md hover:bg-gray-100" aria-label="Toggle dark mode">
                        <svg id="themeIcon" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-bg text-white py-24">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4 animate-fade-in">Welcome to My Portfolio</h1>
            <p class="text-lg md:text-xl mb-6 animate-fade-in">Showcasing my work in web development, design, and more.</p>
            <a href="#portfolio" class="bg-crimson text-white px-6 py-3 rounded hover:bg-crimson-dark transition animate-fade-in">View My Work</a>
        </div>
    </section>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:items-stretch">
            <!-- About Section -->
            <section class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow h-full flex flex-col">
                <h2 class="text-xl font-semibold mb-2">About</h2>
                <p class="text-gray-600 dark:text-gray-300">This is a modern, responsive portfolio with dynamic features like project filtering, dark mode, and media uploads. The layout is inspired by professional university websites, offering a clean and elegant showcase for your work.</p>
                <ul class="mt-4 text-sm text-gray-500 dark:text-gray-400 space-y-1">
                    <li>Dynamic project filtering by category</li>
                    <li>Light/dark mode toggle with local storage</li>
                    <li>Lazy-loaded images for performance</li>
                    <li>Responsive dropdown menu with subcategories</li>
                </ul>
            </section>

            <!-- Media Upload Section -->
            <section class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow h-full flex flex-col">
                <h2 class="text-xl font-semibold mb-2">Media (Image/Video)</h2>
                <?php if ($uploadError): ?>
                    <div class="text-red-600 text-sm mb-2"><?php echo htmlspecialchars($uploadError); ?></div>
                <?php endif; ?>
                <?php if ($uploadSuccess): ?>
                    <div class="text-green-600 text-sm mb-2"><?php echo htmlspecialchars($uploadSuccess); ?></div>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data" class="space-y-3">
                    <input type="file" name="media" accept="image/*,video/*" required class="w-full text-gray-900 dark:text-gray-100 bg-gray-100 dark:bg-gray-700 rounded" />
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 bg-blue-700 text-white rounded hover:bg-blue-800">Upload</button>
                        <button type="button" id="refreshUploads" class="px-4 py-2 border rounded hover:bg-gray-100 dark:hover:bg-gray-700">Refresh</button>
                    </div>
                </form>
                <div id="uploadsGrid" class="mt-4 grid grid-cols-2 gap-2 flex-1 overflow-auto">
                    <?php foreach ($uploads as $u): ?>
                        <?php $ext = strtolower(pathinfo($u, PATHINFO_EXTENSION)); ?>
                        <?php if (in_array($ext, ['mp4', 'webm', 'ogg'])): ?>
                            <video src="<?php echo htmlspecialchars($u); ?>" controls class="w-full h-36 object-cover rounded"></video>
                        <?php else: ?>
                            <img src="<?php echo htmlspecialchars($u); ?>" loading="lazy" class="w-full h-36 object-cover rounded" alt="uploaded" />
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        </div>
    </main>

    <!-- Portfolio Section -->
    <section id="portfolio" class="py-16 bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8">My Projects</h2>
            <div class="flex justify-center mb-6">
                <div class="inline-flex rounded-md shadow-sm" role="group">
                    <button data-filter="all" class="filter-btn px-4 py-2 text-sm font-medium text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-l-lg hover:bg-gray-100 dark:hover:bg-gray-600 focus:bg-blue-700 focus:text-white">All</button>
                    <button data-filter="Web Development" class="filter-btn px-4 py-2 text-sm font-medium text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700 border-t border-b border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 focus:bg-blue-700 focus:text-white">Web Development</button>
                    <button data-filter="UI/UX Design" class="filter-btn px-4 py-2 text-sm font-medium text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700 border-t border-b border-gray-200 dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-600 focus:bg-blue-700 focus:text-white">UI/UX Design</button>
                    <button data-filter="Data Science" class="filter-btn px-4 py-2 text-sm font-medium text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-r-lg hover:bg-gray-100 dark:hover:bg-gray-600 focus:bg-blue-700 focus:text-white">Data Science</button>
                </div>
            </div>
            <div id="portfolioGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($portfolio_items as $item): ?>
                    <div class="portfolio-item bg-gray-100 dark:bg-gray-700 rounded-lg shadow hover:shadow-lg transition transform hover:scale-105" data-category="<?php echo htmlspecialchars($item['category']); ?>">
                        <img src="<?php echo htmlspecialchars($item['image']); ?>" loading="lazy" alt="<?php echo htmlspecialchars($item['title']); ?>" class="w-full h-48 object-cover rounded-t-lg">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p class="text-gray-600 dark:text-gray-300 mb-4"><?php echo htmlspecialchars($item['description']); ?></p>
                            <a href="<?php echo htmlspecialchars($item['link']); ?>" class="text-crimson hover:text-crimson-dark">View Project</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 bg-gray-100 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-8">About Me</h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                I'm a passionate developer with expertise in web development, design, and data science. 
                My goal is to create impactful solutions that blend functionality with aesthetics.
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-8">Get in Touch</h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 mb-6">Interested in working together? Reach out to me!</p>
            <a href="mailto:your.email@example.com" class="bg-crimson text-white px-6 py-3 rounded hover:bg-crimson-dark">Contact Me</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 dark:bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; <?php echo date('Y'); ?> My Portfolio. All rights reserved.</p>
            <div class="mt-4 space-x-4">
                <a href="#" class="text-gray-400 hover:text-white">LinkedIn</a>
                <a href="#" class="text-gray-400 hover:text-white">GitHub</a>
                <a href="#" class="text-gray-400 hover:text-white">Twitter</a>
            </div>
        </div>
    </footer>

    <script>
        // Menu handling
        const menuBtn = document.getElementById('menuBtn');
        const dropdownMenu = document.getElementById('dropdownMenu');
        const dropdownLinks = document.querySelectorAll('.dropdown-menu a');

        menuBtn.addEventListener('click', (e) => {
            e.preventDefault();
            dropdownMenu.classList.toggle('active');
        });

        // Close dropdown when clicking a link
        dropdownLinks.forEach(link => {
            link.addEventListener('click', () => {
                dropdownMenu.classList.remove('active');
                window.location.href = link.getAttribute('href');
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!menuBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.remove('active');
            }
        });

        // Dark mode toggle
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const setTheme = (isDark) => {
            document.documentElement.classList.toggle('dark', isDark);
            themeIcon.setAttribute('d', isDark ? 
                'M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z' : 
                'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        };
        themeToggle.addEventListener('click', () => {
            const isDark = !document.documentElement.classList.contains('dark');
            setTheme(isDark);
        });
        if (localStorage.getItem('theme') === 'dark') setTheme(true);

        // Portfolio filter
        const filterButtons = document.querySelectorAll('.filter-btn');
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-filter');
                filterButtons.forEach(b => b.classList.remove('bg-blue-700', 'text-white'));
                btn.classList.add('bg-blue-700', 'text-white');
                portfolioItems.forEach(item => {
                    const category = item.getAttribute('data-category');
                    item.classList.toggle('hidden', filter !== 'all' && category !== filter);
                });
            });
        });

        // Refresh uploads
        document.getElementById('refreshUploads').addEventListener('click', () => location.reload());

        // Lazy loading observer
        const lazyImages = document.querySelectorAll('img[loading="lazy"]');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.src = entry.target.src;
                    observer.unobserve(entry.target);
                }
            });
        });
        lazyImages.forEach(img => observer.observe(img));
    </script>
</body>
</html>