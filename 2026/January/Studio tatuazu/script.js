function DodajWzór() {
   let cena = document.getElementById("cena").value
   let kolor = document.getElementById("Kolor").value
   let plik = document.getElementById("plikNazwa").value
   // pobiera wartosci z kontrolek

   let start = plik.lastIndexOf("\\") + 1;
   // daje wynik gdzie stoi ostatni taki znak plus jeden aby go pominac
                         //     od ktr, ile wyciac,       
   let nazwaPliku = plik.substr(start, plik.length);
   // Używa funkcji substr(), która jako pierwszy argument przyjmuje indeks znaku, 
   // od którego ma zacząć wycinanie (kopiowanie) tekstu, a jako drugi – ile znaków 
   // ma pobrać. Pierwszą wartością jest pozycja zaraz po ostatnim znaku \ w ścieżce 
   // (start), a drugą długość całej ścieżki (plik.length), dzięki czemu pobiera tekst 
   // aż do samego końca. Wynikiem działania funkcji jest sama nazwa pliku.
   
   alert(`Wzór: ${nazwaPliku}, kolor ${kolor}, w cenie ${cena} zł`);
   // wypisuje podane zmienne

   let nowy_img = document.createElement("img");
   // towrzy nowy element img 

   nowy_img.src = nazwaPliku;
   nowy_img.alt = nazwaPliku;
   nowy_img.className = "miniatury";
   //dodaje do tego img wartosci src alt i klase

   document.getElementById("sekcja").appendChild(nowy_img)
   // dołączamy element img do sekcji

}