<?php
$projects = [
    [
        'title' => 'WorkWave - Business Management System',
        'category' => 'Enterprise Software',
        'image' => 'Stockly.png',
        'description' => 'A comprehensive inventory, accounting, and HRM software solution designed for wholesale and retail businesses. Features include real-time inventory tracking, automated accounting, payroll management, and detailed analytics.',
        'technologies' => ['PHP', 'Laravel', 'MySQL', 'Vue.js', 'Tailwind CSS'],
        'features' => ['Inventory Management', 'Accounting & Invoicing', 'HR & Payroll', 'Analytics Dashboard', 'Multi-location Support'],
        'link' => '#',
        'github' => '#'
    ],
    [
        'title' => 'JobMart - Job Portal Platform',
        'category' => 'Web Application',
        'image' => 'jobmart.png',
        'description' => 'A sophisticated job portal connecting job seekers with employers across East Africa. Features advanced search capabilities, applicant tracking system, resume builder, and AI-powered job matching.',
        'technologies' => ['React', 'Node.js', 'Express', 'MongoDB', 'Socket.io'],
        'features' => ['Advanced Job Search', 'Applicant Tracking', 'Resume Builder', 'Real-time Notifications', 'AI Job Matching'],
        'link' => '#',
        'github' => '#'
    ],
    [
        'title' => 'E-Commerce Platform',
        'category' => 'Online Retail',
        'image' => 'bigcommerce.webp',
        'description' => 'A scalable and secure e-commerce solution with integrated payment gateways, inventory management, order tracking, and customer analytics. Built for high-performance and seamless user experience.',
        'technologies' => ['Next.js', 'PostgreSQL', 'Stripe', 'AWS', 'Redis'],
        'features' => ['Product Catalog', 'Payment Integration', 'Order Management', 'Customer Portal', 'Analytics'],
        'link' => '#',
        'github' => '#'
    ],
    [
        'title' => 'ISP Billing Pro',
        'category' => 'ISP Management',
        'image' => 'logo.png',
        'description' => 'Complete billing and management solution for Internet Service Providers. Features automated billing, usage tracking, customer management, payment integration, and comprehensive reporting.',
        'technologies' => ['PHP', 'MySQL', 'Bootstrap', 'Chart.js', 'MPESA API'],
        'features' => ['Automated Billing', 'Usage Tracking', 'Customer Portal', 'Payment Gateway', 'Reporting'],
        'link' => '#',
        'github' => '#'
    ],
    [
        'title' => 'School Management System',
        'category' => 'Education Software',
        'image' => 'logo.png',
        'description' => 'Comprehensive school management platform handling student admissions, attendance tracking, grades management, parent communication, and administrative tasks.',
        'technologies' => ['Python', 'Django', 'PostgreSQL', 'React', 'Material-UI'],
        'features' => ['Student Management', 'Attendance Tracking', 'Grade Management', 'Parent Portal', 'Fee Management'],
        'link' => '#',
        'github' => '#'
    ],
    [
        'title' => 'Healthcare Management System',
        'category' => 'Medical Software',
        'image' => 'logo.png',
        'description' => 'Patient management system with appointment scheduling, electronic medical records, billing integration, prescription management, and HIPAA compliance.',
        'technologies' => ['Java', 'Spring Boot', 'MySQL', 'Angular', 'Docker'],
        'features' => ['Patient Records', 'Appointment Scheduling', 'Prescription Management', 'Billing', 'Reports'],
        'link' => '#',
        'github' => '#'
    ],
    [
        'title' => 'Real Estate Portal',
        'category' => 'Property Management',
        'image' => 'logo.png',
        'description' => 'Property listing and management platform with virtual tours, advanced search filters, agent management, and integrated payment processing.',
        'technologies' => ['Vue.js', 'Node.js', 'MongoDB', 'AWS S3', 'Stripe'],
        'features' => ['Property Listings', 'Virtual Tours', 'Agent Management', 'Search Filters', 'Payment Processing'],
        'link' => '#',
        'github' => '#'
    ],
    [
        'title' => 'Delivery Management App',
        'category' => 'Mobile Application',
        'image' => 'logo.png',
        'description' => 'Mobile application for delivery management with real-time tracking, route optimization, digital signatures, and automated notifications.',
        'technologies' => ['React Native', 'Firebase', 'Google Maps API', 'Redux'],
        'features' => ['Real-time Tracking', 'Route Optimization', 'Digital Signatures', 'Push Notifications', 'Analytics'],
        'link' => '#',
        'github' => '#'
    ],
    [
        'title' => 'Restaurant POS System',
        'category' => 'Point of Sale',
        'image' => 'logo.png',
        'description' => 'Point of sale system for restaurants with table management, order processing, kitchen display, inventory control, and sales reporting.',
        'technologies' => ['Laravel', 'MySQL', 'Vue.js', 'Electron', 'Thermal Printer API'],
        'features' => ['Order Management', 'Table Management', 'Kitchen Display', 'Inventory', 'Sales Reports'],
        'link' => '#',
        'github' => '#'
    ]
];
?>

