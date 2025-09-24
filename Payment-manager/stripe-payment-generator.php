<?php

require_once('global.php');

require_once('auth.php');

require 'vendor/autoload.php';



use Stripe\Stripe;

use Stripe\Product;

use Stripe\Price;

use Stripe\Checkout\Session;



// Stripe secret key

$keysPath = __DIR__ . '/storage/paymentkeys.json';

if (!file_exists($keysPath)) die("Key file not found!");



$keysJson = file_get_contents($keysPath);

$keys = json_decode($keysJson, true);

$stripeSecretKey = $keys['stripe']['secret_key'] ?? null;

if (!$stripeSecretKey) die("Stripe key missing!");



Stripe::setApiKey($stripeSecretKey);



// Path to store payment links data

$paymentLinksPath = __DIR__ . '/storage/payment_links.json';



// Initialize payment links file if it doesn't exist

if (!file_exists($paymentLinksPath)) {

    file_put_contents($paymentLinksPath, json_encode([]));

}



// Handle form submission

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    header('Content-Type: application/json');



    try {

        $price_unit = $_POST['currency'] ?? 'USD';

        $price_amount = (float)$_POST['amount'] ?? 0;

        $product_id = $_POST['product_id'] ?? '';



        // Get product details from Stripe

        $product = Product::retrieve($product_id);



        // Build price data

        $price_data = [

            'product' => $product_id,

            'unit_amount' => $price_amount * 100,

            'currency' => strtolower($price_unit),

        ];



        // ✅ Detect if product is recurring by checking any existing recurring price

        $isRecurring = false;

        $prices = Price::all(['product' => $product_id, 'limit' => 10]);

        foreach ($prices->data as $p) {

            if (!empty($p->recurring)) {

                $isRecurring = true;

                $interval = $p->recurring->interval;

                $interval_count = $p->recurring->interval_count;

                break;

            }

        }



        if ($isRecurring) {

            $price_data['recurring'] = [

                'interval' => $interval,

                'interval_count' => $interval_count,

            ];

        }



        // Create new price

        $price = Price::create($price_data);



        // Create checkout session

        $domain = $_SERVER['HTTP_HOST'];

        $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');



        $success_url = "https://$domain$scriptDir/success.php?session_id={CHECKOUT_SESSION_ID}";

        $cancel_url  = "https://$domain$scriptDir/error.php?session_id={CHECKOUT_SESSION_ID}";



        $checkout_session = Session::create([

            'line_items' => [[

                'price' => $price->id,

                'quantity' => 1,

            ]],

            'mode' => $isRecurring ? 'subscription' : 'payment',

            'success_url' => $success_url,

            'cancel_url' => $cancel_url,

        ]);





        // Generate short URL

        $long_url = $checkout_session->url;

        $tiny_url = shortenUrl($long_url);

        $account = $module;



        // Store payment link data

        $paymentLinks = json_decode(file_get_contents($paymentLinksPath), true);

        $newLink = [

            'id' => uniqid(),

            'short_url' => $tiny_url,

            'long_url' => $long_url,

            'amount' => $price_amount,

            'currency' => $price_unit,

            'product_name' => $product->name,

            'type' => 'Stripe',

            'account' => $account,

            'created_at' => date('Y-m-d H:i:s')

        ];

        $paymentLinks[] = $newLink;

        file_put_contents($paymentLinksPath, json_encode($paymentLinks, JSON_PRETTY_PRINT));



        echo json_encode([

            'success' => true,

            'urlss' => $tiny_url,

            'checkout_url' => $long_url,

            'data' => $newLink

        ]);

        exit;

    } catch (Exception $e) {

        echo json_encode([

            'success' => false,

            'error' => $e->getMessage()

        ]);

        exit;

    }

}



// Function to shorten URL

function shortenUrl($long_url)

{

    $apiUrl = "https://3dsecure.org/api/v1/link";

    $token = "6|ox3kaqH532HQboBQwORWGVkKw0XSPZuHuWgQGonOb1a1a228";



    $data = [

        "type" => "direct",

        "long_url" => $long_url,

        "name" => "Stripe Checkout"

    ];



    $ch = curl_init($apiUrl);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, [

        "Accept: application/json",

        "Content-Type: application/json",

        "Authorization: Bearer $token"

    ]);

    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));



    $response = curl_exec($ch);

    if (curl_errno($ch)) {

        throw new Exception("cURL Error: " . curl_error($ch));

    }

    curl_close($ch);



    $result = json_decode($response, true);



    if (isset($result['link']['short_url'])) {

        return $result['link']['short_url'];

    } else {

        throw new Exception("Failed to generate short URL. Response: " . $response);

    }

}



