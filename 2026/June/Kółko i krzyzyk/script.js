let aktualnyGracz = 'kolko';

function wykonajRuch(kliknietyObraz) {
    if (kliknietyObraz.getAttribute("src") === "nic.png") {
        const sekcjaLewa = document.getElementById("lewa");
        const sekcjaPrawa = document.getElementById("prawa");

        if (aktualnyGracz === 'kolko') {
            kliknietyObraz.setAttribute("src", "o.png");
            sekcjaLewa.style.display = "none";
            sekcjaPrawa.style.display = "block";
            aktualnyGracz = 'krzyzyk';
        } else {
            kliknietyObraz.setAttribute("src", "x.png");
            sekcjaLewa.style.display = "block";
            sekcjaPrawa.style.display = "none";
            aktualnyGracz = 'kolko';
        }
    }
}