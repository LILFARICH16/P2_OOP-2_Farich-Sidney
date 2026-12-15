<?php include 'includes/header.php';?>

<main>
  <h1 class="Welkom">Welkom bij Absolute Cinema!!!</h1>

<section class="slideshow-container">

<section class="mySlides fade">
  <p class="numbertext">1 / 3</p>
  <img src="img/BackroomsFilm.png" style="width:100%">
  <p class="text">The Backrooms Movie</p>
</section>

<section class="mySlides fade">
  <p class="numbertext">2 / 3</p>
  <img src="img/BackroomsFilm.png" style="width:100%">
  <p class="text">Caption Two</p>
</section>

<section class="mySlides fade">
  <p class="numbertext">3 / 3</p>
  <img src="img_mountains_wide.jpg" style="width:100%">
  <p class="text">Caption Three</p>
</section>

</section>
<br>

<div style="text-align:center">
  <span class="dot"></span> 
  <span class="dot"></span> 
  <span class="dot"></span> 
</div>




<!-- In je navigatiebalk rechtsboven -->
<a href="Profiel.php" onclick="openNav(); return false;">Profiel</a>

<!-- De sidebar zelf -->
<div id="mySidebar" class="sidebar">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
    <a href="Profiel.php">Mijn profiel</a>
    <a href="Tickets.php">Mijn tickets</a>
    <a href="Login.php">Uitloggen</a>
</div>

<div id="main">
  <button class="openbtn" onclick="openNav()">☰ Open Sidebar</button>  
  <h2>Collapsed Sidebar</h2>
  <p>Click on the hamburger menu/bar icon to open the sidebar, and push this content to the right.</p>
</div>

<script src="Javascript/Acin.js"></script>

</main>

<?php include 'includes/footer.php';?>