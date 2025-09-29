<?php
session_start();
putenv("NLS_LANG=.AL32UTF8");
header('Content-Type: text/html; charset=UTF-8');
include_once('../src/config/functions.php');

$mensagem_erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enviar'])) {
    $login = trim($_POST['login']);
    $senha = trim($_POST['senha']);
    
    if (!empty($login) && !empty($senha)) {
        // Autenticar usuário - agora a função retorna os dados ou false
        $usuario = autenticausuario($login, $senha, "1");
        
        if ($usuario && $usuario != "erro") {
            // Login bem-sucedido
            $_SESSION['usuario_logado'] = true;
            $_SESSION['usuario_id'] = $usuario['CDFUNCIONARIO'];
            $_SESSION['usuario_nome'] = $usuario['PRIMEIRO_NOME'];
            $_SESSION['usuario_grupo'] = $usuario['CDGRUPO'];
            
            // Registrar histórico de login
            $nrip = $_SERVER['REMOTE_ADDR'];
            historico($login, $senha, $nrip, 'S', "1");
            
            // Redirecionar para Home.php na pasta src/routes/
            header('Location: ../src/routes/Home.php');
            exit;
        } else if ($usuario === "erro") {
            $mensagem_erro = 'Erro de conexão com o banco de dados';
            error_log("Erro na conexão com o banco");
        } else {
            $mensagem_erro = 'Usuário ou senha inválidos';
            error_log("Tentativa de login falhou: Usuário: $login");
            
            // Registrar tentativa falha
            $nrip = $_SERVER['REMOTE_ADDR'];
            historico($login, $senha, $nrip, 'N', "1");
        }
    } else {
        $mensagem_erro = 'Por favor, preencha todos os campos';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Unimed | Tech - Agenda</title>
  <script src="https://cdn.tailwindcss.com/3.4.0"></script>
  <link rel="icon" href="../img/favicon.png" type="image/x-icon" />
  <style>
    body { background-color: #6abd45; }
    .custom-input {
      border-bottom: 2px solid #38a169;
      border-right: 2px solid #38a169;
      border-radius: 0 0 30px 0;
    }
    .error-message {
      color: #e53e3e;
      font-size: 0.875rem;
      margin-top: 0.5rem;
      text-align: center;
      background-color: #fed7d7;
      padding: 0.5rem;
      border-radius: 0.25rem;
      border: 1px solid #feb2b2;
    }
  </style>
</head>

<body class="min-h-screen flex flex-col bg-[#6abd45]">
  <main class="flex-grow flex items-center justify-center p-4">
    <div class="w-full max-w-[20rem] bg-white rounded-3xl shadow-lg border-4 border-gray-300 overflow-hidden relative">
      <div class="absolute -top-5 left-1/2 transform -translate-x-1/2 w-10 h-10 bg-green-600 rotate-45"></div>
      <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 w-20 h-20 bg-green-500 z-[-1]"></div>

      <div class="bg-green-600 p-3 relative">
        <div class="flex justify-start mb-2">
          <img src="../img/detail.png" alt="Detalhe" class="w-8" />
        </div>
        <div class="flex justify-center">
          <img src="../img/uni.png" alt="Logo Unimed" class="w-24" />
        </div>
        <div class="w-16 h-16 mx-auto mt-4 bg-green-700 border-2 border-green-300 rounded-full flex items-center justify-center">
          <img src="../img/user.png" alt="Usuário" class="w-8 h-8 filter invert" />
        </div>
      </div>

      <div class="bg-white p-4">
        <form method="POST" action="" class="flex flex-col gap-4 text-sm">
          <?php if (!empty($mensagem_erro)): ?>
            <div class="error-message">
              <?php echo htmlspecialchars($mensagem_erro); ?>
            </div>
          <?php endif; ?>
          
          <div class="flex items-center gap-2">
            <label for="inputEmail" class="text-gray-700 whitespace-nowrap text-sm">Usuário</label>
            <input type="text" id="inputEmail" name="login" autocomplete="username"
              class="flex-grow p-2 custom-input focus:outline-none text-xs" placeholder="Digite seu usuário" required autofocus>
          </div>

          <div class="flex items-center gap-2">
            <label for="inputPassword" class="text-gray-700 whitespace-nowrap text-sm">Senha</label>
            <input type="password" id="inputPassword" name="senha" autocomplete="current-password"
              class="flex-grow p-2 custom-input focus:outline-none text-xs" placeholder="Digite sua senha" required>
          </div>

          <button type="submit" name="enviar"
            class="w-3/4 mx-auto bg-green-600 text-white font-semibold py-2 rounded-3xl hover:bg-green-700 focus:ring-2 focus:ring-green-500 text-sm">
            Acessar
          </button>
        </form>

        <div class="mt-3 text-center">
          <a href="http://192.168.30.234/glpi/index.php?redirect=%2Ffront%2Fcentral.php&error=3"
            class="text-xs text-green-600 hover:underline">
            Esqueceu a senha?
          </a>
        </div>
      </div>
    </div>
  </main>

  <footer class="text-white text-sm py-3 text-center">
    <p>&copy; 2025 Tecnologia da Informação Unimed - Pindamonhangaba |
      <a href="#" class="hover:underline">Política de Privacidade</a>
    </p>
  </footer>
</body>
</html>