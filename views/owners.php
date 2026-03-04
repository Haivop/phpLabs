<?php include './page-component/doc-header.php' ?>
<body>
    <?php include './page-component/header.php' ?>
    <table>
        <caption><h3>Owners</h3></caption>
        <thead>
            <tr>
                <td>ID</td>
                <td>Lastname</td>
                <td>Phone</td>
                <td>Email</td>
            </tr>
        </thead>
        <?php 
            $vehicles = null; 
            include '../controllers/getOwners.php'; 
            foreach ($owners as $owner): 
        ?>
            <tr>
                <?php foreach ($owner as $key => $value): ?>
                    <?php if($key === 'lastname' && !$vehicles): ?>
                        <td><a href="owners.php?owner=<?= $owner['id'] ?>"><?= htmlspecialchars($value) ?></a></td>
                    <?php else: ?>
                        <td><?= htmlspecialchars($value) ?></td>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>
    
    <?php if($vehicles): ?>
        <table>
            <caption><h3>Vehicles</h3></caption>
            <thead>
                <tr>
                    <td>ID</td>
                    <td>Name</td>
                    <td>Mark</td>
                    <td>License Plate</td>
                    <td>Year</td>
                    <td>Color</td>
                    <td>Condition</td>
                    <td>Address</td>
                </tr>
            </thead>
            <?php foreach ($vehicles as $vehicle): ?>
                <tr>
                    <?php foreach ($vehicle as $key => $value): ?>
                        <td><?= htmlspecialchars($value) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>