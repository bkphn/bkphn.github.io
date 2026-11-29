<?php
$activePage = $activePage ?? '';
?>
<header class="site-header">
  <a class="site-name" href="/">ADAM DRAŻYK</a>
  <nav class="menu" aria-label="Menu główne">
    <a href="/"<?= $activePage === 'home' ? ' aria-current="page"' : '' ?>>Strona główna</a>
    <a href="/publikacje/"<?= $activePage === 'publikacje' ? ' aria-current="page"' : '' ?>>Publikacje</a>
    <a href="/dzialalnosc/"<?= $activePage === 'dzialalnosc' ? ' aria-current="page"' : '' ?>>Działalność</a>
    <a href="/dodatki/"<?= $activePage === 'laboratorium' ? ' aria-current="page"' : '' ?>>Laboratorium</a>
  </nav>
</header>
