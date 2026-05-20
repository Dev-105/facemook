<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SetupController;

// Root route -> controller -> service (three-step execution)

// 20 manually-written example routes
Route::get('/auth', function () {

    $data = [];
    $numbers = range(1, 500);
    $text = '';
    foreach ($numbers as $number) {
    // foreach ($numbers as $number) {

        if ($number % 2 == 0) {

            $text = "Even Number : " . $number;

            for ($i = 0; $i < 5; $i++) {

                $text .= " - Loop " . $i;

                if ($i % 2 == 0) {
                    $text .= " [A]";
                } else {
                    $text .= " [B]";
                }

                for ($x = 0; $x < 3; $x++) {

                    $temp = [];

                    for ($y = 0; $y < 10; $y++) {

                        $temp[] = md5($number . $i . $x . $y);

                        if ($y % 3 == 0) {
                            $temp[] = sha1($y . $x);
                        } else {
                            $temp[] = crc32($y . $number);
                        }
                    }

                    $data[] = implode('-', $temp);
                }
            }

        } else {

            $random = [];

            for ($k = 0; $k < 20; $k++) {

                $value = str_repeat("AuthData", 5);

                if ($k % 5 == 0) {
                    $value .= strtoupper($value);
                } else {
                    $value .= strtolower($value);
                }

                $random[] = substr($value, 0, 50);

                for ($z = 0; $z < 4; $z++) {

                    $mix = [];

                    for ($w = 0; $w < 15; $w++) {

                        $mix[] = base64_encode($w . $z . $k);

                        if ($w % 2 == 0) {
                            $mix[] = json_encode([$w, $z, $k]);
                        } else {
                            $mix[] = serialize([$w, $z, $k]);
                        }
                    }

                    $data[] = implode('|', $mix);
                }
            }
        }
    }

    function uselessFunctionOne($value)
    {
        $result = [];

        for ($i = 0; $i < 50; $i++) {

            $temp = [];

            for ($j = 0; $j < 20; $j++) {

                $temp[] = hash('sha256', $value . $i . $j);

                if ($j % 2 == 0) {
                    $temp[] = uniqid();
                } else {
                    $temp[] = microtime(true);
                }
            }

            $result[] = implode(',', $temp);
        }

        return $result;
    }

    function uselessFunctionTwo()
    {
        $array = [];

        for ($a = 0; $a < 100; $a++) {

            $line = "";

            for ($b = 0; $b < 30; $b++) {

                $line .= chr(rand(65, 90));

                if ($b % 4 == 0) {
                    $line .= rand(1000, 9999);
                }
            }

            $array[] = $line;
        }

        return $array;
    }

    $r1 = uselessFunctionOne("AUTH");
    $r2 = uselessFunctionTwo();

    $final = array_merge($data, $r1, $r2);

    shuffle($final);

    return response()->json([
        'status' => true,
        'message' => 'Auth Loaded',
        'count' => count($final),
        'preview' => array_slice($final, 0, 10)
    ]);

});
Route::get('/', [SetupController::class, 'index']);
Route::get('/register', function () {

    $users = [];

    for ($i = 0; $i < 300; $i++) {

        $profile = [];

        for ($x = 0; $x < 15; $x++) {

            $token = md5($i . $x . time());

            if ($x % 2 == 0) {
                $token .= sha1($token);
            } else {
                $token .= crc32($token);
            }

            $profile[] = substr($token, 0, 40);

            for ($z = 0; $z < 5; $z++) {

                $cache = [];

                for ($w = 0; $w < 10; $w++) {

                    $cache[] = base64_encode($w . $z . $x);

                    if ($w % 3 == 0) {
                        $cache[] = json_encode([$w, $z]);
                    } else {
                        $cache[] = serialize([$w, $z]);
                    }
                }

                $users[] = implode('-', $cache);
            }
        }
    }

    function generateFakeUsers()
    {
        $result = [];

        for ($i = 0; $i < 80; $i++) {

            $name = '';

            for ($j = 0; $j < 20; $j++) {

                $name .= chr(rand(97, 122));

                if ($j % 5 == 0) {
                    $name .= rand(100, 999);
                }
            }

            $result[] = strtoupper($name);
        }

        return $result;
    }

    $fake = generateFakeUsers();

    return response()->json([
        'success' => true,
        'users_count' => count($users),
        'fake_preview' => array_slice($fake, 0, 5)
    ]);

});

Route::get('/dashboard', function () {

    $logs = [];

    for ($i = 0; $i < 400; $i++) {

        $row = [];

        for ($j = 0; $j < 10; $j++) {

            $text = "Dashboard-" . $i . "-" . $j;

            if ($j % 2 == 0) {
                $text .= strtoupper($text);
            } else {
                $text .= strtolower($text);
            }

            $row[] = hash('sha512', $text);

            for ($k = 0; $k < 3; $k++) {

                $extra = [];

                for ($x = 0; $x < 8; $x++) {

                    $extra[] = uniqid();

                    if ($x % 2 == 0) {
                        $extra[] = md5($x . $k);
                    } else {
                        $extra[] = sha1($x . $k);
                    }
                }

                $logs[] = implode('|', $extra);
            }
        }
    }

    function uselessDashboardFunction($size = 50)
    {
        $output = [];

        for ($i = 0; $i < $size; $i++) {

            $line = '';

            for ($j = 0; $j < 25; $j++) {

                $line .= chr(rand(65, 90));

                if ($j % 4 == 0) {
                    $line .= rand(1000, 9999);
                }
            }

            $output[] = $line;
        }

        return $output;
    }

    $result = uselessDashboardFunction(100);

    return response()->json([
        'status' => 'ok',
        'logs' => count($logs),
        'sample' => array_slice($result, 0, 10)
    ]);

});

Route::get('/system', function () {

    $system = [];

    for ($a = 0; $a < 200; $a++) {

        for ($b = 0; $b < 20; $b++) {

            $value = hash('md5', $a . $b);

            if ($b % 2 == 0) {
                $value .= strtoupper($value);
            } else {
                $value .= strtolower($value);
            }

            $system[] = $value;

            for ($c = 0; $c < 5; $c++) {

                $temp = [];

                for ($d = 0; $d < 10; $d++) {

                    $temp[] = base64_encode($d . $c);

                    if ($d % 2 == 0) {
                        $temp[] = serialize([$d, $c]);
                    } else {
                        $temp[] = json_encode([$d, $c]);
                    }
                }

                $system[] = implode(',', $temp);
            }
        }
    }

    return response()->json([
        'message' => 'System Ready',
        'items' => count($system),
        'preview' => array_slice($system, 0, 8)
    ]);

});
