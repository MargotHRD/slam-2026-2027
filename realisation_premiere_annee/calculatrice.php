<!Doctype html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculatrice</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background: linear-gradient(135deg, #eef2ff, #dbeafe);
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .calculatrice {
            width: min(100%, 520px);
            padding: 32px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 18px 45px rgba(30, 64, 175, 0.14);
        }

        h1 {
            margin: 0 0 24px;
            color: #1d4ed8;
            text-align: center;
        }

        form {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        input,
        select,
        button {
            min-width: 0;
            height: 48px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font: inherit;
        }

        input {
            flex: 1;
            width: 100%;
            padding: 0 12px;
        }

        select {
            padding: 0 12px;
            background: #f8fafc;
        }

        input:focus,
        select:focus {
            border-color: #3b82f6;
            outline: 3px solid rgba(59, 130, 246, 0.18);
        }

        button {
            padding: 0 16px;
            border: 0;
            background: #2563eb;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }

        button:hover {
            transform: translateY(-1px);
            background: #1d4ed8;
        }

        .resultat {
            margin-top: 22px;
            padding: 14px 16px;
            border-radius: 10px;
            background: #eff6ff;
            color: #1e40af;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        @media (max-width: 480px) {
            .calculatrice {
                padding: 24px 18px;
            }

            form {
                flex-wrap: wrap;
            }

            form input {
                flex-basis: calc(50% - 24px);
            }

            button {
                width: 100%;
            }
        }
    </style>
</head>

<body>
<main class="calculatrice">
<h1>Calculatrice</h1>
<form method="POST" action="#">
<input type="number" step="0.01" name="n1" aria-label="Premier nombre">
<select name="op">
    <option value="+">+</option>
    <option value="-">-</option>
    <option value="*">*</option>
    <option value="/">/</option>
</select>
<input type="number" step="0.01" name="n2" aria-label="Deuxième nombre">
<button type="submit" name="b1">Calculer</button>
</form>

<?php
$n1=$_POST['n1'];
$op=$_POST['op'];
$n2=$_POST['n2'];

    if (isset ($_POST['b1'])){
    echo '<div class="resultat">Résultat du calcul ' . $n1 . ' ' . $op . ' ' . $n2 . ' : ';

        if ($op=="+"){  
        echo $n1+$n2;
        }
        elseif ($op=="-"){
        echo $n1-$n2;
        }

        elseif ($op=="*"){
        echo $n1*$n2;
        }
        elseif ($op=="/"){  
            if ($n2==0){
            echo" Division par zéro impossible";
            } else{
            echo $n1/$n2;
            }
        }
    echo '</div>';
    }
?>

</main>
</body>
</html>