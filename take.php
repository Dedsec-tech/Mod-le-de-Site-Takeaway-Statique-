<!DOCTYPE <html>
<head>
    <title>takeaway</title>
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

            .principal{
                background-color: #202020;
                height: 700px;
                width: 700px;
                margin-top: 15px;
                padding-top: 150px;
            }

            .principal input{
                width: 500px;
                height: 40px;
                background-color: #211c1c;
                color: white;
                border-radius: 20px;
                border: none;
                padding-left: 20px;
                margin-top: 20px;
                margin-left: 100px;
            }

            .principal button{
                width: 150px;
                height: 40px;
                background-color: orange;
                color: white;
                border-radius: 20px;
                border: none;
                margin-left: -150px;
            }

            .titre-principal{
                margin: 0;          
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                font-size: 40px;
                color: white;
                text-align: center;
                margin-top: 150px; 
            }

            .principal h2{
                font-size: 25px;
                display: flex;
                justify-content: center;
                align-items: center;
                color: white;
                text-align: center;
                margin-top: 10px;
            }

            .away{
                background-color: orange;
                height: 700px;
                width: 830px;
                margin-left: 700px;
                padding-top: 150px;
                margin-top: -850px;
            }

            .away img{
                width: 450px;
                height: 300px;
                border-radius: 100px;
                margin-left: 180px;
                margin-top: -10px;

            }

            .away h1{
                font-size: 25px;
                color: white;
                box-shadow: rgba (0, 0, 0, 0.1);
                text-align: center;
            }

            .away h2{
                font-size: 40px;
                color: white;
                box-shadow: rgba (0, 0, 0, 0.1);
                text-align: center;
            }

            .accueil{
                background-color: black;
                margin-top: -25px;
                height: 350px;
            }

            .accueil h1{
                color: white;
                text-align: center;
            }

            .accueil h3{
                color: orange;
                text-align: center;
                font-size: 40px;
            }

            .position{
                margin-top: -10px;
                margin-left: 180px;
            }

            .position i{
                color: orange;
                font-size: 70px;
                margin-left: 150px;
            }

            .position h4{
                color: white;
                text-align: left;
                font-size: 18px;
            }

            .position p{
                color: white;
                text-align: left;
                font-size: 15px;
            }

            .hamburger{
                margin-top: -114px;
                margin-left: 23px;
            }

            .hamburger i{
                color: orange;
                font-size: 70px;
                margin-left: 700px;
                margin-top: -70px;
            }
            .hamburger h5{
                color: white;
                text-align: center;
                font-size: 18px;
            }

            .hamburger p{
                color: white;
                text-align: center;
                font-size: 15px;
                
            }

            .livrer{
                margin-top: -125px;
                margin-left: -180px;
            }

            .livrer i{
                color: orange;
                font-size: 70px;
                margin-left: 1300px;
                margin-top: -60px;
            }
            
            .livrer h6{
                color: white;
                text-align: right;
                font-size: 18px;
                margin-right: 160px;
                margin-top: 30px;
            }
            
            .livrer p{
                color: white;
                text-align: right;
                font-size: 15px;
                margin-right: 30px;
                margin-top: -10px;
            }

            .take-away{
                background-color: #333;
                height: 450px;
                margin-top: -25px;
            }

            .take-away h1{
                font-size: 16px;
                text-align: center;
                color: f2f2f2;
            }

            .take-away{
                 font-size: 25px;
                text-align: center;
                color: orange;
            }

            .fidelite{
                background-color: #151515;
                height: 250px;
                width: 300px;
                border-radius: 15px;
                margin-left: 250px;   
             }

            .fidelite i{
                color: orange;
                font-size: 30px;
                margin-left: 20px;
                margin-top: 20px;
            }

            .fidelite h2{
                font-size: 20px;
                color: white;
            }

            .fidelite li{
                font-size: 14px;
                color: white;
            }

            .garantie{
                background-color: #151515;
                height: 250px;
                width: 300px;
                border-radius: 15px;
                margin-left: 350px;
                margin-top: -217px;

            }

            .garantie i{
                color: orange;
                font-size: 30px;
                margin-left: 20px;
            }

            .garantie h3{
                font-size: 20px;
                color: white;
            }

            .garantie li{
                font-size: 14px;
                color: white;
            }

            .avantage{
                background-color: #151515;
                height: 250px;
                width: 300px;
                border-radius: 15px;
                margin-left: 700px;
                margin-top: -250px;
            }

            .avantage i{
                color: orange;
                font-size: 30px;
                margin-left: 20px;
                margin-top: 20px;
            }
            .avantage h4{
                font-size: 20px;
                color: white;
            }

            .avantage li{
                font-size: 14px;
                color: white;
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
        <div class="principal">
                <div class="titre">
                    <h1 class="titre-principal">Commandez des repas <br> et bien plus !</h1>
                </div>


            <h2>Restaurant et magasin qui livrent <br> prés de vous!</h2>
            <input type="text" placeholder="Adresse complete">
            <button type="submit">Rechercher</button>
        </div>

        <div class="away">
            <h2>Venez donc en profiter !</h2>
            <img src="away.JPG" alt="">
            <h1>Takeaway</h1>
         </div>

        <div class="accueil">
            <h1>Comment ça marche ?</h1>
            <h3>C'est très simple !</h3>

            <div class="position">
                 <i class="fa-solid fa-location-dot"></i>
                <h4>Indiquez-nous où vous êtes</h4>
                <p>Nos equipes d'à proximiter seront là pour vous livrez.</p>

                
            </div>

            <div class="hamburger">
                <i class="fa-solid fa-hamburger"></i>
                <h5>Trouvez ce dont vous avez besoin</h5>
                <p>Chercher donc l'article qui vous plaira.</p>
            </div>

            <div class="livrer">

                <i class="fa-solid fa-bag-shopping"></i>
                <h6>Commandez à livrer ou à importer</h6>
                <p>Nous vous tiendrons au courant du deroulement de votre commande</p>
            </div>
        </div>
    
            <div class="take-away">
                <h1>Takeaway</h1>
                <h2>Le meilleur endroit pour commander !</h2>

                <div class="fidelite">
                    <i class="fa-solid fa-gift"></i>
                    <h2>Programme de fidelité</h2>
                    <li>Plus vous cumulez des commandes, <br>
                        plus vous êtes succeptible à <br> 
                        recevoir des cadeaux exceptionnels. </li><br>
                        
                </p>

                <div class="garantie">
                     <i class="fa-solid fa-shield-halved"></i>
                    <h3>Notre garantie</h3>
                    <li>Un service exceptionnel</li>
                    <li>Avis clients Authentiques</li>
                    <li>Prix garantie</li>
                </div>

                <div class="avantage">
                    <i class="fa-solid fa-check-circle"></i>
                    <h4>Vos avantages</h4>
                    <li>Commandez quand vous voulez</li>
                    <li>Payez en ligne ou en espèces</li>
                </div>



            </div>
            </div>


        <footer>
            <img src="takeaway.png" alt="">
            <h1>Takeaway</h1>
            <p>Nous serons toujours là pour répondre à vos besoin et n'hésitez pas à nous contacter. <br>
                    All right reserved 2026</p>
        </footer>



    
    </body>
</html>