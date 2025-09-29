<?php
require_once 'check_session.php';

echo '<pre>';
print_r($_SESSION);
echo '</pre>';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

putenv("NLS_LANG=.AL32UTF8");
header('Content-Type: text/html; charset=UTF-8');
include_once('../config/functions.php');





?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Unimed | Agenda</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="/js/script.js"></script>
  <link rel="icon" href="../../img/favicon.png" type="image/x-icon">
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

  <header class="bg-green-600 text-white py-2 shadow-md">
    <div class="flex items-center justify-between w-full px-4">

      <a href="Home.php" class="flex items-center space-x-2">
        <img src="../../img/logocoop.png" alt="Logo" class="h-10">
      </a>

      <div class="relative">
        <button class="flex items-center space-x-2 text-white focus:outline-none">
          <img src="../../img/man.png" alt="icone de usuário" class="rounded-full h-10 w-10 object-cover">
          <span class="hidden sm:inline"> X </span>
        </button>

        <div class="absolute right-0 hidden mt-2 w-64 bg-white text-gray-800 rounded-lg shadow-lg z-50" id="user-menu">
          <div class="px-4 py-2 border-b font-semibold text-sm">Informações</div>
          <div class="px-4 py-2 text-sm"><strong>Usuário: </strong>  x </div>
          <div class="px-4 py-2 text-sm"><strong>Nome: </strong> x </div>
          <div class="px-4 py-2 text-sm"><strong>Grupo: </strong> x </div>
          <div class="border-t my-1"></div>
          <div class="px-4 py-2 border-b font-semibold text-sm">Opções</div>
          <a href="atu_senha.php" class="block px-4 py-2 text-sm hover:bg-gray-100">Alterar senha</a>
          <a href="logout.php" class="block px-4 py-2 text-sm hover:bg-gray-100">Sair</a>
        </div>

      </div>
    </div>
  </header>


  <!-- Dashboard -->
  <div class="flex flex-1">

    <nav class="bg-green-700 text-white w-64 flex-shrink-0">
      <ul class="space-y-2 p-4">
        <li class="flex font-medium text-lg"> <img src="../../img/8.png" class="h-10"> - Lista Telefonica</li>
        <li><a href="Tecnologia.php" class="block px-4 py-2 rounded hover:bg-green-600">Tecnologia da Informação</a></li>
        <li><a href="ramais/RamalHospital.php" class="block px-4 py-2 rounded hover:bg-green-600">Hospital</a></li>
        <li><a href="ramais/RamalSede.php" class="block px-4 py-2 rounded hover:bg-green-600">Sede</a></li>
        <li><a href="Unimeds.php" class="block px-4 py-2 rounded hover:bg-green-600">Unimeds</a></li>
        <li><a href="Corporativo.php" class="block px-4 py-2 rounded hover:bg-green-600">Corporativos</a></li>
        <li><a href="" class="block px-4 py-2 rounded hover:bg-green-600">Outros Setores</a></li>
        <li><a href="MedicosCooperados.php" class="block px-4 py-2 rounded hover:bg-green-600">Médicos Cooperados</a></li>
        <li><a href="OutrosMedicos.php" class="block px-4 py-2 rounded hover:bg-green-600">Outros Médicos</a></li>
        <li><a href="Funcionario.php" class="block px-4 py-2 rounded hover:bg-green-600">Funcionários</a></li>
        <li><a href="" class="block px-4 py-2 rounded hover:bg-green-600">Ex-funcionários</a></li>
        <li><a href="#" class="block px-4 py-2 rounded hover:bg-green-600">Personalizado</a></li>
      </ul>
    </nav>

    <main class="flex-1 p-6">
      <div class="container mx-auto px-1 flex justify-between items-center mt-[-10px]">

        <h2 class="flex text-xl font-bold text-gray-700 mb-0 gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
          </svg>
          Home</h2>
      </div>
      <br>

      <!-- Loading Skeleton -->
      <div id="loading" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 animate-pulse">
        <div class="bg-gray-300 rounded-lg h-[90vh] w-[170vh]"></div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        <!-- Card 1 -->
        <div class="bg-green-700 rounded-lg shadow-md overflow-hidden">
          <div class="p-4">
            <a href="./ramais/RamalSede.php">
              <img src="../../img/sede.png" class="rounded-lg shadow-md overflow-hidden"></a>
            <p class="mt-2 text-sm text-white">SEDE | Shopping Pátio Pinda</p>
          </div>
          <a href="./ramais/RamalSede.php">
            <div class="bg-green-700 py-2 px-4 text-center text-sm text-white"> Rua Alcides Ramos Nogueira, 650
              Mombaça</div>
          </a>
        </div>

        <!-- Card 2 -->
        <div class="bg-green-700 rounded-lg shadow-md overflow-hidden">
          <div class="p-4">
            <a href="#">
              <img src="../../img/LABS.png" class="rounded-lg shadow-md overflow-hidden"></a>
            <p class="mt-2 text-sm text-white">LABORATÓRIO | Unidade Centro</p>
          </div>
          <a href="#">
            <div class="bg-green-700 py-2 px-4 text-center text-sm text-white">Rua Dr. Gregorio Costa, 75 - Centro</div>
          </a>
        </div>

        <!-- Card 3 -->
        <div class="bg-green-700 rounded-lg shadow-md overflow-hidden">
          <div class="p-4">
            <a href="./ramais/RamalHospital.php">
              <img src="../../img/LAB.png" class="rounded-lg shadow-md overflow-hidden"></a>
            <p class="mt-2 text-sm text-white">LABORATÓRIO | Hospital 10 de Julho</p>
          </div>
          <a href="./ramais/RamalHospital.php">
            <div class="bg-green-700 py-2 px-4 text-center text-sm text-white">Av. Arist des Joaquim de Oliveira, 115 -
              Socorro</div>
          </a>
        </div>

        <!-- Card 4 -->
        <div class="bg-green-700 rounded-lg shadow-md overflow-hidden">
          <div class="p-4">
            <a href="./ramais/RamalHospital.php">
              <img src="../../img/HP10JU.png" class="rounded-lg shadow-md overflow-hidden"></a>
            <p class="mt-2 text-sm text-white">HOSPITAL 10 DE JULHO | Unimed</p>
          </div>
          <a href="./ramais/RamalHospital.php">
            <div class="bg-green-700 py-2 px-4 text-center text-sm text-white">Av. Arist des Joaquim de Oliveira, 115 -
              Socorro </div>
          </a>
        </div>

        <!-- Card 5 -->
        <div class="bg-green-700 rounded-lg shadow-md overflow-hidden">
          <div class="p-4">
            <a href="./Unimeds.php">
              <img src="../../img/100.png" class="rounded-lg shadow-md overflow-hidden"></a>
            <p class="mt-2 text-sm text-white">CEM | Centro de Especialidades Médicas</p>
          </div>
          <a href="./Unimeds.php">
            <div class="bg-green-700 py-2 px-4 text-center text-sm text-white">R. Bulg ria, 767 - Res. Pasin</div>
          </a>
        </div>

        <!-- Card 6 -->
        <div class="bg-green-700 rounded-lg shadow-md overflow-hidden">
          <div class="p-4">
            <a href="./outros.php">
              <img src="../../img/SOU.png" class="rounded-lg shadow-md overflow-hidden"></a>
            <p class="mt-2 text-sm text-white">SOU | Saúde Ocupacional Unimed</p>
          </div>
          <a href="./outros.php">
            <div class="bg-green-700 py-2 px-4 text-center text-sm text-white">R. Major Jos dos Santos Moreira, 749 - São Benedito</div>
          </a>
        </div>

        <!-- Card 7 -->
        <div class="bg-green-700 rounded-lg shadow-md overflow-hidden">
          <div class="p-4">
            <a href="./outros.php">
              <img src="../../img/FARM.png" class="rounded-lg shadow-md overflow-hidden"></a>
            <p class="mt-2 text-sm text-white">FARMÁCIA | Unimed</p>
          </div>
          <a href="./outros.php">
            <div class="bg-green-700 py-2 px-4 text-center text-sm text-white">Av. Nossa Sra. do Bom Sucesso, 914 - S o Benedito</div>
          </a>
        </div>

        <!-- Card 8 -->
        <div class="bg-green-700 rounded-lg shadow-md overflow-hidden">
          <div class="p-4">
            <a href="./outros.php">
              <img src="../../img/3.png" class="rounded-lg shadow-md overflow-hidden"></a>
            <p class="mt-2 text-sm text-white">OUTRAS UNIDADES</p>
          </div>
          <a href="./outros.php">
            <div class="bg-green-700 py-2 px-4 text-center text-sm text-white">Outros Ramais</div>
          </a>
        </div>

      </div>
    </main>
  </div>


  <footer class="bg-green-600 text-white py-4 text-center">
    <p>&copy; Unimed | Pindamonhangaba - Desenvolvido pelo Setor de Tecnologia da Informação 2025</p>
  </footer>

  <!-- Loading -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const loading = document.getElementById('loading');
      const tableContainer = document.getElementById('table-container');

      setTimeout(() => {
        loading.classList.add('hidden');
        tableContainer.classList.remove('hidden');

        // GSAP Animation for Table
        gsap.fromTo('listaA.htmltable-container', {
          opacity: 0,
          y: 50
        }, {
          opacity: 1,
          y: 0,
          duration: 1
        });
      }, 1000);
    });
  </script>

  <script>
    const userButton = document.querySelector('button');
    const userMenu = document.getElementById('user-menu');

    userButton.addEventListener('click', () => {
      userMenu.classList.toggle('hidden');
    });

    window.addEventListener('click', (e) => {
      if (!e.target.closest('button')) {
        userMenu.classList.add('hidden');
      }
    });
  </script>

</body>

</html>