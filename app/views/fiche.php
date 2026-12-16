<!-- ***** Page heading ***** -->
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <span><a href="/categorie/<?= (int) $produit['categorie_id'] ?>" style="color:#fff"><?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></a></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ***** Product Area Starts ***** -->
<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="left-images">
                    <?php foreach ($photos as $f): ?>
                        <img src="/assets/images/<?= rawurlencode(basename($f)) ?>" alt="<?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>">
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="right-content">
                    <h4><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <span class="price">$<?= number_format((float) $produit['prix'], 2, '.', ',') ?></span>
                    <ul class="stars">
                        <?= str_repeat('<li><i class="fa fa-star"></i></li>', max(0, min(5, (int) $produit['note']))) ?>
                    </ul>
                    <span><?= nl2br(htmlspecialchars($produit['description'] ?? '', ENT_QUOTES, 'UTF-8')) ?></span>
                    <div class="quantity-content">
                        <div class="left-content">
                            <h6>No. of Orders</h6>
                        </div>
                        <div class="right-content">
                            <div class="quantity buttons_added">
                                <input type="button" value="-" class="minus"><input type="number" step="1" min="1" max="" name="quantity" value="1" title="Qty" class="input-text qty text" size="4" pattern="" inputmode=""><input type="button" value="+" class="plus">
                            </div>
                        </div>
                    </div>
                    <div class="total">
                        <h4 id="total" data-prix="<?= htmlspecialchars((string) (float) $produit['prix'], ENT_QUOTES, 'UTF-8') ?>">Total: $<?= number_format((float) $produit['prix'], 2, '.', ',') ?></h4>
                        <div class="main-border-button"><a href="#">Add To Cart</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Product Area Ends ***** -->
