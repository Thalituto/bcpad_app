<footer>
       <!-- Footer Start-->
       <div class="footer-area footer-bg footer-padding">
           <div class="container">
               <div class="row d-flex justify-content-between">
                   <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                      <div class="single-footer-caption mb-50">
                        <div class="single-footer-caption mb-30">
                            <div class="footer-tittle">
                                <h4>Apropos </h4>
                                <div class="footer-pera">
                                    <ul>   <li> Le Bureau de Coordination des Projets et d’Appui aux actions de développement est:</li>
 	<li>Un Bureau Technique au rang des départements dans la CEC (BCPAD-CEC) ; </li>
	<li>Une  Organisation Non Gouvernementale de Développement de la Communauté Evangélique du Congo (ONGD BCPAD-23ème CEC)</li> 
</ul>

                               </div>
                            </div>
                        </div>
                         <!-- logo -->
                       
                      </div>
                   </div>
                   <div class="col-xl-3 col-lg-3 col-md-4 col-sm-5">
                       <div class="single-footer-caption mb-50">
                           <div class="footer-tittle">
                               <h4>Contact Info</h4>
                               <ul>


                                   <li>
                                   <p> Siège Social : Kongo Central  <br> 74 S.U du plan cadastral, 
                                       en diagonale de l’hôpital IME, Cité de Kimpese, Territoire de Songololo</p>
                                   </li>
                                   <li><a href="#">Tél. (+243) 81 51 26 433/0974191243</a></li>
                                   <li><a href="#"></a>E-mail : bcpad_cec@yahoo.fr  </li>
                               </ul>
                           </div>
                       </div>
                   </div>
                   <div class="col-xl-3 col-lg-3 col-md-3 col-sm-5">
                       <div class="single-footer-caption mb-50">
                           <div class="footer-tittle">
                               <h4>Liens Important</h4>
                               <ul>
                                   <li class="<?php echo ($page=="videos")?"active" : ""; ?>"><a href="index.php?page=videos">Videos</a></li>
                                 
                                            <li class="<?php echo ($page=="gallerybcpad")?"active" : ""; ?>"><a href="index.php?page=gallerybcpad"> Voir les projets en images</a></li> 
                                   
                                            <li class="<?php echo ($page=="contact")?"active" : ""; ?>"><a href="index.php?page=contact">Contact</a></li> 
                                   <li><a href="#">Services</a></li>
                                   <li><a href="#">Support</a></li>
                               </ul>
                           </div>
                       </div>
                   </div>
                   <div class="col-xl-3 col-lg-3 col-md-4 col-sm-5">
                       <div class="single-footer-caption mb-50">
                           <div class="footer-tittle">
                               <h4>Partenaires</h4>
                               <div class="footer-pera footer-pera2">
                                  <ul>
                                    
                                 <img src="assets/img/logo/suede.jpg" height="60px">
                                      
                                        
                                 <img src="assets/img/logo/ctb.jpg" height="60px">
                                     
                                       
                                 <img src="assets/img/logo/japon.png" height="60px" width="80px">
                                     
                                   </ul>
                                  
                                   <br>
                                     <ul>
                                    
                                 <img src="assets/img/logo/bceco.jpg" height="60px"  width="80px">
                                      
                                        
                                 <img src="assets/img/logo/worldbank.png" height="60px" width="70px">
                                     
                                       
                                 <img src="assets/img/logo/undps.png" height="60px">
                                     
                                   </ul>
                                    <br>
                                    <ul>
                                    
                                 <img src="assets/img/logo/fs.jpg" height="60px"  width="80px">
                                      
                                        
                                 <img src="assets/img/logo/unicef.jpg" height="60px" width="70px">
                                     
                                       
                                 <img src="assets/img/logo/usaid.png" height="60px">
                                     
                                   </ul>
                                   <br>
                                   <ul><img src="assets/img/logo/wovision.png" height="60px">
                                   
                                   <img src="assets/img/logo/armo.png" width="90px" height="60px"></ul>
                            </div>
                               <br> <br>
                            <!-- Form -->
                           
                    

                               <?php
session_start();
if(file_exists('compteur_visites.txt'))
{
        $compteur_f = fopen('compteur_visites.txt', 'r+');
        $compte = fgets($compteur_f);
}
else
{
        $compteur_f = fopen('compteur_visites.txt', 'a+');
        $compte = 0;
}
if(!isset($_SESSION['compteur_de_visite']))
{
        $_SESSION['compteur_de_visite'] = 'visite';
        $compte++;
        fseek($compteur_f, 0);
        fputs($compteur_f, $compte);
}
fclose($compteur_f);

echo '<strong style="font-size:25px">'.$compte.' visites.</strong> ';


?>

   
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
       <!-- footer-bottom aera -->
       <div class="footer-bottom-area footer-bg">
           <div class="container">
               <div class="footer-border">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="col-xl-10 col-lg-10 ">
                            <div class="footer-copy-right">
                                <p><!-- licence  -->
  Copyright &copy;<script>document.write(new Date().getFullYear());</script> Tout droit reservé|  <i class="ti-heart" aria-hidden="true"> </i> by_Thaliservices
  <!--lien reseaux sociaux --></p>
                            </div>
                        </div>
                        <div class="col-xl-2 col-lg-2">
                            <div class="footer-social f-right">
                                <a href="https://web.facebook.com/Bcpad-Cec-100535101748908/?ref=your_pages"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="https://www.youtube.com/channel/UCnVLnaX6hyqxwyrFlG9rqdg?view_as=subscriber"><i class="fab fa-youtube"></i></a>
                               
                            </div>
                        </div>
                    </div>
               </div>
           </div>
       </div>
       <!-- Footer End-->
   </footer>
   