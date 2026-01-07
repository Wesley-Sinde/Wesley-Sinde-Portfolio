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
        'title' => 'Senior IT Support',
        'company' => 'Optica',
        'location' => 'Nairobi, Kenya',
        'period' => 'August 2023 - June 2024',
        'type' => 'Full-time',
        'description' => 'Provided comprehensive technical support and managed IT infrastructure for a leading organization.',
        'achievements' => [
            'Provided timely technical support to end-users, addressing hardware and software issues with professionalism',
            'Collaborated with cross-functional teams to deploy and maintain IT systems including workstations, servers, and networking equipment',
            'Managed user accounts and permissions, ensuring data security and implementing cybersecurity measures',
            'Conducted system diagnostics using advanced tools to identify root causes and minimize downtime',
            'Participated in technology upgrades, software installations, and hardware replacements',
            'Assisted in disaster recovery and business continuity planning',
            'Created comprehensive documentation and knowledge base articles for efficient issue resolution',
            'Provided end-user training and workshops to promote technology literacy',
            'Monitored system performance and proactively suggested improvements'
        ]
    ],
    [
        'title' => 'Head of ICT',
        'company' => 'Topmax Training College',
        'location' => 'Nairobi, Kenya',
        'period' => 'August 2022 - August 2023',
        'type' => 'Full-time',
        'description' => 'Led the ICT department and oversaw all technology initiatives for the college.',
        'achievements' => [
            'Developed and implemented comprehensive ICT strategies aligned with college goals',
            'Managed a team of IT professionals, providing guidance and mentorship',
            'Managed IT infrastructure including network systems, servers, and software applications',
            'Evaluated and implemented emerging technologies to enhance efficiency and security',
            'Developed and enforced IT policies and procedures for compliance with industry standards',
            'Improved digital literacy and technology integration across departments',
            'Developed a Student Portal using Laravel, JavaScript, and CSS with user authentication and interactive features',
            'Collaborated with faculty to incorporate digital tools into instructional practices'
        ]
    ],
    [
        'title' => 'Graphic Designer',
        'company' => 'deepAfrica',
        'location' => 'Thika, Kenya',
        'period' => 'July 2021 - October 2022',
        'type' => 'Full-time',
        'description' => 'Created diverse digital assets and maintained visual identity for the organization.',
        'achievements' => [
            'Created logos, banners, social media graphics, infographics, and promotional materials',
            'Maintained cohesive and consistent visual identity across all platforms',
            'Utilized industry-standard design software to transform concepts into appealing designs',
            'Collaborated with marketing, content creation, and web development teams',
            'Actively sought stakeholder feedback and iterated designs to exceed expectations',
            'Delivered innovative and impactful visual solutions that resonated with target audience'
        ]
    ],
    [
        'title' => 'Technical Support Representative',
        'company' => 'Mediheal Group of Hospitals',
        'location' => 'Eldoret, Kenya',
        'period' => 'April 2020 - January 2021',
        'type' => 'Full-time',
        'description' => 'Provided technical support to hospital staff ensuring smooth IT operations in healthcare environment.',
        'achievements' => [
            'Provided comprehensive technical support to doctors, nurses, and administrative personnel',
            'Communicated effectively with end-users to diagnose and resolve technical issues',
            'Documented and tracked support requests within defined SLAs',
            'Maintained accurate records of issues and solutions',
            'Contributed to implementation of IT policies, procedures, and security protocols',
            'Assisted in deployment of new software and hardware systems'
        ]
    ],
    [
        'title' => 'Full-Stack Software Developer',
        'company' => 'Freelance',
        'location' => 'Remote',
        'period' => '2017 - Present',
        'type' => 'Freelance',
        'description' => 'Provided comprehensive software development services to clients worldwide, specializing in web and mobile application development.',
        'achievements' => [
            'Developed WorkWave - comprehensive inventory, accounting, and HRM software (2017-2022)',
            'Created JobMart - sophisticated job portal connecting job seekers with employers',
            'Built custom web applications using React, Vue.js, Laravel, and Django',
            'Developed mobile applications for iOS and Android using React Native and Flutter',
            'Implemented RESTful APIs and microservices architectures',
            'Maintained 98% client satisfaction rate with consistent positive reviews'
        ]
    ]
];
?>

<section id="experience" class="py-20 bg-gray-800/50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Work <span class="gradient-text">Experience</span></h2>
            <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                My professional journey spanning IT support, development, and leadership roles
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