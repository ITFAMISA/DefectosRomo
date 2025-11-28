<?php /** @var string|null $error */ ?>
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="bg-white shadow-2xl rounded-3xl p-10 w-full max-w-md border border-slate-100">
        <div class="flex flex-col items-center gap-3 text-center mb-8">
            <div class="h-16 w-16 rounded-2xl bg-primario text-white grid place-content-center text-2xl font-semibold shadow-lg">RD</div>
            <h1 class="text-2xl font-bold text-slate-800">Registro de Defectos · Supervisores</h1>
            <p class="text-sm text-slate-500">Ingresa tu número de ficha para acceder al panel de captura.</p>
        </div>
        <?php if (!empty($error)): ?>
            <div class="mb-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-600">
                <i class="fa-solid fa-circle-exclamation mr-2"></i>
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>
        <form action="index.php?route=authenticate" method="POST" class="space-y-6">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken ?? ($_SESSION['csrf_token'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
            <div>
                <label for="numero" class="block text-sm font-medium text-slate-600 mb-2">Número de ficha</label>
                <input
                    type="number"
                    name="numero"
                    id="numero"
                    inputmode="numeric"
                    min="1"
                    max="99999"
                    value="<?= htmlspecialchars($lastNumero ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                    required
                    class="w-full rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-lg shadow-sm transition-all duration-200 focus:border-primario focus:outline-none focus:ring-4 focus:ring-primario/20 hover:border-primario/60 hover:shadow-lg"
                    placeholder="Ejemplo: 3001"
                >
            </div>
            <button type="submit" class="w-full rounded-xl bg-primario px-4 py-3 text-lg font-semibold text-white shadow-lg transition-all duration-200 hover:bg-primario/90 hover:shadow-xl hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-primario/30">
                <i class="fa-solid fa-right-to-bracket mr-2"></i>
                Entrar
            </button>
        </form>
        <p class="mt-8 text-center text-xs text-slate-400">© <?= date('Y'); ?> - Sistema de Registro de Defectos</p>
    </div>
</div>