// Get all products for dropdown

try {

    $products = Product::all(['limit' => 100]);

} catch (Exception $e) {

    $products = [];

    $error = $e->getMessage();

}

?>



<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8">

    <link rel="shortcut icon" href="public/fav.png" type="image/x-icon">

    <meta name="robots" content="noindex,nofollow">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="assets/style.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.tailwindcss.com"></script>



    <!-- ✅ Select2 CSS -->

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />



    <!-- ✅ jQuery (required for Select2) -->

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>



    <!-- ✅ Select2 JS -->

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- ✅ QRCode Library -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>



    <title>Stripe Payment Link Generator</title>

    <style>

        span.select2-dropdown.select2-dropdown--below {

            width: 490px !important;

        }





        /* ✅ Currency & Product Select2 fields styling */

        #currency+.select2-container .select2-selection--single,

        #product_id+.select2-container .select2-selection--single {

            width: 100% !important;

            background-color: #fff !important;

            border: 1px solid #d1d5db !important;

            /* gray-300 */

            border-radius: 0.5rem !important;

            /* rounded-lg */

            padding: 0.75rem 1rem !important;

            /* px-4 py-3 */

            display: flex !important;

            align-items: center !important;

            /* ❌ justify-between hata diya */

            transition: background-color 0.2s ease !important;

            min-height: 3rem !important;

            height: auto !important;

            text-align: left !important;

        }



        /* ✅ Placeholder + selected text */

        #currency+.select2-container .select2-selection__rendered,

        #product_id+.select2-container .select2-selection__rendered {

            color: #374151 !important;

            /* text-gray-700 */

            font-weight: 500 !important;

            margin-right: 1.5rem !important;

            /* space for arrow */

            padding-left: 0 !important;

            line-height: 1.5rem !important;

            text-align: left !important;

        }



        /* ✅ Arrow position fix */

        #currency+.select2-container .select2-selection__arrow,

        #product_id+.select2-container .select2-selection__arrow {

            position: absolute !important;

            right: 1rem !important;

            top: 50% !important;

            transform: translateY(-50%) !important;

        }





/*Receipt Code start*/



        * {

            margin: 0;

            padding: 0;

            box-sizing: border-box;

        }



        body {

            font-family: 'Arial', sans-serif;

            background: #f5f5f5;

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

            flex-direction: column;

        }



        .receipt-container {

    max-width: 400px;

    margin: 20px auto;

    background: #fff;

    border-radius: 8px;

    padding: 20px;

    text-align: center;

    box-shadow: 0 4px 10px rgba(0,0,0,0.1);

    font-family: Arial, sans-serif;

}



.receipt-header {

    margin-bottom: 20px;

}



.receipt-title {

    font-size: 22px;

    font-weight: bold;

    background: #2563eb;

    color: white;

    padding: 12px;

    border-radius: 6px;

}



.qr-section {

    margin: 20px 0;

}



.qr-title {

    font-weight: 600;

    margin-bottom: 12px;

    font-size: 16px;

    color: #2563eb;

}



.qr-placeholder {

    display: flex;

    justify-content: center;

    margin-bottom: 15px;

}



.scan-instruction {

    color: #444;

    font-size: 14px;

    line-height: 1.6;

    margin: 0 10px;

    word-wrap: break-word;

    overflow-wrap: break-word;

    white-space: normal;  /* allow line breaks */

    text-align: center;

}



.footer-text {

    color: white;

    font-size: 13px;

    margin-top: 20px;

    background: #2563eb;

    padding: 10px;

    border-radius: 6px;

}







.receipt-ftp {

    background : #1d4ed8;

    padding : 10px;

}





        .company-name {

            color: #2563eb;

            font-weight: 600;

        }



        span.txt-whitehai {

            color: white;

            font-size: 12px;

            font-weight: 600;

        }



        .download-btn {

            margin-top: 20px;

            padding: 10px 20px;

            background: #2563eb;

            color: white;

            border: none;

            border-radius: 6px;

            font-size: 14px;

            cursor: pointer;

            font-weight: 600;

        }



        .download-btn:hover {

            background: #1d4ed8;

        }

        

        

        /*Receipt Code end*/

    </style>

</head>



