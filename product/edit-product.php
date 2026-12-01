
<?php
$pageTitle = "Edit Product";
include_once(__DIR__ . "/../auth/check-auth.php");
include_once(__DIR__ . "/../top-header/main-header.php");

include_once(__DIR__ . "/../db-connect/connect.php");

$id = $_GET['updateid'];

$sql = "SELECT * FROM `product` WHERE product_id=$id";
$result = mysqli_query($con, $sql);
$row = mysqli_fetch_assoc($result);

$product_name = $row['product_name'];
$product_cat = $row['product_category'];
$product_code = $row['product_code'];
$product_date = $row['product_entrydate'];

// Update product
if (isset($_POST["register"])) {

    $product_name = $_POST['product_name'];
    $product_cat = $_POST['product_category'];
    $product_code = $_POST['product_code'];
    $product_date = $_POST['product_entrydate'];

    $sql = "UPDATE `product` SET 
            product_name='$product_name',
            product_category='$product_cat',
            product_code='$product_code',
            product_entrydate='$product_date'
            WHERE product_id=$id";

    if (mysqli_query($con, $sql)) {
        header('location:product-list.php');
        exit;
    } else {
        die(mysqli_error($con));
    }
}

// Fetch categories
$sql = "SELECT * FROM `category` ORDER BY category_name ASC";
$result = mysqli_query($con, $sql);
?>

<body class="bg-gray-100 min-h-screen">

    <?php include_once("../header/header.php") ?>

    <div class="flex min-h-screen">

        <?php include_once(__DIR__ . '/../sidebar/sidebar.php'); ?>

        <main class="flex-1 min-w-0 px-6 py-10">

            <div class="max-w-4xl mx-auto">

                <a href="../index.php"
                    class="bg-gradient-to-br from-green-600 to-emerald-500 text-white px-6 py-3 rounded-lg font-semibold transition">
                    <i class="fa-solid fa-house-user mr-2"></i>
                    Back to Admin Dashboard
                </a>

                <div class="mb-8 mt-6">
                    <h1 class="text-3xl font-bold text-gray-800">Edit Product</h1>
                    <p class="text-gray-500 mt-2">Update product information.</p>
                </div>

                <div class="bg-white rounded-xl shadow-md overflow-hidden">

                    <div class="bg-gradient-to-br from-green-600 to-emerald-500 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white">Product Information</h2>
                    </div>

                    <form method="POST" class="p-6">

                        <!-- Product Name -->
                        <div class="mb-6">
                            <label for="product_name" class="block text-gray-700 font-semibold mb-2">
                                Product Name
                            </label>

                            <input type="text" id="product_name" name="product_name"
                                value="<?php echo htmlspecialchars($product_name); ?>"
                                required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
                        </div>

                        <!-- Product Category -->
                        <div class="mb-6">
                            <label for="product_category" class="block text-gray-700 font-semibold mb-2">
                                Product Category
                            </label>

                            <select id="product_category" name="product_category" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-white outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">

                                <option value="">Select a category</option>

                                <?php
                                while ($category = mysqli_fetch_assoc($result)) {
                                ?>

                                    <option value="<?php echo $category['category_id']; ?>"
                                        <?php if ($product_cat == $category['category_id']) echo "selected"; ?>>

                                        <?php echo htmlspecialchars($category['category_name']); ?>

                                    </option>

                                <?php
                                }
                                ?>

                            </select>
                        </div>

                        <!-- Product Code -->
                        <div class="mb-6">
                            <label for="product_code" class="block text-gray-700 font-semibold mb-2">
                                Product Code
                            </label>

                            <input type="text" id="product_code" name="product_code"
                                value="<?php echo htmlspecialchars($product_code); ?>"
                                required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
                        </div>

                        <!-- Product Entry Date -->
                        <div class="mb-6">
                            <label for="product_entrydate" class="block text-gray-700 font-semibold mb-2">
                                Product Entry Date
                            </label>

                            <input type="date" id="product_entrydate" name="product_entrydate"
                                value="<?php echo $product_date; ?>"
                                required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
                        </div>

                        <div class="flex items-center gap-4">

                            <button type="submit" name="register"
                                class="bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-lg transition">
                                <i class="fa-solid fa-pen-to-square mr-2"></i>
                                Update Product
                            </button>

                            <button type="reset"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg transition">
                                Reset
                            </button>

                        </div>

                    </form>
                </div>

                <div class="mt-6 text-right">
                    <a href="product-list.php" class="text-green-600 font-semibold hover:underline">
                        View Product List
                        <i class="fa-solid fa-arrow-right ml-1"></i>
                    </a>
                </div>

            </div>
        </main>
    </div>

</body>
</html>
