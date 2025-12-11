<!DOCTYPE html>
<head>
    <title>NBA</title>
    <meta charset="UTF-8">
    <link rel="icon" href="images/favicon.png">
    <meta name="author" content="Dawid Tarnawa">
    <link rel="stylesheet" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    .formularz {
        text-align: center;
    }

    h2 {
        font-size: 2em;
        text-align: center;
    }
    h3 {
        font-size: 1.5em;
        text-align: center;
    }
    .wpis {
        width: 10%;
    }
    .opinia{
        text-align: center;
        font-weight: bold;
        font-size: 2em;
    }
    .tekst{
        text-align: center;
        font-size: 1.2em;
    }
    li{
        margin-left: -3.5%;
    }
    body{
        background-color: #fadf72;
        
    }
   
    </style>
</head>
<body>
 
    <header>
        <img src="images/baner.png" alt="Opis zdjęcia"> 
    </header>
    
    <nav>
        <ul>
            <li><a href="index.html">Historia NBA</a></li>
            <li><a href="index2.html">Drużyny</a></li>
            <li><a href="index4.html">Bilety</a></li>
            <li><a href="index.php">Opinie</a></li>
            <li><a href="index5.html">Kontakt</a></li>
        </ul>
    </nav>
    <div id="book">
        <div>
            <h2 >Opinie</h2>

            <div>
                <div>
                    <h3>Dodaj swój wpis</h3>
                    <form action="index.php" class="formularz" method="POST">
                        <div>
                            <label for="title" >Tekst</label>
                            <input type="text" placeholder="Opinia" name="title" id="title" minlength="5" maxlength="50"class="wpis" required/>
                        </div>
                        <div >
                            <label for="author" >Twoja nazwa</label>
                            <input type="text" placeholder="Jan Kowalski" name="author" id="author" class="wpis" required  minlength="5" maxlength="50" />
                        </div>
                        <div>
                            <input type="submit" value="Dodaj wpis" />
                        </div>

                        <?php
                            include 'DB.php';

                            if($_SERVER["REQUEST_METHOD"] == "POST") {
                                if(empty($_REQUEST['title']) || empty($_REQUEST['author'])) {
                                    echo 'Pola nie mogą być puste!';
                                    return;
                                }

                                $title = $_REQUEST["title"];
                                $author = $_REQUEST["author"];

                                try {
                                    $sql = "INSERT INTO posts (title, author) VALUES (?, ?)";
                                    $stmt= $conn->prepare($sql);
                                    $stmt->execute([$title, $author]);
                                    $_POST = array();
                                    $message = "Dodano nowy wpis!";
                                    echo "<h2 class='text-medium'>Dodano nowy wpis!</h2>";
                                } catch(PDOException $e) {
                                    echo "Error: " . $e->getMessage();
                                }

                            }
                        ?>
                    </form>
                </div>

                <div >
                    <h3 >Ostatnie wpisy:</h3>
                    <ul >
                       
                    <?php
                        include 'db.php';

                        try {
                            $sql = "SELECT * FROM posts LIMIT 15";
                            $stmt = $conn->query($sql);

                            if ($stmt->rowCount() > 0) {
                                while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<li class='formularz'";
                                    echo "<h3 class='opinia'>" . htmlspecialchars($row["title"]) . "</h3>";
                                    echo "<p class='tekst'>Autor: " . htmlspecialchars($row["author"]) . "</p>";
                                    echo "</li>";
                                }
                            } else {
                                echo "Brak komentarzy.";
                            }
                        } catch(PDOException $e) {
                            echo "Error: " . $e->getMessage();
                        }
                    ?>
                
                    </ul>
                </div>

            </div>

        </div>
        
                  
                
</body>