<?php
$pageTitle = "Report Page";

include_once(__DIR__ . "/../auth/check-auth.php");
include_once(__DIR__ . "/../top-header/main-header.php");
include_once(__DIR__ . "/../db-connect/connect.php");

// Get selected product ID
$product_id = $_GET['product_name'] ?? '';

// Fetch all products for dropdown
$sql = "SELECT * FROM `product` ORDER BY product_name ASC";
$productResult = mysqli_query($con, $sql);

// Default values
$total_received = 0;
$total_spent = 0;
$available_quantity = 0;
$selected_product_name = "";

// Run report only when a product is selected

if (!empty($product_id)) {
    // Get selected product name
    $sql = "SELECT product_name FROM `product` WHERE product_id = $product_id";
    $productData = mysqli_query($con, $sql);
    $productRow = mysqli_fetch_assoc($productData);

    if($productRow) {
        $selected_product_name = $productRow['product_name'];

        // Calculate total received quantity
        $sql = "SELECT SUM(store_product_quantity) AS total FROM `store` WHERE store_product_name=$product_id";
        $receivedResult = mysqli_query($con, $sql);
        $receivedRow = mysqli_fetch_assoc($receivedResult);

        $total_received = $receivedRow['total'] ?? 0;

        // Calculate total spent quantity
        $sql = "SELECT SUM(spend_product_quantity) AS total FROM `spend` WHERE spend_product_name=$product_id";
        $spentResult = mysqli_query($con, $sql);
        $spentRow = mysqli_fetch_assoc($spentResult);

        $total_spent = $spentRow['total'] ?? 0;

        // Calculate available quantity
        $available_quantity = $total_received - $total_spent;

        // Fetch store product history
        $sql = "SELECT * FROM `store` WHERE store_product_name=$product_id ORDER BY store_product_entrydate DESC";
        $storeResult = mysqli_query($con, $sql);

        // Fetch spent product history
        $sql = "SELECT * FROM `spend` WHERE spend_product_name=$product_id ORDER BY spend_product_entrydate DESC";
        $spendResult = mysqli_query($con, $sql);
    }
}

?>


<body class="min-h-screen bg-gray-100 text-gray-800">
    <?php include_once("../header/header.php") ?>
