<?php
// Ensure no whitespace or output before this
require_once 'AccessKeyMiddleware.php';

// Instantiate and run middleware
$middleware = new AccessKeyMiddleware();
$middleware->handle();

date_default_timezone_set('Asia/Karachi');

// Define paths
define('STORAGE_PATH', __DIR__ . '/storage/app/');
define('PAYMENTS_FILE', STORAGE_PATH . 'payments.json');

// Helper function to get payments data
function getPaymentsData()
{
    if (file_exists(PAYMENTS_FILE)) {
        $json = file_get_contents(PAYMENTS_FILE);
        return json_decode($json, true) ?: [];
    }
    return [];
}

// Helper function to save payments data
function savePaymentsData($data)
{
    return file_put_contents(PAYMENTS_FILE, json_encode($data, JSON_PRETTY_PRINT));
}


// Transaction

// Add this function to your existing PHP code
function getTransactionCount($index)
{
    $modules = getPaymentsData();
    $module = $modules[$index] ?? null;

    if (!$module) {
        return ['error' => 'Module not found'];
    }

    $statusUrl = rtrim($module['link'], '/') . '/storage/sync_status.json';
    $statusResponse = @file_get_contents($statusUrl);

    if ($statusResponse === false) {
        return ['error' => 'Unable to fetch status file', 'url' => $statusUrl];
    }

    $parsed = json_decode($statusResponse, true);

    return [
        'name'   => $module['name'],
        'url'    => $statusUrl,
        'count'  => $parsed['total_records'] ?? 0,  // 👈 yeh count key
        'status' => $parsed['status'] ?? 'unknown',
        'last_sync' => $parsed['last_sync'] ?? null
    ];
}



