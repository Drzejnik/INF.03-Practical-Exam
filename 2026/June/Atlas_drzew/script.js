function funkcja1(obrazek) {
    // 1. Pobieramy blok główny
    let blokGlowny = document.querySelector("main");

    // Usuwamy cała zawartosc main
    blokGlowny.innerHTML = "";
    
    //pobieramy nazwe drzewa z alt kliknietego obrazka drzewa
    let nazwaDrzewa = obrazek.alt;

    //Tworzymy nowy element naglowka drugiego stopnia
    let naglowek = document.createElement("h2");
    naglowek.textContent = nazwaDrzewa;

    // tworzymy nowy element paragrafu na opis 
    let paragraf = document.createElement("p");
    paragraf.className = "opis";
    paragraf.textContent = "Informacje o drzewie: " + nazwaDrzewa + ". Jest to piękny gatunek drzewa liściastego, który charakteryzuje się swoimi unikalnymi cechami w przyrodzie.";
    
    // Dodajemy stworzone elementy do bloku glownego
    blokGlowny.appendChild(naglowek);
    blokGlowny.appendChild(paragraf);
}

function funkcja2() {
    // 1. Pobieramy wartość wpisaną przez użytkownika w pole tekstowe (input)
    let szukanaNazwa = document.getElementById("WyszukajDrzewo").value;
    
    // Przykładowa tablica zawierająca nazwy drzew z zadania
    let drzewaTablica = ["buk", "lipa", "wierzba", "brzoza", "dab", "kasztanowiec", "jarzebina", "klon", "magnolia"];
    
    let blokGlowny = document.querySelector("main");
    blokGlowny.innerHTML = ""; // Czyścimy blok główny
    
    let paragraf = document.createElement("p");
    paragraf.className = "opis";

    // 2. Sprawdzamy, czy wpisane drzewo znajduje się w naszej tablicy
    if (drzewaTablica.includes(szukanaNazwa.toLowerCase())) {
        paragraf.textContent = "Znaleziono drzewo: " + szukanaNazwa;
    } else {
        // 3. Wymagany komunikat w przypadku braku drzewa w bazie
        paragraf.textContent = "Drzewa, o którym chcesz znaleźć informacje, nie ma w naszym Atlasie drzew.";
    }
    
    blokGlowny.appendChild(paragraf);
}


// function funkcja3(StaraSciezka) {
//     StaraSciezka.src= "lipa.jpg";
//     StaraSciezka.alt = "lipa";
// }