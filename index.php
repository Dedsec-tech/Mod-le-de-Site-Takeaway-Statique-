
<!DOCTYPE html>
<head>
    <title>Login</title>
    <style>

body{
    margin: 0;
    font-family: verdana;
    background-color: black;
}
.login-container {
  background-color: #202020;
  color: #fff;
  width: 350px;
  margin: 80px auto;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 0 15px rgba(0,0,0,0.5);
  text-align: center;
}

.login-container h1 {
  color: orange;
  margin-bottom: 20px;
  font-size: 24px;
}

.login-container img{
    width: 150px;
    margin-bottom: 20px;
}

.input-group {
  display: flex;
  align-items: center;
  margin-bottom: 15px;
  background: #333;
  border-radius: 5px;
  padding: 5px 10px;
}

.input-group label {
  color: orange;
  margin-right: 10px;
  font-size: 18px;
}

.input-group input {
  flex: 1;
  padding: 8px;
  border: none;
  background: transparent;
  color: #fff;
  font-size: 16px;
}

.input-group input::placeholder {
  color: #aaa;
}

button {
  width: 100%;
  padding: 10px;
  background-color: orange;
  color: #fff;
  border: none;
  border-radius: 5px;
  font-size: 16px;
  cursor: pointer;
}

button i {
  margin-right: 6px;
}

button:hover {
  background-color: #e65c00;
}
</style>
 <script src="https://kit.fontawesome.com/5c28d4d2ff.js" crossorigin="anonymous"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<html>
    <body>
        <div class="login-container">
          <h1>LOGIN</h1>
              <img src="takeaway.png" alt="">
                  <form method="POST" action="">
                    <div class="input-group">
                       <label for="username"><i class="fa-solid fa-user"></i></label>
                        <input type="text" id="username" name="username" placeholder="Nom d'utilisateur">
                    </div>

                    <div class="input-group">
                      <label for="password"><i class="fa-solid fa-lock"></i></label>
                        <input type="password" id="password" name="password" placeholder="Mot de passe">
                    </div>

                        <button type="submit"><i class="fa-solid fa-sign-in-alt"></i> Se connecter</button>
                    </form>

             <?php
                // Dictionnaire utilisateur => mot de passe
                $users = [
                    "Divin" => "2026",
                    "Admin" => "adminpass"
                ];

                if ($_SERVER["REQUEST_METHOD"] === "POST") 
                {
                    $username = $_POST['username'] ?? '';
                    $password = $_POST['password'] ?? '';

                    if (isset($users[$username]) && $users[$username] === $password) 
                    {
                        // Succès
                        echo "<script>
                        Swal.fire({
                             icon: 'success',
                             title: 'Connexion réussie',
                             text: 'Bienvenue, $username',
                             showConfirmButton: false,
                             timer: 2000
                         }).then(() => {
                            window.location.href = 'take.php';
                        });
                    </script>";
                    } else {
                        // Échec
                        echo "<script>
                        Swal.fire({
                             icon: 'error',
                             title: 'Connexion échouée',
                             text: 'Nom d'utilisateur ou mot de passe incorrect',
                             showConfirmButton: false,
                            timer: 2000

                            }).then(() => {
                                window.location.href = 'index.php';
                             });
                              </script>";

                    }       
                }
            ?>

        </div>

    </body>
</html>