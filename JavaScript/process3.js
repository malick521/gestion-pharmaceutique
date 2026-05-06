$(function () {
  $("table").DataTable();

  $("#create").on("click", function (e) {
    let formModif = $("#formModif");
    if (formModif[0].checkValidity()) {
      e.preventDefault();

      $.ajax({
        url: "ajouter_fournisseur.php",
        type: "POST",
        data: formModif.serialize(),
        success: function (response) {
          console.log(response); // on peux ajouter une alerte si on veux
          $("#createModal_fourn").modal("hide"); // ferme le modal
          formModif[0].reset(); // reset les champs
          location.reload(); // recharge la page pour voir le nouveau médicament
        },
        error: function () {
          alert("Une erreur est survenue lors de l'ajout.");
        },
      });
    }
  });
});
