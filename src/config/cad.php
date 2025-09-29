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
  <title>Unimed Agenda | Cadastro</title>
  <link rel="icon" href="../../img/favicon.png" type="image/x-icon">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="/js/script.js"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

  <header class="bg-green-600 text-white py-2 shadow-md">
    <div class="flex items-center justify-between w-full px-4">
      <a href="../../index.php" class="flex items-center space-x-2">
        <img src="../../img/logocoop.png" alt="Logo" class="h-10">
      </a>

      <div class="relative">
        <button class="flex items-center space-x-2 text-white focus:outline-none">
          <img src="../../img/man.png" alt="icone de usuário" class="rounded-full h-10 w-10 object-cover">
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
       <li><a href="perfil.php" class="block px-4 py-2 rounded hover:bg-green-600">Perfil</a></li>
        <li><a href="pass.php" class="block px-4 py-2 rounded hover:bg-green-600">Atualizar Cadastro</a></li>
        <li><a href="cad.php" class="block px-4 py-2 rounded hover:bg-green-600">Cadastrar</a></li>
        <li><a href="config.php" class="block px-4 py-2 rounded hover:bg-green-600">Configurações</a></li>
      </ul>
    </nav>

    <main class="flex-1 p-6">
      <div class="container mx-auto px-1 flex justify-between items-center mt-[-10px]">
        <h2 class="flex text-xl font-bold text-gray-700 mb-0 gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
          </svg>

          Cadastro na Agenda
        </h2>
      </div>
      <br>

      <!-- Formul�rio de Atualiza��o de Telefones -->
      <div class="bg-white p-3 rounded-lg shadow-md">
        <form action="atualizar_telefones.php" method="POST">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

            <!-- Nome e Sobrenome -->
            <div>
              <label for="nome" class="block text-sm font-medium text-gray-600">Nome</label>
              <input type="text" id="nome" name="nome" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" requigray>
            </div>

            <div>
              <label for="sobrenome" class="block text-sm font-medium text-gray-600">Sobrenome</label>
              <input type="text" id="sobrenome" name="sobrenome" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" requigray>
            </div>

            <!-- Setor -->
            <div>
              <label for="area" class="block text-sm font-medium text-gray-600">Setor</label>
              <select id="area" name="area" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" requigray>
                <option value="1">Sede</option>
                <option value="2">Hospital</option>
                <option value="3">Telefones Diversos</option>
                <option value="4">Clínica</option>
                <option value="5">Unimeds</option>
                <option value="6">Cooperado</option>
                <option value="8">Ramais Diversos</option>
                <option value="9">Outros Médicos</option>
              </select>
            </div>

            <!-- Tipo -->
            <div>
              <label for="area" class="block text-sm font-medium text-gray-600">Tipo</label>
              <select id="area" name="area" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" requigray>
                <option value="1">Médico</option>
                <option value="2">Funcionário</option>
                <option value="3">Tecnologia</option>
              </select>
            </div>

            <div class="flex items-center space-x-8">
              <label class="group flex items-center cursor-pointer">
                <input type="checkbox" id="isMedico" class="hidden peer" />
                <span class="relative mt-5 w-8 h-8 flex justify-center items-center bg-gray-100 border-2 border-gray-400 rounded-md shadow-md transition-all duration-500 peer-checked:border-green-500 peer-checked:bg-green-500 peer-hover:scale-105">
                  <span class="absolute inset-0 bg-gradient-to-br from-white/30 to-white/10 opacity-0 peer-checked:opacity-100 rounded-md transition-all duration-500 peer-checked:animate-pulse"></span>
                  <svg fill="currentColor" viewBox="0 0 20 20" class="hidden w-5 h-5 text-white peer-checked:block transition-transform duration-500 transform scale-50 peer-checked:scale-100" xmlns="http://www.w3.org/2000/svg">
                    <path clip-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z" fill-rule="evenodd"></path>
                  </svg>
                </span>

                <span class="ml-4 mt-5 text-gray-700 font-medium">
                  Médico?
                </span>
              </label>
              <div class="w-full">
                <label for="crm" class="block text-sm font-medium text-gray-600">CRM</label>
                <input type="text" id="crm" name="crm" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" disabled>
              </div>
            </div>

            <script>
              const isMedicoCheckbox = document.getElementById('isMedico');
              const crmInput = document.getElementById('crm');

              isMedicoCheckbox.addEventListener('change', () => {
                if (isMedicoCheckbox.checked) {
                  crmInput.disabled = false;
                  crmInput.setAttribute('required', 'true');
                } else {
                  crmInput.disabled = true;
                  crmInput.removeAttribute('required');
                }
              });
            </script>


            <!-- Telefones -->
            <div>
              <label for="tel1" class="block text-sm font-medium text-gray-600">Telefone 1</label>
              <input type="text" id="tel1" name="tel1" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" requigray>
            </div>

            <div>
              <label for="tel2" class="block text-sm font-medium text-gray-600">Telefone 2</label>
              <input type="text" id="tel2" name="tel2" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
            </div>

            <div>
              <label for="tel3" class="block text-sm font-medium text-gray-600">Telefone Corporativo</label>
              <input type="text" id="tel3" name="tel3" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
            </div>

            <div>
              <label for="tel4" class="block text-sm font-medium text-gray-600">Ramal 1</label>
              <input type="text" id="tel4" name="tel4" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
            </div>

            <div>
              <label for="tel5" class="block text-sm font-medium text-gray-600">Ramal 2</label>
              <input type="text" id="tel5" name="tel5" class="mt-1 block w-full p-2 border border-gray-300 rounded-md">
            </div>

            <div class="mt-5 px-72">
              <button type="button" onclick="gerarSenha()" class="bg-emerald-500 font-medium text-white py-2 px-4 rounded">Gerar Senha</button>
            </div>

            <div>
              <label for="senha" class="block text-sm font-medium text-gray-600">Senha</label>
              <input type="text" id="senha" name="senha" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" readonly>
            </div>


            <script>
              function gerarSenha() {
                const prefixo = "Uni";
                const numeros = Math.floor(100 + Math.random() * 900);
                const caracteresEspeciais = ['@', '#', '$', '%', '&', '*', '!', '?'];
                const caracterAleatorio = caracteresEspeciais[Math.floor(Math.random() * caracteresEspeciais.length)];
                const senhaGerada = prefixo + numeros + caracterAleatorio;
                document.getElementById("senha").value = senhaGerada;
              }
            </script>




            <div class="col-span-2">
              <label for="observacao" class="block text-sm font-medium text-gray-600">Observação</label>
              <textarea id="observacao" name="observacao" class="mt-1 block w-full p-2 border border-gray-300 rounded-md" rows="4"></textarea>
            </div>

            <!-- Campos ocultos -->
            <input type="hidden" name="nrregistro" value="123456">
            <input type="hidden" name="login" value="usuario_logado">

          </div>

          <div class="mt-4 flex justify-end">
            <button type="submit" class="bg-green-600 text-white py-2 px-6 rounded-md hover:bg-green-500">Cadastrar</button>
          </div>
        </form>
      </div>

    </main>
  </div>

</body>

</html>