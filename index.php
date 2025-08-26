<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boekenlijst van amina</title>
</head>

<body>
    <?php
    require 'inc/config.inc.php';
    require 'models/book.php';
    require_once 'controllers/bookcontroller.php';

    $ctr = new BookController();

    if (isset($_GET['verwijder'])) {
        $ctr->deleteBook($_GET['verwijder']);
    }

    

    if (isset($_GET['voegtoe'])) {
        if (isset($_POST['knop'])) {
            $ctr->newBook($_POST['naam'], $_POST['auteur'], $_POST['isbn']);
        } else {
    ?>
            <h3>Boek Toevoegen:</h3>
            <form method="post" action="">
                <p>titel:</p><input type="text" name="naam" required>
                <p>auteur:</p><input type="text" name="auteur" required>
                <p>isbn:</p><input type="text" name="isbn" required>
                <p><input type="submit" value="voeg toe" name="knop"></p>
            </form>
    <?php
        }
    }

if (isset($_GET['pasaan'])) {
        if (isset($_POST['knop'])) {
            $ctr->updateBook($_POST['id'], $_POST['titel'], $_POST['auteur'], $_POST['isbn']);
        }
         else 
        {
            $ctr->showupdateform($_GET['pasaan']);
        }
    }

    if (isset($_GET['id'])) {
        $ctr->showBook($_GET['id']);
    } else {
        $ctr->index();
    }
    ?>
        <h3><a href="?voegtoe">Toevoegen</a></h3>

</body>

</html>

