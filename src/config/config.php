<?php

/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/
putenv("NLS_LANG=.AL32UTF8");
header('Content-Type: text/html; charset=UTF-8');
include_once('functions.php');
require_once 'functions.php';
/*$perfil = perf();*/
$us = userman();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Unimed | Config - Alterar Ramal e Setor</title>
  <link rel="icon" href="../../img/favicon.png" type="image/x-icon">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="/js/script.js"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

  <header class="bg-green-600 text-white py-2 shadow-md">
    <div class="flex items-center justify-between w-full px-4">
      <a href="../../index.html" class="flex items-center space-x-2">
        <img src="../../img/logocoop.png" alt="Logo" class="h-10">
      </a>

      <div class="relative">
        <button class="flex items-center space-x-2 text-white focus:outline-none">
          <img src="../../img/man.png" alt="ícone de usuário" class="rounded-full h-10 w-10 object-cover">
          <span class="hidden sm:inline">Nome do Usuário</span>
        </button>
        <div class="absolute right-0 hidden mt-2 w-48 bg-white text-black rounded-lg shadow-lg z-50" id="user-menu">
          <a href="#" class="block px-4 py-2 text-sm hover:bg-gray-100">Trocar senha</a>
          <a href="../../index.php" class="block px-4 py-2 text-sm hover:bg-gray-100">Sair</a>
        </div>
      </div>
    </div>
  </header>

  <!-- Dashboard -->
  <div class="flex flex-1">

    <nav class="bg-green-700 text-white w-64 flex-shrink-0">
      <ul class="space-y-2 p-4">
        <li class="flex font-medium text-lg"> <img src="../../img/phone.png" class="h-10"> > Configurações</li>
        <li><a href="pass.php" class="block px-4 py-2 rounded hover:bg-green-600">Alterar Senha</a></li>
        <li><a href="cad.php" class="block px-4 py-2 rounded hover:bg-green-600">Cadastrar</a></li>
        <li><a href="config.php" class="block px-4 py-2 rounded hover:bg-green-600">Configurações</a></li>
      </ul>
    </nav>

    <main class="flex-1 p-6">
      <div class="container mx-auto px-1 flex justify-between items-center mt-[-10px]">
        <h2 class="flex text-xl font-bold text-gray-700 mb-0 gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
          </svg>
          Alterar Ramal e Setor do Usuário
        </h2>
      </div>
      <br>

      <!-- Formul�rio de Busca de Usu�rio -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-2xl font-semibold text-gray-700 mb-4">Buscar Usuário</h3>
        <form id="search-form" action="buscar_usuario.php" method="POST">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <!-- N�mero de Registro ou Nome -->
            <div>
              <label for="busca" class="block text-sm font-medium text-gray-600">Buscar por Nome ou Registro</label>
              <input type="text" id="busca" name="busca" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" placeholder="Nome ou Registro" required>
            </div>

          </div>

          <div class="mt-4 flex justify-end">
            <button type="submit" class="bg-green-600 text-white py-2 px-6 rounded-md hover:bg-green-500">Buscar</button>
          </div>
        </form>
      </div>

      <!-- Resultados da Busca -->
      <div id="search-results" class="mt-8 hidden">
        <div class="bg-white p-6 rounded-lg shadow-md">
          <h3 class="text-2xl font-semibold text-gray-700 mb-4">Resultado da Busca</h3>
          <form action="alterar_ramal.php" method="POST">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
              <!-- Nome do Usu�rio -->
              <div>
                <label for="nome" class="block text-sm font-medium text-gray-600">Nome</label>
                <input type="text" id="nome" name="nome" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" readonly>
              </div>

              <!-- Setor -->
              <div>
                <label for="setor" class="block text-sm font-medium text-gray-600">Setor</label>
                <select id="setor" name="setor" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
                  <option value="1">Sede</option>
                  <option value="2">Hospital</option>
                  <option value="3">Clínica</option>
                  <option value="4">Unimed</option>
                  <option value="5">Cooperado</option>
                  <option value="6">Diversos</option>
                </select>
              </div>

              <!-- Ramal -->
              <div>
                <label for="ramal" class="block text-sm font-medium text-gray-600">Ramal</label>
                <input type="text" id="ramal" name="ramal" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
              </div>

            </div>

            <div class="mt-4 flex justify-end">
              <button type="submit" class="bg-green-600 text-white py-2 px-6 rounded-md hover:bg-green-500">Salvar Alterações</button>
            </div>
          </form>
        </div>
      </div>

    </main>
  </div>

  <script>
    document.querySelector('#search-form').addEventListener('submit', function (e) {
      e.preventDefault();
      
      const busca = document.querySelector('#busca').value;
      
      if (busca) {
        document.querySelector('#search-results').classList.remove('hidden');
        
        // Preenche os campos com dados simulados
        document.querySelector('#nome').value = 'João da Silva';  
        document.querySelector('#setor').value = '3';  
        document.querySelector('#ramal').value = '1234'; 
      }
    });
  </script>

</body>

</html>