<main class="max-w-7xl mx-auto px-4 py-8 sm:px-6 lg:px-8">


  <a href="../index.php"
    class="bg-gradient-to-br from-green-600 to-emerald-500 text-white px-6 py-3 rounded-lg font-semibold transition">
    <i class="fa-solid fa-house-user mr-2"></i>
    Back to Admin Dashboard
  </a>


    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-8 mt-7">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-green-600">Inventory management</p>
            <h1 class="mt-1 text-3xl font-bold text-gray-900">Product Stock Report</h1>
            <p class="mt-2 text-gray-500">Review incoming stock, outgoing stock and available quantity.</p>
        </div>
        <button type="button" onclick="window.print()" class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-600 px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-green-700">
            <i class="fa-solid fa-print"></i> Print Report
        </button>
    </div>

    <section class="mb-8 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <form action="#" method="GET" class="grid grid-cols-1 items-end gap-4 sm:grid-cols-[1fr_auto]">
            <div>
                <label for="product_name" class="mb-2 block text-sm font-semibold text-gray-700">Select Product</label>

                <select id="product_name" name="product_name" class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">
                    <option value="">Choose a product</option>
                    <?php 
                    while($row = mysqli_fetch_assoc($productResult)) {
                        ?>
                        <option value="<?php echo $row['product_id']; ?>"
                        <?php if ($product_id == $row['product_id']) echo "selected"; ?>>
                           <?php echo $row['product_name']; ?>
                        </option>
                        <?php
                    }
                    ?>
                </select>
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-600 px-7 py-3 font-semibold text-white hover:bg-green-700">
                <i class="fa-solid fa-filter"></i> Generate Report
            </button>
        </form>
    </section>

    <section class="mb-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-sm text-gray-500">Showing stock report for</p>

                <h2 class="text-2xl font-bold text-gray-900">
                    <?php echo htmlspecialchars($selected_product_name ?: "No product selected"); ?>
                </h2>

            </div>
            <span class="rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-700"><i class="fa-solid fa-circle-check mr-1"></i> Report generated</span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total stock received</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 text-blue-600"><i class="fa-solid fa-boxes-stacked"></i></span>
                </div>
                <p class="mt-3 text-3xl font-bold text-gray-900">
                    <?php echo $total_received; ?>
                </p>
                <p class="mt-1 text-xs text-gray-500">Units received</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-gray-500">Total stock spent</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-100 text-orange-600"><i class="fa-solid fa-arrow-up-from-bracket"></i></span>
                </div>
                <p class="mt-3 text-3xl font-bold text-gray-900">
                    <?php echo $total_spent; ?>
                </p>
                <p class="mt-1 text-xs text-gray-500">Units spent</p>
            </div>
            <div class="rounded-xl border border-green-200 bg-green-50 p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-green-700">Available stock</p>
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 text-green-700"><i class="fa-solid fa-cubes"></i></span>
                </div>
                <p class="mt-3 text-3xl font-bold text-green-800">
                    <?php echo $available_quantity; ?>
                </p>
                <p class="mt-1 text-xs text-green-700">Units remaining</p>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                <div><h3 class="text-lg font-bold text-gray-900">Stock Received</h3><p class="mt-1 text-sm text-gray-500">Product entry history</p></div>
                <span class="rounded-lg bg-blue-100 px-3 py-2 text-sm font-bold text-blue-700"><?php echo $total_received; ?> units</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-sm text-gray-600"><tr><th class="px-5 py-3 font-semibold">Entry Date</th><th class="px-5 py-3 text-right font-semibold">Quantity</th></tr></thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        <?php if (!empty($product_id)) { ?>
                        <?php while ($row = mysqli_fetch_assoc($storeResult)) {
                            ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                <?php echo $row['store_product_entrydate']; ?>
                            </td>
                            <td class="px-5 py-4 text-right font-medium">
                                <?php echo $row['store_product_quantity']; ?>
                            </td>
                        </tr>
                        <?php 
                        } ?>

                        <?php
                        }
                        ?>
                       
                    </tbody>
                    <tfoot class="border-t-2 border-gray-200 bg-gray-50">
                    <tr><td class="px-5 py-4 font-bold text-gray-900">Total Received</td>
                        <td class="px-5 py-4 text-right font-bold text-blue-700"><?php echo $total_received; ?></td>
                    </tr>
                </tfoot>
                </table>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                <div><h3 class="text-lg font-bold text-gray-900">Stock Spent</h3><p class="mt-1 text-sm text-gray-500">Product usage history</p></div>
                <span class="rounded-lg bg-orange-100 px-3 py-2 text-sm font-bold text-orange-700"><?php echo $total_spent; ?> units</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-sm text-gray-600"><tr><th class="px-5 py-3 font-semibold">Entry Date</th><th class="px-5 py-3 text-right font-semibold">Quantity</th></tr></thead>
                    
                    <tbody class="divide-y divide-gray-100 text-sm">

                    <?php if (!empty($product_id)) { ?>

                    <?php while ($row = mysqli_fetch_assoc($spendResult)) { ?>

                     <tr class="hover:bg-gray-50">

                    <td class="px-5 py-4">
                    <?php echo $row['spend_product_entrydate']; ?>
                    </td>

                   <td class="px-5 py-4 text-right font-medium">
                    <?php echo $row['spend_product_quantity']; ?>
                   </td>

              </tr>

        <?php } ?>

    <?php } ?>

</tbody>

<tfoot class="border-t-2 border-gray-200 bg-gray-50">

    <tr>
        <td class="px-5 py-4 font-bold text-gray-900">
            Total Spent
        </td>

        <td class="px-5 py-4 text-right font-bold text-orange-700">
            <?php echo $total_spent; ?>
        </td>
    </tr>

</tfoot>
                </table>
            </div>
        </div>
    </section>

    <section class="mt-6 flex flex-col gap-3 rounded-xl border border-green-200 bg-green-50 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div><p class="text-sm font-semibold text-green-800">Available quantity</p><p class="mt-1 text-sm text-green-700">Received stock minus spent stock</p></div>
        <p class="text-3xl font-bold text-green-800">
           <?php echo $total_received . " - " . $total_spent . " = " . $available_quantity; ?>
        </p>
    </section>

    <footer class="mt-10 border-t border-gray-200 pt-5 text-center text-sm text-gray-500">Store Management System · Product Stock Report</footer>
</main>
</body>
</html>
