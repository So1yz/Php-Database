<?php
// auteur: Yusuf
// functie: verwijder een bier op basis van de id
include 'functions.php';

// Haal fiets uit de database
if(isset($_GET['id'])){

    // test of insert gelukt is
    if(deleteRecord($_GET['id']) == true){
        echo '<script>alert("Fietscode: ' . $_GET['id'] . ' is verwijderd")</script>';
        echo "<script> location.replace('index.php'); </script>";
    } else {
        echo '<script>alert("Fiets is NIET verwijderd")</script>';
    }
}

function deleteRecord($id){
 
    // Connect database
    $conn = connectDb();
    // Maak een query 
    $sql = "
    DELETE FROM " . 'fietsen' . 
    " WHERE id = :id";
 
    // Prepare query
    $stmt = $conn->prepare($sql);
 
    // Uitvoeren
    $stmt->execute([
        ':id' => $id
    ]);
 
    // test of database actie is gelukt
    $retVal = ($stmt->rowCount() == 1) ? true : false ;

    // Als verwijderen gelukt is, hernummer de IDs zodat ze weer 1..N zijn
    if ($retVal) {
        // lokale telvariabele resetten
        $conn->exec("SET @count = 0");
        // alle ids opnieuw nummeren op volgorde
        $conn->exec("UPDATE fietsen SET id = (@count := @count + 1) ORDER BY id");
        // AUTO_INCREMENT weer laten aansluiten op hoogste id
        $conn->exec("ALTER TABLE fietsen AUTO_INCREMENT = 1");
    }

    return $retVal;
}

?>