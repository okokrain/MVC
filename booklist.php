<?php

if (count($boekenArray) > 0 )
{
    echo "<table>";
    echo "<tr>";
    echo "<th>id</th>";
    echo "<th>title</th>";
    echo "<th>author</th>";
    echo "<th>isbn</th>";
    echo "<th>details</th>";
    echo "<th>verwijderen</th>";
    echo "<th>pas aan</th>";
    echo "</tr>";


    foreach ($boekenArray as $boek)
    {
        echo "<tr>";
        echo "<td>" . $boek->id . "</td>";
        echo "<td>" . $boek->title . "</td>";
        echo "<td>" . $boek->author . "</td>";
        echo "<td>" . $boek->isbn . "</td>";
        echo "<td><a href='?id= {$boek->id}'>details</a></td>";
        echo "<td><a href='?verwijder= {$boek->id}'>verwijderen</a></td>";
        echo "<td><a href='?pasaan= {$boek->id}'>pas aan</a></td>";
        echo "</tr>";
    }

    echo "</table>";

}
else
{
    echo "Geen boeken gevonden!";
}