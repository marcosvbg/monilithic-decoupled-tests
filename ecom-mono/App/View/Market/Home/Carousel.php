<?php
global $view;
?>

<!-- Carousel -->
<div id="carouselExampleIndicators" class="carousel slide my-4 container" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php
        $i = 0;
        foreach ($view['carrousel'] as $product) {
            
            ?> 
            <div class="carousel-item <?php echo ($i == 0 ? 'active' : '');?>">
                <img src="/assets/imgs/<?php echo $product->getId(); ?>.jpg" width="1200" height="400" class="d-block w-100" alt="Produto 1">
            </div>  
            <?php
            $i++;
        }
        ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Próximo</span>
    </button>
</div>

