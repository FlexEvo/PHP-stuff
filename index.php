<html>
    <head>
        <title>Yeah</title>
    </head>

    <body>
        <?php
        require_once 'class.php';
        $moto = new Car("Merc", "Green");

        $moto->setColor("Blue");
        echo $moto->getColor();
        ?>
</body>
 </html>   