$(document).ready(() => {
    $('.right_header .profile').on('click',(e)=>{
        $('.profilemenu_dropdown').slideToggle();
    });

})
$(window).on('scroll', function () {
    if ($(this).scrollTop() > 100) {
        $('header').addClass('sticky');
    } else {
        $('header').removeClass('sticky');
    }
});
$(document).ready(function () {
    $('.burger_menu').on('click', function () {
        $(this).toggleClass('active');
        $('body').toggleClass('burger_menuactive');
    });
    $('.burger_menu').on('click', function (e) {
        $('aside').toggleClass('active');
    });
    $('.mob_menu').on('click', function () {
        $('.brand_upper .burger_menu').toggleClass('active');
    });
});


document.addEventListener("DOMContentLoaded", function () {
    const collapseElement = document.getElementById('leaguesCollapse');
    const toggleIcon = document.querySelector('[href="#leaguesCollapse"] .toggle-icon');

    collapseElement.addEventListener('show.bs.collapse', function () {
        toggleIcon.classList.add('rotated');
    });

    collapseElement.addEventListener('hide.bs.collapse', function () {
        toggleIcon.classList.remove('rotated');
    });
});