<?php
session_start();

session_start();
// CONFIG BDD local 
//$servername = "localhost";
//$username   = "root";
//$password   = "";
//$dbname     = "eco_users";


$servername = "sql102.infinityfree.com";
$username   = "if0_42434564";
$password   = "GtVuN4wP6naB";
$dbname     = "if0_42434564_eco_users";

// CONNEXION 
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erreur BDD: ' . $conn->connect_error]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, nom, prenom, mot_de_passe , numero,  createdAt FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['prenom'] = $user['prenom'];
            $_SESSION['email'] = $email;
            $_SESSION['numero'] = $user['numero'];
            $_SESSION['createdAt'] = $user['date'];

               echo  '

        <div class="parent">
            <svg viewBox="25 25 50 50">
            <circle r="20" cy="50" cx="50"></circle>
            </svg>

        </div>
       
       '; 
        } else {
            echo "Mot de passe incorrect";
        }
    } else {
        echo "Email introuvable";
    }
}
?>

  <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Document</title>
                <link rel="stylesheet" href="../src/play.css">
                     <style>
.parent{
    display: flex; 
    justify-content: center;
    align-items: center;
    height: 100vh;
}

svg {
 width: 3.25em;
 transform-origin: center;
 animation: rotate4 2s linear infinite;
}

circle {
 fill: none;
 stroke: hsl(133, 83%, 43%);
 stroke-width: 4;
 stroke-dasharray: 1, 200;
 stroke-dashoffset: 0;
 stroke-linecap: round;
 animation: dash4 1.5s ease-in-out infinite;
}

@keyframes rotate4 {
 100% {
  transform: rotate(360deg);
 }
}

@keyframes dash4 {
 0% {
  stroke-dasharray: 1, 200;
  stroke-dashoffset: 0;
 }

 50% {
  stroke-dasharray: 90, 200;
  stroke-dashoffset: -35px;
 }

 100% {
  stroke-dashoffset: -125px;
 }
}

    </style>

            </head>
            <body>
                        <script>
                            setTimeout(() => {
                                window.location.href = "../pages/dashboard.html";
                            }, 5000); 
                        </script>
            </body>
            </html>
       
