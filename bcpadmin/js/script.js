
let navbar = document.querySelector('.header .navbar');
let accountBox = document.querySelector('.header .account-box');
let userbtn=document.querySelector('#user-btn');
userbtn.onclick=function(){
    accountBox.classList.toggle('active')
    navbar.classList.remove('active')
}

let menubtn=document.querySelector('#menu-btn');
menubtn.onclick=function(){
     navbar.classList.toggle('active')
    accountBox.classList.remove('active')
}