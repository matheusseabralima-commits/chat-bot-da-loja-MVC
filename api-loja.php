<?php
declare(strict_types=1);

// 1. INCLUI O NOVO ARQUIVO DE CONEXÃO
// Ele vai se conectar ao 'banco_loja_3d.sqlite'
require_once 'conexao.php';

/**
 * Função que busca uma resposta no banco de dados.
 * O $pdo agora vem do 'conexao.php'.
 */
function getBotResponse(string $question, PDO $pdo): string
{
    // Tenta extrair um nome de produto da pergunta
    // Ex: "quanto custa o polvo?" -> $nome = "polvo"
    if (preg_match('/(polvo|tubarão|crocodilo|vaso|filamento|kit|beserker|dummy|boneco|futura)/i', $question, $matches)) {
        
        $nome = $matches[0];
        
        // 2. SQL ATUALIZADO
        // Busca na tabela 'produtos' (em vez de 'transformers')
        $sql = 'SELECT * FROM produtos WHERE nome LIKE ?;';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["%$nome%"]); // Busca por parte do nome
        
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($resultado) {
            $preco = number_format(floatval($resultado['preco']), 2, ',', '.');
            return "Sim, encontrei! O produto '{$resultado['nome']}' custa R$ {$preco}.";
        } else {
            return "Hmm, não encontrei nenhum produto com o nome '{$nome}' na coleção.";
        }
    }

    if (stripos($question, 'obrigado') !== false) {
        return 'De nada! Boas compras!';
    }
    
    if (stripos($question, 'oi') !== false || stripos($question, 'ola') !== false) {
        return 'Olá! Sou o assistente da Loja 3D. Posso ajudar a encontrar um produto ou informar o preço. O que você procura?';
    }

    return 'Desculpe, não entendi. Você pode perguntar sobre um produto específico (ex: "quanto custa o polvo?") ou dizer "oi".';
}


// --- Lógica Principal da API ---

// Pega a pergunta enviada pelo JavaScript (fetch)
$input = file_get_contents('php://input');
$data = json_decode($input, true);
$question = $data['question'] ?? '';

$response = "";

if (empty($question)) {
    $response = "Por favor, faça uma pergunta.";
} else {
    // 3. EXECUTA A FUNÇÃO
    // Passa o $pdo (que veio do conexao.php) para a função
    $response = getBotResponse($question, $pdo);
}

// Retorna a resposta como JSON para o JavaScript
header('Content-Type: application/json');
echo json_encode(['reply' => $response]);
?>
