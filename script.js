
function toggleForm() {
    var form = document.getElementById("cijferForm");
    // Toggle de zichtbaarheid van het formulier
    form.style.display = form.style.display === "block" ? "none" : "block";
}


function verwijder(id) {
    if (confirm("Weet je zeker dat je dit cijfer wilt verwijderen?")) {
        document.getElementById("verwijderForm-" + id).submit();
    }
}
// JavaScript om het zoekveld te tonen bij klikken op de knop
function toonZoekveld() {
    var zoekveld = document.getElementById("zoekveld");
    zoekveld.style.display = "block"; // Maak het zoekveld zichtbaar
}