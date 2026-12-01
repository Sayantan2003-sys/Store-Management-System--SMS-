<?php
$pageTitle = "Edit Category";
include_once(__DIR__ . "/../auth/check-auth.php");
include_once(__DIR__ . "/../top-header/main-header.php");
?>



<?php 
include_once(__DIR__ . "/../db-connect/connect.php");

$id = $_GET['updateid'];
$sql = "SELECT * FROM `category` WHERE category_id=$id";
$result = (mysqli_query($con, $sql));
$row = mysqli_fetch_assoc($result);
$cat_name = $row['category_name'];
$cat_date = $row['category_entrydate'];



if(isset($_POST["register"])) {
    $cat_name = $_POST['category_name'];
    $cat_date = $_POST['category_entrydate'];

    $sql = "update `category` set category_id=$id, category_name='$cat_name', category_entrydate='$cat_date' where category_id=$id";
    if(mysqli_query($con, $sql)) {
        header('location:category-list.php');
    } else {
        die(mysqli_error($con));
    }
}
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

        <!-- Page Heading -->
        <div class="mb-8 mt-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Edit Product Category
            </h1>
            <p class="text-gray-500 mt-2">
                Update a new product category.
            </p>
        </div>

        <!-- Category Form -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">

            <div class="bg-gradient-to-br from-green-600 to-emerald-500 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">
                    Category Information
                </h2>
            </div>

            <form method="POST" class="p-6">

                <!-- Category Name -->
                <div class="mb-6">
                    <label for="category_name"
                        class="block text-gray-700 font-semibold mb-2">
                        Category Name
                    </label>

                    <input
                        type="text"
                        id="category_name"
                        name="category_name"
                        value=<?php echo $cat_name; ?>
                        placeholder="Enter category name"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100"
                    >
                </div>

                <!-- Category Entry Date -->
                <div class="mb-6">
                    <label for="category_entrydate"
                        class="block text-gray-700 font-semibold mb-2">
                        Category Entry Date
                    </label>

                    <input
                        type="date"
                        id="category_entrydate"
                        name="category_entrydate"
                        value=<?php echo $cat_date; ?>
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100"
                    >
                </div>

                <!-- Buttons -->
                <div class="flex items-center gap-4">

                    <button
                        type="submit"
                        name="register"
                        class="bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-3 rounded-lg transition">
                        <i class="fa-solid fa-plus mr-2"></i>
                        Add Category
                    </button>

                    <button
                        type="reset"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-6 py-3 rounded-lg transition">
                        Reset
                    </button>

                </div>

            </form>

        </div>

        <!-- Category List Link -->
        <div class="mt-6 text-right">
            <a href="category-list.php"
                class="text-green-600 font-semibold hover:underline">
                View Category List
                <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

          </div>
        </main>
    </div>
    

</body>
</html>