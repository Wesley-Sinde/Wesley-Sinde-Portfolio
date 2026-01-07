<section id="home" class="relative min-h-screen flex items-center overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-purple-900/20 to-gray-900">
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl animate-pulse"></div>
            <div class="absolute top-1/3 right-1/4 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-1/4 left-1/2 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl animate-pulse" style="animation-delay: 4s;"></div>
        </div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="fade-in-up">
                <div class="mb-4">
                    <span class="text-purple-400 font-semibold text-lg">👋 Hello, I'm</span>
                </div>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight">
                    Wesley Sinde
                </h1>
                <h2 class="text-3xl md:text-4xl font-semibold mb-6">
                    <span class="gradient-text">Software Developer</span> &
                    <br><span class="text-gray-300">Computer Scientist</span>
                </h2>
                <p class="text-xl text-gray-300 mb-8 leading-relaxed">
                    Passionate about building innovative software solutions that solve real-world problems.
                    Founder of PrideTech, with expertise in full-stack development, mobile apps, and enterprise systems.
                </p>

                <div class="flex flex-wrap gap-4 mb-8">
                    <a href="#contact" class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-4 px-8 rounded-lg transition-all transform hover:scale-105 inline-flex items-center">
                        <i class="fas fa-envelope mr-2"></i> Get In Touch
                    </a>
                    <a href="#projects" class="bg-transparent border-2 border-purple-500 hover:bg-purple-500/10 text-white font-bold py-4 px-8 rounded-lg transition-all inline-flex items-center">
                        <i class="fas fa-code mr-2"></i> View Projects
                    </a>
                    <a href="/resume.pdf" download class="bg-gray-800 hover:bg-gray-700 text-white font-bold py-4 px-8 rounded-lg transition-all inline-flex items-center">
                        <i class="fas fa-download mr-2"></i> Download CV
                    </a>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-gray-700">
                    <div>
                        <div class="text-3xl font-bold text-purple-400">5+</div>
                        <div class="text-gray-400 text-sm">Years Experience</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-purple-400">50+</div>
                        <div class="text-gray-400 text-sm">Projects Completed</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-purple-400">40+</div>
                        <div class="text-gray-400 text-sm">Happy Clients</div>
                    </div>
                </div>
            </div>

            <!-- Right Content - Profile Image/Illustration -->
            <div class="relative lg:block hidden">
                <div class="relative w-full max-w-lg mx-auto">
                    <!-- Profile Circle -->
                    <!-- Profile Circle -->
                    <div class="relative w-96 h-96 mx-auto">
                        <div class="absolute inset-0 bg-gradient-to-br from-purple-600 to-indigo-600 rounded-full opacity-20 blur-3xl"></div>
                        <div class="absolute inset-8 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-full flex items-center justify-center float-animation overflow-hidden">
                            <img src="wesley.jpeg" alt="Profile" class="w-full h-full object-cover opacity-80">
                        </div>
                    </div>
                    <!-- <div class="relative w-96 h-96 mx-auto">
                        <div class="absolute inset-0 bg-gradient-to-br from-purple-600 to-indigo-600 rounded-full opacity-20 blur-3xl"></div>
                        <div class="absolute inset-8 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-full flex items-center justify-center float-animation">
                            <i class="fas fa-user-tie text-9xl text-white opacity-80"></i>
                        </div>
                    </div> -->

                    <!-- Floating Tech Icons -->
                    <div class="absolute top-10 -left-10 bg-gray-800 p-4 rounded-lg shadow-lg float-animation" style="animation-delay: 0.5s;">
                        <i class="fab fa-react text-4xl text-cyan-400"></i>
                    </div>
                    <div class="absolute top-20 -right-10 bg-gray-800 p-4 rounded-lg shadow-lg float-animation" style="animation-delay: 1s;">
                        <i class="fab fa-python text-4xl text-blue-400"></i>
                    </div>
                    <div class="absolute bottom-20 -left-10 bg-gray-800 p-4 rounded-lg shadow-lg float-animation" style="animation-delay: 1.5s;">
                        <i class="fab fa-php text-4xl text-purple-400"></i>
                    </div>
                    <div class="absolute bottom-10 -right-10 bg-gray-800 p-4 rounded-lg shadow-lg float-animation" style="animation-delay: 2s;">
                        <i class="fab fa-node-js text-4xl text-green-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <a href="#about" class="text-purple-400">
            <i class="fas fa-chevron-down text-2xl"></i>
        </a>
    </div>
</section>