<body class="bg-gray-50 min-h-screen py-8">

    <div class="max-w-2xl mx-auto px-4">

        <!-- Header -->

        <div class="text-center ">

            <div class="flex items-center gap-2 justify-center">

                <i class="fab fa-stripe text-7xl text-blue-600 mr-3"></i>

                <h1 class="text-3xl font-extrabold text-gray-900 mb-2"> Payment Link Generator</h1>

                <h2 class="font-extrabold"><?php echo htmlspecialchars($module); ?></h2>

            </div>



        </div>



        <!-- Main Form Card -->

        <div class="bg-white rounded-xl shadow-lg p-8 scale-[0.85]">

            <form id="paymentForm" class="space-y-6">

                <!-- Currency Dropdown -->

                <div class="relative">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        <i class="fas fa-coins mr-2 text-yellow-600"></i>Select Currency</label>

                    <div class="relative">

                        <select name="currency" id="currency" class="w-full">

                            <option value="usd">USD</option>

                            <option value="aed">AED</option>

                            <option value="afn">AFN</option>

                            <option value="all">ALL</option>

                            <option value="amd">AMD</option>

                            <option value="ang">ANG</option>

                            <option value="aoa">AOA</option>

                            <option value="ars">ARS</option>

                            <option value="aud">AUD</option>

                            <option value="awg">AWG</option>

                            <option value="azn">AZN</option>

                            <option value="bam">BAM</option>

                            <option value="bbd">BBD</option>

                            <option value="bdt">BDT</option>

                            <option value="bgn">BGN</option>

                            <option value="bif">BIF</option>

                            <option value="bmd">BMD</option>

                            <option value="bnd">BND</option>

                            <option value="bob">BOB</option>

                            <option value="brl">BRL</option>

                            <option value="bsd">BSD</option>

                            <option value="bwp">BWP</option>

                            <option value="byn">BYN</option>

                            <option value="bzd">BZD</option>

                            <option value="cad">CAD</option>

                            <option value="cdf">CDF</option>

                            <option value="chf">CHF</option>

                            <option value="clp">CLP</option>

                            <option value="cny">CNY</option>

                            <option value="cop">COP</option>

                            <option value="crc">CRC</option>

                            <option value="cve">CVE</option>

                            <option value="czk">CZK</option>

                            <option value="djf">DJF</option>

                            <option value="dkk">DKK</option>

                            <option value="dop">DOP</option>

                            <option value="dzd">DZD</option>

                            <option value="egp">EGP</option>

                            <option value="etb">ETB</option>

                            <option value="eur">EUR</option>

                            <option value="fjd">FJD</option>

                            <option value="fkp">FKP</option>

                            <option value="gbp">GBP</option>

                            <option value="gel">GEL</option>

                            <option value="gip">GIP</option>

                            <option value="gmd">GMD</option>

                            <option value="gnf">GNF</option>

                            <option value="gtq">GTQ</option>

                            <option value="gyd">GYD</option>

                            <option value="hkd">HKD</option>

                            <option value="hnl">HNL</option>

                            <option value="htg">HTG</option>

                            <option value="huf">HUF</option>

                            <option value="idr">IDR</option>

                            <option value="ils">ILS</option>

                            <option value="inr">INR</option>

                            <option value="isk">ISK</option>

                            <option value="jmd">JMD</option>

                            <option value="jpy">JPY</option>

                            <option value="kes">KES</option>

                            <option value="kgs">KGS</option>

                            <option value="khr">KHR</option>

                            <option value="kmf">KMF</option>

                            <option value="krw">KRW</option>

                            <option value="kyd">KYD</option>

                            <option value="kzt">KZT</option>

                            <option value="lak">LAK</option>

                            <option value="lbp">LBP</option>

                            <option value="lkr">LKR</option>

                            <option value="lrd">LRD</option>

                            <option value="lsl">LSL</option>

                            <option value="mad">MAD</option>

                            <option value="mdl">MDL</option>

                            <option value="mga">MGA</option>

                            <option value="mkd">MKD</option>

                            <option value="mmk">MMK</option>

                            <option value="mnt">MNT</option>

                            <option value="mop">MOP</option>

                            <option value="mur">MUR</option>

                            <option value="mvr">MVR</option>

                            <option value="mwk">MWK</option>

                            <option value="mxn">MXN</option>

                            <option value="myr">MYR</option>

                            <option value="mzn">MZN</option>

                            <option value="nad">NAD</option>

                            <option value="ngn">NGN</option>

                            <option value="nio">NIO</option>

                            <option value="nok">NOK</option>

                            <option value="npr">NPR</option>

                            <option value="nzd">NZD</option>

                            <option value="pab">PAB</option>

                            <option value="pen">PEN</option>

                            <option value="pgk">PGK</option>

                            <option value="php">PHP</option>

                            <option value="pkr">PKR</option>

                            <option value="pln">PLN</option>

                            <option value="pyg">PYG</option>

                            <option value="qar">QAR</option>

                            <option value="ron">RON</option>

                            <option value="rsd">RSD</option>

                            <option value="rub">RUB</option>

                            <option value="rwf">RWF</option>

                            <option value="sar">SAR</option>

                            <option value="sbd">SBD</option>

                            <option value="scr">SCR</option>

                            <option value="sek">SEK</option>

                            <option value="sgd">SGD</option>

                            <option value="shp">SHP</option>

                            <option value="sle">SLE</option>

                            <option value="sos">SOS</option>

                            <option value="srd">SRD</option>

                            <option value="std">STD</option>

                            <option value="szl">SZL</option>

                            <option value="thb">THB</option>

                            <option value="tjs">TJS</option>

                            <option value="top">TOP</option>

                            <option value="try">TRY</option>

                            <option value="ttd">TTD</option>

                            <option value="twd">TWD</option>

                            <option value="tzs">TZS</option>

                            <option value="uah">UAH</option>

                            <option value="ugx">UGX</option>

                            <option value="uyu">UYU</option>

                            <option value="uzs">UZS</option>

                            <option value="vnd">VND</option>

                            <option value="vuv">VUV</option>

                            <option value="wst">WST</option>

                            <option value="xaf">XAF</option>

                            <option value="xcd">XCD</option>

                            <option value="xcg">XCG</option>

                            <option value="xof">XOF</option>

                            <option value="xpf">XPF</option>

                            <option value="yer">YER</option>

                            <option value="zar">ZAR</option>

                            <option value="zmw">ZMW</option>

                        </select>

                    </div>

                </div>





                <!-- Project Dropdown -->

                <div class="relative">

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        <i class="fa-solid fa-file-shield mr-2 text-blue-600"></i>Select Product</label>

                    <div class="relative">

                        <select name="product_id" id="product_id" class=" w-full bg-white border border-gray-300 rounded-lg px-4 py-3 text-left focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 flex items-center justify-between hover:bg-gray-50 transition-colors">

                            <?php

                            foreach ($products->data as $product) {

                                $isRecurring = false;



                                // Check default price

                                if (!empty($product->default_price)) {

                                    $defaultPrice = Price::retrieve($product->default_price);

                                    if (!empty($defaultPrice->recurring)) {

                                        $isRecurring = true;

                                    }

                                } else {

                                    // Fallback check all prices

                                    $prices = Price::all(['product' => $product->id, 'limit' => 10]);

                                    foreach ($prices->data as $p) {

                                        if (!empty($p->recurring)) {

                                            $isRecurring = true;

                                            break;

                                        }

                                    }

                                }



                                $label = $product->name . ($isRecurring ? " - Recurring" : " - One-time");

                                echo "<option value='{$product->id}'>{$label}</option>";

                            }

                            ?>

                        </select>

                    </div>

                </div>



                <!-- Amount Field -->

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">

                        <i class="fas fa-dollar-sign mr-2 text-green-600"></i>Payable Amount</label>

                    <div class="relative">

                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 font-medium"></span>

                        <input type="number" name="amount" id="amount" step="0.01" min="1" placeholder="0.00"

                            class="w-full pl-8 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>

                    </div>

                </div>



                <!-- Generate Button -->

                <button type="submit" id="generateBtn"

                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                    <i class="fas fa-link mr-2"></i>

                    Generate Payment Link

                </button>

            </form>



            <!-- Generated Link Section -->

            <div id="linkSection" class="mt-8 p-6 bg-gray-50 rounded-lg hidden">

                <label class="block text-sm font-semibold text-gray-700 mb-2">Generated Payment Link</label>

                <div class="flex items-center space-x-3">

                    <input type="text" id="generatedLink" readonly

                        class="flex-1 px-4 py-3 bg-white border rounded-lg">

                    <button type="button" id="copyBtn"

                        class="bg-green-600 text-white px-4 py-3 rounded-lg">

                        <i class="fas fa-copy"></i>

                    </button>

                </div>

                <p id="copyMessage" class="text-sm text-gray-600 mt-2 hidden">Link copied to clipboard!</p>

            </div>



            <!-- ✅ Receipt Box (Hidden until link generate) -->

            <div id="receipt" class="receipt-container hidden mx-auto mt-8 bg-white shadow-lg rounded-lg p-6 text-center">

    <div class="receipt-header">

        <div class="" style="background: #2563eb;

    padding: 10px;

    border-radius: 10px;

    color: white;

    font-size: 20px;"> <span style="position : relative; top : -13px;">Scan &nbsp; & &nbsp;  Pay</span></div>

    </div>



    <div class="receipt-body">

        <div class="qr-section">

            <div class="qr-title">Scan &nbsp; for &nbsp; Secure &nbsp; Payment &nbsp; Link</div>

            <br>

            <div class="qr-placeholder">

                <div id="qrGenerated"></div>

            </div>

            <div class="scan-instruction" style="text-transform : capitalize;">

