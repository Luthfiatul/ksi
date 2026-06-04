<?php

function enkripsi($teks)
{
    $alfabet = array(
        'A','B','C','D','E','F','G','H','I','J','K','L','M',
        'N','O','P','Q','R','S','T','U','V','W','X','Y','Z'
    );

    $hasil = "";
    for ($i = 0; $i < strlen($teks); $i++) {
        $char = strtoupper($teks[$i]);
        if (ctype_alpha($char)) {
            $index = array_search($char, $alfabet);
            $indexBaru = ($index + 3) % 26;
            $hasil .= $alfabet[$indexBaru];
        } else {
            $hasil .= $char;

        }
    }

    return $hasil;
}

function dekripsi($teks)
{
    $alfabet = array(
        'A','B','C','D','E','F','G','H','I','J','K','L','M',
        'N','O','P','Q','R','S','T','U','V','W','X','Y','Z'
    );

    $hasil = "";

    for ($i = 0; $i < strlen($teks); $i++) {

        $char = strtoupper($teks[$i]);

        if (ctype_alpha($char)) {

            $index = array_search($char, $alfabet);

            $indexBaru = ($index - 3 + 26) % 26;

            $hasil .= $alfabet[$indexBaru];

        } else {

            $hasil .= $char;

        }
    }

    return $hasil;
}

$plaintext = "";
$enkripsi = "";
$dekripsi = "";

if(isset($_POST['proses']))
{
    $plaintext = $_POST['plaintext'];
    $enkripsi = enkripsi($plaintext);
    $dekripsi = dekripsi($enkripsi);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Program Kriptografi Sederhana</title>

    <style>

body{
    font-family: Arial, sans-serif;
}

.container{
    width: 500px;
    margin: 50px auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 12px;
}

h2{
    text-align: center;
    color: blue;
}

input[type=text]{
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    margin-bottom: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
}

button{
    background-color: green;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
}

button:hover{
    background-color: darkgreen;
}

.hasil{
    margin-top: 15px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 10px;
}

</style>


</head>
<body>

<div class="container">

    <h2>Program Kriptografi Sederhana</h2>

    <form method="POST">

        <label>Masukkan Plaintext :</label>

        <input type="text"
               name="plaintext"
               placeholder="Contoh: HALO DUNIA"
               required>

        <button type="submit" name="proses">
            Proses
        </button>

    </form>

    <?php
    if(isset($_POST['proses']))
    {
    ?>
        <div class="hasil">

            <h3>Hasil</h3>

            <p>
                <b>Plaintext :</b>
                <?php echo $plaintext; ?>
            </p>

            <p>
                <b>Enkripsi :</b>
                <?php echo $enkripsi; ?>
            </p>

            <p>
                <b>Dekripsi :</b>
                <?php echo $dekripsi; ?>
            </p>

        </div>
    <?php
    }
    ?>

</div>

</body>
</html>