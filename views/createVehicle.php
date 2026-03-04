<?php include './page-component/doc-header.php' ?>
<body>
    <?php include './page-component/header.php' ?>
    <form action="../controllers/postVehicle.php" method="POST">
        <label for="owner">Owner Lastname</label><br>
        <input id="owner" name="lastname" type="text" autocomplete="none"> <br>

        <label for="name">Vehicle Name</label><br>
        <input id="name" name="name_" type="text" autocomplete="none"> <br>

        <label for="mark">Vehicle Mark</label><br>
        <input id="mark" name="mark" type="text" autocomplete="none"> <br>

        <label for="license">Vehicle License Plate</label><br>
        <input id="license" name="license_plate" type="text" autocomplete="none"> <br>

        <label for="year">Vehicle Year</label><br>
        <input id="year" name="year_" type="text" autocomplete="none"> <br>

        <label for="color">Vehicle Color</label><br>
        <input id="color" name="color" type="text" autocomplete="none"> <br>

        <label for="condition">Vehicle Condition</label><br>
        <input id="condition" name="condition_" type="text" autocomplete="none"> <br>

        <label for="address">Owner Address</label><br>
        <input id="address" name="address_" type="text" autocomplete="none"> <br>

        <button type="submit">Create</button>
    </form>
</body>
</html>