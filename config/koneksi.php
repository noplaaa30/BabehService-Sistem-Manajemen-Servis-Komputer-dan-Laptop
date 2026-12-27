<?php
$conn = mysqli_connect('localhost', 'ctbhdntc_babehservice', 'IF25E#1#1', 'ctbhdntc_babehservice_database');

if(!$conn){
    die("Koneksi database gagal: " . mysqli_connect_error());
}