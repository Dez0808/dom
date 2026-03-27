<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>

    <style>
        * {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        section {
            padding: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* NAV-BAR */
        .nav-bar {
            border: 1px solid black;
            background-color: rgb(7, 7, 63);
            margin-top: 0;
            padding: 20px;
            display: flex;
            justify-content: space-between;
        }

        a {
            margin-left: 10px;
            color: white;
            text-decoration: none;
        }

        .logo {
            font-size: large;
            text-decoration: bold;
        }

        .right {
            justify-content: flex-end;
            align-content: flex-end;
        }

        /* PRODUCT */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            width: 100%;
            padding: 20px;
        }

        .product-card {
            width: 90%;
            margin: auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .product-img-holder {
            height: 250px;
            border: 2px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .product-img-holder img {
            object-fit: cover;
            height: 100%;
            width: 100%;
        }

        /* FOOTER */
        footer {
            background-color: rgb(7, 7, 63);
            padding: 10px;
            color: white;
            position: fixed;
            bottom: 0;
            width: 100%;
        }

        /* ================= FIXES START HERE ================= */

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 999;
        }

        .active {
            display: block;
        }

        /* FIX: center modal properly using flex */
        .modal-bg {
            background-color: rgba(0, 0, 0, 0.5);
            height: 100%;

            display: flex;
            /* FIX */
            justify-content: center;
            /* FIX */
            align-items: center;
            /* FIX */

            padding: 20px;
            /* FIX: prevents edge touching */
        }

        label {
            margin-top: 10px;
            color: black;
        }

        input[type=number],
        input[type=text] {
            border: 1px solid gray;
            padding: 5px;
            border-radius: 5px;
            margin-top: 5px;
            width: 90%;
        }

        #place {
            background-color: rgb(21, 58, 21);
            color: white;
            padding: 10px 30px;
            margin-top: 20px;
        }

        #cancel {
            background-color: transparent;
            padding: 10px 30px;
            margin-top: 10px;
        }

        /* FIX: resize + prevent stretching + better layout */
        .product-form {
            display: flex;
            justify-content: space-between;
            /* FIX */
            align-items: flex-start;
            /* FIX */

            background-color: white;

            width: 70%;
            /* FIX: smaller */
            max-width: 900px;
            /* FIX: limit size */

            margin: auto;
            /* FIX: center */
            border-radius: 12px;
            padding: 25px;

            gap: 20px;
            /* FIX: spacing */
        }

        /* FIX: balanced layout */
        .product-form>div {
            flex: 1;
        }

        .img-box {
            text-align: center;
        }

        .img-box img {
            width: 200px;
            height: 200px;
            border: 2px solid gray;
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <header>
        <div class="nav-bar">
            <b><a href=""> E-Commerce ni Dom </a></b>
            <div>
                <a href="home-page.php">Home</a>
                <a href="about-page.php">About</a>
                <a href="product-page.php">Products</a>
                <a href="contact-page.php">Contact us</a>
            </div>
        </div>

        <center>
            <h1>All Products</h1>
        </center>
    </header>

    <section>
        <?php
        include 'db.php';
        $sql = "SELECT * FROM db1";
        $result = $conn->query($sql);
        ?>

        <div class="product-grid">
            <?php
            if ($result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
            ?>

                    <div class="product-card">

                        <div class="product-img-holder">
                            <img src="<?php echo $product['product_image']; ?>">
                        </div>

                        <strong>Product Name:</strong> <?php echo $product['product_name']; ?><br>
                        <strong>Price:</strong> ₱<?php echo number_format($product['price'], 2); ?><br>
                        <strong>Stocks:</strong> <?php echo $product['stock']; ?><br><br>

                        <button onclick="openModal(
<?php echo $product['product_id']; ?>,
'<?php echo addslashes($product['product_name']); ?>',
'<?php echo $product['price']; ?>',
'<?php echo $product['product_image']; ?>'
)">Buy Now</button>

                    </div>

            <?php }
            } ?>
        </div>

        <!-- MODAL -->
        <div id="modal" class="modal">
            <div class="modal-bg" id="modal-bg">

                <form action="product.php" method="POST" class="product-form">

                    <div class="img-box">
                        <img id="p_img">
                    </div>

                    <div>
                        <label>Product ID:</label>
                        <input type="number" name="product_id" id="product_id" readonly>

                        <label>Product Name:</label>
                        <input type="text" name="product_name" id="product_name" readonly>

                        <label>Price:</label>
                        <input type="number" name="price" id="price" readonly>

                        <label>Quantity:</label>
                        <input type="number" name="quantity" id="quantity" min="1" value="1" oninput="computeTotal()">

                        <label>Total:</label>
                        <input type="number" id="total_price" name="total_price" readonly>

                        <input type="submit" value="Place Order" id="place">
                        <input type="button" onclick="closeModal()" value="Cancel" id="cancel">

                    </div>

                    <div class="customer">
                        <label>Customer's Name:</label>
                        <input type="text" name="customer_name" id="customer_name">

                        <label>Email:</label>
                        <input type="text" name="email" id="email">

                        <label>Address:</label>
                        <input type="text" name="customer_address" id="customer_address">

                        <label>Contact Number:</label>
                        <input type="number" name="contact_no" id="contact_no">

                    </div>

                </form>
            </div>
        </div>

    </section>

    <footer>
        <center>Copyright 2025</center>
    </footer>

    <script>
        function openModal(id, name, price, img) {
            document.getElementById("modal").classList.add("active");

            document.getElementById("product_id").value = id;
            document.getElementById("product_name").value = name;
            document.getElementById("price").value = price;

            document.getElementById("quantity").value = 1;
            document.getElementById("total_price").value = price;

            document.getElementById("p_img").src = img;
        }

        function closeModal() {
            document.getElementById("modal").classList.remove("active");
        }

        function computeTotal() {
            let price = parseFloat(document.getElementById("price").value) || 0;
            let qty = parseInt(document.getElementById("quantity").value) || 0;

            document.getElementById("total_price").value = price * qty;
        }

        document.getElementById("modal-bg").addEventListener("click", function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>

</body>

</html>