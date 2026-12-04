function funkcja1() {
    let sepia = document.getElementById("sepia").checked;
    let blur = document.getElementById("blur").checked;
    let negatyw = document.getElementById("negatyw").checked;

    let filters = "";

    if(sepia) {
        filters = "sepia(100%)"
    }
    else if (blur){
        filters = "blur(6px)"
    }
    else if (negatyw) {
        filters = "invert(100%)"
    }
    document.getElementById("pszczola1").style.filter = filters;
}
function funkcja2() {
    document.getElementById("pomarancza").style.filter = "grayscale(0%)"
}
function funkcja5() {
    document.getElementById("pomarancza").style.filter = "grayscale(100%)"
}

function funkcja3() {
    let owoce = document.getElementById("owoce");
    let owoceWartosc = document.getElementById("kosz").value ;
    owoce.style.filter = `opacity(${owoceWartosc}%)`;      
}



function funkcja4() {
    let zolwwartosc = document.getElementById("zolw").value;
    let zdjzolw = document.getElementById("zdjzolw")

    zdjzolw.style.filter = `brightness(${zolwwartosc}%)`
}

