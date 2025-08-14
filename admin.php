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
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="admin.css">
    <script src="https://kit.fontawesome.com/524c5a650e.js" crossorigin="anonymous"></script>
    <script>
        function newProduct() {
            var show = document.getElementById('formbox');
            var p1 = document.getElementById('productList');
            var p2 = document.getElementById('cartList');
            var p3 = document.getElementById('payment');
            var ap1 = document.getElementById('newp');
            var ap2 = document.getElementById('purch');
            var ap3 = document.getElementById('pay');
            var ap4 = document.getElementById('showp');
            if (show.style.display === 'none' || show.style.display === '') {
                show.style.display = 'block';
                ap1.style.backgroundColor = 'rgb(36, 84, 129)';
                ap2.style.backgroundColor = '';
                ap3.style.backgroundColor = '';
                ap4.style.backgroundColor = '';
                p2.style.display = 'none';
                p3.style.display = 'none';
                p1.style.display = 'none';
            } else {
                return false;
            }
        }
        function showProduct() {
            var p1 = document.getElementById('productList');
            var p2 = document.getElementById('cartList');
            var p3 = document.getElementById('payment');
            var p4 = document.getElementById('formbox');
            var ap1 = document.getElementById('newp');
            var ap2 = document.getElementById('showp');
            var ap3 = document.getElementById('purch');
            var ap4 = document.getElementById('pay');
            if (p1.style.display === 'none' || p2.style.display === '') {
                p1.style.display = 'block';
                ap2.style.backgroundColor = 'rgb(36, 84, 129)';
                ap1.style.backgroundColor = '';
                ap3.style.backgroundColor = '';
                ap4.style.backgroundColor = '';
                p2.style.display = 'none';
                p3.style.display = 'none';
                p4.style.display = 'none';
            } else {
                return false;
            }
        }
        function showPurchase() {
            var p1 = document.getElementById('productList');
            var p2 = document.getElementById('cartList');
            var p3 = document.getElementById('payment');
            var p4 = document.getElementById('formbox');
            var ap1 = document.getElementById('newp');
            var ap2 = document.getElementById('purch');
            var ap3 = document.getElementById('pay');
            var ap4 = document.getElementById('showp');
            if (p2.style.display === 'none' || p2.style.display === '') {
                p2.style.display = 'block';
                ap2.style.backgroundColor = 'rgb(36, 84, 129)';
                ap1.style.backgroundColor = '';
                ap3.style.backgroundColor = '';
                ap4.style.backgroundColor = '';
                p1.style.display = 'none';
                p3.style.display = 'none';
                p4.style.display = 'none';
            } else {
                return false;
            }
        }
        function showPayment() {
            var p1 = document.getElementById('productList');
            var p2 = document.getElementById('cartList');
            var p3 = document.getElementById('payment');
            var p4 = document.getElementById('formbox');
            var ap1 = document.getElementById('newp');
            var ap2 = document.getElementById('pay');
            var ap3 = document.getElementById('purch');
            var ap4 = document.getElementById('showp');
            if (p3.style.display === 'none' || p3.style.display === '') {
                p3.style.display = 'block';
                ap2.style.backgroundColor = 'rgb(36, 84, 129)';
                ap1.style.backgroundColor = '';
                ap3.style.backgroundColor = '';
                ap4.style.backgroundColor = '';
                p1.style.display = 'none';
                p2.style.display = 'none';
                p4.style.display = 'none';
            } else {
                return false;
            }
        }

        function closeTab() {
            var show = document.getElementById('formbox');
            show.style.display = 'none';
        }
    </script>
    <script type="text/javascript">
        function removeCart(id){
        sts = confirm("Are you sure you want to remove this item from the purchase list ?");
        if(sts){
            document.location.href=`removecart.php?cid=${id}`;
            return true;
        }
    }
    </script>
    <script type="text/javascript">
        function removePayment(id){
        sts = confirm("Are you sure you want to remove this item from the payment list ?");
        if(sts){
            document.location.href=`removecart.php?cid=${id}`;
            return true;
        }
    }
    </script>
    <script>
        function formValidation() {
            var a = document.forms["myForm"]["productname"].value;
            var b = document.forms["myForm"]["price"].value;
            var c = document.forms["myForm"]["image"].value;
            var d = document.forms["myForm"]["pcolor"].value;
            var e = document.forms["myForm"]["pbrand"].value;
            var f = document.forms["myForm"]["inform"].value;

            const fileInput = document.getElementById('image');
            const maxFiles = 4;

            if (a === "" || b === "" || c === "" || d === "" || e === "") {
                alert("Please fill all the fields");
                return false;
            } else if (fileInput.files.length > maxFiles) {
                alert(`You can only upload up to ${maxFiles} files.`);
                return false;
            }
        }
    </script>
</head>

