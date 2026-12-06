function zmianaBloku(wybor) {
    let id = wybor.id
    let przycisk = wybor 
    // console.log(wybor)
    // console.log(id)
    let kolor = document.getElementById("sekcja1")
    let ksztalt = document.getElementById("sekcja2")
    let wzor = document.getElementById("sekcja3")

    if(id == "kolor"){
        ksztalt.style.display = "none";
        wzor.style.display = "none";
        kolor.style.display = "block"
        document.querySelector("button:nth-of-type(2)").style.backgroundColor = "Crimson"
        document.querySelector("button:nth-of-type(3)").style.backgroundColor = "Crimson"
        document.querySelector("button:nth-of-type(1)").style.backgroundColor = "Salmon"
    }
    else if (id == "kształt") {
        kolor.style.display = "none";
        wzor.style.display = "none";
        ksztalt.style.display = "block";
        document.querySelector("button:nth-of-type(1)").style.backgroundColor = "Crimson";
        document.querySelector("button:nth-of-type(3)").style.backgroundColor = "Crimson";
        document.querySelector("button:nth-of-type(2)").style.backgroundColor = "Salmon";
    }
    else if (id == "wzór") {
        ksztalt.style.display = "none";
        kolor.style.display = "none";
        wzor.style.display = "block";
        document.querySelector("button:nth-of-type(2)").style.backgroundColor = "Crimson"
        document.querySelector("button:nth-of-type(1)").style.backgroundColor = "Crimson"
        document.querySelector("button:nth-of-type(3)").style.backgroundColor = "Salmon"
    }

}