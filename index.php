<?php
putenv("NLS_LANG=.AL32UTF8");
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acesse a lista telefônica completa da Unimed com todos os ramais de setores e facilite a comunicação interna. Encontre rapidamente os contatos de todos os departamentos.">
    <meta name="keywords" content="Unimed, lista telefônica, ramais corporativos, comunicação interna, ramais, contatos de setores, diretório de funcionários">
    <meta name="author" content="Unimed Pindamonhangaba">
    <link rel="icon" href="./img/favicon.png" type="image/x-icon">
    <title>Lista Telefônica</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Configuração do Tailwind com cores da Unimed -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'unimed-green': '#006837',
                        'unimed-light-green': '#6abd45',
                        'unimed-blue': '#0055a5',
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(to bottom, #f0f9f0, #ffffff);
        }

        .hero-pattern {
            background-color: #008348;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath opacity='.5' d='M96 95h4v1h-4v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4h-9v4h-1v-4H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15v-9H0v-1h15V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h9V0h1v15h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9h4v1h-4v9zm-1 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm9-10v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm9-10v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-10 0v-9h-9v9h9zm-9-10h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9zm10 0h9v-9h-9v9z'/%3E%3Cpath d='M6 5V0H5v5H0v1h5v94h1V6h94V5H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto;
        }

        .search-box {
            transition: all 0.3s ease;
        }

        .search-box:focus {
            box-shadow: 0 0 0 3px rgba(106, 189, 69, 0.3);
        }

        .btn-unimed {
            background: linear-gradient(to right, #006837, #6abd45);
            transition: all 0.3s ease;
        }

        .btn-unimed:hover {
            background: linear-gradient(to right, #00552c, #5ca73a);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 104, 55, 0.3);
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }
        
        /* Efeito de destaque para a logo_agenda */
        .logo-agenda {
            filter: drop-shadow(0 5px 10px rgba(0, 104, 55, 0.3));
            transition: all 0.5s ease;
        }
        
        .logo-agenda:hover {
            filter: drop-shadow(0 8px 15px rgba(0, 104, 55, 0.4));
            transform: scale(1.02);
        }
        
        /* Efeito de linhas animadas na placa */
        .line-effect {
            position: relative;
            overflow: hidden;
        }
        
        .line-effect::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                rgba(255, 255, 255, 0) 0%,
                rgba(255, 255, 255, 0) 40%,
                rgba(255, 255, 255, 0.1) 50%,
                rgba(255, 255, 255, 0) 60%,
                rgba(255, 255, 255, 0) 100%
            );
            transform: rotate(45deg);
            animation: shine 5s infinite linear;
        }
        
        @keyframes shine {
            0% {
                top: -50%;
                left: -50%;
            }
            100% {
                top: 150%;
                left: 150%;
            }
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

    <!-- Header/Navigation -->
    <header class="hero-pattern text-white line-effect">
        <div class="container mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <img src="./img/logocoop.png" alt="Logo Unimed" class="h-10 mr-3">
                </div>

                <div>
                    <a href="./public/login.php" class="bg-white text-unimed-green font-semibold py-2 px-6 rounded-full hover:bg-gray-100 transition duration-300">
                        Acessar Sistema
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-pattern text-white py-16 md:py-24 line-effect">
        <div class="container mx-auto px-4 text-center">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-3xl md:text-5xl font-bold mb-6">Comunicação ágil e eficiente na Unimed</h2>
                <p class="text-xl mb-10 opacity-90">Acesse rapidamente todos os ramais e contatos da empresa em um só lugar</p>

                <div class="flex flex-col md:flex-row justify-center gap-4">
                    <a href="./public/login.php" class="bg-white text-unimed-green font-semibold py-4 px-8 rounded-full text-lg hover:bg-gray-100 transition duration-300 inline-flex items-center justify-center pulse">
                        <i class="fas fa-phone-alt mr-2"></i> Acessar Lista Telefônica
                    </a>
                    <a href="#features" class="border-2 border-white text-white font-semibold py-4 px-8 rounded-full text-lg hover:bg-white hover:text-unimed-green transition duration-300 inline-flex items-center justify-center">
                        <i class="fas fa-info-circle mr-2"></i> Saiba Mais
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Por que usar nossa lista telefônica?</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <div class="text-center card-hover p-6 rounded-lg">
                    <div class="feature-icon bg-green-100 text-unimed-green mb-6">
                        <i class="fas fa-search text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Busca Rápida</h3>
                    <p class="text-gray-600">Encontre qualquer ramal ou colaborador em segundos com nossa busca inteligente.</p>
                </div>

                <div class="text-center card-hover p-6 rounded-lg">
                    <div class="feature-icon bg-green-100 text-unimed-green mb-6">
                        <i class="fas fa-mobile-alt text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Acesso em Qualquer Lugar</h3>
                    <p class="text-gray-600">Acesse a lista telefônica de qualquer dispositivo, a qualquer momento.</p>
                </div>

                <div class="text-center card-hover p-6 rounded-lg">
                    <div class="feature-icon bg-green-100 text-unimed-green mb-6">
                        <i class="fas fa-sync-alt text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-3">Atualizações em Tempo Real</h3>
                    <p class="text-gray-600">Dados sempre atualizados com as últimas mudanças de ramais e colaboradores.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Como utilizar</h2>

            <div class="flex flex-col md:flex-row items-center justify-between">
                <div class="md:w-1/2 mb-10 md:mb-0 flex justify-center">
                    <img src="./img/logo_agenda.png" alt="Interface do sistema" class="w-64 mx-auto logo-agenda">
                </div>

                <div class="md:w-1/2">
                    <div class="mb-8 flex">
                        <div class="bg-unimed-green text-white rounded-full h-10 w-10 flex items-center justify-center mr-4 flex-shrink-0">1</div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Faça login no sistema</h3>
                            <p class="text-gray-600">Utilize suas credenciais de acesso para entrar no sistema de lista telefônica.</p>
                        </div>
                    </div>

                    <div class="mb-8 flex">
                        <div class="bg-unimed-green text-white rounded-full h-10 w-10 flex items-center justify-center mr-4 flex-shrink-0">2</div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Navegue pelos departamentos</h3>
                            <p class="text-gray-600">Explore os diferentes setores da Unimed ou utilize a busca para encontrar contatos específicos.</p>
                        </div>
                    </div>

                    <div class="flex">
                        <div class="bg-unimed-green text-white rounded-full h-10 w-10 flex items-center justify-center mr-4 flex-shrink-0">3</div>
                        <div>
                            <h3 class="text-xl font-semibold mb-2">Conecte-se rapidamente</h3>
                            <p class="text-gray-600">Com o ramal em mãos, conecte-se com o colaborador ou setor desejado instantaneamente.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Departments Preview -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Principais Departamentos</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-50 rounded-lg p-6 text-center card-hover">
                    <i class="fas fa-laptop-medical text-4xl text-unimed-green mb-4"></i>
                    <h3 class="text-lg font-semibold mb-2">Tecnologia da Informação</h3>
                    <p class="text-gray-600 text-sm">Suporte técnico and infraestrutura de TI</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center card-hover">
                    <i class="fas fa-hospital-user text-4xl text-unimed-green mb-4"></i>
                    <h3 class="text-lg font-semibold mb-2">Hospital</h3>
                    <p class="text-gray-600 text-sm">Setor hospitalar e atendimento médico</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center card-hover">
                    <i class="fas fa-building text-4xl text-unimed-green mb-4"></i>
                    <h3 class="text-lg font-semibold mb-2">Sede Administrativa</h3>
                    <p class="text-gray-600 text-sm">Administração e gestão empresarial</p>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 text-center card-hover">
                    <i class="fas fa-user-md text-4xl text-unimed-green mb-4"></i>
                    <h3 class="text-lg font-semibold mb-2">Médicos Cooperados</h3>
                    <p class="text-gray-600 text-sm">Rede de médicos cooperados</p>
                </div>
            </div>

            <div class="text-center mt-10">
                <a href="./public/login.php" class="btn-unimed text-white font-semibold py-3 px-8 rounded-full inline-flex items-center">
                    Ver Todos os Departamentos <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 hero-pattern text-white line-effect">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6">Pronto para melhorar sua comunicação interna?</h2>
            <p class="text-xl mb-10 max-w-2xl mx-auto">Acesse agora mesmo a lista telefônica completa da Unimed e conecte-se com qualquer setor ou colaborador em segundos.</p>

            <a href="./public/login.php" class="bg-white text-unimed-green font-semibold py-4 px-10 rounded-full text-lg hover:bg-gray-100 transition duration-300 inline-flex items-center">
                <i class="fas fa-phone-alt mr-2"></i> Acessar Lista Telefônica
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-10">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-6 md:mb-0">
                    <img src="./img/uni.png" alt="Logo Unimed" class="h-10 mx-auto md:mx-0">
                </div>

                <div class="text-center md:text-right">
                    <p class="mb-2">Unimed Pindamonhangaba</p>
                    <p class="text-gray-400">Desenvolvido pelo Setor de Tecnologia da Informação © 2025</p>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Animação simples para elementos ao rolar a página
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.card-hover, .feature-icon');

            animatedElements.forEach(element => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
            });

            setTimeout(() => {
                animatedElements.forEach((element, index) => {
                    setTimeout(() => {
                        element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }, index * 100);
                });
            }, 300);
        });
    </script>
</body>

</html>