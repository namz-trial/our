<?php

error_reporting(0);
date_default_timezone_set('Asia/Jakarta');
$configFile = "config.json";

const hitam  = "\033[0;30m";
const merah  = "\033[0;31m";
const hijau  = "\033[0;32m";
const kuning = "\033[0;33m";
const biru   = "\033[0;34m";
const cyan   = "\033[0;36m";
const putih  = "\033[0;37m";
const reset  = "\033[0m";
const bg_hitam  = "\033[40m";
const bg_merah  = "\033[41m";
const bg_hijau  = "\033[42m";
const bg_kuning = "\033[43m";
const bg_biru   = "\033[44m";
const bg_ungu   = "\033[45m";
const bg_cyan   = "\033[46m";
const bg_putih  = "\033[47m";

const version     = "1.0";
const script_name = "https://ourcoincash.xyz";
const host        = "https://ourcoincash.xyz";
const api_in      = "https://api.waryono.my.id/in.php";

function clear() {
    (PHP_OS == "Linux") ? system('clear') : pclose(popen('cls', 'w'));
}

function uf() {
    return md5(uniqid(mt_rand(), true));
}

function zone() {
    return date_default_timezone_get();
}

function requests($url, $method = 'GET', $data = [], $headers = []) {
    while (true) {
        $ch = curl_init();
        $final_headers = [];
        foreach ($headers as $header) {
            $final_headers[] = $header;
        }
        $options = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => 1,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER     => $final_headers,
            CURLOPT_CONNECTTIMEOUT => 999,
            CURLOPT_TIMEOUT        => 999,
            CURLOPT_USERAGENT      => $GLOBALS['ua'] ?? 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36'
        ];
        if (strtoupper($method) === 'POST') {
            $options[CURLOPT_POST] = true;
            $options[CURLOPT_POSTFIELDS] = $data;
        }
        curl_setopt_array($ch, $options);
        $response = curl_exec($ch);
        if ($response) {
            $header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            $body = substr($response, $header_size);
            curl_close($ch);
            return $body;
        } else {
            curl_close($ch);
            echo "\33[1;" . rand(30, 37) . "mwiwok detok";
            sleep(1);
            echo "\r \r";
            return "ngelek";
        }
    }
}

