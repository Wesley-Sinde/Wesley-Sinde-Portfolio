<?php
$experiences = [
    [
        'title' => 'Founder & Lead Developer',
        'company' => 'PrideTech',
        'location' => 'Nairobi, Kenya',
        'period' => 'January 2024 - Present',
        'type' => 'Full-time',
        'description' => 'Founded and leading a software development company focused on delivering innovative technology solutions to businesses across East Africa.',
        'achievements' => [
            'Successfully delivered 50+ projects across various industries',
            'Built a portfolio of 40+ satisfied clients',
            'Specialized in ISP billing systems, e-commerce platforms, and enterprise solutions',
            'Established PrideTech as a trusted technology partner in the region',
            'Implemented agile development methodologies for efficient project delivery'
        ]
    ],
    [
        'title' => 'Full-Stack Software Developer',
        'company' => 'Freelance',
        'location' => 'Remote',
        'period' => '2019 - 2024',
        'type' => 'Freelance',
        'description' => 'Provided comprehensive software development services to clients worldwide, specializing in web and mobile application development.',
        'achievements' => [
            'Developed custom web applications using React, Vue.js, Laravel, and Django',
            'Built mobile applications for iOS and Android using React Native and Flutter',
            'Implemented RESTful APIs and microservices architectures',
            'Collaborated with international teams using agile methodologies',
            'Maintained 98% client satisfaction rate with consistent 5-star reviews'
        ]
    ],
    [
        'title' => 'Software Developer',
        'company' => 'Various Tech Companies',
        'location' => 'Kenya',
        'period' => '2018 - 2019',
        'type' => 'Contract',
        'description' => 'Worked on diverse projects ranging from enterprise systems to consumer-facing applications.',
        'achievements' => [
            'Contributed to the development of large-scale business management systems',
            'Participated in code reviews and mentored junior developers',
            'Implemented best practices for code quality and testing',
            'Worked with cross-functional teams including designers and product managers',
            'Optimized application performance resulting in 40% faster load times'
        ]
    ]
];
?>

<section id="experience" class="py-20 bg-gray-800/50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Work <span class="gradient-text">Experience</span></h2>
            <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                My professional journey and career milestones
            </p>
        </div>
        
        <div class="max-w-5xl mx-auto">
            <!-- Timeline -->
            <div class="relative">
                <!-- Timeline Line -->
                <div class="hidden md:block absolute left-1/2 transform -translate-x-1/2 w-1 h-full bg-gradient-to-b from-purple-600 to-indigo-600"></div>
                
                <?php foreach ($experiences as $index => $exp): ?>
                <div class="relative mb-12 last:mb-0">
                    <div class="flex flex-col md:flex-row items-center">
                        <?php if ($index % 2 == 0): ?>
                        <!-- Left Side -->
                        <div class="w-full md:w-5/12 md:pr-8 mb-8 md:mb-0">
                            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 card-hover">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h3 class="text-xl font-bold text-white mb-1"><?php echo $exp['title']; ?></h3>
                                        <p class="text-purple-400 font-semibold mb-1"><?php echo $exp['company']; ?></p>
                                        <p class="text-gray-400 text-sm">
                                            <i class="fas fa-map-marker-alt mr-1"></i><?php echo $exp['location']; ?>
                                        </p>
                                    </div>
                                    <span class="bg-purple-600/20 text-purple-300 px-3 py-1 rounded-full text-xs">
                                        <?php echo $exp['type']; ?>
                                    </span>
                                </div>
                                <p class="text-gray-400 text-sm mb-4">
                                    <i class="far fa-calendar mr-2"></i><?php echo $exp['period']; ?>
                                </p>
                                <p class="text-gray-300 mb-4"><?php echo $exp['description']; ?></p>
                                <div class="space-y-2">
                                    <?php foreach ($exp['achievements'] as $achievement): ?>
                                    <div class="flex items-start space-x-2">
                                        <i class="fas fa-check-circle text-purple-400 mt-1 flex-shrink-0"></i>
                                        <p class="text-gray-300 text-sm"><?php echo $achievement; ?></p>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Center Circle -->
                        <div class="hidden md:flex w-2/12 justify-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-600 to-indigo-600 rounded-full flex items-center justify-center border-4 border-gray-900 z-10">
                                <i class="fas fa-briefcase text-white text-xl"></i>
                            </div>
                        </div>
                        
                        <div class="w-full md:w-5/12"></div>
                        <?php else: ?>
                        <!-- Right Side -->
                        <div class="w-full md:w-5/12"></div>
                        
                        <!-- Center Circle -->
                        <div class="hidden md:flex w-2/12 justify-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-600 to-indigo-600 rounded-full flex items-center justify-center border-4 border-gray-900 z-10">
                                <i class="fas fa-briefcase text-white text-xl"></i>
                            </div>
                        </div>
                        
                        <div class="w-full md:w-5/12 md:pl-8 mb-8 md:mb-0">
                            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 card-hover">
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <h3 class="text-xl font-bold text-white mb-1"><?php echo $exp['title']; ?></h3>
                                        <p class="text-purple-400 font-semibold mb-1"><?php echo $exp['company']; ?></p>
                                        <p class="text-gray-400 text-sm">
                                            <i class="fas fa-map-marker-alt mr-1"></i><?php echo $exp['location']; ?>
                                        </p>
                                    </div>
                                    <span class="bg-purple-600/20 text-purple-300 px-3 py-1 rounded-full text-xs">
                                        <?php echo $exp['type']; ?>
                                    </span>
                                </div>
                                <p class="text-gray-400 text-sm mb-4">
                                    <i class="far fa-calendar mr-2"></i><?php echo $exp['period']; ?>
                                </p>
                                <p class="text-gray-300 mb-4"><?php echo $exp['description']; ?></p>
                                <div class="space-y-2">
                                    <?php foreach ($exp['achievements'] as $achievement): ?>
                                    <div class="flex items-start space-x-2">
                                        <i class="fas fa-check-circle text-purple-400 mt-1 flex-shrink-0"></i>
                                        <p class="text-gray-300 text-sm"><?php echo $achievement; ?></p>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>