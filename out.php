<script>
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
        
        window.location.href = "<?php echo "login.php";?>";
    }

    setTimeout(logoutUser, 0);
</script>