function antibot($apikey,
			   $main,
			   $id1,$id2,$id3,
			   $img1,$img2,$img3
			   ) {
			   
    $headers = ["Content-Type: application/json"];
    $body    = json_encode([
        "apikey"  => $apikey,
        "methods" => "antibot",
        "main"    => $main,
        $id1      => $img1,
        $id2      => $img2,
        $id3      => $img3,
        "json"    => 1,
    ]);
    $request = requests(api_in, "POST", $body, $headers);

    if (strpos($request, "ERROR_WRONG_METHOD") !== false)              { echo putih."Error: ".merah."ERROR_WRONG_METHOD\n"; exit; }
    if (strpos($request, "ERROR_KEY_DOES_NOT_EXIST") !== false)        { echo putih."Error: ".merah."ERROR_KEY_DOES_NOT_EXIST\n"; exit; }
    if (strpos($request, "ERROR_METHOD_NOT_SPECIFIED") !== false)      { echo putih."Error: ".merah."ERROR_METHOD_NOT_SPECIFIED\n"; exit; }
    if (strpos($request, "ERROR_NO_SUCH_METHOD") !== false)            { echo putih."Error: ".merah."ERROR_NO_SUCH_METHOD\n"; exit; }
    if (strpos($request, "ERROR_DATABASE_CONNECTION_FAILED") !== false){ echo putih."Error: ".merah."ERROR_DATABASE_CONNECTION_FAILED\n"; exit; }
    if (strpos($request, "ERROR_TOO_MANY_REQUESTS") !== false) {
        echo putih."Error: ".merah."ERROR_TOO_MANY_REQUESTS";
        sleep(1.8); echo "\r                                               \r";
        return "ERROR_TOO_MANY_REQUESTS";
    }
    if (strpos($request, "ERROR_WRONG_USER_KEY") !== false) { echo putih."Error: ".merah."ERROR_WRONG_USER_KEY\n"; exit; }
    if (strpos($request, "ERROR_ZERO_BALANCE") !== false)   { echo putih."Error: ".merah."ERROR_ZERO_BALANCE\n"; exit; }
    if (strpos($request, "ERROR_BAD_PARAMETERS") !== false) { echo putih."Error: ".merah."ERROR_BAD_PARAMETERS\n"; exit; }
    if (strpos($request, "ERROR_EMPTY_IMAGE") !== false)    {
    	echo putih."Error: ".merah."ERROR_EMPTY_IMAGE";
    	sleep(1.8); echo "\r                                               \r";
    	return "ERROR_EMPTY_IMAGE";
    }
    if (strpos($request, "ERROR_UNKNOWN") !== false)        { echo putih."Error: ".merah."ERROR_UNKNOWN\n"; exit; }

    $json = json_decode($request, true);
    $id   = $json["request"];

    reload_anti:
    timer(3, "   antibot");
    $url    = "https://api.waryono.my.id/res.php?apikey=" . $apikey . "&id=" . $id."&json=1";
    $result = requests($url, "GET", []);

    if (strpos($result, "ERROR_BAD_PARAMETERS") !== false)      { echo putih."Error: ".merah."ERROR_BAD_PARAMETERS\n"; exit; }
    if (strpos($result, "Database connection failed") !== false) { echo putih."Error: ".merah."Database connection failed\n"; exit; }
    if (strpos($result, "WRONG_CAPTCHA_ID") !== false) {
        echo putih."Error: ".merah."WRONG_CAPTCHA_ID";
        sleep(1.8); echo "\r                                               \r";
        return "WRONG_CAPTCHA_ID";
    }
    if (strpos($result, "ERROR_SOLVE_PENDING") !== false) {
        echo putih."Error: ".merah."ERROR_SOLVE_PENDING";
        sleep(1.8); echo "\r                                               \r";
        return "ERROR_SOLVE_PENDING";
    }
    if (strpos($result, "CAPCHA_NOT_READY") !== false) {
        echo putih."Error: ".merah."CAPCHA_NOT_READY";
        sleep(1.8); echo "\r                                               \r";
        goto reload_anti;
    }
    if (strpos($result, "ERROR_CAPTCHA_UNSOLVABLE") !== false) {
        echo putih."Error: ".merah."ERROR_CAPTCHA_UNSOLVABLE";
        sleep(1.8); echo "\r                                               \r";
        return "ERROR_CAPTCHA_UNSOLVABLE";
    }
    if (strpos($result, "ERROR_BAD_REQUEST") !== false)    { echo "Error: ".merah."ERROR_BAD_REQUEST\n"; exit; }
    if (strpos($result, "INTENAL_SERVER_ERROR") !== false) {
        echo "Errro: ".merah."INTENAL_SERVER_ERROR";
        sleep(1.8); echo "\r                                               \r";
        return "INTENAL_SERVER_ERROR";
    }

    $json = json_decode($result, true);
    return ["anti" => $json["request"]];
}

function bypassCloudflare(&$config, $configFile, $target) {
    echo putih . "Cloudflare! wait.. ";
    $python_cmd = "python exec.py " . $target ." 2>/dev/null";
    $output = exec($python_cmd);
    $data_bypass = json_decode($output, true);
    if (isset($data_bypass['cf_clearance']) && !empty($data_bypass['cf_clearance'])) {
        $full_new_cf = $data_bypass['cf_clearance'];
        $new_ua = $data_bypass['user_agent'];
        $old_cookie = $config['cookie'];
        if (strpos($full_new_cf, '=') !== false) {
            $new_token_value = explode('=', $full_new_cf)[1];
        } else {
            $new_token_value = $full_new_cf;
        }
        $pattern = '/cf_clearance=[^;]+/';
        $replacement = "cf_clearance=" . $new_token_value;
        if (preg_match($pattern, $old_cookie)) {
            $new_cookie_str = preg_replace($pattern, $replacement, $old_cookie);
        } else {
            $new_cookie_str = rtrim($old_cookie, "; ") . "; " . $replacement;
        }
        $config['cookie'] = $new_cookie_str;
        $config['user_agent'] = $new_ua;
        file_put_contents($configFile, json_encode($config, JSON_PRETTY_PRINT));
        echo hijau . "Success Solver Cloudflare! WAF\n";
        echo putih."------------------------------------------------------\n";
        sleep(2);
        return true;
    } else {
        echo merah . "Error Bypass\n";
        echo putih."------------------------------------------------------\n";
        return false;
    }
}

