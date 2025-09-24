<?php

require_once('payments-backend.php');

$key = $_GET['key'];

include('update-logo.php');

?>

<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="shortcut icon" href="public/fav.png" type="image/x-icon">



    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>

        tailwind.config = {

            theme: {

                extend: {

                    fontFamily: {

                        'sans': ['Inter', 'system-ui', 'sans-serif'],

                        'mono': ['JetBrains Mono', 'monospace'],

                    },

                    colors: {

                        'slate': {

                            50: '#f8fafc',

                            100: '#f1f5f9',

                            200: '#e2e8f0',

                            300: '#cbd5e1',

                            400: '#94a3b8',

                            500: '#64748b',

                            600: '#475569',

                            700: '#334155',

                            800: '#1e293b',

                            900: '#0f172a',

                        }

                    }

                }

            }

        }

    </script>

    <title>Developer Documentation</title>

</head>



<body class="bg-slate-50 min-h-screen">

    <!-- Enhanced header with better styling and mature color scheme -->

    <header class="bg-white shadow-sm border-b border-slate-200 sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex justify-between items-center h-16">

                <div class="flex items-center gap-5">

                    <!-- Logo with timestamp to prevent caching -->

                     <?php
                    $folderPath = dirname($_SERVER['SCRIPT_NAME']);
                    ?>
                    <a href="<?php echo $folderPath . '/index.php?key=' . $key.'&module='.$module ?>"><img id="main-logo" src="public/logo.png" width="140" height="140" alt="Company Logo"></a>

                    <?php if ($_SESSION['role'] == 'admin'): ?>



                        <form id="logo-form" method="post" enctype="multipart/form-data">

                            <input type="file" id="logo-input" name="logo" accept="image/*" class="hidden">

                        </form>



                        <!-- Update Logo Button -->

                        <button id="update-logo-btn"

                            class="group relative flex items-center bg-slate-800 rounded-full w-10 h-10 transition-all duration-500 hover:w-40 overflow-hidden hover:bg-slate-700">

                            <div class="flex items-center justify-center w-10 h-10 flex-shrink-0">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white"

                                    class="w-4 h-4">

                                    <path stroke-linecap="round" stroke-linejoin="round"

                                        d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />

                                </svg>

                            </div>

                            <span

                                class="text-white text-sm font-medium opacity-0 whitespace-nowrap transition-all duration-300 transform translate-x-4 group-hover:translate-x-0 group-hover:opacity-100 hidden sm:inline-block">

                                Update Logo

                            </span>

                        </button>

                </div>

                <div class="flex items-center gap-3">

                    <a href="apilogs.php?module=<?php echo $module?>&key=<?php echo $key ?>" 

                       class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-4 py-2 rounded-lg hover:from-purple-700 hover:to-purple-800 transition-all duration-200 shadow-md hover:shadow-lg font-medium text-sm">

                      </i>Api Logs

                    </a>

                    <a href="docsfile.php?module=<?php echo $module?>&key=<?php echo $key ?>" 

                       class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-200 shadow-md hover:shadow-lg font-medium text-sm">

                        </i>Developer Docs

                    </a>

                    <button id="fullscreenBtn" class="p-2.5 bg-slate-800 text-white rounded-lg hover:bg-slate-700 transition-colors duration-200 shadow-md">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3H5a2 2 0 00-2 2v3m13-5h3a2 2 0 012 2v3M8 21H5a2 2 0 01-2-2v-3m13 5h3a2 2 0 002-2v-3" />

                        </svg>

                    </button>

                </div>

                <?php endif?>

            </div>

        </div>

    </header>



    <!-- Enhanced main content with better spacing and card design -->

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Hero Section -->

        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-2xl p-8 mb-8 text-white shadow-xl">

            <div class="flex items-center justify-between">

                <div>

                    <h1 class="text-3xl font-bold mb-2">API Documentation</h1>

                    <p class="text-slate-300 text-lg">Complete guide to integrating our payment API with any website. The API supports both GET and POST requests; however, an access_token is required for all POST requests. Each API call is tracked, and backend logs are maintained to prevent spamming and filter out irrelevant traffic, ensuring secure and efficient usage.</p>

                </div>

                <div class="hidden md:block">

                    <div class="w-16 h-16 bg-blue-500/20 rounded-full flex items-center justify-center">

                        <i class="fas fa-code text-2xl text-blue-400"></i>

                    </div>

                </div>

            </div>

        </div>



        <!-- API Endpoints Section -->

        <div class="grid gap-8 mb-8">

            <!-- POST Endpoint -->

            <div class="bg-white shadow-lg rounded-2xl p-6 border border-slate-200">

                <div class="flex items-center gap-3 mb-6">

                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">

                        <i class="fas fa-paper-plane text-green-600 text-xl"></i>

                    </div>

                    <div>

                        <h2 class="text-xl font-bold text-slate-800">POST Request Endpoint</h2>

                        <p class="text-slate-600">Initialize payment transactions</p>

                    </div>

                </div>



                <?php

                $domain = $_SERVER['HTTP_HOST'];

                $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
                $folderPath = dirname($_SERVER['SCRIPT_NAME']);


