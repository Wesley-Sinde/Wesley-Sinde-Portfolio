<?php
$education = [
    [
        'degree' => 'Bachelor of Science in Computer Science',
        'institution' => 'University (Kenya)',
        'period' => '2014 - 2018',
        'description' => 'Comprehensive computer science education covering algorithms, data structures, software engineering, databases, and system design.',
        'highlights' => [
            'Graduated with Honors',
            'Focus on Software Engineering and Systems Development',
            'Completed capstone project on Enterprise Resource Planning System',
            'Active member of Computer Science Society',
            'Participated in multiple hackathons and coding competitions'
        ]
    ]
];

$certifications = [
    [
        'title' => 'AWS Certified Solutions Architect',
        'issuer' => 'Amazon Web Services',
        'year' => '2023',
        'icon' => 'fa-aws'
    ],
    [
        'title' => 'Full Stack Web Development',
        'issuer' => 'Various Online Platforms',
        'year' => '2022',
        'icon' => 'fa-graduation-cap'
    ],
    [
        'title' => 'Mobile App Development',
        'issuer' => 'Udacity / Coursera',
        'year' => '2021',
        'icon' => 'fa-mobile-alt'
    ],
    [
        'title' => 'Agile & Scrum Master',
        'issuer' => 'Scrum Alliance',
        'year' => '2020',
        'icon' => 'fa-tasks'
    ]
];

$courses = [
    'Advanced React & Redux',
    'Node.js Masterclass',
    'Python for Data Science',
    'Cloud Architecture on AWS',
    'DevOps Engineering',
    'UI/UX Design Principles',
    'Database Design & Optimization',
    'Cybersecurity Fundamentals'
];
?>

<section id="education" class="py-20 bg-gray-900">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Education & <span class="gradient-text">Certifications</span></h2>
            <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                My academic background and professional development
            </p>
        </div>
        
        <div class="max-w-6xl mx-auto">
            <!-- Formal Education -->
            <div class="mb-12">
                <h3 class="text-2xl font-bold mb-6 flex items-center">
                    <i class="fas fa-university text-purple-400 mr-3"></i>
                    Formal Education
                </h3>
                <?php foreach ($education as $edu): ?>
                <div class="bg-gray-800/50 backdrop-blur-sm p-8 rounded-xl border border-gray-700 card-hover">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4">
                        <div>
                            <h4 class="text-2xl font-bold text-white mb-2"><?php echo $edu['degree']; ?></h4>
                            <p class="text-purple-400 font-semibold text-lg mb-2"><?php echo $edu['institution']; ?></p>
                        </div>
                        <div class="bg-purple-600/20 text-purple-300 px-4 py-2 rounded-full font-semibold">
                            <i class="far fa-calendar mr-2"></i><?php echo $edu['period']; ?>
                        </div>
                    </div>
                    <p class="text-gray-300 mb-6"><?php echo $edu['description']; ?></p>
                    <div class="grid md:grid-cols-2 gap-3">
                        <?php foreach ($edu['highlights'] as $highlight): ?>
                        <div class="flex items-start space-x-2">
                            <i class="fas fa-star text-purple-400 mt-1"></i>
                            <p class="text-gray-300"><?php echo $highlight; ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Certifications -->
            <div class="mb-12">
                <h3 class="text-2xl font-bold mb-6 flex items-center">
                    <i class="fas fa-certificate text-purple-400 mr-3"></i>
                    Professional Certifications
                </h3>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php foreach ($certifications as $cert): ?>
                    <div class="bg-gray-800/50 backdrop-blur-sm p-6 rounded-xl border border-gray-700 text-center card-hover">
                        <div class="bg-gradient-to-br from-purple-600/20 to-indigo-600/20 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fab <?php echo $cert['icon']; ?> text-3xl text-purple-400"></i>
                        </div>
                        <h4 class="font-semibold mb-2"><?php echo $cert['title']; ?></h4>
                        <p class="text-gray-400 text-sm mb-2"><?php echo $cert['issuer']; ?></p>
                        <p class="text-purple-400 font-semibold text-sm"><?php echo $cert['year']; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Additional Courses -->
            <div class="bg-gradient-to-br from-purple-900/40 to-indigo-900/40 p-8 md:p-12 rounded-2xl border border-purple-500/30">
                <h3 class="text-2xl font-bold mb-6 flex items-center">
                    <i class="fas fa-book text-purple-400 mr-3"></i>
                    Continuous Learning
                </h3>
                <p class="text-gray-300 mb-6">
                    Committed to staying current with technology trends through continuous learning. 
                    Completed numerous specialized courses in:
                </p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <?php foreach ($courses as $course): ?>
                    <div class="flex items-center space-x-2 bg-gray-800/50 p-3 rounded-lg">
                        <i class="fas fa-check-circle text-purple-400"></i>
                        <span class="text-sm"><?php echo $course; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>