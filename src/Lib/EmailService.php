<?php
declare(strict_types=1);

namespace src\lib;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

/**
 * 📧 EmailService - Loja
 * Centraliza o envio de e-mails via SMTP usando PHPMailer.
 * Design System: Luxe Emerald
 */
class EmailService {

    /**
     * 🛠️ Instancia e configura o PHPMailer com as constantes do sistema.
     */
    private static function instanciarMailer(): PHPMailer {
        // Incluir arquivos do PHPMailer manualmente (Sem Autoloader Composer)
        $base = dirname(__DIR__, 2) . '/includes/vendors/PHPMailer/';
        
        // Verificação de segurança para paths no Windows/Linux
        if (!file_exists($base . 'PHPMailer.php')) {
            throw new Exception("PHPMailer não encontrado em: " . $base);
        }

        require_once $base . 'Exception.php';
        require_once $base . 'PHPMailer.php';
        require_once $base . 'SMTP.php';

        $mail = new PHPMailer(true);

        // Configurações do Servidor
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = (SMTP_SECURE === 'ssl') ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        // Emissor Padrão
        $mail->setFrom(SMTP_USER, SMTP_FROM_NAME);

        return $mail;
    }

    /**
     * 🎨 Retorna o template HTML base (Luxe Emerald).
     */
    private static function getTemplate(string $titulo, string $conteudo): string {
        $ano = date('Y');
        return "
        <div style='font-family: \"Outfit\", Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #134e4a; border-radius: 20px; overflow: hidden; background-color: #ffffff;'>
            <div style='background: linear-gradient(135deg, #064e3b, #065f46); padding: 40px 20px; text-align: center; color: #ffffff;'>
                <h1 style='margin: 0; font-family: \"Playfair Display\", serif; font-style: italic; font-size: 28px;'>Loja</h1>
                <p style='margin: 10px 0 0; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 3px; opacity: 0.8;'>Experiência Premium em Saúde Capilar</p>
            </div>
            <div style='padding: 40px; color: #1f2937; line-height: 1.6;'>
                <h2 style='color: #064e3b; margin-top: 0; font-size: 22px; border-bottom: 2px solid #ecfdf5; padding-bottom: 10px;'>{$titulo}</h2>
                <div style='margin-top: 20px;'>
                    {$conteudo}
                </div>
                <p style='margin-top: 30px; font-size: 14px; color: #6b7280;'>
                    Se precisar de ajuda, entre em contato conosco via WhatsApp.
                </p>
            </div>
            <div style='background-color: #f9fafb; padding: 25px; text-align: center; font-size: 11px; color: #9ca3af; border-top: 1px solid #f3f4f6;'>
                <p style='margin: 0 0 5px;'>&copy; {$ano} Loja</p>
                <p style='margin: 0;'>Desenvolvido por <strong>App Soft Brazil Ltda</strong></p>
            </div>
        </div>";
    }

    /**
     * 🔑 Envia e-mail de recuperação de senha.
     */
    public static function enviarRecuperacao(string $email, string $link): bool {
        try {
            $mail = self::instanciarMailer();
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Recuperação de Senha - ' . SITE_NAME;

            $conteudo = "
                <p>Olá,</p>
                <p>Recebemos uma solicitação para redefinir a senha da sua conta.</p>
                <p>Clique no botão abaixo para criar uma nova senha. Por segurança, este link expira em 1 hora.</p>
                <div style='text-align: center; margin: 40px 0;'>
                    <a href='{$link}' style='background: #D4AF37; color: #1A1A1A; padding: 18px 35px; text-decoration: none; border-radius: 50px; font-weight: 800; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 10px 20px rgba(212,175,55,0.3);'>Redefinir Minha Senha</a>
                </div>
                <p style='font-size: 12px; color: #9ca3af;'>Se você não solicitou esta alteração, pode ignorar este e-mail com segurança.</p>
            ";

            $mail->Body = self::getTemplate("Recuperação de Senha", $conteudo);
            $mail->AltBody = "Recuperação de Senha - Loja\n\nOlá, acesse o link para redefinir sua senha: {$link}";

            return $mail->send();
        } catch (Exception $e) {
            error_log("Erro EmailService (enviarRecuperacao): " . $e->getMessage());
            return false;
        }
    }

