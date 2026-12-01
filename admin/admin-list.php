<?php
$pageTitle = "Admin List";

include_once(__DIR__ . "/../auth/check-auth.php");
include_once(__DIR__ . "/../top-header/main-header.php");

include_once(__DIR__ . "/../db-connect/connect.php");
?>

<body class="bg-gray-100 min-h-screen">
    <?php include_once("../header/header.php") ?>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?php include_once("../sidebar/sidebar.php"); ?>
        <!-- Main Content -->
        <main class="flex-1 min-w-0 px-6 py-10">
            <div class="max-w-6xl mx-auto">

                <a href="../index.php"
                class="bg-gradient-to-br from-green-600 to-emerald-500 text-white px-6 py-3 rounded-lg font-semibold transition">
                <i class="fa-solid fa-house-user mr-2"></i>
                Back to Admin Dashboard
                </a>
                
        <!-- Page Heading -->
        <div class="flex justify-between items-center mt-6 mb-8">
            

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Admin List
                </h1>

                <p class="text-gray-500 mt-2">
                    Manage all your Admin's.
                </p>
            </div>
        </div>

        
    
<div class="mb-6 relative w-1/2">
    <input
        type="text"
        name="search"
        data-search-for="adminTable"
        placeholder="Search Admins..."
        class="w-full px-4 py-3 border border-gray-300 rounded-xl pl-12 pr-4 text-gray-700 bg-white outline-none transition duration-200 focus:border-green-500 focus:ring-2 focus:ring-green-100"
    />
</div>



        <!-- Category Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">

            <div class="bg-gradient-to-br from-green-600 to-emerald-500 px-6 py-4">
                <h2 class="text-xl font-semibold text-white">
                    Admin List
                </h2>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <!-- Table Heading -->
                    <thead class="bg-gray-100 text-gray-700">

                        <tr>
                            <th class="px-6 py-4 font-semibold">ID</th>
                            <th class="px-6 py-4 font-semibold">Admin Username</th>
                            <th class="px-6 py-4 font-semibold">Admin Email</th>
                            <th class="px-6 py-4 font-semibold text-center">Action</th>
                        </tr>

                    </thead>

                    <!-- Table Body -->
                    <tbody id="adminTable" class="divide-y divide-gray-200">
                        <?php
                        $sql = "SELECT * FROM `admins`";
                        $result = mysqli_query($con, $sql);
                        
                        if($result) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $id = $row['admin_id'];
                            $username = $row['username'];
                            $email = $row['email'];

                        echo '<tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">'.$id.'</td>
                          <td class="px-6 py-4 font-medium text-gray-800">'.$username.'</td>
                            <td class="px-6 py-4">'.$email.'</td>
                            <td class="px-6 py-4 text-center">
                            <a href="delete-admin.php?deleteid='.$id.'">
                            <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                            <i class="fa-regular fa-trash-can"></i>
                              Delete
                            </button>
                            </a>
                           </td> 
                        </tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

</div>
<script src="../js/search.js" defer></script>
</body>
</html>