function afficherReponse(id) {
    let formulaire = document.getElementById("reponse_" + id);

    formulaire.hidden = !formulaire.hidden;
}