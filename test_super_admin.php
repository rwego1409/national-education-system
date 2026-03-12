<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->boot();

use App\Models\User;

$sa = User::whereHas('roles', fn($q) => $q->where('name', 'super_admin'))->first();
if ($sa) {
  echo "Super Admin: " . $sa->email . "\n";
  echo "Has role: " . ($sa->hasRole('super_admin') ? "YES" : "NO") . "\n";
  echo "Has scope: " . ($sa->scope ? "YES" : "NO") . "\n";
  if (!$sa->scope) {
    echo "No scope record - this will cause 403 errors!\n";
  }
} else {
  echo "No super_admin found\n";
}
