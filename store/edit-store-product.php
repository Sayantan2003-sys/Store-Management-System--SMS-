<?php
$pageTitle = "Edit Store Product";

include_once(__DIR__ . "/../auth/check-auth.php");
include_once(__DIR__ . "/../top-header/main-header.php");
?>

<?php
include_once(__DIR__ . "/../db-connect/connect.php");

$id = $_GET['updateid'];

$sql = "SELECT * FROM `store` WHERE store_product_id=$id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

$store_product_name = $row['store_product_name'];
$store_product_quantity = $row['store_product_quantity'];
$store_product_entrydate = $row['store_product_entrydate'];

if(isset($_POST["register"])) {
    $store_product_name = $_POST['product_name'];
    $store_product_quantity = $_POST['product_quantity'];
    $store_product_entrydate = $_POST['entry_date'];

    $sql = "UPDATE `store` SET 
    store_product_name = '$store_product_name', 
    store_product_quantity = '$store_product_quantity',
    store_product_entrydate = '$store_product_entrydate' WHERE store_product_id=$id";

    if(mysqli_query($con, $sql)) {
        header('location:store-product-list.php');
        exit;
    } else {
        die(mysqli_error($con));
    }
}


$sql = "SELECT * FROM product ORDER BY product_name ASC";
$result = mysqli_query($con, $sql);
?>

<body class="bg-gray-100 min-h-screen">
    <?php include_once("../header/header.php") ?>
    <div class="flex min-h-screen">
         <!-- Sidebar -->
        <?php include_once(__DIR__ . '/../sidebar/sidebar.php'); ?>
        <!-- Main Content -->
        <main class="flex-1 min-w-0 px-6 py-10">
            <div class="max-w-4xl mx-auto">
                 <a href="../index.php"
                class="bg-gradient-to-br from-green-600 to-emerald-500 text-white px-6 py-3 rounded-lg font-semibold transition">
                <i class="fa-solid fa-house-user mr-2"></i>
                Back to Admin Dashboard
                </a>

    <div class="mb-8 mt-6">
        <h1 class="text-3xl font-bold text-gray-800">Edit Store Product</h1>
        <p class="text-gray-500 mt-2">Record products added to your store inventory.</p>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-br from-green-600 to-emerald-500 px-6 py-4">
            <h2 class="text-xl font-semibold text-white">Edit Store Product Information</h2>
        </div>
        <form method="POST" class="p-6">
            <div class="mb-6">
                <label for="product_name" class="block text-gray-700 font-semibold mb-2">Product Name</label>
                <select id="product_name" name="product_name" required class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
                    <option value="">Select a product</option>
                     <?php 
                     while($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <option value="<?php echo $row['product_id']; ?>" 
                        <?php if ($store_product_name == $row['product_id']) echo "selected"; ?>>
                         <?php echo $row['product_name']; ?>
                        </option>
                        <?php
                     }
                     ?>
                </select>
            </div>

            <div class="mb-6">
                <label for="product_quantity" class="block text-gray-700 font-semibold mb-2">Product Quantity</label>
                <input type="number" id="product_quantity" value="<?php echo $store_product_quantity; ?>" name="product_quantity" min="1" placeholder="Enter quantity" required class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
            </div>

            <div class="mb-6">
                <label for="entry_date" class="block text-gray-700 font-semibold mb-2">Entry Date</label>
                <input type="date" id="entry_date" value="<?php echo $store_product_entrydate; ?>" name="entry_date" required class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
            </div>

            <div class="flex flex-wrap items-center gap-4">
                <button type="submit" name="register" class="bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-lg transition"><i class="fa-solid fa-plus mr-2"></i>Store Product</button>
                <button type="reset" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg transition">Reset</button>
            </div>
        </form>
    </div>

    <div class="mt-6 text-right">
        <a href="store-product-list.php" class="text-green-600 font-semibold hover:underline">View Store Product List <i class="fa-solid fa-arrow-right ml-1"></i></a>
    </div>
</div>
        </main>
    </div>




</body>
</html>
