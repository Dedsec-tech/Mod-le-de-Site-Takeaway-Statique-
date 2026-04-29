



<!DOCTYPE <html>
<head>
    <title>Mes commandes Takeaway</title>
    <style>
            body{
                margin: 0;
                font-family: verdana;
                background-color: black;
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

            .formu h1{
                font-size: 30px;
                color: orange;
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
    <div class="formu">
        <h1>Mes commandes</h1>

    </div>


    </body>
</html>
