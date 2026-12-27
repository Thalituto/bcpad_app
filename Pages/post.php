<!doctype html>
<html class="no-js" lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>BCPAD</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="assets/js/jcounters.js"></script>
    <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.min.css">
    
    <!-- CSS here -->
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
    
    <link rel="stylesheet" href="assetsgallery/web/assets/mobirise-icons/mobirise-icons.css">
    <link rel="stylesheet" href="assetsgallery/tether/tether.min.css">
    <link rel="stylesheet" href="assetsgallery/bootstrap/css/bootstrap-grid.min.css"> 
    <link rel="stylesheet" href="assetsgallery/bootstrap/css/bootstrap-reboot.min.css">
    <link rel="stylesheet" href="assetsgallery/theme/css/style.css">
    <link rel="stylesheet" href="assetsgallery/gallery/style.css">
    <link rel="stylesheet" href="assetsgallery/mobirise/css/mbr-additionals.css" type="text/css">
</head>
<body>
    <?php
    $post = get_post();
    
    if($post == false){
        ?>
        <div class="container" style="padding: 100px 0; text-align: center;">
            <h1>Erreur : Article introuvable</h1>
            <p>L'article demandé n'existe pas ou a été supprimé.</p>
            <a href="index.php?page=blog" class="btn btn-primary" style="background-color:#f27420; border-color:#f27420;">
                Retour aux actualités
            </a>
        </div>
        <?php
    } else {
    ?>
    
    <div class="slider-area">
        <div class="single-slider slider-height2 d-flex align-items-center" data-background="assets/img/hero/Industries_hero.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center">
                            <h2><?= ($post->title) ?></h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="blog_area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="blog_left_sidebar">
                        <article class="blog_item">
                            <!-- Image de l'article -->
                            <div class="blog_item_img">
                                <img class="card-img rounded-0" 
                                     src="img/posts/<?= ($post->image) ?>" 
                                     alt="<?= ($post->title) ?>" 
                                     style="width:100%; height:auto; max-height:500px; object-fit:cover;">
                            </div>

                            <!-- Contenu de l'article -->
                            <div class="blog_details" style="padding: 30px 0;">
                                <h2 style="font-size: 32px; margin-bottom: 15px;">
                                    <?= ($post->title) ?>
                                </h2>
                                
                                <h6 style="color:#f27420; margin-bottom: 25px;">
                                    Publié par <?= ($post->name) ?> 
                                    le <?= date("d/m/Y à H:i", strtotime($post->date)) ?>
                                </h6>
                                
                                <div style="text-align:justify; font-size:18px; line-height:1.8;">
                                    <?= nl2br(($post->content)) ?>
                                </div>
                                
                                <!-- Bouton retour -->
                                <div style="margin-top: 40px;">
                                    <a href="index.php?page=blog" 
                                       style="display:inline-block; padding:10px 25px; background-color:#f27420; color:white; text-decoration:none; border-radius:5px;">
                                        ← Retour aux actualités
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php
    }
    ?>

    <!-- All JS Custom Plugins Link Here here -->
    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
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
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>
    
    <script>
        $('#datepicker').datepicker({
            iconsLibrary: 'fontawesome',
            disableDaysOfWeek: [0, 0],
        });
        $('#datepicker2').datepicker({
            iconsLibrary: 'fontawesome',
            icons: {
                rightIcon: '<span class="fa fa-caret-down"></span>'
            }
        });
        var timepicker = $('#timepicker').timepicker({
            format: 'HH.MM'
        });
    </script>
</body>
</html>