<section id="projects" class="py-20 bg-gray-800/50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Featured <span class="gradient-text">Projects</span></h2>
            <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                A showcase of my best work across various domains and technologies
            </p>
        </div>
        
        <!-- Filter Buttons -->
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button class="project-filter active bg-gradient-to-r from-purple-600 to-indigo-600 px-6 py-2 rounded-full font-semibold transition-all" data-filter="all">
                All Projects
            </button>
            <button class="project-filter bg-gray-700 hover:bg-gray-600 px-6 py-2 rounded-full font-semibold transition-all" data-filter="enterprise">
                Enterprise
            </button>
            <button class="project-filter bg-gray-700 hover:bg-gray-600 px-6 py-2 rounded-full font-semibold transition-all" data-filter="web">
                Web Apps
            </button>
            <button class="project-filter bg-gray-700 hover:bg-gray-600 px-6 py-2 rounded-full font-semibold transition-all" data-filter="mobile">
                Mobile Apps
            </button>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($projects as $project): ?>
            <div class="project-card bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-purple-500 transition-all card-hover">
                <div class="relative h-56 overflow-hidden bg-gray-700">
                    <img src="<?php echo $project['image']; ?>" 
                         alt="<?php echo $project['title']; ?>" 
                         class="w-full h-full object-cover transition-transform duration-300 hover:scale-110">
                    <div class="absolute top-4 left-4">
                        <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                            <?php echo $project['category']; ?>
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3"><?php echo $project['title']; ?></h3>
                    <p class="text-gray-400 mb-4 text-sm leading-relaxed"><?php echo $project['description']; ?></p>
                    
                    <!-- Technologies -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        <?php foreach ($project['technologies'] as $tech): ?>
                        <span class="px-3 py-1 bg-purple-600/20 text-purple-300 rounded-full text-xs">
                            <?php echo $tech; ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Features -->
                    <div class="mb-4">
                        <p class="text-sm font-semibold text-gray-300 mb-2">Key Features:</p>
                        <ul class="space-y-1">
                            <?php foreach (array_slice($project['features'], 0, 3) as $feature): ?>
                            <li class="text-xs text-gray-400 flex items-center">
                                <i class="fas fa-check text-purple-400 mr-2 text-xs"></i>
                                <?php echo $feature; ?>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <!-- Links -->
                    <div class="flex space-x-4">
                        <a href="<?php echo $project['link']; ?>" 
                           class="flex-1 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white text-center py-2 rounded-lg transition-all text-sm font-semibold">
                            <i class="fas fa-external-link-alt mr-2"></i>View Project
                        </a>
                        <a href="<?php echo $project['github']; ?>" 
                           class="bg-gray-700 hover:bg-gray-600 text-white p-2 rounded-lg transition-all">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- View More Button -->
        <div class="text-center mt-12">
            <a href="https://github.com/Wesley-Sinde" target="_blank" 
               class="inline-block bg-transparent border-2 border-purple-500 hover:bg-purple-500/10 text-white font-bold py-4 px-8 rounded-lg transition-all">
                <i class="fab fa-github mr-2"></i>View More on GitHub
            </a>
        </div>
    </div>
</section>