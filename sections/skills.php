<?php
$skill_categories = [
    'Frontend Development' => [
        ['name' => 'React.js', 'level' => 90, 'icon' => 'fa-react', 'color' => 'cyan'],
        ['name' => 'Vue.js', 'level' => 85, 'icon' => 'fa-vuejs', 'color' => 'green'],
        ['name' => 'JavaScript/TypeScript', 'level' => 92, 'icon' => 'fa-js', 'color' => 'yellow'],
        ['name' => 'HTML5 & CSS3', 'level' => 95, 'icon' => 'fa-html5', 'color' => 'orange'],
        ['name' => 'Tailwind CSS', 'level' => 88, 'icon' => 'fa-css3-alt', 'color' => 'blue'],
    ],
    'Backend Development' => [
        ['name' => 'PHP/Laravel', 'level' => 93, 'icon' => 'fa-php', 'color' => 'purple'],
        ['name' => 'Python/Django', 'level' => 87, 'icon' => 'fa-python', 'color' => 'blue'],
        ['name' => 'Node.js/Express', 'level' => 85, 'icon' => 'fa-node-js', 'color' => 'green'],
        ['name' => 'Java/Spring Boot', 'level' => 80, 'icon' => 'fa-java', 'color' => 'red'],
        ['name' => 'RESTful APIs', 'level' => 90, 'icon' => 'fa-code', 'color' => 'indigo'],
    ],
    'Mobile Development' => [
        ['name' => 'React Native', 'level' => 85, 'icon' => 'fa-mobile-alt', 'color' => 'cyan'],
        ['name' => 'Flutter', 'level' => 82, 'icon' => 'fa-mobile-alt', 'color' => 'blue'],
        ['name' => 'Android (Kotlin)', 'level' => 78, 'icon' => 'fa-android', 'color' => 'green'],
        ['name' => 'iOS (Swift)', 'level' => 75, 'icon' => 'fa-apple', 'color' => 'gray'],
    ],
    'Database & Cloud' => [
        ['name' => 'MySQL/PostgreSQL', 'level' => 90, 'icon' => 'fa-database', 'color' => 'blue'],
        ['name' => 'MongoDB', 'level' => 85, 'icon' => 'fa-database', 'color' => 'green'],
        ['name' => 'AWS Services', 'level' => 82, 'icon' => 'fa-aws', 'color' => 'orange'],
        ['name' => 'Docker', 'level' => 80, 'icon' => 'fa-docker', 'color' => 'blue'],
    ],
    'Other Skills' => [
        ['name' => 'Git & Version Control', 'level' => 92, 'icon' => 'fa-git-alt', 'color' => 'red'],
        ['name' => 'UI/UX Design', 'level' => 85, 'icon' => 'fa-palette', 'color' => 'purple'],
        ['name' => 'Agile/Scrum', 'level' => 88, 'icon' => 'fa-tasks', 'color' => 'indigo'],
        ['name' => 'DevOps', 'level' => 80, 'icon' => 'fa-cogs', 'color' => 'gray'],
    ]
];
?>

<section id="skills" class="py-20 bg-gray-900">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">My <span class="gradient-text">Skills</span></h2>
            <p class="text-xl text-gray-400 max-w-3xl mx-auto">
                A comprehensive overview of my technical expertise and proficiency levels
            </p>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-8 mb-12">
            <?php foreach ($skill_categories as $category => $skills): ?>
            <div class="bg-gray-800/50 backdrop-blur-sm p-8 rounded-xl border border-gray-700">
                <h3 class="text-2xl font-semibold mb-6 text-purple-400">
                    <i class="fas fa-code mr-3"></i><?php echo $category; ?>
                </h3>
                <div class="space-y-6">
                    <?php foreach ($skills as $skill): ?>
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <div class="flex items-center space-x-3">
                                <i class="fab <?php echo $skill['icon']; ?> text-<?php echo $skill['color']; ?>-400"></i>
                                <span class="font-semibold"><?php echo $skill['name']; ?></span>
                            </div>
                            <span class="text-purple-400 font-semibold"><?php echo $skill['level']; ?>%</span>
                        </div>
                        <div class="w-full bg-gray-700 rounded-full h-2.5">
                            <div class="bg-gradient-to-r from-purple-600 to-indigo-600 h-2.5 rounded-full skill-bar" 
                                 style="width: 0%" 
                                 data-width="<?php echo $skill['level']; ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Additional Competencies -->
        <div class="bg-gradient-to-br from-purple-900/40 to-indigo-900/40 p-8 md:p-12 rounded-2xl border border-purple-500/30">
            <h3 class="text-3xl font-bold mb-8 text-center">Additional Competencies</h3>
            <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-6">
                <div class="text-center">
                    <div class="bg-gray-800 w-16 h-16 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-shield-alt text-3xl text-purple-400"></i>
                    </div>
                    <p class="text-sm">Security</p>
                </div>
                <div class="text-center">
                    <div class="bg-gray-800 w-16 h-16 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-chart-line text-3xl text-purple-400"></i>
                    </div>
                    <p class="text-sm">Analytics</p>
                </div>
                <div class="text-center">
                    <div class="bg-gray-800 w-16 h-16 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-server text-3xl text-purple-400"></i>
                    </div>
                    <p class="text-sm">Server Admin</p>
                </div>
                <div class="text-center">
                    <div class="bg-gray-800 w-16 h-16 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-robot text-3xl text-purple-400"></i>
                    </div>
                    <p class="text-sm">AI/ML</p>
                </div>
                <div class="text-center">
                    <div class="bg-gray-800 w-16 h-16 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-network-wired text-3xl text-purple-400"></i>
                    </div>
                    <p class="text-sm">Networking</p>
                </div>
                <div class="text-center">
                    <div class="bg-gray-800 w-16 h-16 rounded-lg flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-graduation-cap text-3xl text-purple-400"></i>
                    </div>
                    <p class="text-sm">Mentoring</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Animate skill bars when they come into view
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.5
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const skillBars = entry.target.querySelectorAll('.skill-bar');
                skillBars.forEach(bar => {
                    setTimeout(() => {
                        bar.style.width = bar.getAttribute('data-width');
                    }, 100);
                });
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    const skillsSection = document.getElementById('skills');
    if (skillsSection) {
        observer.observe(skillsSection);
    }
});
</script>