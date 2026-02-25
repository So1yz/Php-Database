<?php
    // functie: update fiets
    // auteur: Yusuf

    require_once('functions.php');

    // Test of er op de wijzig-knop is gedrukt 
    if(isset($_POST['btn_wzg'])){

        // test of update gelukt is
        if(updateRecord($_POST) == true){
            echo "<script>alert('Fiets is gewijzigd')</script>";
        } else {
            echo '<script>alert("Fiets is NIET gewijzigd")</script>';
        }
    }

    // Test of id is meegegeven in de URL
    if(isset($_GET['id'])){  
        // Haal alle info van de betreffende id $_GET['id']
        $id = $_GET['id'];
        $row = getRecord($id);
      } else {
          echo "Geen id opgegeven<br>";
          exit;
      }

      // selecteer de rij van de opgeven id uit de table fietsen
function getRecord($id){
    // Connect database
    $conn = connectDb();
 
    // Select data uit de opgegeven table methode prepare
    $sql = "SELECT * FROM " . 'fietsen' . " WHERE id = :id";
    $query = $conn->prepare($sql);
    $query->execute([':id'=>$id]);
    $result = $query->fetch();
 
    return $result;
}

// werk een bestaande fiets bij op basis van formulierdata
function updateRecord($post){
    // Connect database
    $conn = connectDb();

    // SQL-update query
    $sql = "UPDATE fietsen 
            SET merk = :merk,
                type = :type,
                prijs = :prijs
            WHERE id = :id";

    // Waarden uit het formulier halen (met eenvoudige fallback)
    $id    = $post['id'] ?? null;
    $merk  = $post['merk'] ?? '';
    $type  = $post['type'] ?? '';
    $prijs = $post['prijs'] ?? 0;

    if ($id === null || $merk === '' || $type === '' || $prijs <= 0) {
        return false;
    }

    $values = [
        ':id'    => $id,
        ':merk'  => $merk,
        ':type'  => $type,
        ':prijs' => $prijs
    ];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($values);
        // als query zonder fout is uitgevoerd, beschouwen we het als geslaagd
        return true;
    } catch (PDOException $e) {
        // eventueel foutmelding tonen tijdens ontwikkeling
        // echo "Fout bij updaten: " . $e->getMessage();
        return false;
    }
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Wijzig Fiets</title>
</head>
<body>
  <h2>Wijzig Fiets</h2>
  <form method="post">
    
    <input type="hidden" id="merk" name="id" required value="<?php echo $row['id']; ?>"><br>
    <label for="merk">Merk:</label>
    <input type="text" id="merk" name="merk" required value="<?php echo $row['merk']; ?>"><br>

    <label for="type">Type:</label>
    <input type="text" id="type" name="type" required value="<?php echo $row['type']; ?>"><br>

    <label for="prijs">Prijs:</label>
    <input type="number" id="prijs" name="prijs" required value="<?php echo $row['prijs']; ?>"><br>

    <button type="submit" name="btn_wzg">Wijzig</button>
  </form>
  <br><br>
  <a href='index.php'>Home</a>
</body>
</html>