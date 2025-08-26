<?php

class BookController
{
    private $book;

    public function __construct()
    {
        $this->book = new book();
    }

    public function index()
    {
        $boekenArray = $this->book->showAll();
        include 'views/booklist.php';
    }

    public function showBook($id)
    {
        if (!is_null($id)) {
            $this->book->load($id);
        }
        $boek = $this->book;
        include 'views/bookdetails.php';
    }

    public function newBook($titel, $auteur, $isbn)
    {
        $result = "";
        if (strlen($titel) > 0 && strlen($auteur) > 0 && strlen($isbn) > 0) {
            $this->book->title = htmlentities($titel);
            $this->book->author = htmlentities($auteur);
            $this->book->isbn = htmlentities($isbn);
            if ($this->book->saveNew()) 
            {
                $result = $this->book->title . " is toegevoegd!";
            }
             else
              {
                $result = "Fout bij toevoegen" . $this->book->title . "!";
            }
        } else {
            $result = "Vul alle velden in!";
        }
        include 'views/newbookresult.php';
    }

    public function deleteBook($id)
    {
       if (!is_null($id)) 
       {
           $this->book->load($id);

           if ($this->book->delete()) 
           {
               $result = "boek met id {$id} is verwijderd!";
           } 
           else 
           {
               $result = "Boek met id {$id} is niet gevonden!";
           }
              include 'views/deletebookresult.php';
       }
        
    }

    public function showupdateform($id)
    {
        if (!is_null($id)) 
        {
            $this->book->load($id);
            $boek = $this->book;
            include 'views/updatebookform.php';
        }
    }   

    public function updateBook($id, $titel, $auteur, $isbn)
    {
        $result = "";
        if (strlen($id) > 0 && strlen($titel) > 0 && strlen($auteur) > 0 && strlen($isbn) > 0) 
        {
            $this->book->id = $id;
            $this->book->title = htmlentities($titel);
            $this->book->author = htmlentities($auteur);
            $this->book->isbn = htmlentities($isbn);
            if ($this->book->update()) 
            {
                $result = $this->book->title . " is aangepast!";
            } 
            else 
            {
                $result = "Fout bij aanpassen" . $this->book->title . "!";
            }
        } 
        else 
        {
            $result = "Vul alle velden in!";
        }
        include 'views/updatebookresult.php';
    }
}
