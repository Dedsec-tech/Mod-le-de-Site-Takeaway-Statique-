<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Déconnexion</title>
  <style>
        body{
            margin: 0;
            font-family: verdana;
            background-color: black;
        }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<script>
Swal.fire({
    title: 'Voulez-vous quitter ?',
    text: "Vous serez déconnecté de votre compte.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Oui, quitter',
    cancelButtonText: 'Annuler'
}).then((result) => {
    if (result.isConfirmed) {
        Swal.fire({
            icon: 'success',
            title: 'Déconnexion réussie',
            text: 'Vous êtes maintenant déconnecté.',
            showConfirmButton: false,
            timer: 2000
        }).then(() => {
            window.location.href = 'index.php'; // retour vers la page de login
        });
    } else {
        window.location.href = 'take.php'; // retour à la page précédente si annule
    }
});
</script>
</body>
</html>
