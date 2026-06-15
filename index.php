<?php
// Obtener la zona horaria del navegador
if (isset($_COOKIE['timezone_offset'])) {
    $offset = $_COOKIE['timezone_offset'];
} else {
    $offset = 0;
}
$timezone = 'Etc/GMT' . ($offset > 0 ? '-' : '+') . abs($offset / 60);
date_default_timezone_set($timezone);

$file = "chat.txt";
$max_messages = 10;

// Deshabilitar caché (importante para Opera Mini)
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

// Guardar mensaje
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim(strip_tags($_POST["user"]));
    $msg = trim(strip_tags($_POST["msg"]));
    if ($user != "" && $msg != "") {
        $time = date("d M H:i"); // Hora de Argentina
        $line = "[$time] $user: $msg\n";
        file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
        
        // Borrar mensajes viejos
        $lines = file($file);
        if (count($lines) > $max_messages) {
            $lines = array_slice($lines, -$max_messages);
            file_put_contents($file, implode("", $lines));
        }
    }
    // Refrescar después de enviar
    echo "<meta http-equiv='refresh' content='0;url=index.php'>";
    exit;
}

// Función para convertir links en incrustaciones
function convertir_links($texto) {
    $patron = '/(https?:\/\/[^\s]+)/';
    $reemplazo = '<a href="$1" target="_blank">$1</a>';
    return preg_replace($patron, $reemplazo, $texto);
}

// Función para convertir imágenes en incrustaciones
function convertir_imagenes($texto) {
    $patron = '/(https?:\/\/([^\s]+)\.(jpg|bmp|ico|jpeg|png|gif))/i';
    $reemplazo = '<a href="$1" target="_blank"><img src="$1" style="max-width: 100%; height: auto;"></a>';
    return preg_replace($patron, $reemplazo, $texto);
}

// Modo oscuro
$modo_oscuro = isset($_COOKIE['modo_oscuro']) ? $_COOKIE['modo_oscuro'] : 'false';
if (isset($_GET['modo_oscuro'])) {
    $modo_oscuro = $_GET['modo_oscuro'];
    setcookie('modo_oscuro', $modo_oscuro, time() + 31536000); // 1 año
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mini Chat</title>
    <style>
        <?php if ($modo_oscuro == 'true') { ?>
            body {
                background-color: #333;
                color: #fff;
            }
            .chat {
                background-color: #444;
                border-color: #555;
            }
            .form-box {
                background-color: #444;
                border-color: #555;
            }
            .button {
                background-color: #666;
                color: #fff;
                padding: 4px 6px;
                text-decoration: none;
                font-size: 12px;
                margin-bottom: 4px;
                display: inline-block;
            }
        <?php } else { ?>
            body {
                background-color: #f2f2f2;
                color: #000;
            }
            .chat {
                background-color: #fff;
                border-color: #ccc;
            }
            .form-box {
                background-color: #fff;
                border-color: #ccc;
            }
            .button {
                background-color: #007bff;
                color: #fff;
                padding: 4px 6px;
                text-decoration: none;
                font-size: 12px;
                margin-bottom: 4px;
                display: inline-block;
            }
        <?php } ?>
        .chat {
            height: 150px;
            overflow: auto;
            font-size: 12px;
            padding: 5px;
        }
        .msg {
            margin-bottom: 10px;
        }
        .form-box {
            margin-top: 5px;
            padding: 5px;
        }
        input {
            font-size: 12px;
            width: 95%;
            margin-bottom: 3px;
        }
        img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>
<body>
    <a class="button" href="index.php?modo_oscuro=<?php echo $modo_oscuro == 'true' ? 'false' : 'true'; ?>">
        <?php echo $modo_oscuro == 'true' ? 'Light Mode' : 'Dark Mode'; ?>
    </a>
    <a class="button" href="index.php">Refresh Chat</a>
    <a class="button" href="                   
    <div class="chat">
        <a id="top"></a>
        <?php
        if (file_exists($file)) {
            $lines = file($file);
            foreach ($lines as $l) {
                $l = htmlspecialchars($l, ENT_QUOTES, 'UTF-8');
                $l = convertir_links($l);
                $l = convertir_imagenes($l);
                echo "<div class='msg'>" . $l . "</div>";
            }
        } else {
            echo "No messages yet";
        }
        ?>
        <a id="bottom"></a>
    </div>
    <div class="form-box">
        <form method="post">
            <input type="text" name="user" placeholder="Your name"><br>
            <input type="text" name="msg" placeholder="Type message"><br>
            <input type="submit" value="Send">
        </form>
    </div>
</body>
</html>
