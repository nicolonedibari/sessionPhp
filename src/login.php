<?php
session_start(); // Avvia una sessione per l'autenticazione

// Connessione al database
$servername = 'db';
$username   = 'myuser';
$password   = 'mypassword';
$database   = 'myapp_db-session';

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connessione fallita: " . $conn->connect_error);
}

// Verifica se il form è stato inviato
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ottieni i dati inviati dal form
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Query SQL per verificare se l'utente esiste nel database
    $query = "SELECT id, password FROM users WHERE email = '$email'";
    
    // Esegui la query
    $result = $conn->query($query);

    // Se l'utente esiste, controlla la password
    if ($result->num_rows > 0) {
        // Usa fetch_array per ottenere la riga come array
        $row = $result->fetch_array(MYSQLI_BOTH);  // MYSQLI_BOTH restituisce sia un array numerico che associativo
        
        $user_id = $row[0];           // L'id dell'utente, accessibile anche tramite indice numerico (0)
        $stored_password = $row[1];   // La password, accessibile anche tramite indice numerico (1)

        // Confronta la password in chiaro inserita con quella memorizzata nel database
        if ($pass === $stored_password) {
            // Autenticazione riuscita
            $_SESSION['user_id'] = $user_id; // Salva l'id utente nella sessione
            header("Location: private.php"); // Redirect alla pagina privata
            // Non è necessario usare exit() qui
        } else {
            $error = "Password errata.";
        }
    } else {
        $error = "Email non trovata.";
    }

    $result->free();  // Libera il risultato della query
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php
    // Se c'è un errore, mostra il messaggio
    if (isset($error)) {
        echo "<p style='color:red;'>$error</p>";
    }
    ?>
    <form action="login.php" method="POST">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br><br>

        <input type="submit" value="Accedi">
    </form>
</body>
</html>
