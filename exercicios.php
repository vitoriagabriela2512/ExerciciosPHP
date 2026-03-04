<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados dos Exercícios de PHP</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden; /* Para conter o box-shadow */
        }
        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }
        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        .exercicio:last-child {
            border-bottom: none;
        }
        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }
        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }
        .resultado strong {
            color: #004a99;
        }
        code {
            background-color: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }
        ul, ol {
            padding-left: 20px;
        }
    </style>
</head>

<body>


    <div class="container">
        <h1>Resultados dos Exercícios de PHP</h1>


        <?php
        // Bloco de código PHP começa aqui

        // Exercício: Soma: Defina duas variáveis com números inteiros e exiba a soma.

        echo "<div class='exercicio'>";
        echo "<h3>Soma de dois valores</h3>";
        $num1 = 15;
        $num2 = 10;
        $soma = $num1 + $num2;
        echo "<p>Valor: <code>$num1</code></p>";
        echo "<p>Valor: <code>$num2</code></p>";
        echo "<div class='resultado'>A soma é: <strong>$soma</strong></div>";
        echo "</div>";

        // Exercício: Média: Defina três variáveis com notas e calcule a média aritmética.

        echo "<div class='exercicio'>";
        echo "<h3>Média de três valores</h3>";
        $nota1 = 8;
        $nota2 = 7;
        $nota3 = 9;
        $media = ($nota1 + $nota2 + $nota3) / 3;
        echo "<p>Nota 1: <code>$nota1</code></p>";
        echo "<p>Nota 2: <code>$nota2</code></p>";
        echo "<p>Nota 3: <code>$nota3</code></p>";
        echo "<div class='resultado'>A média é: <strong>$media</strong></div>";
        echo "</div>";

        // Exercício: Metros para Centímetros

        echo "<div class='exercicio'>";
        echo "<h3>Metros para Centímetros</h3>";
        $metros = 2.5;
        $centimetros = $metros * 100;
        echo "<p>Valor em metros: <code>$metros</code></p>";
        echo "<div class='resultado'>Valor em centímetros: <strong>$centimetros</strong></div>";
        echo "</div>";

        // Exercício: Área do Retângulo

        echo "<div class='exercicio'>";
        echo "<h3>Área do Retângulo</h3>";
        $base = 2.5;
        $altura = 1.5;
        $area = $base * $altura;
        echo "<p>Base: <code>$base</code></p>";
        echo "<p>Altura: <code>$altura</code></p>";
        echo "<div class='resultado'>Área do Retângulo: <strong>$area</strong></div>";
        echo "</div>";

        // ----------------------------------------------------
        // Exercício Positivo ou Negativo

        echo "<div class='exercicio'>";
        echo "<h3>Positivo ou Negativo</h3>";
        $numeroCheck = 5;
        echo "<p>Número: <code>$numeroCheck</code></p>";
        $resultadoCheck = "";
        if ($numeroCheck > 0) {
            $resultadoCheck = "positivo";
        } elseif ($numeroCheck < 0) {
            $resultadoCheck = "negativo";
        } else {
            $resultadoCheck = "zero";
        }
        echo "<div class='resultado'>O número é: <strong>$resultadoCheck</strong></div>";
        echo "</div>";

        // ----------------------------------------------------
        // Exercício Maioridade

        echo "<div class='exercicio'>";
        echo "<h3>Maioridade</h3>";
        $idade = 20;
        echo "<p>Idade: <code>$idade</code></p>";
        $resultadoMaioridade = "";
        if ($idade >= 18) {
            $resultadoMaioridade = "maior de idade";
        } else {
            $resultadoMaioridade = "menor de idade";
        }
        echo "<div class='resultado'>A pessoa é: <strong>$resultadoMaioridade</strong></div>";
        echo "</div>";

        // Exercício Aprovação

        echo "<div class='exercicio'>";
        echo "<h3>Aprovação</h3>";
        $media = 7.5;
        echo "<p>Média: <code>$media</code></p>";
        $resultadoAprovacao = "";
        if ($media >= 6.0) {
            $resultadoAprovacao = "Aprovado";
        } else {
            $resultadoAprovacao = "Reprovado";
        }
        echo "<div class='resultado'>O aluno está: <strong>$resultadoAprovacao</strong></div>";
        echo "</div>";

        // Exercício Maior de Dois

        echo "<div class='exercicio'>";
        echo "<h3>Maior de Dois</h3>";
        $numero1 = 60;
        $numero2 = 20;
        echo "<p>Primeiro Número: <code>$numero1</code></p>";
        echo "<p>Segundo Número: <code>$numero2</code></p>";
        $resultadoMaior = "";
        if ($numero1 > $numero2) {
            $resultadoMaior = $numero1;
        } else {
            $resultadoMaior = $numero2;
        }
        echo "<div class='resultado'>O maior número é: <strong>$resultadoMaior</strong></div>";
        echo "</div>";

        // ----------------------------------------------------
        // Exercício Dia da Semana

        echo "<div class='exercicio'>";
        echo "<h3>Dia da Semana</h3>";
        $diaNum = 1; // 1 = Domingo, 2 = Segunda, etc.
        echo "<p>Número do Dia: <code>$diaNum</code></p>";
        $diaNome = "";
        switch ($diaNum) {
            case 1: $diaNome = "Domingo"; break;
            case 2: $diaNome = "Segunda-feira"; break;
            case 3: $diaNome = "Terça-feira"; break;
            case 4: $diaNome = "Quarta-feira"; break;
            case 5: $diaNome = "Quinta-feira"; break;
            case 6: $diaNome = "Sexta-feira"; break;
            case 7: $diaNome = "Sábado"; break;
            default: $diaNome = "Dia inválido";
        }
        echo "<div class='resultado'>O dia da semana é: <strong>$diaNome</strong></div>";
        echo "</div>";

        // ----------------------------------------------------
        // Exercício Vogal ou Consoante

        echo "<div class='exercicio'>";
        echo "<h3>Vogal ou Consoante</h3>";
        $letra = "b"; // Exemplo de letra
        echo "<p>Letra: <code>$letra</code></p>";
        $resultadoVogalConsoante = "";
        switch (strtolower($letra)) {
            case "a":
            case "e":
            case "i":
            case "o":
            case "u": $resultadoVogalConsoante = "Vogal"; break;
            default: $resultadoVogalConsoante = "Consoante"; break;
        }
        echo "<div class='resultado'>A letra é: <strong>$resultadoVogalConsoante</strong></div>";
        echo "</div>";

        // ----------------------------------------------------
        // Exercício Status do Pedido

        echo "<div class='exercicio'>";
        echo "<h3>Status do Pedido</h3>";
        $status = "enviado"; // Exemplo de status
        echo "<p>Status: <code>$status</code></p>";
        $mensagem = "";
        switch (strtolower($status)) {
            case "pendente": $mensagem = "O pedido está pendente."; break;
            case "enviado": $mensagem = "O pedido foi enviado."; break;
            case "entregue": $mensagem = "O pedido foi entregue."; break;
            default: $mensagem = "Status inválido.";
        }
        echo "<div class='resultado'>Mensagem: <strong>$mensagem</strong></div>";
        echo "</div>";

        // ----------------------------------------------------
        // Contagem 1-10

        echo "<div class='exercicio'>";
        echo "<h3>Contagem 1-10</h3>";
        echo "<div class='resultado'>";
        for ($i = 1; $i <= 10; $i++) {
            echo "<strong>$i</strong> ";
        }
        echo "</div>";
        echo "</div>";

        // ----------------------------------------------------
        // Pares de 1 a 20

        echo "<div class='exercicio'>";
        echo "<h3>Pares de 1 a 20</h3>";
        echo "<div class='resultado'>";
        for ($i = 2; $i <= 20; $i += 2) {
            echo "<strong>$i</strong> ";
        }
        echo "</div>";
        echo "</div>";

        // ---------------------------------------------------- 
        // Tabuada: Defina uma variável com um número (ex: 7) e exiba a tabuada desse número (de 1 a 10).

        echo "<div class='exercicio'>";
        echo "<h3>Tabuada (For)</h3>";
        echo "<div class='resultado'>";
        $numero = 7;
        for ($i = 1; $i <= 10; $i++) {
            echo "<strong>$numero</strong> × <strong>$i</strong> = <strong>" . ($numero * $i) . "</strong><br>";
        }
        echo "</div>";
        echo "</div>";

        // ---------------------------------------------------- //
        // Contagem Regressiva: Faça uma contagem regressiva de 10 até 1.
        echo "<div class='exercicio'>";
        echo "<h3>Contagem Regressiva (while)</h3>";
        echo "<div class='resultado'>";
        $i = 10;
        while ($i >= 1) {
            echo "<strong>$i</strong> ";
            $i--;
        }
        echo "</div>";
        echo "</div>";

        // ---------------------------------------------------- //
        // Soma até 100: Calcule a soma de todos os números de 1 até 100.

        echo "<div class='exercicio'>";
        echo "<h3>Soma até 100 (while)</h3>";
        echo "<div class='resultado'>";

        $i = 1; // Corrigido para começar em 1
        $soma = 0;

        while ($i <= 100) {
            $soma += $i;
            $i++;
        }

        echo "<strong>Soma: $soma</strong>";
        echo "</div>";
        echo "</div>";

        // ---------------------------------------------------- //
        // Sorteio Simples: Use rand(1, 10) dentro de um do-while até que o número sorteado seja 5. Conte e exiba quantas tentativas foram necessárias.

        echo "<div class='exercicio'>";
        echo "<h3>Sorteio Simples (do-while)</h3>";
        echo "<div class='resultado'>";

        $tentativas = 0;

        do {
            $sorteio = rand(1, 10);
            $tentativas++;
            echo "Sorteio: $sorteio <br>";
        } while ($sorteio != 5);

        echo "<strong>Total de tentativas: $tentativas</strong>";
        echo "</div>";
        echo "</div>";

        // ---------------------------------------------------- //
        // Lista de Frutas: Crie um array (vetor) com 5 nomes de frutas. Use um foreach para exibir cada fruta em um item de lista (<li>).

        echo "<div class='exercicio'>";
        echo "<h3>Lista de Frutas (array-vetores)</h3>";
        echo "<div class='resultado'>";

        $frutas = array("Maçã", "Banana", "Laranja", "Uva", "Pera");

        foreach ($frutas as $fruta) {
            echo "<li>$fruta</li>";
        }

        echo "</div>";
        echo "</div>";

        // ---------------------------------------------------- //
        // Soma de Array: Crie um array com 5 números. Calcule e exiba a soma total desses números.

        echo "<div class='exercicio'>";
        echo "<h3>Soma de Array (array-vetores)</h3>";
        echo "<div class='resultado'>";

        $numeros = array(10, 20, 30, 40, 50);
        $soma = 0;

        foreach ($numeros as $numero) {
            $soma += $numero;
        }

        echo "<strong>Soma: $soma</strong>";
        echo "</div>";
        echo "</div>";

        // ---------------------------------------------------- //
        // Array Associativo: Crie um array associativo para um "Aluno" contendo as chaves "nome", "idade" e "curso". Exiba as informações formatadas (ex: "Nome: [valor]").

        echo "<div class='exercicio'>";
        echo "<h3>Array Associativo (array-associativo)</h3>";
        echo "<div class='resultado'>";

        $aluno = array(
            "nome" => "Vitória",
            "idade" => 17,
            "curso" => "TI"
        );

        echo "Nome: " . $aluno["nome"] . "<br>";
        echo "Idade: " . $aluno["idade"] . "<br>";
        echo "Curso: " . $aluno["curso"] . "<br>";

        echo "</div>";
        echo "</div>";
        ?>
    </div>
</body>
</html>


