<?php
$db=new mysqli("localhost","root","","siakaddb_infc");
if($db){
    // echo"Koneksi berhasil";
}else{
    echo"Koneksi gagal";
}
?>