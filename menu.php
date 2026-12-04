<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-3 shadow-sm rounded">
  <a class="navbar-brand" href="index.php">📋 Content Planner</a>
  <div class="collapse navbar-collapse">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link <?= $current == 'add.php' ? 'active' : '' ?>" href="add.php">Add Content</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $current == 'view.php' ? 'active' : '' ?>" href="view.php">View All</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= $current == 'filter.php' ? 'active' : '' ?>" href="filter.php">Filter</a>
      </li>
    </ul>
  </div>
</nav>
