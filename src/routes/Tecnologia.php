<?php
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
putenv("NLS_LANG=.AL32UTF8");
header('Content-Type: text/html; charset=UTF-8');
include_once('../config/functions.php');
require_once '../config/functions.php';
$unimeds = menu($tipo = "1");

$unimed = unimeds()
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Unimed Agenda | Tech </title>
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
          <img src="../../img/man.png" alt="ícone de usuário" class="rounded-full h-10 w-10 object-cover">
          <span class="hidden sm:inline"><?php echo $us; ?></span>
        </button>
        <div class="absolute right-0 hidden mt-2 w-48 bg-white text-black rounded-lg shadow-lg z-50" id="user-menu">
          <a href="../routes/config/config.php" class="block px-4 py-2 text-sm hover:bg-gray-100">Trocar senha</a>
          <a href="../routes/login/login.php" class="block px-4 py-2 text-sm hover:bg-gray-100">Sair</a>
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
        <li><a href="Hospital.php" class="block px-4 py-2 rounded hover:bg-green-600">Hospital</a></li>
        <li><a href="Sede.php" class="block px-4 py-2 rounded hover:bg-green-600">Sede</a></li>
        <li><a href="Unimeds.php" class="block px-4 py-2 rounded hover:bg-green-600">Unimeds</a></li>
        <li><a href="Corporativo.php" class="block px-4 py-2 rounded hover:bg-green-600">Corporativos</a></li>
        <li><a href="#" class="block px-4 py-2 rounded hover:bg-green-600">Outros Setores</a></li>
        <li><a href="MedicosCooperados.php" class="block px-4 py-2 rounded hover:bg-green-600">Médicos Cooperados</a></li>
        <li><a href="OutrosMedicos.php" class="block px-4 py-2 rounded hover:bg-green-600">Outros Médicos</a></li>
        <li><a href="Funcionario.php" class="block px-4 py-2 rounded hover:bg-green-600">Funcionários</a></li>
        <li><a href="#" class="block px-4 py-2 rounded hover:bg-green-600">Ex-funcionários</a></li>
        <li><a href="#" class="block px-4 py-2 rounded hover:bg-green-600">Personalizado</a></li>


      </ul>
    </nav>

    <main class="flex-1 p-6">
      <div class="container mx-auto px-1 flex justify-between items-center mt-[-10px]">
        <h2 class="flex text-xl font-bold text-gray-700 mb-0 gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M9 17.25v1.007a3 3 0 0 1-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0 1 15 18.257V17.25m6-12V15a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 15V5.25m18 0A2.25 2.25 0 0 0 18.75 3H5.25A2.25 2.25 0 0 0 3 5.25m18 0V12a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 12V5.25" />
          </svg>Tecnologia da Informação</h2>

        <div class="mb-4 relative w-full max-w-md">
  <!-- Ícone -->
  <span class="absolute inset-y-0 left-0 flex items-center pl-3">
    <img src="../../img/search.png" alt="Buscar" class="w-5 h-5 opacity-60">
  </span>

  <!-- Campo de busca -->
  <input
    type="text"
    id="searchInput"
    placeholder="Buscar por nome, setor, ramal..."
    class="w-full pl-10 pr-4 py-2 border rounded-full shadow-sm
           focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400
           transition duration-150 ease-in-out"
    onkeyup="filterTable()"
  />