// Add this endpoint handler at the top of your file (before HTML output)
if (isset($_GET['action']) && $_GET['action'] === 'get_transaction_count' && isset($_GET['index'])) {
    header('Content-Type: application/json');
    echo json_encode(getTransactionCount($_GET['index']));
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="assets/img/fav.png" type="image/x-icon">
    <link rel="shortcut icon" href="/instagram.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>MME PAYMENT MODULE</title>
</head>

<body class="bg-gray-100 text-gray-900">


    <header class="shadow-xl shadow-pink-900/20 p-4">
        <div class="flex items-center justify-between  lg:px-5">
            <div class="flex items-center gap-5">
                <img id="main-logo" src="assets/img/mastermind-enterprises.png?t=<?php echo time(); ?>" width="140" height="140" alt="">
                <?php
                if ($_SESSION['role'] == 'admin') {
                ?>
                    <input type="file" id="logo-input" accept="image/*" class="hidden">

                    <!-- Button -->
                    <button id="update-logo-btn"
                        class="group relative flex items-center bg-zinc-900 rounded-full w-10 h-10 transition-all duration-500 hover:w-40 overflow-hidden">

                        <!-- Icon (Always Centered Vertically) -->
                        <div class="flex items-center justify-center w-10 h-10 flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white"
                                class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                            </svg>
                        </div>

                        <!-- Text -->
                        <span
                            class="text-white text-sm font-medium opacity-0 whitespace-nowrap transition-all duration-300 transform translate-x-4 group-hover:translate-x-0 group-hover:opacity-100 hidden sm:inline-block">
                            Update Logo
                        </span>
                    </button>
            </div>


            <button id="update-keys-btn"
                class="group relative flex items-center bg-blue-600 rounded-full w-10 h-10 transition-all duration-500 hover:w-40 overflow-hidden">
                <!-- Key Icon (Always Centered Vertically) -->
                <div class="flex items-center justify-center w-10 h-10 flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white"
                        class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                    </svg>
                </div>
                <!-- Text -->
                <span
                    class="text-white text-sm font-medium opacity-0 whitespace-nowrap transition-all duration-300 transform translate-x-4 group-hover:translate-x-0 group-hover:opacity-100 hidden sm:inline-block">
                    Update Keys
                </span>
            </button>
        <?php } ?>

        </div>
    </header>


    <main class="px-5 my-10">
        <section class="rounded-lg bg-zinc-50 shadow-xl shadow-pink-950/20 backdrop-blur-md py-5 px-1 lg:px-4">
            <div class="flex justify-between items-center px-2">
                <div>
                    <h1 class="text-gray-950 font-bold text-sm lg:text-xl">Running Payments Accounts</h1>
                    <p>Welcome <?php echo $_SESSION['role'] ?? 'guest'; ?></p>
                </div>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <div>
                        <button id="register-btn" class="learn-more">
                            <span class="circle" aria-hidden="true">
                                <span class="icon arrow"></span>
                            </span>
                            <span class="button-text">Register</span>
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <div class="mt-8 bg-white rounded-lg shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <div class="min-w-full">
                        <!-- Header -->
                        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                            <div class="grid grid-cols-7 gap-4 p-4 bg-gray-50 font-semibold text-sm text-gray-700 uppercase tracking-wide min-w-max">
                            <?php else: ?>
                                <div class="grid grid-cols-6 gap-4 p-4 bg-gray-50 font-semibold text-sm text-gray-700 uppercase tracking-wide min-w-max">
                                <?php endif; ?>
                                <div class="col-span-2 min-w-48">NAME</div>
                                <div class="min-w-32">PAYMENT ACCOUNT</div>
                                <div class="min-w-24 text-center">ADMIN</div>
                                <div class="min-w-24 text-center">TRANSACTIONS</div>
                                <div class="min-w-32 text-center">PAYMENT SOURCE</div>
                                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                                    <div class="min-w-20 text-center">ACTIONS</div>
                                <?php endif; ?>
                                </div>

                                <!-- Payment Modules -->
                                <?php
                                $modules = getPaymentsData();
                                foreach ($modules as $index => $module):
                                ?>
                                    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                                        <div class="grid grid-cols-7 gap-4 items-center p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors min-w-max">
                                        <?php else: ?>
                                            <div class="grid grid-cols-6 gap-4 items-center p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors min-w-max">
                                            <?php endif; ?>
                                            <div class="col-span-2 min-w-48 font-medium text-gray-900">
                                                <?php echo htmlspecialchars($module['name']); ?>
                                            </div>

                                            <div class="min-w-32">
                                                <a href="<?php echo htmlspecialchars($module['link']); ?>/<?php echo $module['type'] === 'stripe' ? 'stripe' : 'paypal'; ?>-payment-generator.php?module=<?php echo urlencode($module['name']); ?>&key=<?php echo urlencode($_GET['key'] ?? ''); ?>"
                                                    class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 text-sm"
                                                    target="_blank">
                                                    <i class="fa-solid fa-link"></i> Link Generator
                                                </a>
                                            </div>

                                            <div class="min-w-24 text-center">
                                                <?php if ($module['type'] === 'stripe'): ?>
                                                    <a href="<?php echo htmlspecialchars($module['link']); ?>/index.php?module=<?php echo urlencode($module['name']); ?>&key=<?php echo urlencode($_GET['key'] ?? ''); ?>"
                                                        class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 text-sm"
                                                        target="_blank">
                                                        <i class="fa-solid fa-cog"></i> Payment Manager
                                                    </a>
                                                <?php else: ?>
                                                    <a href="#" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 text-sm">-</a>
                                                <?php endif; ?>
                                            </div>

                                            <div class="min-w-24 text-center transaction-count" data-module-index="<?php echo $index; ?>">
                                                <i class="fa-solid fa-circle-notch animate-spin text-blue-500"></i>
                                            </div>

                                            <div class="min-w-32 text-center">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium <?php echo $module['type'] === 'stripe' ? 'bg-blue-100 text-blue-800' : 'bg-orange-100 text-orange-800'; ?>">
                                                    <?php echo htmlspecialchars($module['type']); ?>
                                                </span>
                                            </div>

                                            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                                                <div class="min-w-20 text-center">
                                                    <div class="flex justify-center gap-4">
                                                        <button class="edit-btn w-8 h-8 bg-green-500 hover:bg-green-600 text-white rounded-lg flex items-center justify-center transition-all hover:scale-105"
                                                            title="Edit"
                                                            data-index="<?php echo $index; ?>"
                                                            data-name="<?php echo htmlspecialchars($module['name']); ?>"
                                                            data-payment-link="<?php echo htmlspecialchars($module['link']); ?>"
                                                            data-source="<?php echo htmlspecialchars($module['type']); ?>">
                                                            <i class="fa-solid fa-edit text-xs"></i>
                                                        </button>
                                                        <button class="delete-btn w-8 h-8 bg-red-500 hover:bg-red-600 text-white rounded-lg flex items-center justify-center transition-all hover:scale-105 account-card"
                                                            title="Delete"
                                                            data-index="<?php echo $index; ?>"
                                                            data-name="<?php echo htmlspecialchars($module['name']); ?>">
                                                            <i class="fa-solid fa-trash text-xs"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                        </div>
                            </div>
                    </div>

                    <!-- TOTAL ACCOUNTS SUMMARY -->
                    <div class="mt-6 flex items-center gap-3">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <i class="fa-solid fa-dollar-sign text-green-600 text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">TOTAL ACCOUNTS REGISTERED</p>
                            <p class="text-2xl font-bold text-gray-900"><?php echo count($modules); ?></p>
                        </div>
                    </div>
        </section>
    </main>

    <!-- Registration Modal -->
    <div id="register-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-xl font-semibold">Register Payment Module</h2>
                <button id="close-modal" class="text-gray-500 hover:text-gray-700">&times;</button>
            </div>
            <form id="registration-form" class="p-4 space-y-4">
                <div>
                    <label for="moduleName" class="block text-sm font-medium text-gray-700">Module Name</label>
                    <input type="text" id="moduleName" name="moduleName" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="moduleType" class="block text-sm font-medium text-gray-700">Module Type</label>
                    <select id="moduleType" name="moduleType" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select type</option>
                        <option value="stripe">Stripe</option>
                        <option value="paypal">PayPal</option>
                    </select>
                </div>

                <div>
                    <label for="moduleLink" class="block text-sm font-medium text-gray-700">Module Link</label>
                    <input type="url" id="moduleLink" name="moduleLink" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div id="stripe-fields" class="hidden space-y-4">
                    <div>
                        <label for="stripeSecret" class="block text-sm font-medium text-gray-700">Stripe Secret Key</label>
                        <input type="text" id="stripeSecret" name="stripeSecret"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div id="paypal-fields" class="hidden space-y-4">
                    <div>
                        <label for="paypalClientId" class="block text-sm font-medium text-gray-700">PayPal Client ID</label>
                        <input type="text" id="paypalClientId" name="paypalClientId"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label for="paypalSecret" class="block text-sm font-medium text-gray-700">PayPal Secret</label>
                        <input type="text" id="paypalSecret" name="paypalSecret"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" id="cancel-register" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                        Register
                    </button>
                </div>
            </form>
        </div>
    </div>











    <!----------------------------MODALS----------------->

    <!--Registeration Modal  -->
    <div id="modal-backdrop"
        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div id="modal-container"
            class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-auto max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-4 sm:p-6 border-b border-gray-200">
                <h2 class="text-lg sm:text-xl font-semibold text-gray-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    Register Account
                </h2>
                <button id="close-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <form id="credentials-form" class="p-4 sm:p-6 space-y-4 sm:space-y-5">
                <!-- Module Name -->
                <div class="space-y-2">
                    <label for="module-name" class="block text-sm font-medium text-gray-700">Module Name</label>
                    <input type="text" id="module-name" name="moduleName" placeholder="PayPal Payment etc."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm"
                        required>
                </div>

                <!-- Module Type -->
                <div class="space-y-2">
                    <label for="module-type" class="block text-sm font-medium text-gray-700">Module Type</label>
                    <select id="module-type" name="moduleType"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white text-sm"
                        required>
                        <option value="">Select payment type</option>
                        <option value="paypal">PayPal</option>
                        <option value="stripe">Stripe</option>
                    </select>
                </div>

                <!-- Module Link -->
                <div class="space-y-2">
                    <label for="module-link" class="block text-sm font-medium text-gray-700">Module Link</label>
                    <input type="url" id="module-link" name="moduleLink" placeholder="https://example.com/site."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm"
                        required>
                                                <h6>https://yourdomain.com/your-manager-folder</h6>

                </div>


                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-medium transition-all shadow-sm hover:shadow-md text-sm">
                        Register
                    </button>
                    <button type="button" id="cancel-btn"
                        class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-3 px-4 rounded-lg font-medium transition-all shadow-sm hover:shadow-md text-sm">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Credentials Modal -->
    <div id="credentials-modal-backdrop"
        class="fixed inset-0 bg-black bg-opacity-50 modal-backdrop z-50 flex items-center justify-center p-4 hidden">
        <div id="credentials-modal-container" class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-auto">
            <div class="flex items-center justify-between p-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Credentials</h2>
                <button id="close-credentials-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-4">
                <!-- Credentials Table -->
                <div class="overflow-hidden border border-gray-200 rounded-lg">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KEY</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">USERNAME</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PASSWORD</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900" id="modal-key">786</td>
                                <td class="px-4 py-3 text-sm text-gray-900" id="modal-username">admin</td>
                                <td class="px-4 py-3 text-sm text-gray-900 encrypted-text" id="modal-password">••••••••••••</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 mt-4">
                    <button id="decrypt-btn"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-medium transition-all text-sm">
                        Decrypt Credentials
                    </button>
                    <button id="close-credentials-btn"
                        class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg font-medium transition-all text-sm">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- Edit Modal -->
    <div id="edit-modal-backdrop"
        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div id="edit-modal-container" class="bg-white scale-90 rounded-xl shadow-2xl w-full max-w-lg mx-auto">
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-edit text-green-600"></i>
                    Edit Account
                </h2>
                <button id="close-edit-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <form id="edit-form" class="p-6 space-y-5">
                <div class="space-y-2">
                    <label for="edit-name" class="block text-sm font-medium text-gray-700">Account Name</label>
                    <input type="text" id="edit-name" name="accountName"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                        required>
                </div>

                <div class="space-y-2">
                    <label for="edit-payment-link" class="block text-sm font-medium text-gray-700">Payment Account Link</label>
                    <input type="url" id="edit-payment-link" name="paymentLink"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                        required>
                </div>


                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white py-3 px-4 rounded-lg font-medium transition-all shadow-sm hover:shadow-md">
                        Update Account
                    </button>
                    <button type="button" id="cancel-edit-btn"
                        class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-3 px-4 rounded-lg font-medium transition-all shadow-sm hover:shadow-md">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- NEW UPDATE KEYS MODAL: Modal for updating admin and user keys -->
    <div id="update-keys-modal-backdrop"
        class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div id="update-keys-modal-container" class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-auto">
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-blue-600">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                    </svg>
                    Update Keys
                </h2>
                <button id="close-update-keys-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- FORM: Contains admin key and user key fields -->
            <form id="update-keys-form" class="p-6 space-y-5">
                <!-- Admin Key Field -->
                <div class="space-y-2">
                    <label for="admin-key" class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                        <i class="fa-solid fa-user-shield text-red-600"></i>
                        Admin Key
                    </label>
                    <input type="text" id="admin-key" name="adminKey" placeholder="Enter admin key..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm"
                        value="admin_key_12345" required>
                    <p class="text-xs text-gray-500">This key is used for administrative access</p>
                </div>

                <!-- User Key Field -->
                <div class="space-y-2">
                    <label for="user-key" class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                        <i class="fa-solid fa-user text-blue-600"></i>
                        User Key
                    </label>
                    <input type="text" id="user-key" name="userKey" placeholder="Enter user key..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all text-sm"
                        value="user_key_67890" required>
                    <p class="text-xs text-gray-500">This key is used for regular user access</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 pt-4">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-medium transition-all shadow-sm hover:shadow-md text-sm flex items-center justify-center gap-2">
                        <i class="fa-solid fa-save"></i>
                        Update Keys
                    </button>
                    <button type="button" id="cancel-update-keys-btn"
                        class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-3 px-4 rounded-lg font-medium transition-all shadow-sm hover:shadow-md text-sm">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>



    <script src="assets/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loadTransactionCounts = () => {
                const transactionElements = document.querySelectorAll('.transaction-count');

                transactionElements.forEach(element => {
                    const index = element.getAttribute('data-module-index');

                    fetch(`?action=get_transaction_count&index=${index}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.error) {
                                element.innerHTML = `
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Error
                            </span>
                        `;
                            } else {
                                element.innerHTML = `
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-cyan-100 text-cyan-800">
                                ${data.count}
                            </span>
                        `;
                            }
                        })
                        .catch(error => {
                            element.innerHTML = `
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            Error
                        </span>
                    `;
                        });
                });
            };

            // Initial load with slight delay
            setTimeout(loadTransactionCounts, 500);
        });
    </script>

    <!-- For Image Update -->
    <script>
        document.getElementById('update-logo-btn').addEventListener('click', function() {
            document.getElementById('logo-input').click();
        });

        document.getElementById('logo-input').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                const formData = new FormData();
                formData.append('logo', file);

                // Show loading state
                const button = document.getElementById('update-logo-btn');
                button.disabled = true;
                button.querySelector('svg').classList.add('animate-spin');

                fetch('backend/update_logo.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update image src with timestamp to prevent caching
                            document.getElementById('main-logo').src = data.path;
                            // Show success message
                            alert('Logo updated successfully!');
                        } else {
                            alert('Error: ' + (data.message || 'Failed to update logo'));
                        }
                    })
                    .catch(error => {
                        alert('Error: ' + error.message);
                    })
                    .finally(() => {
                        button.disabled = false;
                        button.querySelector('svg').classList.remove('animate-spin');
                    });
            }
        });
    </script>
</body>

</html>