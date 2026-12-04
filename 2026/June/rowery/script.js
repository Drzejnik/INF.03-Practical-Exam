function wartoscSuwaka(suwak) {
    let wartoscSuwaka = suwak.value;
    // console.log(wartoscSuwaka);
    document.getElementById("wzrostliczba").value = wartoscSuwaka;
}

function rozmiarRamyInformacje() {
    let wartoscSuwaka = document.getElementById("wzrost").value;
    // console.log(wartoscSuwaka)
    let gorski = document.getElementById("gorski").checked
    let szosa = document.getElementById("szosa").checked
    let trekking = document.getElementById("trekking").checked
    let rozmiarRamy = 0

    if (gorski) {
        rozmiarRamy = wartoscSuwaka * 0.26
        rozmiarRamy = Math.round(rozmiarRamy / 2.54);
    }
    else if (szosa) {
        rozmiarRamy = wartoscSuwaka * 0.3
        rozmiarRamy = Math.round(rozmiarRamy / 2.54);
    }
    else if (trekking){
        rozmiarRamy = wartoscSuwaka * 0.28
        rozmiarRamy = Math.round(rozmiarRamy / 2.54);
    }
    document.getElementById("wynikRozmiaruRamy").textContent = `Zalecany rozmiar ramy to: ${rozmiarRamy} cali`
}

function dataDzisiaj() {
let dzisiaj = new Date();
let dzien = String(dzisiaj.getDate()).padStart(2,"0");
let miesiac = String(dzisiaj.getMonth() +1).padStart(2,"0");
let rok = String(dzisiaj.getFullYear())
// console.log(dzisiaj);
// console.log(dzien);
// console.log(miesiac);
// console.log(rok);


document.getElementById("wynikSkryptu3").textContent = `${dzien}.${miesiac}.${rok}`
}

window.onload = dataDzisiaj;