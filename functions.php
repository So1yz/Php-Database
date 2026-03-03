<?php
// Auteur : Yusuf
// Functie: eigen gemaakte functies

// Initialisatie

function nl(){
    echo "<br>";
}

function nls($aantal_regels){
    for($i=0;$i<$aantal_regels;$i++){
        echo "<br>";
    }   
}

function printMijnNaam(){
   echo "Mijn naam is: yusuf";
   nl();
}

function crudMain(){
     // Menu-item   insert
    $txt = "
    <h1>Crud Fietsen</h1>
    <nav>
        <a href='insert.php'>Toevoegen nieuwe fiets</a>
    </nav><br>";
    echo $txt;
 
    // Haal alle fietsen record uit de tabel
    $result = getData("fietsen");
 
    //print table
    printCrudTabel($result);
}


function connectDb(){
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "Fietsenmaker";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        // set the PDO error mode to exception
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
        echo "Connected successfully";
    } catch(PDOException $e) {

        echo "Connection failed: " . $e->getMessage();
        exit;
    }
}


function getData($table){
    // connect database bieren
    $conn=connectDb();

    // SQL-querie opstellen
    $sql = "SELECT * FROM $table";

    // SQL querie naar de DB-server sturen
    $stmt = $conn->prepare($sql);

    // SQL queries uitvoeren
    $stmt->execute();

    // Haal alle rijen op
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $rows;
}

function printCrudTabel($result){

    echo "<table border='1'>";
    echo "<tr>";
    foreach ($result[0] as $key => $value) {
        echo "<th>$key</th>";
    }
    // Extra kolommen voor acties
    echo "<th>Change</th>";
    echo "<th>DEL</th>";
    echo "</tr>";

    foreach ($result as $row) {
        echo "<tr>";
        // Neem aan dat de primaire sleutel 'id' heet
        $id = $row['id'];
        foreach ($row as $value) {
            echo "<td>$value</td>";
        }
        // Actie-knoppen
        echo "<td><a href='update.php?id=$id'>Change</a></td>";
        echo "<td><a href='delete.php?id=$id' onclick=\"return confirm('Weet je zeker dat je deze fiets wilt verwijderen?');\">DEL</a></td>";
        echo "</tr>";
    }
    echo "</table>";


}
