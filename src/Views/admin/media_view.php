<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca de Elite - Loja</title>
    <link rel="icon" type="image/png" href="<?= asset('public/favicon.png') ?>">
    <link rel="stylesheet" href="../public/css/dashboard-tailwind.css">
    <link rel="stylesheet" href="../public/css/themes.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Theme Optimization & Flash Prevention -->
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.classList.add('no-transitions');
            window.addEventListener('DOMContentLoaded', () => {
                document.body.setAttribute('data-theme', theme);
                setTimeout(() => {
                    document.documentElement.classList.remove('no-transitions');
                }, 100);
            });
        })();
    </script>
    
    <style>
        .glass-card {
            background: var(--bg-main-05, rgba(255,255,255,0.02));
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-main);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover {
            background: var(--bg-main-10, rgba(255,255,255,0.05));
            border-color: var(--brand-primary);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.3);
        }
        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1.5rem;
        }
        .media-preview {
            aspect-ratio: 1;
            width: 100%;
            object-fit: cover;
            border-radius: 0.75rem;
        }
        .filter-btn {
            background: var(--bg-main-05, rgba(255,255,255,0.02));
            border: 1px solid var(--border-main);
            color: var(--text-muted);
            transition: all 0.3s ease;
        }
        .filter-btn.active {
            background: rgba(212, 175, 55, 0.1);
            border-color: var(--brand-primary);
            color: var(--brand-primary);
        }
        .media-overlay {
            opacity: 0;
            background: linear-gradient(to top, var(--bg-main), transparent);
            transition: all 0.3s ease;
        }
        .glass-card:hover .media-overlay {
            opacity: 1;
        }
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(212, 175, 55, 0.2); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(212, 175, 55, 0.4); }
    </style>
