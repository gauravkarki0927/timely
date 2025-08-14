<?php
// session_start();
include('connect.php');
if(isset($_POST['submit'])){
    $pName = $_POST['productname'];
    $pPrice = $_POST['price'];
    $pBrand = $_POST['pbrand'];
    $pInfo = $_POST['inform'];
    $imageCount = count($_FILES['image']['name']);
    $filesArray = array();

    for($i=0;$i<$imageCount;$i++){
        $imageName = $_FILES['image']['name'][$i];
        $imageTempName = $_FILES['image']['tmp_name'][$i];
        $targetPath = "uploads/".$imageName;
        move_uploaded_file($imageTempName, $targetPath);
        $filesArray[] = $imageName;
    }

    $fileArray = json_encode($filesArray);
    $sql = "INSERT INTO products (productName, productPrice, ProductBrand, productImages, productInfo) VALUES ('$pName', '$pPrice', '$pBrand', '$fileArray', '$pInfo')";
    $result = mysqli_query($conn, $sql);
    if($result){
        echo"
        <script>
            alert('Product Uploaded Successfully');
        </script>
        ";
    }
}
?>
<div class="newpro" id="formbox">
<form method="post" enctype="multipart/form-data">
    <i class="fa-solid fa-xmark" onclick="closeTab()"></i>
    <div class="datas">
        <div class="left">
            <label for="pname">Product Name</label>
            <input type="text" id="pname" name="productname" required>

            <label for="price">Product Price</label>
            <input type="text" id="price" name="price" required>

        </div>

        <div class="right">
            <label for="pbrand">Product Brand</label>
            <input type="text" id="pbrand" name="pbrand" required>

            <label for="image">Product Images [4 max]</label>
            <input type="file" id="image" name="image[]" accept=".jpg, .png, .jpeg" multiple required>
        </div>
    </div>

    <div class="mbox">
        <label for="pdes">Product Details</label>
        <textarea id="pdes" rows="5" cols="50" placeholder="Product description..." name="inform" required></textarea>
    </div>
    <button type="submit" name="submit">Upload</button>
</form>
</div>