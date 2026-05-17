<?php
/**
 * 🌿 Loja - LegalModel
 * Fonte da Verdade para Conteúdos Jurídicos (pt-BR)
 */
declare(strict_types=1);

namespace App\Models;

class LegalModel {

    /**
     * Obtém o conteúdo da Política de Privacidade revisado para pt-BR
     */
    public static function obterPolitica(): array {
        return [
            'titulo' => 'Política de Privacidade',
            'subtitulo' => 'Segurança & Privacidade',
            'descricao_curta' => 'LGPD Compliance • Loja',
            'page_title' => 'Política de Privacidade | Loja | Barra do Garças',
            'page_description' => 'Leia a nossa política de privacidade. Saiba como o Loja protege seus dados em conformidade com a LGPD em Barra do Garças.',
            'ultima_atualizacao' => 'Abril de 2026',
            'secoes' => [
                [
                    'id' => 1,
                    'icone' => 'eye',
                    'titulo' => '1. Nosso Compromisso',
                    'conteudo' => 'No Loja, a privacidade e a segurança dos dados de nossos clientes são prioridades inegociáveis. Esta política detalha como coletamos, utilizamos e protegemos suas informações de acordo com a Lei Geral de Proteção de Dados (Lei nº 13.709/2018 - LGPD).'
                ],
                [
                    'id' => 2,
                    'icone' => 'file-text',
                    'titulo' => '2. Dados Coletados',
                    'conteudo' => 'Coletamos apenas as informações estritamente necessárias para oferecer a melhor experiência em serviços capilares e e-commerce:',
                    'itens' => [
                        "Dados Identificatórios: Nome completo, CPF, RG.",
                        "Dados de Contato: E-mail, WhatsApp, Endereço.",
                        "Dados de Navegação: Endereço IP, cookies e histórico de visitas.",
                        "Dados de Saúde Capilar: Informações fornecidas em bio-avaliações."
                    ]
                ],
                [
                    'id' => 3,
                    'icone' => 'lock',
                    'titulo' => '3. Finalidade do Uso',
                    'conteudo' => 'Seus dados são utilizados para processamento de compras, entrega de produtos, agendamento de terapias capilares e comunicações transacionais via WhatsApp sobre o status dos seus pedidos.'
                ],
                [
                    'id' => 4,
                    'icone' => 'user-check',
                    'titulo' => '4. Direitos do Titular',
                    'conteudo' => 'Você possui direitos garantidos pela LGPD, incluindo acesso, correção, portabilidade e o direito ao esquecimento (exclusão de dados).',
                    'nota' => 'Para exercer seus direitos, utilize o painel "Minha Conta" ou contate nosso DPO.'
                ]
            ]
        ];
    }

    /**
     * Obtém os Termos de Uso revisados para pt-BR
     */
    public static function obterTermos(): array {
        return [
            'titulo' => 'Termos de Uso',
            'subtitulo' => 'Regras e Diretrizes',
            'descricao_curta' => 'Base Legal para Serviços e E-commerce',
            'page_title' => 'Termos de Uso | Loja | Barra do Garças - MT',
            'page_description' => 'Termos e condições de uso do site e serviços do Loja em Barra do Garças. Leia nossas diretrizes antes de agendar.',
            'ultima_atualizacao' => '02 de Abril de 2026',
            'secoes' => [
                [
                    'id' => 1,
                    'icone' => 'scale',
                    'titulo' => '1. Aceitação dos Termos',
                    'conteudo' => 'Ao acessar e utilizar o site do Loja, você concorda em cumprir e estar vinculado aos seguintes Termos de Uso. Caso não concorde, por favor, não utilize nossos serviços.'
                ],
                [
                    'id' => 2,
                    'icone' => 'sparkles',
                    'titulo' => '2. Propriedade Intelectual',
                    'conteudo' => 'Todo o conteúdo disponível, incluindo textos, logotipos, imagens e vídeos, é de propriedade exclusiva do Loja, protegido por leis de direitos autorais.'
                ],
                [
                    'id' => 3,
                    'icone' => 'file-text',
                    'titulo' => '3. Responsabilidade do Usuário',
                    'conteudo' => 'Você é responsável por manter a confidencialidade de sua senha e por todas as atividades realizadas em sua conta Studio.',
                    'proibicoes' => [
                        "Compartilhar acessos da área do cliente.",
                        "Copiar ou distribuir imagens do catálogo sem autorização.",
                        "Uso da plataforma por menores de 18 anos sem supervisão."
                    ]
                ],
                [
                    'id' => 4,
                    'icone' => 'gavel',
                    'titulo' => '4. Compras e Agendamentos',
                    'conteudo' => 'Compras estão sujeitas a estoque. Agendamentos seguem a política de cancelamento de 24h para reembolso ou reagendamento.'
                ]
            ]
        ];
    }
}
