//silence is golden

// Gestion du booster gratuit
$(document).ready(function () {
  let timeLeft = 60; // 60 secondes = 1 minute
  let timerInterval = null;

  // Vérifier si le bouton existe (utilisateur connecté)
  if ($("#free-booster-btn").length) {
    // Démarrer le compte à rebours
    timerInterval = setInterval(function () {
      timeLeft--;
      $("#timer-text").text(timeLeft);

      if (timeLeft <= 0) {
        clearInterval(timerInterval);
        // Activer le bouton et retirer le badge
        $("#free-booster-btn")
          .prop("disabled", false)
          .removeClass("btn-warning")
          .addClass("btn-success");
        $("#timer-badge").fadeOut();
      }
    }, 1000);

    // Gérer le clic sur le bouton
    $("#free-booster-btn").on("click", function () {
      if (timeLeft > 0) {
        return; // Ne rien faire si le timer n'est pas terminé
      }

      // Désactiver le bouton pour éviter les clics multiples
      $(this).prop("disabled", true);

      // Requête AJAX pour réclamer le booster
      $.ajax({
        url: base_url + "claim-free-booster",
        type: "POST",
        data: {
          [csrfName]: csrfHash,
        },
        dataType: "json",
        success: function (response) {
          // Mettre à jour le token CSRF
          if (response.token) {
            csrfHash = response.token;
          }

          if (response.success) {
            // Afficher un message de succès
            toastr.success(response.message);

            // Réinitialiser le timer
            timeLeft = 60;
            $("#timer-text").text(timeLeft);
            $("#timer-badge").fadeIn();
            $("#free-booster-btn")
              .removeClass("btn-success")
              .addClass("btn-warning");

            // Redémarrer le compte à rebours
            timerInterval = setInterval(function () {
              timeLeft--;
              $("#timer-text").text(timeLeft);

              if (timeLeft <= 0) {
                clearInterval(timerInterval);
                $("#free-booster-btn")
                  .prop("disabled", false)
                  .removeClass("btn-warning")
                  .addClass("btn-success");
                $("#timer-badge").fadeOut();
              }
            }, 1000);
          } else {
            // Afficher un message d'erreur
            toastr.error(response.message);
            $("#free-booster-btn").prop("disabled", false);
          }
        },
        error: function (xhr, status, error) {
          toastr.error(
            "Une erreur est survenue lors de la réclamation du booster."
          );
          $("#free-booster-btn").prop("disabled", false);
        },
      });
    });
  }
});
