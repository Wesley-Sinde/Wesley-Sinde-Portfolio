<?php
$services = [
    [
        'icon' => 'fa-laptop-code',
        'title' => 'Full-Stack Development',
        'description' => 'End-to-end web application development using modern frameworks and best practices.',
        'details' => ['Frontend: React, Vue.js, Angular', 'Backend: Laravel, Django, Node.js', 'Database: MySQL, PostgreSQL, MongoDB']
    ],
    [
        'icon' => 'fa-mobile-alt',
        'title' => 'Mobile App Development',
        'description' => 'Native and cross-platform mobile applications for iOS and Android.',
        'details' => ['React Native & Flutter', 'Native iOS (Swift)', 'Native Android (Kotlin)', 'App Store Deployment']
    ],
    [
        'icon' => 'fa-network-wired',
        'title' => 'ISP Billing Systems',
        'description' => 'Specialized billing and management solutions for Internet Service Providers.',
        'details' => ['Automated Billing', 'Usage Tracking', 'Customer Portal', 'Payment Integration']
    ],
    [
        'icon' => 'fa-shopping-cart',
        'title' => 'E-Commerce Solutions',
        'description' => 'Scalable online stores with payment gateway integration and inventory management.',
        'details' => ['Custom E-commerce Platforms', 'Payment Gateway Integration', 'Inventory Management', 'Order Processing']
    ],
    [
        'icon' => 'fa-chart-line',
        'title' => 'Enterprise Software',
        'description' => 'Business management systems including ERP, CRM, and HRM solutions.',
        'details' => ['ERP Systems', 'CRM Solutions', 'HR Management', 'Custom Business Software']
    ],
    [
        'icon' => 'fa-palette',
        'title' => 'UI/UX Design',
        'description' => 'User-centered design creating intuitive and engaging digital experiences.',
        'details' => ['User Research', 'Wireframing & Prototyping', 'Visual Design', 'Usability Testing']
    ],
    [
        'icon' => 'fa-cloud',
        'title' => 'Cloud Solutions',
        'description' => 'Cloud migration, deployment, and management for scalable infrastructure.',
        'details' => ['AWS & Azure', 'Cloud Migration', 'DevOps', 'Infrastructure as Code']
    ],
    [
        'icon' => 'fa-cogs',
        'title' => 'API Development',
        'description' => 'RESTful and GraphQL API design and development with documentation.',
        'details' => ['RESTful APIs', 'GraphQL', 'API Documentation', 'Third-party Integration']
    ],
    [
        'icon' => 'fa-graduation-cap',
        'title' => 'Technical Consulting',
        'description' => 'Strategic technology guidance and digital transformation consulting.',
        'details' => ['Technology Strategy', 'Architecture Design', 'Code Review', 'Team Mentoring']
    ]
];
?>

<section id="services" class="py-20 bg-gray-900">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Services <span class="gradient-text">I Offer</span></h2>
            <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                Comprehensive software development services tailored to your needs
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            <?php foreach ($services as $service): ?>
            <div class="bg-gray-800/50 backdrop-blur-sm p-8 rounded-xl border border-gray-700 hover:border-purple-500 transition-all card-hover">
                <div class="bg-gradient-to-br from-purple-600/20 to-indigo-600/20 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                    <i class="fas <?php echo $service['icon']; ?> text-3xl text-purple-400"></i>
                </div>
                <h3 class="text-xl font-bold mb-3"><?php echo $service['title']; ?></h3>
                <p class="text-gray-400 mb-4 leading-relaxed"><?php echo $service['description']; ?></p>
                <ul class="space-y-2">
                    <?php foreach ($service['details'] as $detail): ?>
                    <li class="flex items-start text-sm text-gray-300">
                        <i class="fas fa-check-circle text-purple-400 mr-2 mt-0.5 flex-shrink-0"></i>
                        <?php echo $detail; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Process Section -->
        <div class="bg-gradient-to-br from-purple-900/40 to-indigo-900/40 p-8 md:p-12 rounded-2xl border border-purple-500/30">
            <h3 class="text-3xl font-bold mb-8 text-center">My Development Process</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="bg-gradient-to-br from-purple-600 to-indigo-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-xl">
                        1
                    </div>
                    <h4 class="font-semibold mb-2">Discovery</h4>
                    <p class="text-gray-400 text-sm">Understanding your requirements and goals</p>
                </div>
                <div class="text-center">
                    <div class="bg-gradient-to-br from-purple-600 to-indigo-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-xl">
                        2
                    </div>
                    <h4 class="font-semibold mb-2">Design</h4>
                    <p class="text-gray-400 text-sm">Creating wireframes and prototypes</p>
                </div>
                <div class="text-center">
                    <div class="bg-gradient-to-br from-purple-600 to-indigo-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-xl">
                        3
                    </div>
                    <h4 class="font-semibold mb-2">Development</h4>
                    <p class="text-gray-400 text-sm">Building with agile methodology</p>
                </div>
                <div class="text-center">
                    <div class="bg-gradient-to-br from-purple-600 to-indigo-600 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 font-bold text-xl">
                        4
                    </div>
                    <h4 class="font-semibold mb-2">Delivery</h4>
                    <p class="text-gray-400 text-sm">Testing, deployment, and support</p>
                </div>
            </div>
        </div>
        
        <!-- CTA -->
        <div class="text-center mt-12">
            <p class="text-xl text-gray-300 mb-6">Ready to start your project?</p>
            <a href="#contact" class="inline-block bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-4 px-8 rounded-lg transition-all transform hover:scale-105">
                <i class="fas fa-rocket mr-2"></i>Let's Work Together
            </a>
        </div>
    </div>
</section>