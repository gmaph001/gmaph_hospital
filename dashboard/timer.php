<head>
    <!-- Favicons -->
    <link href="../media/icons/logo2.svg" rel="icon" type="image/png">
    <link href="../media/icons/logo2.svg" rel="apple-touch-icon">
</head>
<form action="logout.php" method="POST" id="logout">
    <input type="text" name="userkey" id="key" style="display: none;">
</form>
<script>
    document.getElementById("key").value = "<?php echo $_SESSION['userkey']?>";

    function logoutUser() {
        sessionStorage.clear();
        localStorage.clear();

        document.cookie.split(";").forEach(cookie => {
            document.cookie = cookie.replace(/^ +/, "").replace(/=.*/, "=;expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/");9
        });

        history.pushState(null, null, location.href);
        history.replaceState(null, null, "login.php");
        window.onpopstate = function () {
            history.go(1);
        };
            
        alert("You have been logged out due to inactivity!");
        document.getElementById("logout").submit();
    }

    setTimeout(logoutUser, 1800000);
</script>