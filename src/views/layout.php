<?php
$supervisorSession = $_SESSION['supervisor'] ?? null;
$baseTitle = $pageTitle ?? 'Registro de Defectos';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($baseTitle, ENT_QUOTES, 'UTF-8'); ?> | Registro de Defectos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primario: '#1E3A8A',
                        secundario: '#0EA5E9',
                        acento: '#22C55E',
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwB2c1X1rVh1YuoFkFOJwJ8ERdknLPMO6pXdi+9bkZ5+7P3GXx5Df3sA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="public/css/style.css?v=1">
</head>
<body class="bg-slate-100 text-slate-800 font-[Inter]">
<div class="min-h-screen flex flex-col">
    <?php if ($supervisorSession): ?>
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 rounded-xl bg-primario text-white grid place-content-center text-xl font-semibold shadow-lg">RD</div>
                    <div>
                        <p class="text-sm uppercase tracking-wide text-slate-500">Supervisor conectado</p>
                        <p class="text-lg font-semibold text-slate-800">
                            <?= htmlspecialchars($supervisorSession['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                        <p class="text-sm text-slate-500">
                            Ficha <?= htmlspecialchars((string)($supervisorSession['numero'] ?? ''), ENT_QUOTES, 'UTF-8'); ?> · <?= htmlspecialchars($supervisorSession['puesto'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                        </p>
                    </div>
                </div>
                <nav class="flex flex-wrap items-center gap-3 text-sm font-medium text-slate-600">
                    <a href="index.php?route=dashboard" class="px-4 py-2 rounded-lg border border-slate-200 hover:border-primario hover:text-primario transition duration-200">Panel</a>
                    <a href="index.php?route=historial" class="px-4 py-2 rounded-lg border border-slate-200 hover:border-primario hover:text-primario transition duration-200">Historial</a>
                    <a href="index.php?route=logout" class="px-4 py-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition duration-200 flex items-center gap-2">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        Cerrar sesión
                    </a>
                </nav>
            </div>
        </header>
    <?php endif; ?>

    <main class="flex-1 w-full">
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
            <?= $content ?? ''; ?>
        </div>
    </main>

    <footer class="bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col gap-2 md:flex-row md:items-center md:justify-between text-sm text-slate-500">
            <div>Registro de Defectos · Versión <?= defined('APP_VERSION') ? APP_VERSION : '1.0.0'; ?></div>
            <div>Última actualización: <?= date('d/m/Y'); ?></div>
            <div>Usuario: <?= htmlspecialchars($supervisorSession['nombre'] ?? 'Invitado', ENT_QUOTES, 'UTF-8'); ?></div>
            <div>Hora del sistema: <?= date('H:i'); ?> hrs</div>
        </div>
    </footer>
</div>

<div id="toast-stack" class="fixed top-5 right-5 z-50 flex flex-col items-end gap-3"></div>

<script src="public/js/app.js?v=1" defer></script>
<script src="public/js/matriz.js?v=1" defer></script>
<?php if (!empty($_SESSION['flash'])): $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.App && typeof window.App.showToast === 'function') {
            window.App.showToast('<?= addslashes($flash['message'] ?? '') ?>', '<?= addslashes($flash['type'] ?? 'info') ?>');
        }
    });
</script>
<?php endif; ?>
</body>
</html>
