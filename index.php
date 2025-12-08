<?php
require "tambah.php";

$datas = query("SELECT * FROM bukutamu ORDER BY id DESC");

    if(isset($_POST["submit"])){
    
        if(kirimPesan($_POST) > 0){
            echo "<script>
                alert('Pesan berhasil dikirim')
                document.location.href = 'index.php'
                </script>";
        } else{
            echo "<script>
                alert('Pesan berhasil dikirim')
                document.location.href = 'index.php'
                </script>";
        }
        
    };

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

<body>
    <div class="wrapper">
        <h1 style="font-size: 2.5em;">Buku Tamu</h1>
     <div style="display: flex; gap:100px; justify-content:center; align-items: center; flex-direction:column;">
         <div class="container">
            <form action="" method="post" >
                <div style="display: flex; gap:25px;">
                    <div style="display: flex; flex-direction: column;">
                        <div>
                            <label for="nama">Nama :</label>
                            <input type="text" name="nama" id="nama" required>
                        </div>
                        <br>
                        <div>
                            <label for="email">Email :</label>
                            <input type="text" name="email" id="email" required>
                        </div>
                        <br>
                        <button style="width:100%" name="submit">Kirim Pesan</button>
                    </div>
                    <div>
                        <textarea placeholder="Tulis pesan disini..." type="text" name="pesan" required></textarea>
                    </div>
                </div>
            </form>
        </div>

        <div class="container" style="width: 80%; height: 500px; gap:25px; justify-content: center; align-items:start;" >
            <h1 style="margin-bottom:25px;">Daftar Pesan</h1>
                <div style="overflow-y: auto; height:410px;">
                     <?php foreach($datas as $data ) : ?>
                        <div style="display: flex; justify-content :center; align-items: center; gap:25px; margin:6px 10px 0px 0px;">
                            <div class="content-container" style="display:flex; flex-direction:column; gap:10px;">
                                 <div style="display: flex;">
                                        <p style="color: blue;"><?= $data["nama"] ?> <span style=" color: rgba(124, 104, 255, 1);">(<?= $data["email"] ?>)</span></p>
                                 </div>
                                 <div>
                                         <p><?= $data["pesan"] ?></p>
                                 </div>
                            </div>
                            <div>
                                <a class="btnHapus" href="hapus.php?id=<?= $data["id"] ?>" name="delete" onclick="return confirm('Apakah anda yakin ingin menghapus?')">Hapus</a>
                            </div>
                         </div>
                    <?php endforeach ?>
                </div>               
        </div>
     </div>
       
    </div>
</body>
</html