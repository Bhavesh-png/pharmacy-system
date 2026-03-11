<?php
$files1 = [
    'suppliers/list_supplier.php',
    'suppliers/add_supplier.php',
    'inventory/list_drugs.php',
    'inventory/edit_drug.php',
    'inventory/delete_drug.php',
    'inventory/add_drug.php',
    'interaction/list_interactions.php',
    'interaction/add_interaction.php'
];
foreach ($files1 as $f) {
    if (file_exists($f)) {
        $c = file_get_contents($f);
        $c = str_replace("checkRole(['admin', 'pharmacist']);", "checkRole(['admin']);", $c);
        file_put_contents($f, $c);
    }
}
$files2 = [
    'index.php',
    'includes/sidebar.php'
];
foreach ($files2 as $f) {
    if (file_exists($f)) {
        $c = file_get_contents($f);
        $c = str_replace("['admin', 'pharmacist']", "['admin']", $c);
        $c = str_replace("Admin/Pharmacist", "Admin", $c);
        file_put_contents($f, $c);
    }
}

// Remove from register
$f = 'auth/register.php';
$c = file_get_contents($f);
$c = str_replace('<option value="pharmacist">Pharmacist</option>', '', $c);
file_put_contents($f, $c);

// Remove from login option (if any)
$f = 'billing/invoice.php';
$c = file_get_contents($f);
$c = str_replace("Admin/Pharmacist", "Admin", $c);
file_put_contents($f, $c);

echo "Roles updated.";
