<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página inicial</title>
</head>
<style>
    *{
        font-family: arial;
    }
    h1{
        display: flex;
        justify-content: center;
        align-items: center;
        color:black
    }
    h2{
        color: #0000009e;
        font-size: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    a{
        display: flex;
        justify-content: center;
        align-items: center;
        text-decoration: none;
        border: none;
        background-color: #cfcfcf;
        padding: 10px;
        height: auto;
        width: 60px;
        margin-left: 720px;
        color:black;
        border-radius: 5px;
        font-weight: bold;
        transition: 0.4s ease-in-out;
    }
    a:hover{
        color: #cfcfcf;
        background-color: #7f49b4;
		transform: scale(1.02);
    }
    a:active{
        transform: scale(0.94);
    }
    body{
        color: #cfcfcf;
		font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

</style>
<body>
    <!-- Editamos esse arquivo e colocamos um link que leva a página do usuário -->
    <h1>Bem-vindo!</h1>

    <h2>apenas tem o usuário.</h2><br><br>
    <a href="/usuario">Usuário</a>
</body>
</html>