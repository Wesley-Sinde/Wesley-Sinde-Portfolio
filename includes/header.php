<header class="bg-gray-800/95 backdrop-blur-sm py-4 sticky top-0 z-50 border-b border-gray-700">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="logo.png" alt="PrideTech Logo" class="h-10 w-auto">
                <h1 class="text-2xl font-bold gradient-text">PrideTech</h1>
            </div>
            
            <!-- Desktop Navigation -->
            <nav class="hidden lg:block">
                <ul class="flex space-x-8">
                    <li><a href="#home" class="hover:text-purple-400 transition-colors">Home</a></li>
                    <li><a href="#about" class="hover:text-purple-400 transition-colors">About</a></li>
                    <li><a href="#services" class="hover:text-purple-400 transition-colors">Services</a></li>
                    <li><a href="#projects" class="hover:text-purple-400 transition-colors">Projects</a></li>
                    <li><a href="#technologies" class="hover:text-purple-400 transition-colors">Technologies</a></li>
                    <li><a href="#contact" class="hover:text-purple-400 transition-colors">Contact</a></li>
                </ul>
            </nav>
            
            <a href="#contact" class="hidden lg:block bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-semibold py-2 px-6 rounded-lg transition-all">
                Get Quote
            </a>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="lg:hidden text-white">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
        
        <!-- Mobile Navigation -->
        <nav id="mobile-menu" class="hidden lg:hidden mt-4 pb-4">
            <ul class="flex flex-col space-y-3">
                <li><a href="#home" class="block hover:text-purple-400 transition-colors">Home</a></li>
                <li><a href="#about" class="block hover:text-purple-400 transition-colors">About</a></li>
                <li><a href="#services" class="block hover:text-purple-400 transition-colors">Services</a></li>
                <li><a href="#projects" class="block hover:text-purple-400 transition-colors">Projects</a></li>
                <li><a href="#technologies" class="block hover:text-purple-400 transition-colors">Technologies</a></li>
                <li><a href="#contact" class="block hover:text-purple-400 transition-colors">Contact</a></li>
                <li><a href="#contact" class="block bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-semibold py-2 px-6 rounded-lg text-center">Get Quote</a></li>
            </ul>
        </nav>
    </div>
</header>