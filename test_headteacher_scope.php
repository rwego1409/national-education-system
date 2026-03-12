<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->boot();

use App\Models\User;

$ht = User::where('email', 'like', 'ht.%@example.com')->with('scope')->first();
if ($ht) {
    echo "User: " . $ht->email . "\n";
    echo "Has scope relation: " . ($ht->scope ? "YES" : "NO") . "\n";
    if ($ht->scope) {
        echo "Region: " . $ht->scope->region_id . "\n";
        echo "District: " . $ht->scope->district_id . "\n";
        echo "Ward: " . $ht->scope->ward_id . "\n";
        echo "School: " . $ht->scope->school_id . "\n";
        echo "Can access own school: " . ($ht->canAccessResource(resourceSchoolId: $ht->scope->school_id) ? "YES" : "NO") . "\n";
    }
} else {
    echo "No headteacher found\n";
}
