<!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="/" class="logo">
                            <img src="/assets/images/logo.png">
                        </a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="/" class="active">Home</a></li>
                            <?php foreach ($categories as $categorie): ?>
                                <li class="scroll-to-section"><a href="/categorie/<?= $categorie['id'] ?>"><?= $categorie['nom'] ?></a></li>
                            <?php endforeach; ?>
                            <li class="scroll-to-section"><a href="/#men">Men's</a></li>
                            <li class="scroll-to-section"><a href="/#women">Women's</a></li>
                            <li class="scroll-to-section"><a href="/#kids">Kid's</a></li>
                            <li class="scroll-to-section"><a href="/#explore">Explore</a></li>
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->
