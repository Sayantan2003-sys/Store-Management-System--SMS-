
<?php
session_start();

include_once(__DIR__ . "/../db-connect/connect.php");
include_once(__DIR__ . "/config.php");

$error = "";
$success = "";

if (isset($_GET['registered'])) {
    $success = "Registration successful! Please login.";
}

if (isset($_POST["login"])) {

    $email = $_POST["email"];
    $password = $_POST["password"];

    if ($email == "" || $password == "") {
        $error = "Please enter email and password.";
    } else {

        $sql = "SELECT * FROM `admins` WHERE email='$email'";
        $result = mysqli_query($con, $sql);

        if (mysqli_num_rows($result) > 0) {

            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row['password'])) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = $row['admin_id'];
                $_SESSION['admin_username'] = $row['username'];
                $_SESSION['admin_email'] = $row['email'];

                header("Location: ../index.php");
                exit;

            } else {
                $error = "Incorrect password.";
            }

        } else {
            $error = "Email not registered.";
        }
    }
}

$pageTitle = "Admin Login";
include_once(__DIR__ . "/../top-header/main-header.php");
?>

<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl">

        <div class="mb-7 text-center">

            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-green-100 text-green-600">
                <i class="fa-solid fa-lock text-2xl"></i>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Admin Login
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Login to your STORE_MS account
            </p>

        </div>


        <form method="POST" action="">

            <div class="mb-5">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Email Address
                </label>

                <input type="email" name="email"
                    placeholder="Enter your email" required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">

            </div>

            <div class="mb-6">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Password
                </label>

                <input type="password" name="password"
                    placeholder="Enter your password" required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">

            </div>

            <button type="submit" name="login"
                class="w-full rounded-lg bg-green-600 py-3 font-semibold text-white transition hover:bg-green-700">

                Login to Dashboard

            </button>

        </form>

        <p class="mt-6 text-center text-sm text-slate-500">

            Don't have an account?

            <a href="register.php" class="font-semibold text-green-600 hover:text-green-700">
                Register here
            </a>

        </p>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<script>

    // Success Toast
    <?php if ($success != "") { ?>

        Toastify({
            text: <?php echo json_encode($success); ?>,
            duration: 3000,
            gravity: "top",
            position: "right",
            style: {
                background: "#16a34a"
            }
        }).showToast();

    <?php } ?>


    // Error Toast
    <?php if ($error != "") { ?>

        Toastify({
            text: <?php echo json_encode($error); ?>,
            duration: 3000,
            gravity: "top",
            position: "right",
            style: {
                background: "#dc2626"
            }
        }).showToast();

    <?php } ?>

</script>

</body>
</html>
