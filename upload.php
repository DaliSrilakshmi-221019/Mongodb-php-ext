<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File upload  and download</title>
    <style>
        body{
            font-family:Arial;
            background:#f4f6f8;
            text-align:center;

        }
        .box{
            width:400px;
            margin:50px auto;
            padding:20px;
            background:white;
            border-radius:8px;
            box-shadow:0 0 10px#ccc;
        }
        input[type=file]{
            padding:10px;
        }
        button{
            padding:10px 20px;
            background:#4caf50;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }
        .success{
            color:green;
            margin-top:10px;
        }
        </style>
</head>
<body>
<div class="box">
    <h2>Upload File</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="myfile" required><br><br>
        <button type="submit" name="upload">Upload</button>
    </form>
<?php
if(isset($_POST['upload'])){
    $FileName=$_FILES['myfile']['name'];
    $tmpName=$_FILES['myfile']['tmp_name'];
    $folder="upload/";
    if(move_uploaded_file($tmpName,$folder.$FileName)){
        echo"<p class='success'>File Uploaded</p>";
        echo"<a href='download.php?file=$FileName'>
        <button>Download file</button>
        </a>";}
        else{
            echo"upload fail";
        }
    }
    ?>
</div>
</body>
</html>