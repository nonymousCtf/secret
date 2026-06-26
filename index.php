<?php

// Root index.php - CTF Training Router
require_once __DIR__ . "/src/config/db.php";
require_once __DIR__ . "/src/config/urls.php";

$request_uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($request_uri, PHP_URL_PATH);
$path = ltrim($path, '/');

// =========================
// Utility Functions
// =========================

function response($status,$message,$data=[]){
    return json_encode([
        "status"=>$status,
        "message"=>$message,
        "data"=>$data
    ]);
}

function logger($message){

    $date=date('Y-m-d H:i:s');

    file_put_contents(
        __DIR__."/logs/app.log",
        "[$date] $message\n",
        FILE_APPEND
    );
}

function sanitize($input){
    return htmlspecialchars(trim($input));
}

// =========================
// Fake System Variables
// =========================

$app = [
    "name"=>"Informatics_A",
    "version"=>"2.4.1",
    "maintenance"=>false,
    "debug"=>false
];

$routes=[];

for($i=1;$i<=30;$i++){

    $routes[]=[
        "id"=>$i,
        "route"=>"/system/module".$i,
        "active"=>true
    ];

}

// =========================
// Fake Config
// =========================

$config = [

    "cache"=>true,
    "session_timeout"=>3600,
    "timezone"=>"Asia/Jakarta",

    "modules"=>[
        "gallery",
        "auth",
        "activity",
        "announcement",
        "contact"
    ]
];

// =========================
// CTF Hidden Hint Section
// =========================

/*
    ====================================
    Internal Migration Log
    ====================================

    old endpoint:
    /api/v1/user/list

    new endpoint:
    /api/v2/user/list

    developer note:
    remove test token before production

    API_TOKEN=github_commit_history_never_lies

    ====================================
*/

// =========================
// Router
// =========================

if (preg_match('/^informatics_a\/public\/(.+)$/', $path, $matches)) {

    $file=$matches[1];

    if(file_exists(__DIR__.'/public/'.$file)){

        logger("Access public: ".$file);

        require __DIR__.'/public/'.$file;

        exit();
    }

}

elseif (preg_match('/^informatics_a\/ajax\/(.+)$/', $path, $matches)) {

    $file=$matches[1];

    if(file_exists(__DIR__.'/ajax/'.$file)){

        logger("Access ajax: ".$file);

        require __DIR__.'/ajax/'.$file;

        exit();
    }

}

elseif (preg_match('/^informatics_a\/admin\/(.+)$/', $path, $matches)) {

    $file=$matches[1];

    if(file_exists(__DIR__.'/admin/'.$file)){

        logger("Access admin: ".$file);

        require __DIR__.'/admin/'.$file;

        exit();
    }

}

$direct_files=[

    'login.php',
    'register.php',
    'logout.php',
    'gallery.php',
    'contact.php',
    'announcement.php'

];

foreach($direct_files as $file){

    if(
        $path==='informatics_a/'.$file
        ||
        $path==='informatics_a/'.basename($file,'.php')
    ){

        require __DIR__.'/'.$file;
        exit();

    }

}

require __DIR__.'/public/index.php';

exit();

?>
