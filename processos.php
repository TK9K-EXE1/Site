<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST["nome"]);
    $email = htmlspecialchars($_POST["email"]);
    $mensagem = htmlspecialchars($_POST["mensagem"]);

    echo "<h1>Obrigado, $nome!</h1>";
    echo "<p>Recebemos sua mensagem:</p>";
    echo "<blockquote>$mensagem</blockquote>";
    echo "<p>Responderemos em breve no e-mail: <strong>$email</strong></p>";
} else {
    echo "<p>Formulário inválido.</p>";
}
?>
