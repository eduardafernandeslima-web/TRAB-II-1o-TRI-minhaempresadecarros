<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carros AutoPadrão</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background-color:#708090;
            color: #333;
            padding-bottom: 50px;
        }

        header {
            background-color: #333;
            padding: 10px 0;
            text-align: center;
        }

        header nav ul {
            list-style: none;
            padding: 0;
        }

        header nav ul li {
            display: inline;
            margin: 0 15px;
        }

        header nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 18px;
        }
        section {
            padding: 20px;
            margin: 20px 0;
        }
        #intro {
            text-align: center;
        }

        #intro h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }

        #intro p {
            font-size: 20px;
            margin-bottom: 20px;
        }

        #intro img {
            width: 100%;
            height: auto;
            max-width: 1200px;
        }
        #produtos {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            margin: 20px;
        }

        .carro {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 15px;
            padding: 15px;
            width: 30%;
            text-align: center;
        }

        .carro img {
            width: 100%;
            height: auto;
        }

        .carro h3 {
            margin-top: 15px;
        }

        .carro p {
            font-size: 18px;
            font-weight: bold;
        }
        footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
        form {
            margin-top: 20px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 18px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 16px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px 20px;
            font-size: 18px;
            background-color: #333;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background-color: #855;
        }

        .form-container {
            margin-bottom: 30px;
        }
    </style>
</head> #f4f4f4
<body>
    <header>
        <nav>
            <ul>
                <li><a href="#intro">Início</a></li>
                <li><a href="#produtos">Produtos</a></li>
                <li><a href="#contato">Contato</a></li>
                <li><a href="#login-cadastro">Cadastro / Login</a></li>
            </ul>
        </nav>
    </header>
    <section id="intro">
        <h1>Bem-vindo à Carros AutoPadrão</h1>
        <p>Os melhores carros para você, com qualidade e confiança!</p>
    </section>
    <section id="produtos">
        <h2>Carros Disponíveis</h2>
        <div class="carro">
            <img src="img1.jpg" alt="Carro Modelo A">
            <h3>Modelo A</h3>
            <p>R$ 1000.000,00</p>
        </div>
        <div class="carro">
            <img src="img2.jpg" alt="Carro Modelo B">
            <h3>Modelo B</h3>
            <p>R$ 7000.000,00</p>
        </div>
        <div class="carro">
            <img src="img3.webp" alt="Carro Modelo C">
            <h3>Modelo C</h3>
            <p>R$ 905.000,00</p>
        </div>
    </section>
    <section id="contato">
        <h2>Entre em Contato Conosco</h2>
        <form action="#">
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="mensagem">Mensagem:</label>
            <textarea id="mensagem" name="mensagem" required></textarea>

            <button type="submit">Enviar</button>
        </form>
    </section>
    <section id="login-cadastro">
        <h2>Cadastro e Login</h2>

        <div class="form-container">
            <h3>Cadastro</h3>
            <form action="#">
                <label for="nome-cadastro">Nome:</label>
                <input type="text" id="nome-cadastro" name="nome-cadastro" required>

                <label for="email-cadastro">Email:</label>
                <input type="email" id="email-cadastro" name="email-cadastro" required>

                <label for="senha-cadastro">Senha:</label>
                <input type="password" id="senha-cadastro" name="senha-cadastro" required>

                <button type="submit">Cadastrar</button>
            </form>
        </div>

        <div class="form-container">
            <h3>Login</h3>
            <form action="#">
                <label for="email-login">Email:</label>
                <input type="email" id="email-login" name="email-login" required>

                <label for="senha-login">Senha:</label>
                <input type="password" id="senha-login" name="senha-login" required>

                <button type="submit">Login</button>
            </form>
        </div>
    </section>
    <footer>
        <p>&copy; 2026 Carros AutoPadrão - Todos os direitos reservados</p>
    </footer>

</body>
</html>