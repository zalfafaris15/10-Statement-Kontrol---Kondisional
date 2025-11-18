<html>
<head>
    <title>Mencari Status Bilangan</title>
</head>
<body>

<h1>Mencari Status Bilangan</h1>

<?php

$bilangan = $_POST['bil'];

// cara ke - 1
// Menggunakan nested if
if ($bilangan > 0)
{
    echo "<p>Bilangan ".$bilangan." adalah positif</p>";
}
else
{
    if ($bilangan < 0)
    {
        echo "<p>Bilangan ".$bilangan." adalah negatif</p>";
    }
    else
    {
        echo "<p>Bilangan ".$bilangan." adalah nol</p>";
    }
}

// cara ke - 2
// Menggunakan if...else if...else (Secara fungsional sama dengan cara ke-1, tetapi lebih rapi)
if ($bilangan > 0)
{
    $status = "positif";
}
else
{
    if ($bilangan < 0)
    {
        $status = "negatif";
    }
    else
    {
        $status = "nol";
    }
}

echo "<p>Bilangan ".$bilangan." adalah bilangan ".$status."</p>";

?>
</body>
</html>