<body>
    <div class="box">
        <div class="acc">
            <div class="left">
                <img src="mylogo.jpg" alt="">
                <h2>Admin Panel</h2>
            </div>
            <div class="active">
                <img src="user.jpg" alt="">
            </div>
        </div>
        <div class="top">
            <button id="newp" onclick="newProduct()">Insert New Product</button>
            <button id="showp" onclick="showProduct()">Product list</button>
            <button id="purch" onclick="showPurchase()">Cart List</button>
            <button id="pay" onclick="showPayment()">Payment List</button>
        </div>
        <div class="container" id="productList">
            <div class="moreproduct">
                    <table>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM products";
                            $rest = mysqli_query($conn, $query);
                                if($rest){
                                    while($row=mysqli_fetch_assoc($rest)){
                                        $pid=$row['pid'];
                                        $_SESSION['postid']= $pid;
                                        $name=$row['productName'];
                                        $price=$row['productPrice'];
                                        $image =$row['productImages'];
                                        $arrayImage = json_decode($image, true);
                                        if (is_array($arrayImage) && !empty($arrayImage)) {
                                            $firstImage =  htmlspecialchars($arrayImage[0]);
                                        } 
                                            echo '<tr>
                                                <td>
                                                    <div class="show">
                                                        <div class="proimg">
                                                            <a href="details.php?db='.$pid.'"><img src="'.$firstImage.'" alt=""></a>
                                                        </div>
                                                        <div class="pro-det">
                                                            <p class="name">'.$name.'</p>
                                                            <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                                                    class="fa-regular fa-star"></i></p>
                                                            <p class="prz">$'.$price.'.00</p>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>';
                                        }
                                    }
                                ?>
                        </tbody>
                </table>
            </div>
        </div>

        <div class="list" id="cartList">
            <table class="cont" cellspacing="0" cellpadding="0" border="1">
                <thead>
                    <tr>
                        <th>Remove</th>
                        <th>CartId</th>
                        <th>UserId</th>
                        <th>ProductId</th>
                        <th>Product Name</th>
                        <th>Product Price</th>
                        <th>Product Color</th>
                        <th>Product Brand</th>
                        <th>Product Image</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                $sql = "SELECT * FROM mycart where payment=0 ORDER BY cartid DESC";
                $result = mysqli_query($conn, $sql);
                if($result){
                    while($row=mysqli_fetch_assoc($result)){
                        $cartid =$row['cartid'];
                        $uid=$row['uid'];
                        $pid=$row['pid'];
                        $productName =$row['productName'];
                        $productPrice =$row['productPrice'];
                        $productColor =$row['productColor'];
                        $productBrand =$row['productBrand'];
                        $productImage =$row['productImage'];
    
                        $sql1 = "SELECT * FROM users where id='$uid'";
                        $result1 = mysqli_query($conn, $sql1);
                        if($result1){
                            while($row1=mysqli_fetch_assoc($result1)){
                                $email =$row1['email'];
                            }
                        }
                        $sql2 = "SELECT SUM(productPrice) AS total_sum FROM mycart where uid='$uid' AND payment=0";
                        $result2 = mysqli_query($conn, $sql2);
                        if($result2){
                            while($row2=mysqli_fetch_assoc($result2)){
                                $total =$row2['total_sum'];
                            }
                        }
                        
                        $productid = rand(100000, 999999);
                        echo"
                        <tr>
                            <td class='remove'><i class='fa-solid fa-trash-can' onclick='removeCart(".$cartid.")'></i></td>
                            <td>".$cartid."</td>
                            <td>".$uid."</td>
                            <td>".$pid."</td>
                            <td>".$productName."</td>
                            <td>$".$productPrice."</td>
                            <td>".$productColor."</td>
                            <td>".$productBrand."</td>
                            <td class='picture'><img src='".$productImage."'></td>
                        </tr>";
                        }
                }
                ?>
                </tbody>
            </table>
        </div>

        <div class="payment" id="payment">
            <table class="cont" cellspacing="0" cellpadding="0" border="1">
                <thead>
                    <tr>
                        <th>Remove</th>
                        <th>CartId</th>
                        <th>UserId</th>
                        <th>ProductId</th>
                        <th>ProductName</th>
                        <th>Product Price</th>
                        <th>PaymentId</th>
                        <th>PaymentDate</th>
                        <th>Product Image</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                $sql = "SELECT * FROM mycart where payment=1 ORDER BY cartid DESC";
                $result = mysqli_query($conn, $sql);
                if($result){
                    while($row=mysqli_fetch_assoc($result)){
                        $cartid =$row['cartid'];
                        $uid=$row['uid'];
                        $pid=$row['pid'];
                        $productName =$row['productName'];
                        $productPrice =$row['productPrice'];
                        $paymentid =$row['paymentid'];
                        $paymentDate =$row['paymentDate'];
                        $productImage =$row['productImage'];
    
                        $sql1 = "SELECT * FROM users where id='$uid'";
                        $result1 = mysqli_query($conn, $sql1);
                        if($result1){
                            while($row1=mysqli_fetch_assoc($result1)){
                                $email =$row1['email'];
                            }
                        }
                        $sql2 = "SELECT SUM(productPrice) AS total_sum FROM mycart where uid='$uid' AND payment=0";
                        $result2 = mysqli_query($conn, $sql2);
                        if($result2){
                            while($row2=mysqli_fetch_assoc($result2)){
                                $total =$row2['total_sum'];
                            }
                        }
                        
                        $productid = rand(100000, 999999);
                        echo"
                        <tr>
                            <td class='remove'><i class='fa-solid fa-trash-can' onclick='removePayment(".$cartid.")'></i></td>
                            <td>".$cartid."</td>
                            <td>".$uid."</td>
                            <td>".$pid."</td>
                            <td>".$productName."</td>
                            <td>$".$productPrice."</td>
                            <td>".$paymentid."</td>
                            <td>".$paymentDate."</td>
                            <td class='picture'><img src='".$productImage."'></td>
                        </tr>";
                        }
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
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
</body>

</html>