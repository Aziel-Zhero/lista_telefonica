<?php
session_start();

// Verificar se o usuário está logado
if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado'] !== true) {
    header('Location: ../.././public/login.php');
    exit;
}

// Incluir functions.php para usar as funções de validação
require_once '.././config/functions.php';

// Função para verificar permissões específicas se necessário
function verificarPermissao($tela) {
    if (isset($_SESSION['usuario_grupo'])) {
        $resultado = valida_session($_SESSION['usuario_id'], $_SESSION['usuario_grupo'], $tela, "1");
        if ($resultado && $resultado != "erro") {
            if (OCIExecute($resultado)) {
                return (oci_fetch_assoc($resultado) !== false);
            }
        }
    }
    return false;
}
?>