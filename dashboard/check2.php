<?php
    require_once "classes/User.php";

    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
    header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");

    $user = new User();

    if(isset($_GET['key'])){
        $key = $_GET['key'];
        $verify2 = $user->verify_session($key);

        if(!$verify2){
            header("location: bridge.php");
        }
    }

?>

<script>
  // Detect if the page was restored from the browser's Back-Forward Cache (BFCache)
  window.addEventListener('pageshow', function (event) {
    if (event.persisted || (performance && performance.getEntriesByType("navigation")[0].type === "back_forward")) {
      // Force a hard reload from the server, which triggers the PHP token/auth check
      window.location.reload();
    }
  });
</script>