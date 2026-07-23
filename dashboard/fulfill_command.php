<?php
    $key = $_GET['key'];
?>
<html>
    <head>
        <title>None</title>
    </head>
    <body>
        <?php echo "<form action='fulfill_command2.php?key=$key' method='POST' id='fomu'>";?>
            <input type="text" name="fulfill_date" id="d_attend" style="display: none;">
            <input type="text" name="fulfill_time" id="t_attend" style="display: none;">
        </form>
    </body>

    <script>

        let date = new Date();

        let year = date.getFullYear();
        let month = date.getMonth();
        month++;
        if(month<10){
            month = "0"+month;
        }
        let day = date.getDate();
        if(day<10){
            day = "0"+day;
        }

        let today = year+"-"+month+"-"+day;

        let hr = date.getHours();
        if(hr<10){
            hr = "0"+hr
        }
        let min = date.getMinutes();
        if(min<10){
            min = "0"+min;
        }

        let time = hr+":"+min;

        document.getElementById("d_attend").value = today;
        document.getElementById("t_attend").value = time;

        document.getElementById("fomu").submit();

    </script>
</html>