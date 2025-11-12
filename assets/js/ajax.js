

$(document).ready(function () {
    $.ajax({
        url: "https://monblog.loc/index.php/test/ajax_test", // Vérifie bien l'URL
        type: "GET",
        dataType: "json",
        success: function (response) {
            console.log("Main.js est bien chargé !");
            console.log("Réponse AJAX :", response);
            alert(response.message); // Affichage de la réponse pour test
        },
        error: function (xhr, status, error) {
            console.error("Erreur AJAX :", status, error);
            console.log("Réponse du serveur :", xhr.responseText);
        }
    });
});
