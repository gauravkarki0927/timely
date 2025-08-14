<?php
include('nav.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="about.css">
    <script src="https://kit.fontawesome.com/524c5a650e.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="aboutus">
        <div class="top">
            <h1>About Us</h1>
            <p class="data">It's all about watches</p>
        </div>

        <div class="box2">
            <div class="first">
                <div class="left">
                    <img src="ab1.jpg" alt="">
                </div>
                <div class="right">
                    <h2>New Rolex</h2>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Odit eius beatae quaerat repellendus.
                        Quaerat exercitationem culpa tenetur praesentium, laborum nostrum libero, laudantium recusandae.
                    </p>
                    <a href="#">CONTINUE READING ___</a>
                </div>
            </div>
            <div class="first">
                <div class="left">
                    <img src="ab1.jpg" alt="">
                </div>
                <div class="right">
                    <h2>New Rolex</h2>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Odit eius beatae quaerat repellendus.
                        Quaerat exercitationem culpa tenetur praesentium, laborum nostrum libero, laudantium recusandae.
                    </p>
                    <a href="#">CONTINUE READING ___</a>
                </div>
            </div>
            <div class="first">
                <div class="left">
                    <img src="ab1.jpg" alt="">
                </div>
                <div class="right">
                    <h2>New Rolex</h2>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Odit eius beatae quaerat repellendus.
                        Quaerat exercitationem culpa tenetur praesentium, laborum nostrum libero, laudantium recusandae.
                    </p>
                    <a href="#">CONTINUE READING ___</a>
                </div>
            </div>
            <div class="first">
                <div class="left">
                    <img src="ab1.jpg" alt="">
                </div>
                <div class="right">
                    <h2>New Rolex</h2>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Odit eius beatae quaerat repellendus.
                        Quaerat exercitationem culpa tenetur praesentium, laborum nostrum libero, laudantium recusandae.
                    </p>
                    <a href="#">CONTINUE READING ___</a>
                </div>
            </div>
        </div>

        <div class="inquery">
            <div class="cont">
                <h2>#Contact Us</h2>
            </div>
            <div class="details">
                <div class="left">
                    <p>GET IN TOUCH</p>
                    <h1>Visit one of our service center or contact us</h1>
                    <p class="large">Head Office</p>
                    <ul>
                        <li><i class="fa-regular fa-newspaper"></i> Birtamod 10 Kathmandu, Bagmati Nepal</li>
                        <li><i class="fa-regular fa-envelope"></i> contact@gmail.com</li>
                        <li><i class="fa-solid fa-phone"></i> contact@gmail.com</li>
                        <li><i class="fa-regular fa-clock"></i> Monday to Saturday 9:00 am to 16:00 pm</li>
                    </ul>
                </div>
                <div class="right">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1204146.186052233!2d86.95678792543795!3d26.6772076218695!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39e5baf5bbac5971%3A0xf4e38a45f65be2e7!2sBirtamode!5e0!3m2!1sen!2snp!4v1725467291860!5m2!1sen!2snp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <div class="form">
                <form method="POST">
                    <h1>Message Us</h1>
                    <i class="fa-regular fa-user"></i>
                    <input type="text" name="username" placeholder="Enter your name" required><br>
                    <i class="fa-regular fa-envelope"></i>
                    <input type="text" name="email" placeholder="Enter your email" required><br>
                    <label for="textarea">Leave your message here...</label><br>
                    <textarea rows="4" cols="24" name="message"></textarea><br>
                    <button type="submit" name="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>
    <div class="footer">
        <?php
        include('footer.php');
        ?>
    </div>
</body>

</html>