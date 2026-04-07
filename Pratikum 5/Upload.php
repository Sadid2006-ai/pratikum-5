<?php

$uploadDir = 'uploads/';
$imageFileType=strtolower(string: pathinfo(path: $_FILES["fileToUpload"]["name"],flags: PATHINFO_EXTENSION));
$allowedTypes = ['jpg','jpg','png'];

//Memeriksa gambar terupload atau tidak
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fileToUpload'])){

    $check = getimagesize(filename: $_FILES['fileToUpload']['tmp_name']);

    if($check !== false && in_array(needle: $imageFileType, haystack:$allowedTypes)){

        $files = glob(pattern: $uploadDir."*.*");
        $highestNumber = 0;
        foreach($files as $file){
                $filename = pathinfo(path: $file, flags: PATHINFO_FILENAME);
                if(is_numeric(value:$filename) && $filename > $highestNumber){
                    $highestNumber = (int) $filename;
                }
    }

    $newFileName = ($highestNumber + 1). "." . $imageFileType;
    $targetFile = $uploadDir.$newFileName;

    if(move_uploaded_file(from: $_FILES['fileToUpload']['tmp_name'], to: $targetFile)){
        echo "File uploaded succesfully as ". $newFileName;
    }else{
        echo"Error Uploading file.";
    }
}else{
    echo"File is not a valid image format/allowed.";
    }
}
?>