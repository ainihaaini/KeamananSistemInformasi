<!DOCTYPE html>
<html>
<head>
    <title>AINH Shift 10 Cipher</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
        }

        .container{
            width:700px;
            margin:30px auto;
            background:#ffd6e7;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }

        h2{
            text-align:center;
            margin-bottom:30px;
        }

        label{
            font-weight:bold;
            display:block;
            margin-top:15px;
            margin-bottom:8px;
        }

        input{
            width:100%;
            padding:12px;
            border:1px solid #8585ff;
            border-radius:5px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            padding:12px;
            margin-top:20px;
            background:#4a56e2;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
        }

        button:hover{
            background:#3644d1;
        }

        .box{
            margin-top:20px;
            padding:15px;
            border-radius:5px;
            border:1px solid #ddd;
        }

        .enkripsi{
            border-left:5px solid #8ecae6;
            background:#eaf7ff;
        }

        .dekripsi{
            border-left:5px solid #a8dadc;
            background:#f0ffff;
        }

    </style>

</head>
<body>

<div class="container">

    <h2>AINH Shift 10 Cipher</h2>

    <form method="post">

        <label>Masukkan Teks</label>
        <input type="text" name="plaintext" value="<?php echo isset($_POST['plaintext']) ? $_POST['plaintext'] : ''; ?>" 
        required>

        <label>Nilai Pergeseran Caesar</label>
        <input type="number" value="10" readonly>

        <button type="submit">
            Proses Enkripsi & Dekripsi
        </button>

    </form>

<?php

function ainhEncrypt($text) {
    $hasil = "";
    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        if (ctype_alpha($char)) {
            $base = ctype_upper($char) ? ord('A') : ord('a');
            $hasil .= chr((ord($char) - $base + 10) % 26 + $base);

        } else {
            $hasil .= $char;
        }
        }
        return $hasil;
    }

    function ainhDecrypt($text)
    {
        $hasil = "";
        for ($i = 0; $i < strlen($text); $i++) {
            $char = $text[$i];
            if (ctype_alpha($char)) {
                $base = ctype_upper($char) ? ord('A') : ord('a');
                $hasil .= chr((ord($char) - $base - 10 + 26) % 26 + $base);
            } else {
                $hasil .= $char;
            }
        }
        return $hasil;

    }

    if(isset($_POST['plaintext'])) {
        $plaintext = $_POST['plaintext'];

        $ciphertext = ainhEncrypt($plaintext);
        $dekripsi = ainhDecrypt($ciphertext);

    ?>

    <div class="box enkripsi">
        <h3>HASIL ENKRIPSI</h3>
        <p><?php echo $ciphertext; ?></p>
    </div>

    <div class="box dekripsi">
        <h3>HASIL DEKRIPSI</h3>
        <p><?php echo $dekripsi; ?></p>
    </div>

    <?php
    }
    ?>   