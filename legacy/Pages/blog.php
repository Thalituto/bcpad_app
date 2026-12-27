<!doctype html>
<html class="no-js" lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>BCPAD - Actualités</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="generator" content="Mobirise v4.10.4, mobirise.com">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <!-- CSS here - Version unique de Bootstrap -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/gijgo.css">
    <link rel="stylesheet" href="assets/css/slicknav.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/activites.css">
    <link rel="stylesheet" href="assets/css/gallery.css">
    
    <!-- Styles personnalisés pour la page blog -->
    <style>
        .single-david {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            margin-bottom: 30px;
        }
        
        .single-david:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }
        
        .blog_item_img {
            height: 200px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .blog_item_img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .single-david:hover .blog_item_img img {
            transform: scale(1.05);
        }
        
        .blog_details {
            padding: 20px;
        }
        
        .blog_details h2 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
            line-height: 1.4;
            color: #2c3e50;
            height: 50px;
            overflow: hidden;
        }
        
        .blog_details p {
            color: #555;
            font-size: 14px;
            line-height: 1.6;
            padding-top:5px;
            height: 115px;
        }
        
        .d-btn {
            display: inline-block;
            color: #3498db;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
            margin-top: 0px;
        }
        
        .d-btn:hover {
            color: #2980b9;
            text-decoration: underline;
        }
        
        .blog-info-link {
            list-style: none;
            padding: 10px;
            margin: 15px 0 0 0;
            display: flex;
            flex-wrap: wrap;     
            flex-direction:column; 
            border-top: 1px solid #eee;
            padding-top: 15px;
        }
        
        .blog-info-link li {
            margin-right: 0px;
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .blog-info-link a {
            color: #7f8c8d;
            text-decoration: none;
        }
        
        .blog-info-link a:hover {
            color: #3498db;
        }
        
        .blog-info-link i {
            margin-right: 5px;
        }
        
        /* Pagination améliorée */
        .pagination-container {
            margin-top: 50px;
            display: flex;
            justify-content: center;
        }
        
        .pagination {
            margin: 0;
        }
        
        .page-item {
            margin: 0 5px;
        }
        
        .page-item.active .page-link {
            background-color: #f27420;
            border-color: #f27420;
            color: white;
        }
        
        .page-link {
            color: #343a40;
            padding: 8px 16px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .page-link:hover {
            background-color: #f8f9fa;
            color: #f27420;
            border-color: #ddd;
        }
        
        /* Ajustement pour 3-4 cartes par ligne */
        .card-column {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
            padding: 15px 15px;
        }
        
        /* Responsive */
        @media (min-width: 1200px) {
            .card-column {
                flex: 0 0 25%;
                max-width: 25%;
            }
        }
        
        @media (max-width: 992px) {
            .card-column {
                flex: 0 0 50%;
                max-width: 50%;
            }
            
            .blog_details h2 {
                height: auto;
            }
            
            .blog_details p {
                height: auto;
            }
        }
        
        @media (max-width: 768px) {
            .card-column {
                flex: 0 0 100%;
                max-width: 100%;
            }
            
            .blog_details {
                padding: 15px;
            }
        }
        
        @media (max-width: 576px) {
            .blog_item_img {
                height: 180px;
            }
            
            .blog-info-link {
                flex-direction: column;
            }
            
            .blog-info-link li {
                margin-bottom: 5px;
            }
        }
        
        /* Correction pour le header */
        .slider-area {
            position: relative;
        }
        
        .single-slider {
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
        }
        
        .hero-cap h2 {
            color: white;
            font-size: 48px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="loader"></div>
    </div>

    <main>
        <!-- slider Area Start-->
        <div class="slider-area">
            <div class="single-slider slider-height2 d-flex align-items-center" style="background-image: url('assets/img/hero/Industries_hero.jpg')">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="hero-cap text-center">
                                <h2>Actualités</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- slider Area End-->

        <!--================Blog Area =================-->
        <section class="blog_area section-padding">
            <div class="david-droga-area">
                <div class="container">
                    <div class="row">
                        <?php
                        // Configuration de la pagination
                        $perPage = 12; // 3 lignes de 4 cartes = 12 posts par page
                        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
                        if ($page < 1) $page = 1;
                        
                        $allPosts = get_posts();
                        $totalPosts = count($allPosts);
                        $totalPages = ceil($totalPosts / $perPage);
                        
                        if ($page > $totalPages && $totalPages > 0) $page = $totalPages;
                        
                        $offset = ($page - 1) * $perPage;
                        $posts = array_slice($allPosts, $offset, $perPage);
                        
                        foreach($posts as $post){
                        ?>
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <!-- single-david -->
                            <div class="single-david">
                                <div class="blog_item_img">
                                    <img class="card-img rounded-0" src="img/posts/<?= $post->image ?>" alt="<?= ($post->title) ?>">
                                </div>
                                <div class="blog_details">
                                    <h2><?= ($post->title) ?></h2>
                                    <p>
                                        <?= substr(strip_tags(nl2br($post->content)), 0, 100) ?>...
                                        <br>
                                        <a href="index.php?page=post&id=<?= $post->id ?>" class="d-btn">Voir plus</a>
                                    </p>
                                    <ul class="blog-info-link">
                                        <li><i class="fa fa-user"></i> BCPAD</li>
                                        <li><i class="fa fa-clock"></i> Le <?= date("d/m/Y à H:i", strtotime($post->date)); ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($totalPages > 1) { ?>
                    <div class="pagination-container">
                        <nav aria-label="Page navigation">
                            <ul class="pagination">
                                <?php if ($page > 1) { ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=blog&p=<?= $page - 1 ?>" aria-label="Précédent">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>
                                <?php } ?>
                                
                                <?php
                                // Afficher les numéros de page
                                $startPage = max(1, $page - 2);
                                $endPage = min($totalPages, $startPage + 4);
                                
                                if ($endPage - $startPage < 4) {
                                    $startPage = max(1, $endPage - 4);
                                }
                                
                                for ($i = $startPage; $i <= $endPage; $i++) {
                                    $active = ($i == $page) ? "active" : "";
                                    echo '<li class="page-item '.$active.'">
                                            <a class="page-link" href="?page=blog&p='.$i.'">'.$i.'</a>
                                          </li>';
                                }
                                ?>
                                
                                <?php if ($page < $totalPages) { ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=blog&p=<?= $page + 1 ?>" aria-label="Suivant">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                                <?php } ?>
                            </ul>
                        </nav>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>
        <!--================Blog Area =================-->
    </main>

    <!-- JS here -->
    <!-- Chargement unique de jQuery et Bootstrap -->
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <script src="./assets/js/bootstrap.min.js"></script>
    <script src="./assets/js/jquery.slicknav.min.js"></script>
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    <script src="./assets/js/gijgo.min.js"></script>
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    <script src="./assets/js/jquery.scrollUp.min.js"></script>
    <script src="./assets/js/jquery.nice-select.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>

    <script>
        // Préloader
        $(window).on('load', function() {
            $('#preloader').fadeOut('slow', function() {
                $(this).remove();
            });
        });
    </script>
</body>
</html>