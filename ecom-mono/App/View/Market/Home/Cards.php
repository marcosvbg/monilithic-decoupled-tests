<?php global $view; ?>

<!-- Cards -->
<div class="container mb-5">
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php
        foreach ($view['cards'] as $card) {
            ?> 
            <div class="col">
                <div class="card h-100">
                    <img src="<?php echo '/assets/imgs/' . $card->getId() . '.jpg' ?>" width="100" height="300" class="card-img-top" alt="Imagem Produto">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $card->getName() ?></h5>
                        <p class="card-text"><?php echo $card->getDescription() ?></p>
                        <a href="<?php echo '/products/seller/' . $card->getId(); ?>" class="btn btn-primary">Ver Mais</a>
                    </div>
                </div>
            </div>  
            <?php
        }
        ?>
    </div>
</div>