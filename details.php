<?php
include('nav.php');
include('connect.php');
if(isset($_GET['db'])){
    $pid = $_GET['db'];
    $query = "SELECT * FROM products where pid='$pid'";
    $rest = mysqli_query($conn, $query);
    if($rest){
        while($row=mysqli_fetch_assoc($rest)){
            $name=$row['productName'];
            $price=$row['productPrice'];
            $brand =$row['productBrand'];
            $image =$row['productImages'];
            $info =$row['productInfo'];
        }
    }
    $arrayImage = json_decode($image, true);
    if (is_array($arrayImage) && !empty($arrayImage)) {
        $firstImage =  htmlspecialchars($arrayImage[0]);
        $secondImage =  htmlspecialchars($arrayImage[1]);
        $thirdImage =  htmlspecialchars($arrayImage[2]);
        $fourthImage =  htmlspecialchars($arrayImage[3]);
    } 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="details.css">
    <script src="https://kit.fontawesome.com/524c5a650e.js" crossorigin="anonymous"></script>
</head>
<body>
    <div class="box">
        <div class="left">
            <div class="maing">
                <img src="<?php echo $firstImage; ?>" alt="" class="mainimg">
            </div>
            <div class="moreg">
                <img src="<?php echo $firstImage; ?>" alt="" class="myimg">
                <img src="<?php echo $secondImage; ?>" alt="" class="myimg">
                <img src="<?php echo $thirdImage; ?>" alt="" class="myimg">
                <img src="<?php echo $fourthImage; ?>" alt="" class="myimg">
            </div>
        </div>
        <div class="right">
            <p class="page"><?php echo $name; ?></p>
            <h1>New Generic Product Lunched By <?php echo $brand;?></h1>
            <p class="price">$<?php echo $price; ?></p>
            <form action="myitem.php" method="post">
            <select name="setColor" required>
                <option value="" disabled selected hidden>Select color</option>
                <option value="white">White</option>
                <option value="pink">Pink</option>
                <option value="brown">Brown</option>
                <option value="black">Black</option>
            </select>
            <div class="sub">
                    <p class="amount">1</p>
                    <input type="hidden" name="pid" value="<?php echo $pid; ?>">
                    <button type="submit" name="submit">Add to Cart</button>
            </form>
            </div>
            <div class="det">
                <h3>Product Details <i class="fa-regular fa-clipboard"></i></h3> 
                <p class="info">Lorem ipsum dolor sit amet consectetur adipisicing elit. In debitis cupiditate libero recusandae, similique at, iusto temporibus eum architecto reiciendis dignissimos laborum! Possimus voluptatem necessitatibus minus, in aliquid praesentium dicta id mollitia?</p>
            </div>
        </div>
    </div>
    <div class="container">
        <p class="morep">Related Products</p>
        <div class="moreproduct">
            <div class="show">
                <div class="proimg">
                    <a href="#"><img src="myimg.jpeg" alt=""></a>
                </div>
                <div class="pro-det">
                    <p>Product Name</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i></p>
                    <p class="prz">$300.00</p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="#"><img src="myimg2.webp" alt=""></a>
                </div>
                <div class="pro-det">
                    <p>Product Name</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star-half-stroke"></i></p>
                    <p class="prz">$240.00</p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="#"><img src="myimg3.png" alt=""></a>
                </div>
                <div class="pro-det">
                    <p>Product Name</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i></p>
                    <p class="prz">$180.00</p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="#"><img src="myimg4.avif" alt=""></a>
                </div>
                <div class="pro-det">
                    <p>Product Name</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i></p>
                    <p class="prz">$210.00</p>
                </div>
            </div>
        </div>
    </div>
    <div class="footer">
        <?php
        include('footer.php');
        ?>
    </div>
    <script>
        var pic = document.getElementById("mainimg");
        var morepic = document.getElementsByClassName("myimg");

        morepic[0].onclick = function(){
            pic.src= morepic[0].src;
        }
        morepic[1].onclick = function(){
            pic.src= morepic[1].src;
        }
        morepic[2].onclick = function(){
            pic.src= morepic[2].src;
        }
        morepic[3].onclick = function(){
            pic.src= morepic[3].src;
        }
    </script>
</body>
</html>