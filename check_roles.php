<?php
foreach(\App\Models\User::all() as $u) {
    echo $u->email . ' => ' . $u->getRoleNames() . PHP_EOL;
}
