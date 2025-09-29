<?php 

global $view;
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/login">Minha Área</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category1']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category2']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category3']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category4']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category5']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category6']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category7']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category8']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category9']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category10']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category11']; ?></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><?php echo $view['navbar']['category12']; ?></a></li>
            </ul>
        </div>
    </div>
</nav>

