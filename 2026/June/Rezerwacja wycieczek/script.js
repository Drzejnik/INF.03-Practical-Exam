
document.getElementById("przycisk1").style.backgroundColor= "DodgerBlue";


function funkcja1(uczestnik) {
    const zmianaKoloruUczestnik = uczestnik.style.backgroundColor = "DodgerBlue";
    const zmianakoloruRezerwacja = document.getElementById("przycisk2").style.backgroundColor = "SkyBlue";

    document.getElementById("imie").disabled = false;
    document.getElementById("nazwisko").disabled = false;

    document.getElementById("liczba").disabled = true;
    document.getElementById("miejsce").disabled = true;
    document.getElementById("sniadania").disabled = true;
    document.getElementById("sniadania2").disabled = true;
    document.getElementById("sniadania3").disabled = true;
    
}

function funkcja2(rezerwacja) {

    rezerwacja.style.backgroundColor = "DodgerBlue";
    document.getElementById("przycisk1").style.backgroundColor = "SkyBlue";

    document.getElementById("imie").disabled = true;
    document.getElementById("nazwisko").disabled = true;

    document.getElementById("liczba").disabled = false;
    document.getElementById("miejsce").disabled = false;
    document.getElementById("sniadania").disabled = false;
    document.getElementById("sniadania2").disabled = false;
    document.getElementById("sniadania3").disabled = false;

}


function funkcja3(znaczek1) {
    const zrodlo = document.getElementById("zdjeciedospan1").getAttribute("src");
    console.log(zrodlo);
    if (zrodlo === "1.jpg") {
        document.getElementById("zdjeciedospan1").setAttribute("src","3.jpg")
        document.getElementById("lokalizacja").innerHTML = "Londyn";
    } else if (zrodlo === "2.jpg") {
        document.getElementById("zdjeciedospan1").setAttribute("src", "1.jpg")
        document.getElementById("lokalizacja").innerHTML = "Barcelona";
    } else if (zrodlo === "3.jpg") {
        document.getElementById("zdjeciedospan1").setAttribute("src", "2.jpg")
        document.getElementById("lokalizacja").innerHTML = "Rzym";
    }
}


function funkcja4(znaczek2) {
    const zrodlo = document.getElementById("zdjeciedospan1").getAttribute("src");
    console.log(zrodlo);
    if (zrodlo === "1.jpg") {
        document.getElementById("zdjeciedospan1").setAttribute("src","2.jpg")
        document.getElementById("lokalizacja").innerHTML = "Rzym";
    } else if (zrodlo === "2.jpg") {
        document.getElementById("zdjeciedospan1").setAttribute("src", "3.jpg")
        document.getElementById("lokalizacja").innerHTML = "Londyn";
    } else if (zrodlo === "3.jpg") {
        document.getElementById("zdjeciedospan1").setAttribute("src", "1.jpg")
        document.getElementById("lokalizacja").innerHTML = "Barcelona";
    }
}