$postEndpoint = $protocol . "://" . $domain . $folderPath . "/paymentapi.php/api/payment/init";

                ?>



                <div class="relative group">

                    <label class="flex items-center text-sm font-semibold text-slate-700 mb-3 cursor-pointer">

                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-md text-xs font-bold mr-3">POST</span>

                        API Endpoint

                        <span class="ml-2 w-5 h-5 flex items-center justify-center bg-blue-100 text-blue-600 rounded-full text-xs font-bold">i</span>

                    </label>

                    <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-slate-900 text-white text-sm rounded-xl px-4 py-3 shadow-xl w-80 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10">

                        <div class="font-medium mb-1">POST Request Endpoint</div>

                        <div class="text-slate-300">URL to send POST requests for initializing payment. Use this endpoint with required parameters in the request body.</div>

                        <div class="absolute top-full left-6 w-3 h-3 bg-slate-900 rotate-45"></div>

                    </div>

                    <div class="relative bg-slate-50 border-2 border-slate-200 rounded-xl p-4 group hover:border-blue-300 transition-colors duration-200">

                        <code id="postEndpoint" class="text-sm text-slate-800 font-mono break-all block pr-12">

                            <?php echo $postEndpoint; ?>

                        </code>

                        <button onclick="copyToClipboard('postEndpoint', event)" 

                                class="absolute right-3 top-1/2 transform -translate-y-1/2 p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">

                            <i class="fas fa-copy"></i>

                        </button>

                    </div>

                </div>

            </div>



            <!-- GET Endpoint -->

            <div class="bg-white shadow-lg rounded-2xl p-6 border border-slate-200">

                <div class="flex items-center gap-3 mb-6">

                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">

                        <i class="fas fa-link text-blue-600 text-xl"></i>

                    </div>

                    <div>

                        <h2 class="text-xl font-bold text-slate-800">GET Request URL</h2>

                        <p class="text-slate-600">Complete URL with parameters</p>

                    </div>

                </div>



                <?php
  

                $getEndpoint = $protocol . "://" . $domain . $folderPath . "/paymentapi.php/api/payment/init?access_token=MMEDEV&product_name=Digital%20Service&amount=100&currency=USD&callback_url=https://yourdomain.com/success&cancelled_url=https://yourdomain.com/cancel&order_token=UNIQUE_ORDER_ID_123";

                ?>



                <div class="relative group">

                    <label class="flex items-center text-sm font-semibold text-slate-700 mb-3 cursor-pointer">

                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-md text-xs font-bold mr-3">GET</span>

                        Complete Request URL

                        <span class="ml-2 w-5 h-5 flex items-center justify-center bg-blue-100 text-blue-600 rounded-full text-xs font-bold">i</span>

                    </label>

                    <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-slate-900 text-white text-sm rounded-xl px-4 py-3 shadow-xl w-80 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10">

                        <div class="font-medium mb-1">GET Request URL</div>

                        <div class="text-slate-300">Complete URL for initializing the payment request with all parameters included. Copy and use as is.</div>

                        <div class="absolute top-full left-6 w-3 h-3 bg-slate-900 rotate-45"></div>

                    </div>

                    <div class="relative bg-slate-50 border-2 border-slate-200 rounded-xl p-4 group hover:border-blue-300 transition-colors duration-200">

                        <code id="getEndpoint" class="text-sm text-slate-800 font-mono break-all block pr-12 leading-relaxed">

                            <?php echo $getEndpoint; ?>

                        </code>

                        <button onclick="copyToClipboard('getEndpoint', event)" 

                                class="absolute right-3 top-4 p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">

                            <i class="fas fa-copy"></i>

                        </button>

                    </div>

                </div>

            </div>

        </div>



        <!-- Enhanced Parameters Section with better visual hierarchy and copy buttons -->

        <div class="bg-white shadow-lg rounded-2xl p-8 border border-slate-200">

            <div class="flex items-center gap-3 mb-8">

                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">

                    <i class="fas fa-cogs text-purple-600 text-xl"></i>

                </div>

                <div>

                    <h2 class="text-2xl font-bold text-slate-800">API Parameters</h2>

                    <p class="text-slate-600">Parameters for payment initialization</p>

                </div>

            </div>



            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Access Token Parameter -->

                <div class="relative group">

                    <label class="flex items-center text-sm font-semibold text-slate-700 mb-3 cursor-pointer">

                        access_token

                        <span class="ml-2 w-5 h-5 flex items-center justify-center bg-blue-100 text-blue-600 rounded-full text-xs font-bold">i</span>

                    </label>



                    <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-slate-900 text-white text-sm rounded-xl px-4 py-3 shadow-xl w-72 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10">

                        <div class="font-medium mb-1">Access Token</div>

                        <div class="text-slate-300">Your API access key used to authenticate requests. Keep this secure and never expose it in client-side code.</div>

                        <div class="absolute top-full left-6 w-3 h-3 bg-slate-900 rotate-45"></div>

                    </div>



                    <div class="relative bg-slate-50 border-2 border-slate-200 rounded-xl p-4 flex items-center hover:border-blue-300 transition-colors duration-200">

                        <input 

                            id="accessTokenField"

                            type="password" 

                            value="MMEDEV" 

                            class="flex-1 text-slate-800 font-mono text-sm bg-transparent outline-none pr-20" 

                            readonly

                        />

                        <div class="flex items-center gap-2">

                            <button type="button" id="toggleAccessToken" 

                                    class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-200 rounded-lg transition-all duration-200">

                                <i class="fas fa-eye"></i>

                            </button>

                            <button onclick="copyToClipboard('accessTokenField', event)" 

                                    class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">

                                <i class="fas fa-copy"></i>

                            </button>

                        </div>

                    </div>

                </div>



                <!-- Product Name Parameter -->

                <div class="relative group">

                    <label class="flex items-center text-sm font-semibold text-slate-700 mb-3 cursor-pointer">

                        product_name

                        <span class="ml-2 w-5 h-5 flex items-center justify-center bg-blue-100 text-blue-600 rounded-full text-xs font-bold">i</span>

                    </label>

                    <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-slate-900 text-white text-sm rounded-xl px-4 py-3 shadow-xl w-72 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10">

                        <div class="font-medium mb-1">Product Name</div>

                        <div class="text-slate-300">Name of the product or service being sold. This will be displayed to the customer during checkout.</div>

                        <div class="absolute top-full left-6 w-3 h-3 bg-slate-900 rotate-45"></div>

                    </div>

                    <div class="relative bg-slate-50 border-2 border-slate-200 rounded-xl p-4 hover:border-blue-300 transition-colors duration-200">

                        <span id="productName" class="block text-slate-800 font-mono text-sm pr-12">Digital service</span>

                        <button onclick="copyToClipboard('productName', event)" 

                                class="absolute right-3 top-1/2 transform -translate-y-1/2 p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">

                            <i class="fas fa-copy"></i>

                        </button>

                    </div>

                </div>



                <!-- Amount Parameter -->

                <div class="relative group">

                    <label class="flex items-center text-sm font-semibold text-slate-700 mb-3 cursor-pointer">

                        amount

                        <span class="ml-2 w-5 h-5 flex items-center justify-center bg-blue-100 text-blue-600 rounded-full text-xs font-bold">i</span>

                    </label>

                    <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-slate-900 text-white text-sm rounded-xl px-4 py-3 shadow-xl w-64 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10">

                        <div class="font-medium mb-1">Amount</div>

                        <div class="text-slate-300">Total price to be charged for this order. Use decimal format (e.g., 10.99).</div>

                        <div class="absolute top-full left-6 w-3 h-3 bg-slate-900 rotate-45"></div>

                    </div>

                    <div class="relative bg-slate-50 border-2 border-slate-200 rounded-xl p-4 hover:border-blue-300 transition-colors duration-200">

                        <span id="amount" class="block text-slate-800 font-mono text-sm pr-12">100</span>

                        <button onclick="copyToClipboard('amount', event)" 

                                class="absolute right-3 top-1/2 transform -translate-y-1/2 p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">

                            <i class="fas fa-copy"></i>

                        </button>

                    </div>

                </div>



                <!-- Currency Parameter -->

                <div class="relative group">

                    <label class="flex items-center text-sm font-semibold text-slate-700 mb-3 cursor-pointer">

                        currency

                        <span class="ml-2 w-5 h-5 flex items-center justify-center bg-blue-100 text-blue-600 rounded-full text-xs font-bold">i</span>

                    </label>

                    <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-slate-900 text-white text-sm rounded-xl px-4 py-3 shadow-xl w-64 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10">

                        <div class="font-medium mb-1">Currency</div>

                        <div class="text-slate-300">Currency code in ISO 4217 format (e.g., USD, EUR, GBP).</div>

                        <div class="absolute top-full left-6 w-3 h-3 bg-slate-900 rotate-45"></div>

                    </div>

                    <div class="relative bg-slate-50 border-2 border-slate-200 rounded-xl p-4 hover:border-blue-300 transition-colors duration-200">

                        <span id="currency" class="block text-slate-800 font-mono text-sm pr-12">USD</span>

                        <button onclick="copyToClipboard('currency', event)" 

                                class="absolute right-3 top-1/2 transform -translate-y-1/2 p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">

                            <i class="fas fa-copy"></i>

                        </button>

                    </div>

                </div>



                <!-- Callback URL Parameter -->

                <div class="relative group">

                    <label class="flex items-center text-sm font-semibold text-slate-700 mb-3 cursor-pointer">

                        callback_url

                        <span class="ml-2 w-5 h-5 flex items-center justify-center bg-blue-100 text-blue-600 rounded-full text-xs font-bold">i</span>

                    </label>

                    <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-slate-900 text-white text-sm rounded-xl px-4 py-3 shadow-xl w-80 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10">

                        <div class="font-medium mb-1">Callback URL</div>

                        <div class="text-slate-300">URL to redirect the user after payment is successful. Must be a valid HTTPS URL.</div>

                        <div class="absolute top-full left-6 w-3 h-3 bg-slate-900 rotate-45"></div>

                    </div>

                    <div class="relative bg-slate-50 border-2 border-slate-200 rounded-xl p-4 hover:border-blue-300 transition-colors duration-200">

                        <span id="callbackUrl" class="block text-slate-800 font-mono text-sm pr-12 break-all">https://xyz.org</span>

                        <button onclick="copyToClipboard('callbackUrl', event)" 

                                class="absolute right-3 top-1/2 transform -translate-y-1/2 p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">

                            <i class="fas fa-copy"></i>

                        </button>

                    </div>

                </div>



                <!-- Cancelled URL Parameter -->

                <div class="relative group">

                    <label class="flex items-center text-sm font-semibold text-slate-700 mb-3 cursor-pointer">

                        cancelled_url

                        <span class="ml-2 w-5 h-5 flex items-center justify-center bg-blue-100 text-blue-600 rounded-full text-xs font-bold">i</span>

                    </label>

                    <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-slate-900 text-white text-sm rounded-xl px-4 py-3 shadow-xl w-80 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10">

                        <div class="font-medium mb-1">Cancelled URL</div>

                        <div class="text-slate-300">URL to redirect the user if the payment is cancelled or fails. Must be a valid HTTPS URL.</div>

                        <div class="absolute top-full left-6 w-3 h-3 bg-slate-900 rotate-45"></div>

                    </div>

                    <div class="relative bg-slate-50 border-2 border-slate-200 rounded-xl p-4 hover:border-blue-300 transition-colors duration-200">

                        <span id="cancelledUrl" class="block text-slate-800 font-mono text-sm pr-12 break-all">https://xyz.org/failed</span>

                        <button onclick="copyToClipboard('cancelledUrl', event)" 

                                class="absolute right-3 top-1/2 transform -translate-y-1/2 p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">

                            <i class="fas fa-copy"></i>

                        </button>

                    </div>

                </div>



                <!-- Order Token Parameter -->

                <div class="relative group">

                    <label class="flex items-center text-sm font-semibold text-slate-700 mb-3 cursor-pointer">

                        order_token

                        <span class="ml-2 w-5 h-5 flex items-center justify-center bg-blue-100 text-blue-600 rounded-full text-xs font-bold">i</span>

                    </label>

                    <div class="absolute left-0 bottom-full mb-2 hidden group-hover:block bg-slate-900 text-white text-sm rounded-xl px-4 py-3 shadow-xl w-80 opacity-0 group-hover:opacity-100 transition-all duration-300 z-10">

                        <div class="font-medium mb-1">Order Token</div>

                        <div class="text-slate-300">Unique token identifying this order. Generate a unique value for each transaction to prevent duplicates.</div>

                        <div class="absolute top-full left-6 w-3 h-3 bg-slate-900 rotate-45"></div>

                    </div>

                    <div class="relative bg-slate-50 border-2 border-slate-200 rounded-xl p-4 hover:border-blue-300 transition-colors duration-200">

                        <span id="orderToken" class="block text-slate-800 font-mono text-sm pr-12">abctestingtoken23</span>

                        <button onclick="copyToClipboard('orderToken', event)" 

                                class="absolute right-3 top-1/2 transform -translate-y-1/2 p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200">

                            <i class="fas fa-copy"></i>

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </main>



    <!-- Enhanced JavaScript with copy functionality and improved interactions -->

    <script>

        function copyToClipboard(elementId, event) {

            const element = document.getElementById(elementId);

            let textToCopy = '';

            

            if (element.tagName === 'INPUT') {

                textToCopy = element.value;

            } else {

                textToCopy = element.textContent || element.innerText;

            }

            

            // Modern clipboard API with fallback

            if (navigator.clipboard && window.isSecureContext) {

                navigator.clipboard.writeText(textToCopy).then(function() {

                    showCopySuccess(event.target);

                    showToast('Copied to clipboard!', 'success');

                }).catch(function(err) {

                    // Fallback to legacy method

                    fallbackCopyTextToClipboard(textToCopy, event.target);

                });

            } else {

                // Fallback for older browsers or non-secure contexts

                fallbackCopyTextToClipboard(textToCopy, event.target);

            }

        }



        // Fallback copy method for older browsers

        function fallbackCopyTextToClipboard(text, buttonElement) {

            const textArea = document.createElement("textarea");

            textArea.value = text;

            

            // Avoid scrolling to bottom

            textArea.style.top = "0";

            textArea.style.left = "0";

            textArea.style.position = "fixed";

            textArea.style.opacity = "0";

            

            document.body.appendChild(textArea);

            textArea.focus();

            textArea.select();

            

            try {

                const successful = document.execCommand('copy');

                if (successful) {

                    showCopySuccess(buttonElement);

                    showToast('Copied to clipboard!', 'success');

                } else {

                    showToast('Failed to copy', 'error');

                }

            } catch (err) {

                showToast('Failed to copy', 'error');

            }

            

            document.body.removeChild(textArea);

        }



        // Show visual feedback for successful copy

        function showCopySuccess(buttonElement) {

            const button = buttonElement.closest('button');

            const icon = button.querySelector('i');

            const originalClass = icon.className;

            

            icon.className = 'fas fa-check text-green-500';

            button.classList.add('bg-green-50');

            

            setTimeout(() => {

                icon.className = originalClass;

                button.classList.remove('bg-green-50');

            }, 1500);

        }



        // Toast notification function

        function showToast(message, type) {

            const toast = document.createElement('div');

            toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 translate-x-full ${

                type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'

            }`;

            toast.innerHTML = `

                <div class="flex items-center gap-2">

                    <i class="fas ${type === 'success' ? 'fa-check' : 'fa-times'}"></i>

                    <span>${message}</span>

                </div>

            `;

            

            document.body.appendChild(toast);

            

            setTimeout(() => {

                toast.classList.remove('translate-x-full');

            }, 100);

            

            setTimeout(() => {

                toast.classList.add('translate-x-full');

                setTimeout(() => {

                    document.body.removeChild(toast);

                }, 300);

            }, 2000);

        }



        // Toggle access token visibility

        document.getElementById('toggleAccessToken').addEventListener('click', function() {

            const tokenField = document.getElementById('accessTokenField');

            const icon = this.querySelector('i');



            if (tokenField.type === 'password') {

                tokenField.type = 'text';

                icon.classList.remove('fa-eye');

                icon.classList.add('fa-eye-slash');

            } else {

                tokenField.type = 'password';

                icon.classList.remove('fa-eye-slash');

                icon.classList.add('fa-eye');

            }

        });



        // Logo update functionality

        document.addEventListener('DOMContentLoaded', function() {

            const updateBtn = document.getElementById("update-logo-btn");

            const fileInput = document.getElementById("logo-input");

            const logoForm = document.getElementById("logo-form");

            const logo = document.getElementById("main-logo");



            if (updateBtn && fileInput && logoForm) {

                // Handle click on update button

                updateBtn.addEventListener("click", () => {

                    fileInput.click();

                });



                // Handle file selection

                fileInput.addEventListener("change", function() {

                    const file = this.files[0];



                    if (!file) return;



                    // Validate the file

                    if (!file.type.startsWith('image/')) {

                        showToast('Please select a valid image file (JPEG, PNG, etc.)', 'error');

                        return;

                    }



                    if (file.size > 2 * 1024 * 1024) {

                        showToast('Image size should be less than 2MB', 'error');

                        return;

                    }



                    // Submit the form

                    logoForm.submit();

                });



                // Check if page was reloaded after form submission

                if (performance.navigation.type === 1) {

                    // Force refresh the logo after upload

                    const timestamp = new Date().getTime();

                    logo.src = `logo.png?version=${timestamp}`;

                }

            }

        });



        // Fullscreen functionality

        document.getElementById('fullscreenBtn').addEventListener('click', function() {

            if (!document.fullscreenElement) {

                document.documentElement.requestFullscreen();

            } else {

                document.exitFullscreen();

            }

        });

    </script>

</body>



</html>

