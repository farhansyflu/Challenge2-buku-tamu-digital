<?php
require "tambah.php";
function hapusPesan($id){
    global $db;

    mysqli_query($db, "DELETE FROM bukutamu WHERE id = $id");

    return mysqli_affected_rows($db);
    }

$id = $_GET["id"];

        if(hapusPesan($id) > 0){
            echo "<script>
                alert('Pesan berhasil dihapus!')
                document.location.href = 'index.php'
                </script>";
        } else{
            echo "<script>
                alert('Pesan gagal dihapus!')
                document.location.href = 'index.php'
                </script>";
        }     
?>