function timer($seconds, $prefix = "[!] please wait") {
    $wait_time = (int)$seconds;
    $frames = ['⣾', '⣽', '⣻', '⢿', '⡿', '⣟', '⣯', '⣷'];
    $frame_count = count($frames);
    $current_frame = 0;
    $frame_delay = 0.1;
    while ($wait_time > 0) {
        $start_time = microtime(true);
        while ((microtime(true) - $start_time) < 1) {
            $hours = floor($wait_time / 3600);
            $minutes = floor(($wait_time % 3600) / 60);
            $seconds_left = $wait_time % 60;
            $time_formatted = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds_left);
            $spinner = $frames[$current_frame];
            echo putih . $prefix . hijau . " $time_formatted " . putih . $spinner . "\r";
            usleep($frame_delay * 1000000);
            $current_frame = ($current_frame + 1) % $frame_count;
            if ((microtime(true) - $start_time) >= 1) break;
        }
        $wait_time--;
    }
    echo "\r                                     \r";
}

function getConfig($configFile) {
    if (!file_exists($configFile)) {
        echo putih . "API Key   : " . kuning;
        $apikey = trim(fgets(STDIN));
        echo putih . "Cookie    : " . kuning;
        $coki = trim(fgets(STDIN));
        echo putih . "User-Agent: " . kuning;
        $ua = trim(fgets(STDIN));
        $data = [
            "apikey"     => $apikey,
            "cookie"     => $coki,
            "user_agent" => $ua
        ];
        file_put_contents($configFile, json_encode($data, JSON_PRETTY_PRINT));
        echo hijau . "disimpan ke $configFile\n\n" . reset;
        sleep(3);
        return $data;
    }
    return json_decode(file_get_contents($configFile), true);
}

function allheaders(&$a, &$b, $coki, $ua){
	$a = [
		"Host: ourcoincash.xyz",
		"Upgrade-Insecure-Requests: 1",
        "Cookie: ". $coki,
		"User-Agent: ". $ua,
		"Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7",
		"Accept-Language: en-US,en;q=0.9"
	];

	$b = [
		"Host: ourcoincash.xyz",
		"Content-Type: application/x-www-form-urlencoded",
		"Upgrade-Insecure-Requests: 1",
        "Cookie: ". $coki,
		"User-Agent: ". $ua,
		"Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7",
		"Referer: https://ourcoincash.xyz/login",
		"Accept-Language: en-US,en;q=0.9",
        "Origin: https://ourcoincash.xyz"
	];
}
home:
clear();

$config   = getConfig($configFile);
$apikey = $config['apikey'];
$coki   = $config['cookie'];
$ua     = $config['user_agent'] ?? "Mozilla/5.0 (X11; Ubuntu; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36";

