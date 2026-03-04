<?php include './page-component/doc-header.php' ?>
<body>
    <?php include './page-component/header.php' ?>
    <a class="btn" href="createVehicle.php">Create New</a>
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
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>