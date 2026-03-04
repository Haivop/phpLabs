<?php include './page-component/doc-header.php' ?>
<body>
    <?php include './page-component/header.php' ?>
    <a class="btn" href="createVehicle.php">Create New</a> <br>

    <?php 
        $order = isset($_GET['order']) ? $_GET['order'] : null;
        $order = $order === 'ASC' ? 'DESC' : 'ASC'; 
    ?>
    <a href="vehicles.php?orderby=year&order=<?= $order ?>">Order by Year</a>
    <a href="vehicles.php?orderby=condition&order=<?= $order ?>">Order by Condition</a>


    <table>
        <caption><h3>Vehicles</h3></caption>
        <thead>
            <tr>
                <td>ID</td>
                <td>Owner</td>
                <td>Name</td>
                <td>Mark</td>
                <td>License Plate</td>
                <td>Year</td>
                <td>Color</td>
                <td>Condition</td>
                <td>Address</td>
                <td>Delete</td>
            </tr>
        </thead>
        <?php include '../controllers/getVehicles.php'; foreach ($vehicles as $vehicle): ?>
            <tr>
                <?php foreach ($vehicle as $key => $value): ?>
                    <?php if ($key != 'owner_id' && $key != 'lastname'): ?>
                        <td><?= htmlspecialchars($value) ?></td>
                    <?php endif; ?>

                    <?php if ($key == 'lastname'): ?>
                        <td><a href="owners.php?owner=<?= $vehicle['owner_id'] ?>"><?= htmlspecialchars($value) ?></a></td>
                    <?php endif; ?>
                <?php endforeach; ?>
                <td>
                    <a href="editVehicle.php?vehicle=<?= $vehicle['id'] ?>">Edit</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>