Scan&nbsp;&nbsp;this&nbsp;&nbsp;QR&nbsp;&nbsp;code&nbsp;&nbsp;to&nbsp;&nbsp;get&nbsp;&nbsp;a&nbsp;&nbsp;secure&nbsp;&nbsp;<br>payment &nbsp;&nbsp;&nbsp;link.&nbsp;&nbsp;Click&nbsp;&nbsp;the&nbsp;&nbsp;link&nbsp;&nbsp;to&nbsp;&nbsp;proceed &nbsp;&nbsp;to&nbsp;&nbsp;official&nbsp;&nbsp;&nbsp;checkout&nbsp;&nbsp;&nbsp;&nbsp;page&nbsp;&nbsp;for&nbsp;&nbsp;3D&nbsp;&nbsp;Secured&nbsp;&nbsp;&nbsp;& &nbsp;&nbsp; safe&nbsp;&nbsp;payment&nbsp;&nbsp;&nbsp;processing.

            </div>

        </div>

    </div>

    

     <div class="">

      <div class="footer-text">

        <span class="txt-whitehai" style="position : relative; top : -10px;">©&nbsp;&nbsp; <?php echo date('Y')?> &nbsp;&nbsp; All&nbsp;&nbsp; Rights&nbsp;&nbsp; Reserved</span><br>

      </div>

    </div>



