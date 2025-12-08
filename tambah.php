<?php
$db = mysqli_connect("localhost", "root", "12345","bukutamufarhan", 3308);

function kirimPesan($data){
    global $db;
    $nama = $data["nama"];
    $email = $data["email"];
    $pesan = $data["pesan"]; 
    
    $query = "INSERT INTO bukutamu (nama, email, pesan) VALUES (?, ?, ?)";

    $stmt = $db->prepare($query);
    $stmt->bind_param("sss", $nama, $email, $pesan);
    $stmt->execute();
    return $stmt->affected_rows;
}
function query($query){
    global $db;
    $result = mysqli_query($db, $query);
    $rows = [];
    while ( $row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}
?>