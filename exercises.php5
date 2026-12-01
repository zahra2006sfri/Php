<!DOCTYPE html>
<html>
<body>

<?php
$departments = array(
    "IT" => array("Manager", "Developer", "Network Admin"),
    "ICT" => array("Security", "Infrastructure"),
    "Support" => array("Customer Care", "Technical Support")
);

echo $departments['IT'][1] . "<br>";
echo $departments['ICT'][0] . "<br>";
echo $departments['Support'][1] . "<br>";
?>

</body>
</html>