allheaders($a, $b, $coki, $ua);
$url = host."/dashboard";
$dash = requests($url, "GET", [], $a);
if (strpos($dash,"Dashboard | Ourcoincash") !== false){
    preg_match('/<p class="acc-amount">.*?<\/i>\s*([\d,.]+)/',$dash, $balances);
    $balance = $balances[1] ?? '';
	echo putih."Available Balance: ".cyan.$balance."\n\n";
	faucet:
    while(true){
        $url = host."/faucet";
        $faucet = requests($url, "GET", [], $a);
         // Ekstrak token CSRF
        preg_match('/name="csrf_token_name".*?value="([^"]+)"/', $faucet, $res);
        $csrf = $res[1] ?? '';

        // Ekstrak informasi jumlah klaim tersisa
        preg_match('/<h4[^>]*class="lh-1\s+mb-1"[^>]*>([^<]+)<\/h4>\s*<h6[^>]*>claims\s+left<\/h6>/is', $faucet, $claim_matches);
        $claims_left = $claim_matches[1] ?? 'Unknown';
        echo putih . "Claims Left: " . kuning . $claims_left . "\n";

        if ($claims_left !== 'Unknown') {
            $parts = explode('/', $claims_left);
            $left = (int)trim($parts[0]);
            if ($left <= 0) {
                echo merah . "\n[INFO] Klaim hari ini sudah habis (0 claims left). Bot berhenti.\n\n" . reset;
                exit;
            }
        }

        // Ekstrak token khusus
        preg_match('/name="token"\s*value="([^"]+)"/', $faucet, $tokens);
        $token = $tokens[1] ?? '';

        // Ekstrak data antibot link
        preg_match_all('/rel=\\\\"(\d+)\\\\".*?src=\\\\"data:image\/png;base64,([^"\\\]+)\\\\"/', $faucet, $matches);
        preg_match('/Please click on the Anti-Bot links in the following order <img src="data:image\/png;base64,([^"]+)"/', $faucet, $regex_main);
        
        $main = $regex_main[1];
        $id1  = $matches[1][0];
        $img1 = $matches[2][0];
        $id2  = $matches[1][1];
        $img2 = $matches[2][1];
        $id3  = $matches[1][2];
        $img3 = $matches[2][2];

        $anti = antibot($apikey, $main, $id1, $id2, $id3, $img1, $img2, $img3);
        if (is_array($anti)) {
            $bot = str_replace(',', ' ', $anti['anti']);
            goto lanjut;
        } elseif (in_array($anti, ["WRONG_CAPTCHA_ID", "ERROR_CAPTCHA_UNSOLVABLE", "ERROR_TOO_MANY_REQUESTS", "ERROR_SOLVE_PENDING", "INTENAL_SERVER_ERROR", "ERROR_EMPTY_IMAGE"])) {
            goto faucet;
        } else {
            echo putih . "Error: " . merah . " Tidak di ketahui!! coba lagi...\n";
            goto faucet;
        }
        
        lanjut:
        $data = http_build_query([
            "antibotlinks"    => $bot,
            "csrf_token_name" => $csrf,
            "token"           => $token
        ]);
        
        // Kirim verifikasi claim faucet
        $url = host . "/faucet/verify";
        $claim = requests($url, "POST", $data, $b);
        // print_r($claim);
        if ($claim == "ngelek" || strpos($claim, "Just a moment") !== false) {
            bypassCloudflare($config, $configFile, $url);
            $coki = $config['cookie'];
            $ua   = $config['user_agent'];
            allheaders($a, $b, $coki, $ua);
            goto faucet;
        }

        if (preg_match("/title:\s*'Good job!',\s*text:\s*'([^']+)'/is", $claim, $win) || preg_match("/Swal\.fire\('Good job!',\s*'([^']+)'/is", $claim, $win)) {
            preg_match('/var wait = (\d+)/', $claim, $o);
            $delay = $o[1] ?? '0';
            echo putih . "[Success] " . hijau . $win[1] . "\n";
            timer($delay);
        } elseif (preg_match('/alert-danger">.*?<\/i>\s*([^<]+)/s', $claim, $fail)) {
            echo putih . "[Failed] " . merah . trim($fail[1]) . "\n";
            sleep(1);
        } else {
            echo kuning . "Error: Respon gak jelas atau limit!\n";
        }
    }
}else{
    echo putih."Hiii Login again ....!\n";
    @unlink($configFile);
    sleep(4);
    goto home;
}