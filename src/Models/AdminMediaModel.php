<?php
declare(strict_types=1);

namespace src\Models;

/**
 * 🖼️ AdminMediaModel
 * Gerencia a leitura, organização e exclusão de arquivos físicos de mídia.
 */
class AdminMediaModel {
    private string $uploadPath;

    public function __construct() {
        // Caminho absoluto para a pasta de uploads
        $this->uploadPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads';
    }

    /**
     * Lista todos os arquivos de mídia de forma recursiva.
     */
    public function listar(string $subpasta = '', string $pesquisa = ''): array {
        $diretorioBase = $this->uploadPath;
        if ($subpasta && $this->validarSubpasta($subpasta)) {
            $diretorioBase .= DIRECTORY_SEPARATOR . $subpasta;
        }

        if (!is_dir($diretorioBase)) {
            return [];
        }

        $arquivos = [];
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($diretorioBase, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isFile()) {
                $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                $ext = strtolower($item->getExtension());

                if (in_array($ext, $extensoesPermitidas)) {
                    $nome = $item->getFilename();
                    
                    // Filtro de pesquisa simples
                    if ($pesquisa && stripos($nome, $pesquisa) === false) {
                        continue;
                    }

                    $caminhoCompleto = $item->getRealPath();
                    $basePath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR;
                    $caminhoRelativo = str_ireplace($basePath, '', $caminhoCompleto);
                    $caminhoRelativo = str_replace(DIRECTORY_SEPARATOR, '/', $caminhoRelativo);

                    $arquivos[] = [
                        'nome' => $nome,
                        'url' => $caminhoRelativo,
                        'tamanho' => $this->formatarTamanho($item->getSize()),
                        'data' => date('Y-m-d H:i:s', $item->getMTime()),
                        'extensao' => $ext,
                        'pasta' => $this->extrairPastaPai($caminhoRelativo)
                    ];
                }
            }
        }

        // Ordenar por data (mais recentes primeiro)
        usort($arquivos, fn($a, $b) => $b['data'] <=> $a['data']);

        return $arquivos;
    }

    /**
     * Exclui um arquivo de mídia de forma segura.
     */
    public function excluir(string $caminhoRelativo): bool {
        // Segurança: Impede sair da pasta de uploads
        if (strpos($caminhoRelativo, '..') !== false) {
            return false;
        }

        $caminhoCompleto = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $caminhoRelativo);

        // Verifica se o arquivo está dentro da pasta de uploads
        if (strpos($caminhoCompleto, $this->uploadPath) === 0 && is_file($caminhoCompleto)) {
            return unlink($caminhoCompleto);
        }

        return false;
    }

    /**
     * Valida se a subpasta solicitada é permitida.
     */
    private function validarSubpasta(string $subpasta): bool {
        $pastasPermitidas = ['banners', 'categorias', 'produtos', 'profissionais', 'tratamentos'];
        return in_array($subpasta, $pastasPermitidas);
    }

    private function extrairPastaPai(string $url): string {
        $partes = explode('/', $url);
        // Ex: public/uploads/produtos/foto.jpg => retorna 'produtos'
        if (count($partes) >= 3 && $partes[0] === 'public' && $partes[1] === 'uploads') {
            return $partes[2];
        }
        return 'outros';
    }

    private function formatarTamanho(int $bytes): string {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' bytes';
    }
}
