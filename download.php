<?php
$file=$_GET['file'];
$path="upload/".$file;
if(file_exists($path)){
    header("content-disposition:attachment; filename=".$file);
    header("content-type:application/octet-stream");
    readfile($path);
}else{
    echo "file not found";
}
?>
