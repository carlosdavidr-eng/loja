<?php
namespace src\Models;

/**
 * 🌿 PixModel - Loja
 * Responsável por gerar o payload e QR Code do PIX (EMV BRCode)
 * Seguindo os padrões do Banco Central do Brasil.
 */
class PixModel {
    
    /**
     * Gera o Payload do Pix Estático (Pix Copia e Cola)
     * 
     * @param string $chave Chave PIX (CPF, CNPJ, E-mail, Telefone ou Aleatória)
     * @param float $valor Valor da transação
     * @param string $nome Nome do Beneficiário (Max 25 caracteres)
     * @param string $cidade Cidade do Beneficiário (Max 15 caracteres)
     * @param string $txid Identificador da transação (Opcional para estático)
     * @return string Payload formatado
     */
    public function gerarPayload(string $chave, float $valor, string $nome = 'LOJA', string $cidade = 'BARRA DO GARCAS', string $txid = '***'): string {
        $payload = '000201'; // Payload Format Indicator
        
        // Merchant Account Information - Pix
        $gui = '0014br.gov.bcb.pix';
        
        // Formata a chave se for telefone (Remove tudo que não for número)
        $chaveLimpa = preg_replace('/\D/', '', $chave);
        
        // Se for um telefone (10 a 13 dígitos) e não for e-mail
        if (!str_contains($chave, '@') && strlen($chaveLimpa) >= 10 && strlen($chaveLimpa) <= 13) {
            if (str_starts_with($chaveLimpa, '55')) {
                $chaveFinal = '+' . $chaveLimpa;
            } else {
                $chaveFinal = '+55' . $chaveLimpa;
            }
        } else {
            $chaveFinal = $chave;
        }

        $key = '01' . str_pad((string)strlen($chaveFinal), 2, '0', STR_PAD_LEFT) . $chaveFinal;
        $merchantAccount = '26' . str_pad((string)(strlen($gui) + strlen($key)), 2, '0', STR_PAD_LEFT) . $gui . $key;
        $payload .= $merchantAccount;
        
        $payload .= '52040000'; // Merchant Category Code
        $payload .= '5303986';  // Transaction Currency (BRL)
        
        // Transaction Amount
        if ($valor > 0) {
            $valorStr = number_format($valor, 2, '.', '');
            $payload .= '54' . str_pad((string)strlen($valorStr), 2, '0', STR_PAD_LEFT) . $valorStr;
        }
        
        $payload .= '5802BR'; // Country Code
        
        // Merchant Name
        $nomeLimpo = $this->limparString($nome, 25);
        $payload .= '59' . str_pad((string)strlen($nomeLimpo), 2, '0', STR_PAD_LEFT) . $nomeLimpo;
        
        // Merchant City
        $cidadeLimpa = $this->limparString($cidade, 15);
        $payload .= '60' . str_pad((string)strlen($cidadeLimpa), 2, '0', STR_PAD_LEFT) . $cidadeLimpa;
        
        // Additional Data Field Template
        $txidField = '05' . str_pad((string)strlen($txid), 2, '0', STR_PAD_LEFT) . $txid;
        $payload .= '62' . str_pad((string)strlen($txidField), 2, '0', STR_PAD_LEFT) . $txidField;
        
        // CRC16
        $payload .= '6304';
        $payload .= $this->calcularCRC16($payload);
        
        return $payload;
    }

    /**
     * Remove acentos e caracteres especiais para compatibilidade EMV
     */
    private function limparString(string $str, int $limite): string {
        $mapa = [
            'á'=>'a','à'=>'a','ã'=>'a','â'=>'a','é'=>'e','ê'=>'e','í'=>'i','ó'=>'o','ô'=>'o','õ'=>'o','ú'=>'u','ü'=>'u','ç'=>'c',
            'Á'=>'A','À'=>'A','Ã'=>'A','Â'=>'A','É'=>'E','Ê'=>'E','Í'=>'I','Ó'=>'O','Ô'=>'O','Õ'=>'O','Ú'=>'U','Ü'=>'U','Ç'=>'C'
        ];
        $str = strtr($str, $mapa);
        $str = preg_replace('/[^A-Za-z0-9 ]/', '', $str);
        return substr(strtoupper($str), 0, $limite);
    }

    /**
     * Calcula o Checksum CRC16 (CCITT-FALSE)
     */
    private function calcularCRC16(string $payload): string {
        $resultado = 0xFFFF;
        $polinomio = 0x1021;

        for ($i = 0; $i < strlen($payload); $i++) {
            $resultado ^= (ord($payload[$i]) << 8);
            for ($j = 0; $j < 8; $j++) {
                if (($resultado & 0x8000)) {
                    $resultado = (($resultado << 1) ^ $polinomio);
                } else {
                    $resultado <<= 1;
                }
                $resultado &= 0xFFFF;
            }
        }

        return strtoupper(str_pad(dechex($resultado), 4, '0', STR_PAD_LEFT));
    }
}
