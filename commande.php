<?php
?>

<!DOCTYPE html>
<head>
    <title>Commander takeaway</title>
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


            .menu1{
                background-color: grey;
                margin-top: -15px;
                height: 500px;
            }

            .menu1 h1{
                font-size: 30px;
                text-align: center;
                color: orange;
            }

            .boudin{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 200px;
                border-radius: 15px;
            }

            .boudin img{
                height: 230px;
                width: 250px;
                border-radius: 15px;

            }

            .boudin p{
                color: white;
                text-align: center;
            }

            .boudin button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .boud{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 500px;
                border-radius: 15px;
                margin-top: -400px;
            }

            .boud img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .boud p{
                color: white;
                text-align: center;
            }

            .boud button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .boeuf{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 800px;
                border-radius: 15px;
                margin-top: -400px;
            }

            .boeuf img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .boeuf p{
                color: white;
                text-align: center;
            }

            .boeuf button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .saucisse{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 1100px;
                border-radius: 15px;
                margin-top: -400px;
            }

            .saucisse img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .saucisse p{
                color: white;
                text-align: center;
            }

            .saucisse button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .menu2{
                background-color: #151515;
                margin-top: -15px;
                height: 500px;
            }

            .menu2 h2{
                font-size: 30px;
                text-align: center;
                color: orange;
            }

            .sam{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 200px;
                border-radius: 15px;
            }
            .sam img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .sam p{
                color: white;
                text-align: center;
            }

            .sam button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .sam1{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 500px;
                border-radius: 15px;
                margin-top: -400px;
            }

            .sam1 img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .sam1 p{
                color: white;
                text-align: center;
            }

            .sam1 button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .sam2{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 800px;
                border-radius: 15px;
                margin-top: -400px;
            }

            .sam2 img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .sam2 p{
                color: white;
                text-align: center;
            }

            .sam2 button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .sam3{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 1100px;
                border-radius: 15px;
                margin-top: -400px;
            }

            .sam3 img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .sam3 p{
                color: white;
                text-align: center;
            }

            .sam3 button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .menu3{
                background-color: #271c1c;
                margin-top: -15px;
                height: 500px;
            }

            .menu3 h3{
                font-size: 30px;
                text-align: center;
                color: orange;
            }

            .cha{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 200px;
                border-radius: 15px;
            }

            .cha img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .cha p{
                color: white;
                text-align: center;
            }

            .cha button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .cha1{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 500px;
                border-radius: 15px;
                margin-top: -400px;
            }

            .cha1 img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .cha1 p{
                color: white;
                text-align: center;
            }

            .cha1 button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .cha2{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 800px;
                border-radius: 15px;
                margin-top: -400px;
            }

            .cha2 img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .cha2 p{
                color: white;
                text-align: center;
            }

            .cha2 button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
            }

            .cha3{
                background-color: black;
                height: 400px;
                width: 250px;
                margin-left: 1100px;
                border-radius: 15px;
                margin-top: -400px;
            }

            .cha3 img{
                height: 230px;
                width: 250px;
                border-radius: 15px;
            }

            .cha3 p{
                color: white;
                text-align: center;
            }

            .cha3 button{
                border-radius: 8px;
                display: flex;
                align-items: center;
                margin-left: 80px;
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
                <li><a href="take.php"><i class="fa-solid fa-house"></i> Decouvrer Takeaway</a></li>
                <li><a href="commande.php"><i class="fa-solid fa-shopping-cart"></i> Passer vos commandes</a></li>
                <li><a href="livreur.php"><i class="fa-solid fa-motorcycle"></i> Rejoignez nos livreurs</a></li>
                <li><a href="mescommandes.php"><i class="fa-solid fa-list"></i> Mes commandes</a></li>
                <li><a href="logout.php"><i class="fa-solid fa-sign-out-alt"></i> Se déconnecter</a></li>
            </ul>
        </nav>

        <div class="menu1">
            <h1>Categorie des Saucisse</h1>
            <div class="boudin">
                <img src="boud.jpg" alt="">
                <p>Saucisse de boeuf <br>  5$</p>
                <button>Commander</button>
            </div>

            <div class="boud">
                <img src="boudin.jpg" alt="">
                <p>Saucisse <br>  6$</p>
                <button>Commander</button>
            </div>

            <div class="boeuf">
                <img src="boeuf.jpg" alt="">
                  <p>Saucisse <br>  7$</p>
                <button>Commander</button>
            </div>

            <div class="saucisse">
                <img src="saucisse.jpg" alt="">
                <p>Saucisse <br>  8$</p>
                <button>Commander</button>
            </div>

        </div>

        <div class="menu2">
            <h2>Categorie des Samoussa</h2>
            <div class="sam">
                <img src="samou.jpg" alt="">
                <p>Samoussa <br> 3$</p>
                <button>Commander</button>
            </div>

            <div class="sam1">
                <img src="samm.jpg" alt="">
                <p>Samoussa <br> 4$</p>
                <button>Commander</button>
            </div>

            <div class="sam2">
                <img src="samouss.jpg" alt="">
                <p>Samoussa <br> 5$</p>
                <button>Commander</button>
            </div>

            <div class="sam3">
                <img src="sam.jpg" alt="">
                <p>Samoussa <br> 6$</p>
                <button>Commander</button>
            </div>
        </div>

        <div class="menu3">
            <h3>Categorie des Chawarma</h3>
            <div class="cha">
                <img src="chawa.jpg" alt="">
                <p>Chawarma <br>8$</p>
                <button>Commander</button>
            </div>

            <div class="cha1">
                <img src="cha.jpg" alt="">
                <p>Chawarma <br>9$</p>
                <button>Commander</button>
            </div>

            <div class="cha2">
                <img src="chawarma.jpg" alt="">
                <p>Chawarma <br>10$</p>
                <button>Commander</button>
            </div>

            <div class="cha3">
                <img src="chawarma.jpg" alt="">
                <p>Chawarma <br>10$</p>
                <button>Commander</button>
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
