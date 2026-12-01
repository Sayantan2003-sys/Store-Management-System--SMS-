
<?php
$pageTitle = "Admin Registration";
include_once(__DIR__ . "/../top-header/main-header.php");
?>

<?php
include_once(__DIR__ . "/../db-connect/connect.php");
include_once("config.php");

session_start();

$error = "";
$success = "";

if(isset($_POST["register"])) {

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $passcode = $_POST["passcode"];

    if($username == "" || $email == "" || $password == "" || $passcode == "") {

        $error = "All fields are required.";

    } 
    elseif ($passcode != $admin_passcode) {

        $error = "Incorrect passcode.";

    } 
    elseif (strlen($password) < 6) {

        $error = "Password must be at least 6 characters.";

    } else {

        $sql = "SELECT * FROM `admins` WHERE email='$email'";
        $result = mysqli_query($con, $sql);

        if(mysqli_num_rows($result) > 0) {

            $error = "Email already registered.";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO `admins` (username, email, password) VALUES ('$username', '$email', '$hashed_password')";

            if(mysqli_query($con, $sql)) {

                $success = "Registration successful! Please login.";

                header("location: login.php?registered=1");
                exit;

            } else {

                die(mysqli_error($con));

            }
        }
    }
}

?>

<body class="min-h-screen bg-slate-100 flex items-center justify-center px-4 py-8">

    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl">

        <div class="mb-7 text-center">

            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-green-100 text-green-600">
                <i class="fa-solid fa-user-plus text-2xl"></i>
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                Admin Registration
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Create your STORE_MS admin account
            </p>

        </div>

        <form method="POST" action="">

            <div class="mb-4">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Username
                </label>

                <input type="text" name="username"
                    placeholder="Enter your username" required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">

            </div>

            <div class="mb-4">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Email Address
                </label>

                <input type="email" name="email"
                    placeholder="Enter your email" required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">

            </div>

            <div class="mb-4">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Password
                </label>

                <input type="password" name="password"
                    placeholder="Minimum 6 characters" required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">

            </div>

            <div class="mb-6">

                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Registration Passcode
                </label>

                <input type="password" name="passcode"
                    placeholder="Enter admin passcode" required
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-green-500 focus:ring-2 focus:ring-green-100">

            </div>

            <button type="submit" name="register"
                class="w-full rounded-lg bg-green-600 py-3 font-semibold text-white transition hover:bg-green-700">

                Register Account

            </button>

        </form>

        <p class="mt-6 text-center text-sm text-slate-500">

            Already have an account?

            <a href="login.php" class="font-semibold text-green-600 hover:text-green-700">
                Login here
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
