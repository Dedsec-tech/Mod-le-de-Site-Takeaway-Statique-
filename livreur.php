



<!DOCTYPE <html>
<head>
    <title>Rejoignez l'equipe des livreurs</title>
    <style>
             body{
                margin: 0;
                font-family: verdana;
                background-color:  #211c1c;
            }

            .navbar{
               background-color: #211c1c;
                display: flex;
                align-items: center;
                padding: 0 20px;
                height: 70px;
            }

            .logo img{
                width: 150px;
                height: 60px;
            }

            .navbar ul{
                list-style: none;
                display: flex;
                margin: 0;
                padding: 0;
            }

            .navbar ul li{
                margin: 0 15px;
            }

            .navbar ul li a{
                text-decoration: none;
                color: white;
                transition: color 0.3s;
                margin-left: 50px;
            }

            .navbar ul li a:hover{
                background-color: orange;
                color: #999;
                border-radius: 20px;
            }

            
            .form-container {
                background-color: #202020;   /* fond gris foncé */
                color: #fff;                 /* texte blanc */
                width: 400px;
                margin: 40px auto;           /* centré horizontalement */
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0,0,0,0.5);
            }

            .form-container h1 {
                color: orange;
                text-align: center;
                margin-bottom: 20px; /* espacement entre le titre et le formulaire */
                font-size: 24px;
            }

            .form-container label {
                display: block; /* chaque label sur une nouvelle ligne*/
                margin-top: 10px;
                font-weight: bold; /* pour mettre les labels en gras*/
            }

            .form-container input,
            .form-container select {
                width: 100%; /* prend toute la largeur du conteneur */
                padding: 8px; /* espacement interne pour une meilleure lisibilité */
                margin-top: 5px; /* espacement entre les champs */
                border: none;
                border-radius: 4px;
                box-sizing: border-box;
            }

            .form-container button {
                margin-top: 20px;
                width: 100%;
                padding: 10px;
                background-color: orange;
                color: #fff;
                border: none;
                border-radius: 4px;
                font-size: 16px;
                cursor: pointer;
            }

            .form-container button:hover {
                background-color: #e65c00;
            }

                        footer{
                background-color:  #999;
                padding: 20px 0;
                text-align: center;
                display: flex;
                justify-content: center;
                align-items: center;
                flex-direction: column;
                margin-top: -10px;
                
            }

            footer img{
                height: 150px;
                width: 150px;
                background-color: #999;
            }

            footer h1{
                font-size: 18px;
                color: white;
                text-align: center;
            }

            footer p{
                font-size: 14px;
                color: white;
                text-align: center;
            }

    </style>
    <script src="https://kit.fontawesome.com/5c28d4d2ff.js" crossorigin="anonymous"></script>
</head>
<html>
    <body>
    <nav class="navbar">
        <div class="logo">
            <img src="takeaway.png" alt="">
        </div>
        <ul>
            <li><a href="take.php"><i class="fa-solid fa-house"></i> Decouvrez Takeaway</a></li>
            <li><a href="commande.php"><i class="fa-solid fa-shopping-cart"></i> Passer vos commandes</a></li>
            <li><a href="livreur.php"><i class="fa-solid fa-motorcycle"></i> Rejoignez nos livreurs</a></li>
            <li><a href="mescommandes.php"><i class="fa-solid fa-list"></i> Mes commandes</a></li>
            <li><a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Se déconnecter</a></li>
        </ul>
    </nav>
<div class="form-container">
  <h1>Devenez notre livreur</h1>
  <form>
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" placeholder="Entrez votre nom">

    <label for="postnom">Post-nom</label>
    <input type="text" id="postnom" name="postnom" placeholder="Entrez votre post-nom">

    <label for="prenom">Prénom</label>
    <input type="text" id="prenom" name="prenom" placeholder="Entrez votre prénom">

    <label for="sexe">Sexe</label>
    <select id="sexe" name="sexe">
      <option value="">Sélectionnez</option>
      <option value="M">Masculin</option>
      <option value="F">Féminin</option>
      <option value="O">Autre</option>
    </select>

    <label for="naissance">Date de naissance</label>
    <input type="date" id="naissance" name="naissance">

    <label for="lieu">Lieu de naissance</label>
    <input type="text" id="lieu" name="lieu" placeholder="Entrez votre lieu de naissance">

    <button type="submit">Rejoignez-nous</button>
  </form>
</div>

<footer>
        <img src="takeaway.png" alt="">
            <h1>Takeaway</h1>
            <p>Nous serons toujours là pour répondre à vos besoin et n'hésitez pas à nous contacter. <br>
                    All right reserved 2026</p>
</footer>


    </body>
</html>
