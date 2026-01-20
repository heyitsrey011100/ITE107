<?php 

include('db_connection.php'); 

if(!isset($_SESSION['username'])){
    header('Location: ../html/login.html');

}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">

    <title>Home</title>
</head>
<body>
    <header class="header">

        <div class="flex">
            <a href="#" class="logo">PHOTO STUDIO.&#128247;</a>

              <nav class="navbar">
                <ul>
                    <li><a href="logout.php">Log Out</a>
                        
                    </li>      
                </ul>    
        </nav>    

        
    </header>
   
    <section class="home">
        <div class="content">
            <h3>WELCOME TO OUR SHOP</h3>
            <p>WE ARE GLAD YOU HERE!!!!.</p>

        </div>

    </section>

    <section class="products">
        <h1 class="title">Latest Products</h1>

    
            <div class="box-container">

            <form action=""  class="box">
                <!-- details -->
               

                <div class="price">₱30k</div>
                <img src="../images/12.jpg" alt="" class="image">
                <div class="name">Canon EOS Rebel T5 DSLR </div>

                <!-- type/input of quantity -->
                <input type="number" name="quantity-of-product" value="1" min="0" class="qty">

        
                <input type="submit"  value="Buy Now" class="option-btn">
            </form>   

            <form action=""  class="box">
                
                <div class="price">₱50k</div>
                <img src="../images/23.jpg" alt="" class="image">
                <div class="name">Canon PowerShot G9 X </div>

                <!-- type/input of quantity -->
                <input type="number" name="quantity-of-product" value="1" min="0" class="qty">

                <input type="submit"  value="Buy Now" class="option-btn">
            </form>   


            <form action=""  class="box">
                <!-- details -->
              

                <div class="price">₱45k</div>
                <img src="../images/56.jpg" alt="" class="image">
                <div class="name">Nikon COOLPIX B500 Digital Camera</div>

                <!-- type/input of quantity -->
                <input type="number" name="quantity-of-product" value="1" min="0" class="qty">

                <input type="submit"  value="Buy Now" class="option-btn">
            </form>   


            <form action=""  class="box">
                <!-- details -->
              

                <div class="price">₱60k</div>
                <img src="../images/21.jpg" alt="" class="image">
                <div class="name">Sony Alpha a7R II Mirrorless</div>

                <!-- type/input of quantity -->
                <input type="number" name="quantity-of-product" value="1" min="0" class="qty">

                <input type="submit"  value="Buy Now" class="option-btn">
            </form>  
            

        </div>

        <div class="more-btn">
            <a href="#" class="option-btn">load more</a>

        </div>

    </section>



    <script>
  // Push the current state onto the history stack

</script>

    
</body>
</html>