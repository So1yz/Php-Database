<?php
// insert.php
// Function: Form and database insert for fietsen
// Author: Yusuf 

// Connect to database
require_once('functions.php');

echo "<h1>Insert Fiets</h1>";

// Check if form was submitted
if (isset($_POST['btn_ins'])) {
    if (insertRecord($_POST)) {
        echo "<script>alert('Fiets is toegevoegd');</script>";
    } else {
        echo "<p style='color:red;'>Er is een fout opgetreden bij het toevoegen van de fiets.</p>";
    }
}

// Function to insert record
function insertRecord($post): bool {
    $retVal = false;

    // Connect to DB
    $conn = connectDb();

    // SQL query (id is auto-incremented)
    $sql = "INSERT INTO fietsen (merk, type, prijs) VALUES (:merk, :type, :prijs)";

    // Map form inputs to query values
    $merk  = $post['merk'] ?? '';
    $type  = $post['type'] ?? '';
    $prijs = $post['prijs'] ?? 0;

    // Simple validation
    if ($merk === '' || $type === '' || $prijs <= 0) {
        echo "<p style='color:red;'>Vul alle velden correct in.</p>";
        return false;
    }

    $values = [
        ':merk'  => $merk,
        ':type' => $type,   
        ':prijs' => $prijs
    ];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($values);
        $retVal = true;
    } catch (PDOException $e) {
        echo "<p style='color:red;'>Database error: " . $e->getMessage() . "</p>";
    }

    return $retVal;
}
?>

<html>
<body>
    <form method="post">
        <label for="merk">Merk:</label>
        <input type="text" id="merk" name="merk" required><br><br>

        <label for="type">Type:</label>
        <input type="text" id="type" name="type" required><br><br>

        <label for="prijs">Prijs:</label>
        <input type="number" id="prijs" name="prijs" required><br><br>

        <button type="submit" name="btn_ins">Insert</button>
    </form>

    <br>
    <a href='index.php'>Home</a>
</body>
</html>