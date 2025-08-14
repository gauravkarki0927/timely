<?php
include('nav.php');
include('connect.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="products.css">
    <script src="https://kit.fontawesome.com/524c5a650e.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="main">
        <p class="morep">All Products</p>
        <div class="sort">
            <p class="say">Sort:</p>
            <div class="prc">
                <ul class="dw">
                    <li><a class="sortlink" href="#">By Price</a>
                        <ul class="dropdown">
                            <li><button value="10" onclick="bysort(this.value)">$10</button></li>
                            <li><button value="100" onclick="bysort(this.value)">$100</button></li>
                            <li><button value="1000" onclick="bysort(this.value)">$1000</button></li>
                            <li><button value="1000" onclick="bysort(this.value)">$1000+</button></li>
                        </ul>
                    </li>
                    <li>
                        <a class="sortlink" href="#">By Color</a>
                        <ul class="dropdown">
                            <li><button value="white" onclick="bysort(this.value)">White</button></li>
                            <li><button value="black" onclick="bysort(this.value)">Black</button></li>
                            <li><button value="gray" onclick="bysort(this.value)">Gray</button></li>
                            <li><button value="brown" onclick="bysort(this.value)">Brown</button></li>
                        </ul>
                    </li>
                    <li>
                        <a class="sortlink" href="#">By Brand</a>
                        <ul class="dropdown">
                            <li><button value="rado" onclick="bysort(this.value)">Rado</button></li>
                            <li><button value="rolex" onclick="bysort(this.value)">Rolex</button></li>
                            <li><button value="ultima" onclick="bysort(this.value)">Ultima</button></li>
                            <li><button value="apple" onclick="bysort(this.value)">Apple</button></li>
                        </ul>
                    </li>
                    <li>
                        <a class="sortlink" href="#">By Type</a>
                        <ul class="dropdown">
                            <li><button value="wall" onclick="bysort(this.value)">Wall</button></li>
                            <li><button value="chain" onclick="bysort(this.value)">Chain</button></li>
                            <li><button value="leather" onclick="bysort(this.value)">Leather</button></li>
                            <li><button value="plastic" onclick="bysort(this.value)">Plastic</button></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="src">
            <input type="text" id="find" placeholder="Search more..." onkeyup="search()">
            <button type="submit" name="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>
    </div>
    <div class="container">
            <div class="moreproduct">
                    <table>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM products";
                            $rest = mysqli_query($conn, $query);
                                if($rest){
                                    while($row=mysqli_fetch_assoc($rest)){
                                        $pid=$row['pid'];
                                        $_SESSION['pid']= $pid;
                                        $name=$row['productName'];
                                        $price=$row['productPrice'];
                                        $image =$row['productImages'];
                                        $arrayImage = json_decode($image, true);
                                            echo '<tr>
                                                <td>
                                                    <div class="show">
                                                        <div class="proimg">
                                                            <a href="details.php?db='.$pid.'">';
                                                            if (is_array($arrayImage) && !empty($arrayImage)) {
                                                             echo "<img src='uploads/" . htmlspecialchars($arrayImage[0]) . "' alt='First Image' class='mainimg'></a>";
                                                            }
                                                            else{
                                                                echo "";
                                                            }
                                                        echo '</div>
                                                        <div class="pro-det">
                                                            <p class="name">'.$name.'</p>
                                                            <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                                                    class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                                                                    class="fa-regular fa-star"></i></p>
                                                            <p class="prz">$'.$price.'</p>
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
    <!-- <div class="container">
        <div class="moreproduct">
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg.jpeg" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Ultima</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star"></i></p>
                    <p class="prz">$300.00</p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg2.webp" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Zoadic</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star-half-stroke"></i></p>
                    <p class="prz">$240.00</p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg3.png" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Bremont</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star"></i></p>
                    <p class="prz">$180.00</p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg4.avif" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Alpina</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star"></i></p>
                    <p class="prz">$210.00</p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg.jpeg" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Bausele</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star"></i></p>
                    <p class="prz">$300.00</p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg2.webp" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Century</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star-half-stroke"></i></p>
                    <p class="prz">$240.00</p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg3.png" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Omega</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star"></i></p>
                    <p class="prz">$<span class="vals">180.00</span></p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg4.avif" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Sonata</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star"></i></p>
                    <p class="prz">$<span class="vals">210.00</span></p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg.jpeg" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Panerai</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star"></i></p>
                    <p class="prz">$<span class="vals">300.00</span></p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg2.webp" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Raymond Well</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star-half-stroke"></i></p>
                    <p class="prz">$<span class="vals">240.00</span></p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg3.png" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Schwarz Etienne</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star"></i></p>
                    <p class="prz">$<span class="vals">180.00</span></p>
                </div>
            </div>
            <div class="show">
                <div class="proimg">
                    <a href="details.php"><img src="myimg4.avif" alt=""></a>
                </div>
                <div class="pro-det">
                    <p class="name">Titoni</p>
                    <p><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                            class="fa-regular fa-star"></i></p>
                    <p class="prz">$<span class="vals">210.00</span></p>
                </div>
            </div>
        </div>
    </div> -->
    <div class="pagination">
        <input type="button" value="<<  Prev">
        <input type="text" value="1" disabled>
        <input type="button" value="Next  >>">
    </div>
    <div class="footer">
        <?php
        include('footer.php');
        ?>
    </div>
    <script type="text/javascript">
        function search() {
            let filter = document.getElementById('find').value.toUpperCase();
            // let sort = document.getElementById('sort').value.toUpperCase();
            let item = document.querySelectorAll('.show');
            let l = document.querySelectorAll('.name');

            for (var i = 0; i < l.length; i++) {
                let a = item[i].querySelectorAll('.name')[0];
                let value = a.innerHTML || a.innerText || a.textContent;

                if ((value.toUpperCase().indexOf(filter)) > -1) {
                    item[i].style.display = "";
                }
                else {
                    item[i].style.display = "none";
                }
            }
        }
    </script>

    <script type="text/javascript">
        function bysort(data) {
            
            var sorting = data;
            let w = document.querySelectorAll('.vals');
            // let x = document.querySelectorAll('.name');
            // let y = document.querySelectorAll('.name');
            // let z = document.querySelectorAll('.name');
            let item = document.querySelectorAll('.show');

            
            for (var i = 0; i < w.length; i++) {
                let a = item[i].querySelectorAll('.vals')[0];
                let vules = a.innerHTML || a.innerText || a.textContent;

                if (sorting <= vules) {
                    item[i].style.display = "";
                }
                else {
                    item[i].style.display = "none";
                }
            }
        }
    </script>
</body>

</html>