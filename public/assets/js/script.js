const burguer = document.querySelector('.hamburgue');
const menu = document.querySelector('.menu');
const menuBurguerMobile = document.querySelector('.menu-burguerMobile');
const menuUserMobile = document.querySelector('.menuUser-mobile');

burguer.addEventListener('click' , (e) => {
    let menuActive = localStorage.getItem('menu');

    if(!menuActive) {
        localStorage.setItem('menu','active');
        menu.setAttribute('style','margin-left: -250px');
    } else {
        localStorage.removeItem('menu');
        menu.removeAttribute('style');
    }
})

function verifyMenu() {
     let menuActive = localStorage.getItem('menu');
     if(menuActive) {
        menu.setAttribute('style','margin-left: -250px');
     } else {
        menu.removeAttribute('style');
     }
}

verifyMenu()


menuBurguerMobile.addEventListener('click', (e) => {
    if(menuUserMobile.hasAttribute('style')) {
        menuUserMobile.removeAttribute('style');
    } else {
        menuUserMobile.setAttribute('style', 'display:flex');
    }
});