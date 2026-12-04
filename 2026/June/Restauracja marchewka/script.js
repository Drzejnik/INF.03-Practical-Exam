function funkcja1(blok) {
    const nazwa = blok.querySelector("p").textContent;
    const lista = document.querySelector("ul");
    
    const nowyElement = document.createElement("li");
    nowyElement.textContent = nazwa;
    lista.appendChild(nowyElement);
}

function funkcja2(przycisk1) {
    const lista1 = document.getElementById("lista");
    lista1.innerHTML = " ";


}

function funkcja3(przycisk2){
    alert("Zamówienie zostało przekazane do realizacji");
    const lista2 = document.getElementById("lista");
    lista2.innerHTML = " ";
}