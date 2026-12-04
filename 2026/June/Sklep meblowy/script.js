function podmienObraz(element) {
   const zrodlo = element.getAttribute("src");
//    console.log(zrodlo);
    document.getElementById("glownyFotel").setAttribute("src", zrodlo)
}
function otworzOkno() {
    document.getElementById("okno").style.display = "block";
    const glownesrc = document.getElementById("glownyFotel").getAttribute("src");
    console.log(glownesrc);
    document.getElementById("imgblok").setAttribute("src", glownesrc);
    // console.log(document.getElementById("imgblok").getAttribute("src"));
}

function zamknijOkno(){
    document.getElementById("okno").style.display = "none";
}