</head>
<body class="bg-main text-main min-h-screen flex flex-col lg:flex-row selection:bg-brand-primary selection:text-brand-deep overflow-x-hidden">

    <?php if (!isset($_GET['mode']) || $_GET['mode'] !== 'select'): ?>
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
    <?php endif; ?>

    <!-- Conteúdo Principal -->
    <main class="flex-1 w-full min-h-screen relative overflow-x-hidden">
        <div class="p-6 md:p-12 xl:p-16 relative">
            <?php if (isset($_GET['mode']) && $_GET['mode'] === 'select'): ?>
                <div class="mb-4 flex items-center justify-between bg-main/5 rounded-2xl p-4 border border-main">
                    <div class="flex items-center gap-3">
                        <i data-lucide="image" class="w-4 h-4 text-brand-primary"></i>
                        <div>
                            <h1 class="text-[9px] font-black uppercase tracking-widest text-main">Selecionar Ativo</h1>
                            <span class="text-[7px] text-brand-primary font-black uppercase"><?= count($arquivos) ?> arquivos encontrados</span>
                        </div>
                    </div>
                    <button onclick="window.parent.closeMediaModal()" class="px-4 py-1.5 glass-elite rounded-lg text-[8px] font-black uppercase tracking-widest text-muted hover:text-main transition-all">
                        Cancelar
                    </button>
                </div>
            <?php else: ?>
                <header class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-brand-primary">
                                <i data-lucide="image" class="w-5 h-5"></i>
                            </span>
                            <h1 class="text-xl font-bold uppercase tracking-[0.2em] text-main">Biblioteca <span class="text-brand-primary">de Elite</span></h1>
                        </div>
                        <p class="text-muted text-[10px] uppercase tracking-[0.3em] font-black">Gestão Centralizada de Mídia (<?= count($arquivos) ?>)</p>
                    </div>
                    
                    <div class="flex items-center gap-4 w-full md:w-auto">
                        <?php include __DIR__ . '/partials/header_actions.php'; ?>
                        <div class="relative flex-1 md:w-80 group">
                            <i data-lucide="search" class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-muted group-focus-within:text-brand-primary transition-colors"></i>
                            <input type="text" id="searchInput" placeholder="Pesquisar arquivos..." value="<?= htmlspecialchars($pesquisa) ?>" 
                                   class="premium-input w-full pl-12 pr-6 py-3 font-bold">
                        </div>
                    </div>
                </header>
            <?php endif; ?>

            <!-- Filtros de Categoria -->
            <div class="flex flex-wrap gap-2 mb-10">
                <a href="midia.php?mode=<?= $_GET['mode'] ?? '' ?>" class="filter-btn px-5 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest <?= !$subpasta ? 'active' : '' ?>">Tudo</a>
                <?php 
                $pastas = [
                    'produtos' => 'Produtos',
                    'banners' => 'Banners',
                    'tratamentos' => 'Terapias',
                    'profissionais' => 'Equipe',
                    'categorias' => 'Categorias'
                ];
                foreach ($pastas as $slug => $label): ?>
                    <a href="midia.php?pasta=<?= $slug ?>&mode=<?= $_GET['mode'] ?? '' ?>" class="filter-btn px-4 py-1.5 rounded-lg text-[8px] font-black uppercase tracking-widest <?= $subpasta === $slug ? 'active' : '' ?>">
                        <?= $label ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if (empty($arquivos)): ?>
                <div class="flex flex-col items-center justify-center py-24 text-center">
                    <div class="w-20 h-20 bg-main/5 rounded-3xl flex items-center justify-center mb-6 text-muted/10">
                        <i data-lucide="image-off" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-lg font-bold text-muted/40 mb-2">Nenhuma mídia encontrada</h3>
                    <p class="text-xs text-muted/20 uppercase tracking-widest">Pasta: <?= $subpasta ?: 'Geral' ?></p>
                </div>
            <?php else: ?>
                <div class="media-grid pb-20">
                    <?php foreach ($arquivos as $file): ?>
                        <?php 
                        $onclick = (isset($_GET['mode']) && $_GET['mode'] === 'select') 
                            ? "selectImage(" . htmlspecialchars(json_encode($file)) . ")" 
                            : "openDetails(" . htmlspecialchars(json_encode($file)) . ")";
                        ?>
                        <div class="glass-card p-3 rounded-[1.5rem] relative group cursor-pointer" onclick="<?= $onclick ?>">
                            <div class="relative overflow-hidden rounded-xl mb-3 aspect-square">
                                <img src="<?= asset($file['url']) ?>" alt="<?= $file['nome'] ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" loading="lazy">
                                <div class="media-overlay absolute inset-0 flex items-center justify-center gap-3">
                                    <div class="w-10 h-10 bg-brand-primary text-brand-deep rounded-full flex items-center justify-center hover:scale-110 transition-transform shadow-lg shadow-brand-primary/20">
                                        <i data-lucide="<?= (isset($_GET['mode']) && $_GET['mode'] === 'select') ? 'check' : 'eye' ?>" class="w-5 h-5"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="px-1">
                                <h4 class="text-[10px] font-bold truncate mb-1 text-main"><?= htmlspecialchars($file['nome']) ?></h4>
                                <div class="flex justify-between items-center text-[8px] uppercase tracking-widest font-black text-muted">
                                    <span><?= $file['tamanho'] ?></span>
                                    <span class="text-brand-primary"><?= $file['pasta'] ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Modal de Detalhes -->
    <div id="mediaModal" class="fixed inset-0 bg-overlay backdrop-blur-md z-[100] hidden items-center justify-center p-6">
        <div class="glass-elite w-full max-w-5xl rounded-[2.5rem] overflow-hidden flex flex-col md:flex-row border border-main shadow-[0_50px_100px_-20px_rgba(0,0,0,0.5)]" style="height: 85vh !important;">
            <!-- Preview Lado Esquerdo -->
            <div class="flex-1 bg-main/40 flex items-center justify-center p-8 relative">
                <button onclick="closeDetails()" class="absolute top-6 left-6 w-12 h-12 glass-elite rounded-2xl flex items-center justify-center text-muted hover:text-main transition-all z-10">
                    <i data-lucide="arrow-left" class="w-6 h-6"></i>
                </button>
                <img id="modalImg" src="" alt="" class="max-w-full max-h-full object-contain drop-shadow-2xl">
            </div>

            <!-- Detalhes Lado Direito -->
            <div class="w-full md:w-80 p-10 flex flex-col bg-main border-l border-main">
                <div class="mb-10">
                    <span class="text-[8px] font-black uppercase tracking-[0.3em] text-brand-primary mb-3 block">Metadados do Arquivo</span>
                    <h2 id="modalTitle" class="text-lg font-bold break-all mb-6">nome_da_imagem.jpg</h2>
                    
                    <div class="space-y-4">
                        <div class="flex flex-col gap-1">
                            <span class="text-[8px] uppercase text-muted/20 font-black tracking-widest">Dimensões / Pasta</span>
                            <span id="modalMeta" class="text-[10px] font-bold text-muted/60">1200x800 • PRODUTOS</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-[8px] uppercase text-muted/20 font-black tracking-widest">Tamanho / Data</span>
                            <span id="modalSizeDate" class="text-[10px] font-bold text-muted/60">245 KB • 24/04/2026</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-3 mt-auto">
                    <button onclick="copyUrl()" class="w-full py-4 bg-brand-primary text-brand-deep rounded-2xl text-[10px] font-black uppercase tracking-widest hover:brightness-110 transition-all flex items-center justify-center gap-3 shadow-lg shadow-brand-primary/10">
                        <i data-lucide="copy" class="w-4 h-4"></i> Copiar URL Pública
                    </button>
                    <button onclick="deleteFile()" class="w-full py-4 bg-red-500/10 text-red-500 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all flex items-center justify-center gap-3">
                        <i data-lucide="trash-2" class="w-4 h-4"></i> Excluir Permanente
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        let currentFile = null;

        function selectImage(file) {
            if (window.parent && window.parent.onImageSelected) {
                window.parent.onImageSelected(file);
            }
        }

        function openDetails(file) {
            currentFile = file;
            $('#modalImg').attr('src', '../' + file.url);
            $('#modalTitle').text(file.nome);
            $('#modalMeta').text(`${file.extensao.toUpperCase()} • ${file.pasta.toUpperCase()}`);
            $('#modalSizeDate').text(`${file.tamanho} • ${new Date(file.data).toLocaleDateString('pt-BR')}`);
            $('#mediaModal').removeClass('hidden').addClass('flex');
            lucide.createIcons();
        }

        function closeDetails() {
            $('#mediaModal').removeClass('flex').addClass('hidden');
        }

        function copyUrl() {
            const url = window.location.origin + '/' + currentFile.url;
            navigator.clipboard.writeText(url).then(() => {
                const btn = event.currentTarget;
                const originalText = $(btn).html();
                $(btn).html('<i data-lucide="check" class="w-4 h-4"></i> Copiado!');
                lucide.createIcons();
                setTimeout(() => {
                    $(btn).html(originalText);
                    lucide.createIcons();
                }, 2000);
            });
        }

        function deleteFile() {
            if (!confirm('🚨 ATENÇÃO: Deseja realmente excluir esta imagem permanentemente? Esta ação não pode ser desfeita.')) return;

            $.post('midia.php', {
                acao: 'excluir',
                caminho: currentFile.url
            }, function(res) {
                if (res.sucesso) {
                    location.reload();
                } else {
                    alert('Erro: ' + res.erro);
                }
            });
        }

        // Busca ao digitar (debounce simples)
        let searchTimer;
        $('#searchInput').on('keyup', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                const q = $(this).val();
                const url = new URL(window.location.href);
                url.searchParams.set('q', q);
                window.location.href = url.href;
            }, 800);
        });

        // Fechar modal com Esc
        $(document).on('keydown', function(e) {
            if (e.key === "Escape") closeDetails();
        });
    </script>
</body>
</html>
