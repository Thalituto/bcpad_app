 

<nav class="navbar sticky-top navbar-expand-lg navbar-dark" style="background-color:#5CB15C">
    <a class="navbar-brand offset-2" href="index.php?page=home">BCPAD</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse offset-6" id="navbarTogglerDemo02">
        <ul class="navbar-nav">
            <li class="nav-item <?php  echo ($page=='dashboard')?"active":""; ?> ">
                <a class="nav-link" href="index.php?page=dashboard"><img src="../icone/Activity_Grid_2_32.png" style="margin-top:-4px;opacity:<?php  echo ($page=='dashboard')?"1":'0.7'; ?>"></a>
            </li>
            <li class="nav-item <?php  echo ($page=='write')?"active":""; ?> ">
                <a class="nav-link" href="index.php?page=write"><img src="../icone/Pencil.png" style="height:25px;margin-top:-4px;opacity:<?php  echo ($page=='write')?"1":'0.7'; ?>"></a>
            </li>
            <li class="nav-item <?php  echo ($page=='list')?"active":""; ?> ">
                <a class="nav-link" href="index.php?page=list"><img src="../icone/list.png" style="height:25px;margin-top:-4px;opacity:<?php  echo ($page=='list')?"1":'0.7'; ?>"></a>
            </li>
            <li class="nav-item <?php  echo ($page=='settings')?"active":""; ?> ">
                <a class="nav-link" href="index.php?page=settings"><img src="../icone/Settings.png" style="height:25px;margin-top:-4px;opacity:<?php  echo ($page=='settings')?"1":'0.7'; ?>"></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../index.php?page=home">Quitter</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php?page=logout">Deconnexion</a>
            </li>
                <style>
                    .top-color{
                        background-color:#0b2e13;
                        height:100%;
                    }

                </style>

        </ul>

    </div>
</nav>
<!--<div id="top_bar"></div>    -->

<style>
    #top_bar{
        margin-bottom:100px;
    }
</style>