</div>



      </div>
      <br>


      <!-- Loading Skeleton -->
      <div id="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 animate-pulse">
        <div class="bg-gray-300 h-16 rounded"></div>
        <div class="bg-gray-300 h-16 rounded"></div>
        <div class="bg-gray-300 h-16 rounded"></div>
      </div>

      <div id="table-container" class="hidden">
        <div class="overflow-x-auto bg-white rounded shadow">
          <table class="min-w-full text-left border-collapse">
            <thead class="bg-gray-200">
              <tr>
                <th class="py-1 px-4 border">Setor</th>
                <th class="py-1 px-4 border">Nome</th>
                <th class="py-1 px-4 border">Ramal</th>
                <th class="py-1 px-4 border">Telefone</th>
                
              </tr>
            </thead>

            <tbody id="phoneTableBody">
              <?php if (is_array($unimed) && count($unimed) > 0): ?>
                <?php foreach ($unimed as $resultado): ?>
                  <tr class="hover:bg-gray-100 tabela-dado">
                    <td class="py-1 px-4 border"> <?php echo $resultado['NOME']; ?> </td>
                    <td class="py-1 px-4 border"> <?php echo $resultado['SOBRENOME']; ?> </td>
                    <td class="py-1 px-4 border"> <?php echo $resultado['RAMAIS']; ?> </td>
                    <td class="py-1 px-4 border"> <?php echo $resultado['FIXO']; ?> </td>
                   
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="3" class="py-2 px-4 text-center text-gray-500">Nenhum dado encontrado</td>
                </tr>
              <?php endif; ?>
            </tbody>


          </table>

        </div>
        <div id="pagination" class="flex justify-center mt-4 gap-2"></div>
      </div>
    </main>
  </div>

  
    <script>
  function filterTable() {
    const input = document.getElementById("searchInput");
    const filter = input.value.toLowerCase();
    const rows = document.querySelectorAll("#phoneTableBody tr");

    rows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(filter) ? "" : "none";
    });
  }
</script>

  

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const rows = Array.from(document.querySelectorAll('.tabela-dado'));
      const rowsPerPage = 18;
      const pagination = document.getElementById('pagination');
      let currentPage = 1;
      const totalPages = Math.ceil(rows.length / rowsPerPage);
      const maxVisibleButtons = 5;

      function renderPage(page) {
        // Limpa e mostra as resultados
        rows.forEach((row, index) => {
          row.style.display = 'none';
          const start = (page - 1) * rowsPerPage;
          const end = start + rowsPerPage;
          if (index >= start && index < end) {
            row.style.display = '';
          }
        });

        // Limpa paginação
        pagination.innerHTML = '';

        const createButton = (label, pageTarget, disabled = false) => {
          const btn = document.createElement('button');
          btn.innerText = label;
          btn.className = `px-3 py-1 rounded border text-sm font-medium ${
          disabled
            ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
            : 'bg-white hover:bg-green-100 text-green-700'
        }`;
          if (!disabled) {
            btn.addEventListener('click', () => {
              currentPage = pageTarget;
              renderPage(currentPage);
            });
          }
          pagination.appendChild(btn);
        };

        // Navegação rápida
        createButton('<<', 1, currentPage === 1);
        createButton('<', currentPage - 1, currentPage === 1);

        // Cálculo da janela visível
        const half = Math.floor(maxVisibleButtons / 2);
        let startPage = Math.max(1, currentPage - half);
        let endPage = Math.min(totalPages, startPage + maxVisibleButtons - 1);

        if (endPage - startPage < maxVisibleButtons - 1) {
          startPage = Math.max(1, endPage - maxVisibleButtons + 1);
        }

        for (let i = startPage; i <= endPage; i++) {
          const isCurrent = i === currentPage;
          const btn = document.createElement('button');
          btn.innerText = i;
          btn.className = `px-3 py-1 rounded border text-sm font-medium ${
          isCurrent
            ? 'bg-green-600 text-white'
            : 'bg-white hover:bg-green-100 text-green-700'
        }`;
          btn.addEventListener('click', () => {
            currentPage = i;
            renderPage(currentPage);
          });
          pagination.appendChild(btn);
        }

        createButton('>', currentPage + 1, currentPage === totalPages);
        createButton('>>', totalPages, currentPage === totalPages);
      }

      // Iniciar
      if (rows.length > 0) {
        renderPage(1);
      }
    });
  </script>

  <footer class="bg-green-600 text-white py-4 text-center">
    <p>&copy; Unimed | Pindamonhangaba - Desenvolvido pelo Setor de Tecnologia da Informação 2025</p>
  </footer>

  <!-- Simulate Loading -->
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const loading = document.getElementById('loading');
      const tableContainer = document.getElementById('table-container');

      setTimeout(() => {
        loading.classList.add('hidden');
        tableContainer.classList.remove('hidden');

        // GSAP Animation for Table
        gsap.fromTo('#table-container', {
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