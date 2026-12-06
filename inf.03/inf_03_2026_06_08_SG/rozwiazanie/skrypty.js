function licznik() {
    let odwiedziny = localStorage.getItem("licznik");

    if (odwiedziny == null) {
        odwiedziny = 1;
    } else {
        odwiedziny = parseInt(odwiedziny) + 1;
    }

    localStorage.setItem("licznik", odwiedziny);
    document.getElementById("licznik").innerHTML = "Liczba wejść na stronę: " + odwiedziny;
}