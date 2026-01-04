<?php
// Configuration
$site_title = "Wesley Sinde - Software Developer & Computer Scientist";
$site_description = "Full-stack developer specializing in web development, mobile apps, and enterprise solutions";
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $site_description; ?>">
    <meta name="keywords" content="Wesley Sinde, Software Developer, Web Developer, Mobile Apps, Kenya, Full Stack Developer">
    <meta name="author" content="Wesley Sinde">
    <title><?php echo $site_title; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .float-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
        }
        
        .skill-bar {
            transition: width 1.5s ease-in-out;
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100">
    
    <?php include 'includes/header.php'; ?>
    
    <?php include 'sections/hero.php'; ?>
    
    <?php include 'sections/about.php'; ?>
    
    <?php include 'sections/skills.php'; ?>
    
    <?php include 'sections/experience.php'; ?>
    
    <?php include 'sections/education.php'; ?>
    
    <?php include 'sections/projects.php'; ?>
    
    <?php include 'sections/services.php'; ?>
    
    <?php include 'sections/achievements.php'; ?>
    
    <?php include 'sections/contact.php'; ?>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="js/main.js"></script>
</body>
</html>