    /**
     * 📅 Envia e-mail de confirmação de agendamento.
     */
    public static function enviarConfirmacaoAgendamento(string $email, array $d): bool {
        try {
            $mail = self::instanciarMailer();
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Agendamento Confirmado! 🌿 ' . SITE_NAME;

            $conteudo = "
                <p>Olá <strong>" . e($d['nome'] ?? 'Cliente') . "</strong>,</p>
                <p>Seu horário foi reservado com sucesso em nosso studio!</p>
                
                <div style='background: #f0fdf4; border: 1px solid #dcfce7; border-radius: 15px; padding: 25px; margin: 25px 0;'>
                    <p style='margin: 0 0 10px;'><strong>Serviço:</strong> " . e($d['servico'] ?? 'Tratamento Capilar') . "</p>
                    <p style='margin: 0 0 10px;'><strong>Data:</strong> " . date('d/m/Y', strtotime($d['data'])) . "</p>
                    <p style='margin: 0 0 10px;'><strong>Horário:</strong> " . e($d['hora']) . "h</p>
                    <p style='margin: 0;'><strong>Valor:</strong> " . e($d['valor'] ?? 'A avaliar') . "</p>
                </div>

                <p>Estamos ansiosos para cuidar da saúde do seu cabelo.</p>
                <p style='font-size: 13px;'>📍 <strong>Endereço:</strong> Rua das Flores, 123 - Centro (Referência: Próximo ao Banco)</p>
            ";

            $mail->Body = self::getTemplate("Agendamento Confirmado", $conteudo);
            $mail->AltBody = "Agendamento Confirmado!\n\nServiço: {$d['servico']}\nData: " . date('d/m/Y', strtotime($d['data'])) . "\nHora: {$d['hora']}";

            return $mail->send();
        } catch (Exception $e) {
            error_log("Erro EmailService (Agendamento): " . $e->getMessage());
            return false;
        }
    }

    /**
     * 🛍️ Envia e-mail de confirmação de pedido (Loja).
     */
    public static function enviarConfirmacaoPedido(string $email, array $p): bool {
        try {
            $mail = self::instanciarMailer();
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Pedido Recebido! 🛍️ ' . SITE_NAME;

            $itensHtml = "";
            foreach ($p['itens'] as $item) {
                $itensHtml .= "<li style='margin-bottom: 5px;'>{$item['qtd']}x " . e($item['nome']) . "</li>";
            }

            $conteudo = "
                <p>Olá <strong>" . e($p['nome'] ?? 'Cliente') . "</strong>,</p>
                <p>Recebemos seu pedido #<strong>" . e((string)$p['pedido_id']) . "</strong> e já estamos preparando tudo!</p>
                
                <div style='background: #f8fafb; border: 1px solid #e5e7eb; border-radius: 15px; padding: 25px; margin: 25px 0;'>
                    <h4 style='margin-top: 0; color: #064e3b;'>Resumo da Compra:</h4>
                    <ul style='padding-left: 20px; font-size: 14px;'>
                        {$itensHtml}
                    </ul>
                    <p style='margin: 20px 0 0; font-weight: 800; border-top: 1px dashed #ced4da; padding-top: 10px;'>
                        Total do Pedido: " . e($p['total']) . "
                    </p>
                </div>

                <p>Você receberá novas atualizações assim que o pedido for enviado.</p>
            ";

            $mail->Body = self::getTemplate("Pedido Confirmado", $conteudo);
            $mail->AltBody = "Pedido Recebido!\n\nPedido: #{$p['pedido_id']}\nTotal: {$p['total']}";

            return $mail->send();
        } catch (Exception $e) {
            error_log("Erro EmailService (Pedido): " . $e->getMessage());
            return false;
        }
    }
}
