 <form action="" method="post">
     <input type="hidden" name="id" value="<?php echo $boek->id; ?>">
     <label for="titel">Title:</label><br>
     <input type="text" id="titel" name="titel" value="<?= htmlentities($boek->title); ?>"><br>
     <label for="auteur">Author:</label><br>
     <input type="text" id="auteur" name="auteur" value="<?= htmlentities($boek->author); ?>"><br>
     <label for="isbn">ISBN:</label><br>
     <input type="text" id="isbn" name="isbn" value="<?= htmlentities($boek->isbn); ?>"><br><br>
     <input type="submit" value="Update" name="knop">
 </form>