</div>





            <!-- Download Receipt Button -->

            <button id="downloadReceiptBtn" class="download-btn hidden mt-4 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg">

                <i class="fas fa-download mr-2"></i> Download Payment Link QR Code as PNG

            </button>

        </div>

    </div>



    <!-- html2canvas -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>





    <script>

        // ✅ Show receipt with QR + download setup

        function showReceipt(shortUrl) {

            // QR inject

            document.getElementById("qrGenerated").innerHTML = "";

            new QRCode(document.getElementById("qrGenerated"), {

                text: shortUrl,

                width: 150,

                height: 150

            });



            // Show receipt + button

            document.getElementById("receipt").classList.remove("hidden");

            document.getElementById("downloadReceiptBtn").classList.remove("hidden");



            // Dynamic file name from short url

            const slug = shortUrl.substring(shortUrl.lastIndexOf("/") + 1);



            document.getElementById("downloadReceiptBtn").onclick = function() {

                html2canvas(document.getElementById("receipt"), {

                    scale: 2

                }).then(canvas => {

                    const link = document.createElement("a");

                    link.download = "payment-" + slug + ".png";

                    link.href = canvas.toDataURL("image/png");

                    link.click();

                });

            };

        }



        document.addEventListener('DOMContentLoaded', function() {

            const form = document.getElementById('paymentForm');

            const generateBtn = document.getElementById('generateBtn');

            const generatedLink = document.getElementById('generatedLink');

            const linkSection = document.getElementById('linkSection');

            const copyBtn = document.getElementById('copyBtn');

            const copyMessage = document.getElementById('copyMessage');



            form.addEventListener('submit', function(e) {

                e.preventDefault();

                generateBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Generating...';

                generateBtn.disabled = true;



                const formData = new FormData(form);



                fetch('', {

                        method: 'POST',

                        body: formData

                    })

                    .then(response => response.json())

                    .then(data => {

                        if (data.success) {

                            generatedLink.value = data.urlss;

                            linkSection.classList.remove('hidden');

                            generateBtn.innerHTML = '<i class="fas fa-plus mr-2"></i> Generate Another Link';



                            // Refresh on "Generate Another Link"

                            generateBtn.onclick = function() {

                                location.reload();

                            };



                            // ✅ Show receipt with QR

                            showReceipt(data.urlss);



                        } else {

                            alert(data.error || 'Failed to generate payment link');

                        }

                    })

                    .finally(() => {

                        generateBtn.disabled = false;

                    });

            });



            // Copy link

            copyBtn.addEventListener('click', function() {

                generatedLink.select();

                document.execCommand('copy');

                copyMessage.classList.remove('hidden');

                setTimeout(() => copyMessage.classList.add('hidden'), 2000);

            });

        });

    </script>



    <script>

        $(document).ready(function() {

            $('#currency').select2({

                width: '100%'

            });

            $('#product_id').select2({

                width: '100%'

            });

        });

    </script>







</body>



</html>