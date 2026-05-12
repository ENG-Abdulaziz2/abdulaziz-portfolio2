<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Portfolio</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

<nav>
  <div class="logo">Abdulaziz</div>

  <ul id="nav-links">
    <li><a href="#home">Home</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#skills">Skills</a></li>
    <li><a href="#projects">Projects</a></li>
    <li><a href="#contact">Contact</a></li>

   
    <li class="dark-mobile">
      <button id="toggleMode">Change Mode</button>
    </li>
  </ul>

  <button id="Menu">Menu</button>

  <button id="toggleModeDesktop">Change Mode</button>
</nav>
<section id="home">
  <?php include 'home.php'; ?>
</section>

<section id="about">
  <?php include 'about.php'; ?>
</section>

<section id="skills">
  <?php include 'skills.php'; ?>
</section>

<section id="projects">
  <?php include 'projects.php'; ?>
</section>

<section id="contact">
  <?php include 'contact.php'; ?>
</section>

<script src="script.js"></script>
</body>

</html>