"use strict";

//Eventlyssnare för hamburgermeny
document.querySelector("#hamburger-menu").addEventListener("click", toggleMenu);

//togglefunktion för hamburgermeny
function toggleMenu() {
    const mainNavEl = document.querySelector(".top-navigation");

    if (mainNavEl.style.display === "block") {
        mainNavEl.style.display = "none";
    } else {
        mainNavEl.style.display = "block";
    }
}