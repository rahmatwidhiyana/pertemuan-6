<?php
include "koneksi.php";
 //sql to create database
 $sql = "CREATE TABLE barang (
 id int(11) NOT NULL,
 nama varchar(40) DEFAULT NULL,
 hrg double DEFAULT NULL,
 jml int(11) DEFAULT NULL,
 keterangan varchar(100) DEFAULT NULL,
 foto varchar(200) DEFAULT NULL,
 PRIMARY KEY (id)
 )";
if ($conn->query($sql)=== TRUE) {
    echo " Table user created successfully";
} else {
    echo "Error creating table: " .$conn->error; 
}

$conn->close();
?>