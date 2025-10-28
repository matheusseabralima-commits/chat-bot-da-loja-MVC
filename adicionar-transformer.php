<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Adicionar Transformer</title>
    <link rel="stylesheet" href="./css/reset.css">
    <link rel="stylesheet" href="./css/estilos.css">
    <link rel="stylesheet" href="./css/estilos-form.css">
    <link rel="stylesheet" href="./css/flexbox.css">
    
    <link rel="stylesheet" href="./css/chat-widget.css">
</head>
<body>
    <header>
        <nav class="cabecalho">
            <a class="logo" href="./index.php"></a>
            <h1>Adicionar Transformer</h1>
        </nav>
    </header>
    <main class="container">
        <form class="container__formulario" action="novo-transformer.php" method="post" enctype="multipart/form-data">
            <h2 class="formulario__titulo">Adicionar novo Transformer!</h2>
            <div class="formulario__campo">
                <label class="campo__etiqueta" for="name">Nome</label>
                <input name="name" class="campo__escrita" required placeholder="Ex: Optimus Prime" />
            </div>
            <div class="formulario__campo">
                <label class="campo__etiqueta">Facção</label>
                <input type="radio" name="faction" value="Autobot" checked> Autobot
                <input type="radio" name="faction" value="Decepticon"> Decepticon
            </div>
            <div class="formulario__campo">
                <label class="campo__etiqueta" for="series">Série</label>
                <input name="series" class="campo__escrita" required placeholder="Ex: G1, Beast Wars, etc." />
            </div>
            <div class="formulario__campo">
                <label class="campo__etiqueta" for="image">Foto</label>
                <input type="file" name="image" accept="image/*" required />
            </div>
            <input class="formulario__botao" type="submit" value="Adicionar" />
        </form>
    </main>

    <div class="chat-bubble" id="chat-bubble">
        &#128172; 
    </div>

    <div class="chat-widget-container" id="chat-widget">
        <iframe src="chat-widget.php"></iframe>
    </div>

    <script src="./js/chat-widget.js"></script>

    </body>
</html>