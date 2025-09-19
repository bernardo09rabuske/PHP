<?php

echo '<pre>';
print_r($_GET);
print_r($_Post);
echo '</pre>';

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo de formulário</title>
</head>
<body>
    <h1>Exemplo de Formulário</h1>
    
    <form action="form.php" method="post">
        <label for="login">Login</label>
        <input type="text" name="login">
        <br>
        <label for="password">Senha</label>
        <input type="password" name="senha">
        <br>
        <button type="submit">Acessar</button>
    </form>
    <a href="index.php?login=teste&senha=1234">Clique aqui</a>
</body>
</html>

