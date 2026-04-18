<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Calculate relative path to root for assets
$root_path = (strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cineMA - Movie & TV Show Management</title>
    <link rel="stylesheet" href="<?php echo $root_path; ?>css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <a href="<?php echo $root_path; ?>index.php" class="nav-logo">cine<span>MA</span></a>
        
        <ul class="nav-links">
            <li><a href="<?php echo $root_path; ?>index.php">Home</a></li>
            
            <li class="dropdown">
                <a href="<?php echo $root_path; ?>movies.php">Movies <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="<?php echo $root_path; ?>movies.php">All Movies</a></li>
                    <li><a href="<?php echo $root_path; ?>movies.php?category=Action">Action</a></li>
                    <li><a href="<?php echo $root_path; ?>movies.php?category=Romance">Romance</a></li>
                    <li><a href="<?php echo $root_path; ?>movies.php?category=Thriller">Thriller</a></li>
                    <li><a href="<?php echo $root_path; ?>movies.php?category=Horror">Horror</a></li>
                    <li><a href="<?php echo $root_path; ?>movies.php?category=Psychological">Psychological</a></li>
                    <li><a href="<?php echo $root_path; ?>movies.php?category=Comedy">Comedy</a></li>
                    <li><a href="<?php echo $root_path; ?>movies.php?category=Anime">Anime</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="<?php echo $root_path; ?>tvshows.php">TV Shows <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="<?php echo $root_path; ?>tvshows.php">All TV Shows</a></li>
                    <li><a href="<?php echo $root_path; ?>tvshows.php?category=Action">Action</a></li>
                    <li><a href="<?php echo $root_path; ?>tvshows.php?category=Romance">Romance</a></li>
                    <li><a href="<?php echo $root_path; ?>tvshows.php?category=Thriller">Thriller</a></li>
                    <li><a href="<?php echo $root_path; ?>tvshows.php?category=Horror">Horror</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="#">Languages <i class="fas fa-chevron-down" style="font-size: 0.7rem;"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="<?php echo $root_path; ?>language.php?lang=English">English</a></li>
                    <li><a href="<?php echo $root_path; ?>language.php?lang=Tamil">Tamil</a></li>
                    <li><a href="<?php echo $root_path; ?>language.php?lang=Telugu">Telugu</a></li>
                    <li><a href="<?php echo $root_path; ?>language.php?lang=Hindi">Hindi</a></li>
                    <li><a href="<?php echo $root_path; ?>language.php?lang=Kannada">Kannada</a></li>
                    <li><a href="<?php echo $root_path; ?>language.php?lang=Malayalam">Malayalam</a></li>
                    <li><a href="<?php echo $root_path; ?>language.php?lang=Anime - Japanese">Anime - Japanese</a></li>
                </ul>
            </li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <li><a href="<?php echo $root_path; ?>admin/dashboard.php" style="color: var(--accent);"><i class="fas fa-user-shield"></i> Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="<?php echo $root_path; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Logout (<?php echo $_SESSION['username']; ?>)</a></li>
            <?php else: ?>
                <li><a href="<?php echo $root_path; ?>login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <li><a href="<?php echo $root_path; ?>signup.php" class="btn-signup" style="background: var(--accent); color: black; padding: 5px 15px; border-radius: 20px; font-weight: 600;">Signup</a></li>
            <?php endif; ?>
        </ul>

        <form action="<?php echo $root_path; ?>search.php" method="GET" class="search-container">
            <input type="text" name="q" placeholder="Search movies, TV shows..." required>
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </nav>
