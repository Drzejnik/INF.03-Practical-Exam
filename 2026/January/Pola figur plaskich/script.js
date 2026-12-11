function funkcja1(element) {

    const glowne = document.getElementById("glownesrc")
    
    if(element.id == "trojkatmaly") {
        glowne.setAttribute("src","1d.bmp")
    }
   
    if (element.id == "prostokatmaly") {
        glowne.setAttribute("src", "2d.bmp")
    }
}

function funkcja2() {
    let danejeden = document.getElementById("dane1").value
    let danedwa = document.getElementById("dane2").value
    let glowne = document.getElementById("glownesrc").getAttribute("src")
    let poleprostokąta = 0   
    let poleTrojkata = 0

    if(glowne == "2d.bmp") {
        poleprostokąta = danejeden * danedwa 
        console.log(poleprostokąta)
        document.getElementById("wynik").textContent =`${poleprostokąta} `
    }
    if(glowne == "1d.bmp") {
        poleTrojkata = danejeden * danedwa * 0.5
        console.log(poleTrojkata)
        document.getElementById("wynik").textContent = poleTrojkata 
    }
    
    
    
}


