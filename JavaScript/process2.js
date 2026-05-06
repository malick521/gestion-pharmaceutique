$(function () {
  $("table").DataTable();

  $("#create2").on("click", function (e) {
    let formModif2 = $("#formModif2");
    if (formModif2[0].checkValidity()) {
      e.preventDefault();

      $.ajax({
        url: "ajouter_employe.php",
        type: "POST",
        data: formModif2.serialize(),
        success: function (response) {
          console.log(response); // tu peux ajouter une alerte si tu veux
          $("#createModal2").modal("hide"); // ferme le modal
          formModif2[0].reset(); // reset les champs
          location.reload(); // recharge la page pour voir le nouvel employe
        },
        error: function () {
          alert("Une erreur est survenue lors de l'ajout.");
        },
      });
    }
  });
});
