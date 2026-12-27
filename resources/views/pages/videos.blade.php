@extends('layouts.app', ['page' => 'videos'])

@section('title', 'BCPAD')

@push('styles')
<link rel="stylesheet" href="/assets/css/activites.css">
<link rel="stylesheet" href="/assets/css/gallery.css">
@endpush

@section('content')
<!-- 
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="/assets/img/logo/logo.png" alt="">
                </div>
            </div>
        </div>
    </div>
    -->

     
        <!-- slider Area Start-->
     <div class="slider-area ">
        <!-- Mobile Menu -->
        <div class="single-slider slider-height2 d-flex align-items-center" data-background="/assets/img/hero/Industries_hero.jpg">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="hero-cap text-center">
                            <h2>Vidéos BCPAD </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider Area End-->

    <!--================Blog Area =================-->
    <section class="blog_area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div class="blog_left_sidebar">
                        <article class="blog_item">
                            <div class="blog_item_img">
                                     <div class="video-container">
                              <iframe width="768" height="480" src="https://www.youtube.com/embed/Q1Zf7LBvKe8" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                </div>
                            </div>

                            <div class="blog_details">
                                <a class="d-inline-block" href="https://youtu.be/Q1Zf7LBvKe8">
                                    <h2>BCPAD, travaux territoire de Luozi 2017 2018</h2>
                                </a>
                              
                               
                            </div>
                        </article>

                        
                        <article class="blog_item">
                            <div class="blog_item_img">
                                     <div class="video-container">
                                         <iframe width="768" height="480" src="https://www.youtube.com/embed/8Rv1LGidzak" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></div>
                            </div>

                            <div class="blog_details">
                                <a class="d-inline-block" href="https://youtu.be/8Rv1LGidzak">
                                    <h2>BCPAD, activités_2017-2019</h2>
                                </a>
                               
                               
                            </div>
                        </article>

                       
                        <nav class="blog-pagination justify-content-center d-flex">
                            <ul class="pagination">
                                <li class="page-item">
                                    <a href="#" class="page-link" aria-label="Previous">
                                        <i class="ti-angle-left"></i>
                                    </a>
                                </li>
                                <li class="page-item">
                                    <a href="#" class="page-link">1</a>
                                </li>
                                <li class="page-item active">
                                    <a href="#" class="page-link">2</a>
                                </li>
                                <li class="page-item">
                                    <a href="#" class="page-link" aria-label="Next">
                                        <i class="ti-angle-right"></i>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="blog_right_sidebar">
                       

                        <aside class="single_sidebar_widget post_category_widget">
                            <h4 class="widget_title">Retrouvez toutes les vidéos sur notre chaîne Youtube</h4>
                            <ul class="list cat-list">
                                <li>
                                    <a href="https://youtu.be/Q1Zf7LBvKe8" class="d-flex">
                                        <p>BCPAD, travaux territoire de Luozi 2017 2018</p>
                                       
                                    </a>
                                </li>
                                <li>
                                    <a href="https://youtu.be/8Rv1LGidzak" class="d-flex">
                                        <p>BCPAD, activités_2017-2019</p>
                                        
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="d-flex">
                                        <p></p>
                                      
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="d-flex">
                                        <p></p>
                                       
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="d-flex">
                                        <p></p>
                                        
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="d-flex">
                                        <p></p>
                                        
                                    </a>
                                </li>
                            </ul>
                        </aside>

                        <aside class="single_sidebar_widget popular_post_widget">
                            <h3 class="widget_title">Poste récent</h3>
                            <div class="media post_item">
                               
                                <div class="media-body">
                                    <a href="#">
                                        <h3>BCPAD, travaux territoire de Luozi 2017 2018</h3>
                                    </a>
                                    <p></p>
                                </div>
                            </div>
                            <div class="media post_item">
                               
                                <div class="media-body">
                                    <a href="#">
                                        <h3>BCPAD, activités_2017-2019</h3>
                                    </a>
                                    <p></p>
                                </div>
                            </div>
                            <div class="media post_item">
                               
                                <div class="media-body">
                                    <a href="#">
                                        <h3></h3>
                                    </a>
                                    <p></p>
                                </div>
                            </div>
                            <div class="media post_item">
                               
                                <div class="media-body">
                                    <a href="#">
                                        <h3></h3>
                                    </a>
                                    <p></p>
                                </div>
                            </div>
                        </aside>
                        

                      


                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--================Blog Area =================-->

  
<!-- JS here -->
	
		<!-- All JS Custom Plugins Link Here here -->
@endsection

@push('scripts')
@verbatim
<script>
        $('#datepicker').datepicker({
            iconsLibrary: 'fontawesome',
            disableDaysOfWeek: [0, 0],
        //     icons: {
        //      rightIcon: '<span class="fa fa-caret-down"></span>'
        //  }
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
@endverbatim
@endpush
