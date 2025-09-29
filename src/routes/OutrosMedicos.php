<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Unimed Agenda | Médicos</title>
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
          <img src="../../img/man.png" alt="Ícone de usuário" class="rounded-full h-10 w-10 object-cover">
          <span class="hidden sm:inline">Nome do Usuário</span>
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
        <h2 class="flex text-xl font-bold text-gray-700 mb-0 gap-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
          <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
        </svg>Outros Médicos Cooperados | Unimed</h2>

        <form action="/search" method="GET" class="flex items-center">
          <input type="text" name="q" placeholder="Pesquisar..."
            class="p-1 h-10 rounded-l-lg border-none focus:outline-none" />
          <button type="submit" class="bg-white text-green-600 p-1 rounded-r-lg">
            <img src="../../img/search.png" alt="pesquisar" class="h-8">
          </button>
        </form>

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
                <th class="py-2 px-4 border">Setor</th>
                <th class="py-2 px-4 border">Nome</th>
                <th class="py-2 px-4 border">Ramal</th>

              </tr>
            </thead>
            <tbody>
              <tr class="hover:bg-gray-100">
                <td class="py-2 px-4 border"></td>
                <td class="py-2 px-4 border"></td>
                <td class="py-2 px-4 border"></td>
              </tr>
             
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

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
        gsap.fromTo('#table-container', { opacity: 0, y: 50 }, { opacity: 1, y: 0, duration: 1 });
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