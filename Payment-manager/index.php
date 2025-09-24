<?php
require_once('payments-backend.php');
$key = $_GET['key'];
include('update-logo.php');
require_once('urlpath.php');

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex,nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="public/fav.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Payment Dashboard</title>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-5">
                    <!-- Logo with timestamp to prevent caching -->
                    <?php
                    $folderPath = dirname($_SERVER['SCRIPT_NAME']);
                    ?>
                    <a href="<?php echo $folderPath . '/index.php?key=' . $key . '&module=' . $module ?>"><img id="main-logo" src="public/logo.png" width="140" height="140" alt="Company Logo"></a>
                    <?php if ($_SESSION['role'] == 'admin'): ?>

                        <form id="logo-form" method="post" enctype="multipart/form-data">
                            <input type="file" id="logo-input" name="logo" accept="image/*" class="hidden">
                        </form>

                        <!-- Update Logo Button -->
                        <button id="update-logo-btn"
                            class="group relative flex items-center bg-zinc-900 rounded-full w-10 h-10 transition-all duration-500 hover:w-40 overflow-hidden">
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
                <div class="flex items-center gap-4">
                    <a href="apilogs.php?module=<?php echo $module ?>&key=<?php echo $key ?>" class="bg-violet-600 text-white px-3 py-1.5 rounded-lg hover:bg-violet-700 transition ease-in delay-100 duration-100 shadow-md" href="">Api Logs</a>
                    <a href="docsfile.php?module=<?php echo $module ?>&key=<?php echo $key ?>" class="bg-blue-500 text-white px-3 py-1.5 rounded-lg hover:bg-blue-600 transition ease-in delay-100 duration-100 shadow-md" href="">Developer Docs</a>
                    <button id="fullscreenBtn" class="p-2 bg-black text-white rounded-xl hover:bg-gray-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3H5a2 2 0 00-2 2v3m13-5h3a2 2 0 012 2v3M8 21H5a2 2 0 01-2-2v-3m13 5h3a2 2 0 002-2v-3" />
                        </svg>
                    </button>
                </div>
            <?php endif ?>
            </div>
        </div>


    </header>

    <!-- Main Content -->
    <main class="mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-center lg:text-3xl text-xl font-semibold pb-8"><?php echo htmlspecialchars($module); ?> Current Transaction</h1>
        <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-2 mb-6">
            <!-- Search Bar -->
            <div class="w-full xl:w-[35%]">
                <div id="current-transactions-search" class="w-full">
                    <div class="relative w-full">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="current-search-input" placeholder="Search transactions..."
                            class="block w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="w-full sm:flex-1 flex flex-col sm:flex-row gap-2">
                <div class="flex flex-col sm:flex-row gap-2 w-full">

                    <a target="_blank" href="stripe-payment-generator.php?key=<?php echo $key ?>&module=<?php echo $module ?>"
                        class="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white px-2 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-center">
                        <i class="fas fa-link mr-2"></i>Generate Payment Link
                    </a>


                    <a href="transaction-history.php?module=<?php echo $module ?>&key=<?php echo $key ?>"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-2 py-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-list mr-2"></i>Created Payment Links
                    </a>

                </div>
                <?php if ($_SESSION['role'] == 'admin'): ?>
                    <div class="flex flex-col sm:flex-row gap-2 w-full">
                        <a target="_blank" href="add-product.php?key=<?php echo $key ?>"
                            class="flex-1 bg-green-600 hover:bg-green-700 text-white px-2 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-center">
                            <i class="fas fa-plus mr-2"></i>Add New Product
                        </a>
                        <button id="merchant-keys-btn"
                            class="flex-1 bg-orange-500 hover:bg-orange-600 text-white px-2 py-2 rounded-lg text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-key mr-2"></i>Stripe Keys
                        </button>

                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Pagination Controls -->
        <?php
        // Configuration constants for pagination
        $PAGINATION_OPTIONS = [10, 20, 50, 100];
        $DEFAULT_PER_PAGE = 50;

        // Get current per_page value
        $currentPerPage = isset($_GET['per_page']) ? (int)$_GET['per_page'] : $DEFAULT_PER_PAGE;
        if (!in_array($currentPerPage, $PAGINATION_OPTIONS)) {
            $currentPerPage = $DEFAULT_PER_PAGE;
        }

        // Helper function to generate select options with XSS protection
        function generatePerPageOptions($currentPerPage, $paginationOptions)
        {
            $options = '';
            foreach ($paginationOptions as $value) {
                $selected = ($currentPerPage == $value) ? 'selected' : '';
                $options .= sprintf('<option value="%d" %s>%d</option>', $value, $selected, $value);
            }
            return $options;
        }
        ?>

        <div class="pagination-controls mb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4"
            role="navigation"
            aria-label="Pagination controls">

            <!-- Rows per page selector -->
            <div class="per-page-selector flex items-center gap-2">
                <label for="rows-per-page" class="text-sm text-gray-700 font-medium">
                    Show:
                </label>
                <select id="rows-per-page"
                    name="per_page"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               transition-colors duration-200 hover:border-gray-400
                               disabled:opacity-50 disabled:cursor-not-allowed"
                    onchange="updatePagination(this.value)"
                    aria-label="Number of entries per page"
                    <?= empty($data['payments']) ? 'disabled' : '' ?>>
                    <?= generatePerPageOptions($currentPerPage, $PAGINATION_OPTIONS) ?>
                </select>
                <span class="text-sm text-gray-700" aria-hidden="true">
                    entries per page
                </span>
            </div>

            <!-- Simplified info display - showing only current records count -->
            <div class="page-info text-sm text-gray-700"
                role="status"
                aria-live="polite"
                aria-label="Records information">
                <span class="sr-only">Currently showing:</span>
                <span id="records-count">Showing <?= count($data['payments'] ?? []) ?> latest transactions</span>
            </div>
        </div>

        <!-- Added filter buttons for status filtering -->
        <div class="filter-controls mb-4 flex flex-wrap gap-2" role="group" aria-label="Status filters">
            <button id="filter-all"
                class="filter-btn active px-4 py-2 text-sm font-medium rounded-lg border transition-colors duration-200
                       bg-blue-500 text-white border-blue-500 hover:bg-blue-600"
                onclick="filterTransactions('all')"
                aria-pressed="true">
                All (<span id="count-all">0</span>)
            </button>
            <button id="filter-succeeded"
                class="filter-btn px-4 py-2 text-sm font-medium rounded-lg border transition-colors duration-200
                       bg-emerald-500 text-gray-100 border-emerald-300 hover:bg-emerald-600"
                onclick="filterTransactions('succeeded')"
                aria-pressed="false">
                Succeeded (<span id="count-succeeded">0</span>)
            </button>
            <button id="filter-failed"
                class="filter-btn px-4 py-2 text-sm font-medium rounded-lg border transition-colors duration-200
                       bg-red-600 text-gray-100 border-red-300 hover:bg-red-700"
                onclick="filterTransactions('failed')"
                aria-pressed="false">
                Failed (<span id="count-failed">0</span>)
            </button>

            <div class="relative group inline-block">
                <button id="refreshBtn"
                    class="px-4 py-2 text-sm font-medium rounded-lg border transition-colors duration-200
               bg-purple-600 text-gray-100 border-purple-300 hover:bg-purple-700 flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    onclick="startSync();">
                    <i id="refreshIcon" class="fa fa-refresh" aria-hidden="true"></i>
                    Refresh
                </button>

                <!-- Tooltip -->
                <div class="absolute bottom-full mb-2 hidden group-hover:block w-64 
                bg-gray-800 text-white text-sm rounded-lg px-3 py-2 shadow-lg leading-relaxed">
                    After the first refresh, please wait 2 minutes,
                    then refresh again to get the latest transaction records.
                    <div class="absolute top-full left-5 w-3 h-3 bg-gray-800 rotate-45"></div>
                </div>
            </div>

        </div>



        <!-- Transactions Table -->
        <div id="current-transactions-table" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-x-scroll">
            <div id="top-scrollbar" class="overflow-x-auto overflow-y-hidden h-2 pt-5 mb-1 hidden">
                <div id="top-scrollbar-content" class="h-2"></div>
            </div>
            <div class="table-container overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payer Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payer Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Paid</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="transactions-tbody" class="bg-white divide-y divide-gray-200">
                        <?php if (isset($data['payments']) && !empty($data['payments'])): ?>
                            <?php foreach ($data['payments'] as $payment): ?>
                                <!-- Added data-status attribute for filtering -->
                                <tr class="hover:bg-gray-50 transaction-row" data-status="<?= $payment['status'] ?>">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= htmlspecialchars($payment['customer_name']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600"><?= htmlspecialchars($payment['customer_email']) ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <?php
                                        $status = $payment['status'];
                                        $badgeClass = 'bg-gray-100 text-gray-800';
                                        $statusText = $status;

                                        if ($status == 'succeeded') {
                                            $badgeClass = 'bg-green-100 text-green-800';
                                            $statusText = 'succeeded';
                                        } else {
                                            $badgeClass = 'bg-red-100 text-red-800';
                                            $statusText = 'Failed';
                                        }
                                        ?>
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?= $badgeClass ?>">
                                            <?= $statusText ?>
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= number_format($payment['amount_float'], 2) ?> <?= $payment['currency'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $payment['created_human'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?= $payment['id'] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="view-btn bg-blue-500 hover:bg-blue-600 text-white p-2 rounded"
                                            data-id="<?= $payment['id'] ?>">
                                            <i class="fas fa-eye text-xs"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr id="no-payments-row">
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                    <div id="sync-status-message">
                                        <div class="flex items-center justify-center space-x-2">
                                            <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-500"></div>
                                            <span>Checking sync status...</span>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Replaced complex numbered pagination with simple Next/Previous navigation -->
        <?php if (!empty($data['payments'])): ?>
            <div class="mt-6 flex items-center justify-between">
                <!-- Previous Button -->
                <div>
                    <?php
                    $currentStartingAfter = $_GET['starting_after'] ?? null;
                    $currentEndingBefore  = $_GET['ending_before'] ?? null;
                    $currentPage          = isset($_GET['page']) ? (int)$_GET['page'] : 1;

                    $hasPrevious = $currentPage > 1;
                    ?>
                    <?php if ($hasPrevious): ?>
                        <?php
                        $prevPage = $currentPage - 1;

                        // Agar wapis first page par ja rahe ho to URL clean rakho
                        if ($prevPage === 1) {
                            $prevUrl = "?key=" . urlencode($key) . "&module=" . urlencode($module) . "&per_page=" . $currentPerPage . "&page=1";
                        } else {
                            $prevUrl = "?key=" . urlencode($key) . "&module=" . urlencode($module) . "&ending_before=" . urlencode($data['payments'][0]['id']) . "&per_page=" . $currentPerPage . "&page=" . $prevPage;
                        }
                        ?>
                        <a href="<?= $prevUrl ?>"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            <i class="fas fa-chevron-left mr-2"></i>
                            Previous
                        </a>
                    <?php else: ?>
                        <button disabled class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-white cursor-not-allowed">
                            <i class="fas fa-chevron-left mr-2"></i>
                            Previous
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Records info -->
                <div class="text-sm text-gray-700">
                    Showing <?= count($data['payments']) ?> records (Page <?= $currentPage ?>)
                </div>

                <!-- Next Button -->
                <div>
                    <?php if ($data['has_more'] ?? false): ?>
                        <?php
                        $nextPage = $currentPage + 1;
                        $nextUrl = "?key=" . urlencode($key) . "&module=" . urlencode($module) . "&starting_after=" . urlencode($data['last_id']) . "&per_page=" . $currentPerPage . "&page=" . $nextPage;
                        ?>
                        <a href="<?= $nextUrl ?>"
                            class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            Next
                            <i class="fas fa-chevron-right ml-2"></i>
                        </a>
                    <?php else: ?>
                        <button disabled class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-400 bg-white cursor-not-allowed">
                            Next
                            <i class="fas fa-chevron-right ml-2"></i>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </main>

    <!-- Payment Details Modal -->
    <div id="view-modal-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
        <div id="view-modal-container" class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between p-6 border-b border-gray-200">
                <h2 class="text-2xl font-semibold text-gray-900">Payment Details</h2>
                <button id="close-view-modal" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-8 space-y-8" id="modal-content">
                <!-- Content loaded via AJAX -->
            </div>
        </div>
    </div>

    <!-- Merchant Keys Modal -->
    <div id="merchant-keys-modal-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4 ">
            <div id="merchant-keys-modal-container" class="bg-white rounded-lg shadow-xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h2 class="text-2xl font-semibold text-gray-900">Stripe Keys</h2>
                    <button id="close-merchant-keys-modal" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <!-- Modal Content -->
                <div class="p-6">
                    <!-- ACCOUNT TYPE TABS: Switch between Stripe and PayPal configurations -->
                    <div class="mb-6">
                        <!-- <label class="block text-sm font-medium text-gray-700 mb-3">Select Account Type</label> -->
                        <div class="flex space-x-4">
                            <button id="stripe-tab"
                                class="account-type-btn flex-1 px-4 py-3 text-sm font-medium rounded-lg border-2 border-blue-500 bg-blue-500 text-white transition-colors">
                                <i class="fab fa-stripe mr-2"></i>Stripe
                            </button>
                            <button id="paypal-tab"
                                class="hidden account-type-btn flex-1 px-4 py-3 text-sm font-medium rounded-lg border-2 border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition-colors">
                                <i class="fab fa-paypal mr-2"></i>PayPal
                            </button>
                        </div>
                    </div>
                    <!-- STRIPE FIELDS (VISIBLE BY DEFAULT) -->
                    <div id="stripe-fields" class="space-y-4">
                        <div>
                            <label for="stripe-secret-key" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-key text-blue-500 mr-2"></i>Stripe Secret Key
                            </label>
                            <div class="relative">
                                <input type="password" id="stripe-secret-key"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-10"
                                    placeholder="sk_test_..." value="sk_test_51234567890abcdef">
                                <!-- PASSWORD VISIBILITY TOGGLE -->
                                <button type="button" id="toggle-stripe-key"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Your Stripe secret key (starts with sk_)</p>
                        </div>
                    </div>


                    <br>
                    <div id="stripe-fields" class="space-y-4">
                        <div>
                            <label for="stripe-webhook-key" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-key text-blue-500 mr-2"></i>Stripe Webhook Secret
                            </label>
                            <div class="relative">
                                <input type="password" id="stripe-webhook-key"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-10"
                                    placeholder="whsec_zZaf2G1fswVSl23" value="whsec_zZaf2G1fswVSl23">
                                <!-- PASSWORD VISIBILITY TOGGLE -->
                                <button type="button" id="toggle-webhook-key"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Your Stripe Webhook Secret Key (starts with whsec_)</p>
                        </div>
                    </div>

                    <br>
                    <div id="stripe-fields" class="space-y-4">
                        <div>
                            <label for="stripe-webhook-url" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-link text-blue-500 mr-2"></i>Stripe Webhook URL
                            </label>
                            <div class="relative">
                                <input type="text" id="stripe-webhook-url"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-10"
                                    placeholder="https://domain.com/your-manager-folder/webhookfile.php" disabled
                                    value="<?php echo $url; ?>/cron_status_refresh.php">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">
                                Your Stripe Webhook URL Should Start With HTTPS and End with .php
                            </p>
                        </div>

                        <!-- Stripe Webhook Events Grid -->
                        <div class="mt-4">
                            <h3 class="text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-bolt text-yellow-500 mr-2"></i>Stripe Webhook Events
                            </h3>
                            <ul class="grid grid-cols-1 gap-4 text-sm text-gray-700">
                                <li class="px-3 py-2 border border-gray-300 rounded-lg text-center">checkout.session.async_payment_failed</li>
                                <li class="px-3 py-2 border border-gray-300 rounded-lg text-center">checkout.session.completed</li>
                                <li class="px-3 py-2 border border-gray-300 rounded-lg text-center">checkout.session.expired</li>
                                <li class="px-3 py-2 border border-gray-300 rounded-lg text-center">payment_intent.canceled</li>
                                <li class="px-3 py-2 border border-gray-300 rounded-lg text-center">payment_intent.payment_failed</li>
                                <li class="px-3 py-2 border border-gray-300 rounded-lg text-center">payment_intent.succeeded</li>
                            </ul>
                        </div>
                    </div>



                    <!-- PAYPAL FIELDS (HIDDEN BY DEFAULT) -->
                    <div id="paypal-fields" class="space-y-4 hidden">
                        <div>
                            <label for="paypal-client-id" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user text-blue-500 mr-2"></i>PayPal Client ID
                            </label>
                            <div class="relative">
                                <input type="password" id="paypal-client-id"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-10"
                                    placeholder="AYour_PayPal_Client_ID" value="Your_PayPal_Client_ID_12345">

                                <button type="button" id="toggle-paypal-id"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Your PayPal application client ID</p>
                        </div>
                        <div>
                            <label for="paypal-client-secret" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-lock text-blue-500 mr-2"></i>PayPal Client Secret
                            </label>
                            <div class="relative">
                                <input type="password" id="paypal-client-secret"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 pr-10"
                                    placeholder="EYour_PayPal_Client_Secret" value="EYour_PayPal_Client_Secret_67890">
                                <button type="button" id="toggle-paypal-secret"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Your PayPal application client secret</p>
                        </div>
                    </div>
                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 mt-6 pt-4 border-t border-gray-200">
                        <button id="cancel-merchant-keys"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                        <button id="save-merchant-keys"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-save mr-2"></i>Save Keys
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function() {
            // Fullscreen functionality
            $('#fullscreenBtn').click(function() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen();
                } else {
                    document.exitFullscreen();
                }
            });

            // Rows per page change
            $('#rows-per-page').change(function() {
                const perPage = $(this).val();
                window.location.href = `?key=<?php echo $key ?>&module=<?php echo $module ?>&page=1&per_page=${perPage}`;
            });

            // Search functionality
            let searchTimeout;
            $('#current-search-input').on('input', function() {
                clearTimeout(searchTimeout);
                const query = $(this).val().trim();

                if (query.length >= 3) {
                    searchTimeout = setTimeout(function() {
                        performSearch(query);
                    }, 800);
                } else if (query.length === 0) {
                    window.location.reload();
                }
            });

            function performSearch(query) {
                $.ajax({
                    url: 'payments-backend.php?key=<?php echo $key ?>&module=<?php echo $module ?>&clear_cache=true',
                    type: 'GET',
                    data: {
                        'search': query
                    },
                    beforeSend: function() {
                        $('#transactions-tbody').html(`
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center">
                                        <div class="flex justify-center items-center">
                                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                                            <span class="ml-2">Searching...</span>
                                        </div>
                                    </td>
                                </tr>
                            `);
                    },
                    success: function(response) {
                        if (response.error) {
                            $('#transactions-tbody').html(`
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-red-500">
                                            Error: ${response.error}
                                        </td>
                                    </tr>
                                `);
                            return;
                        }

                        const payments = response.payments;
                        let html = '';

                        if (payments.length === 0) {
                            html = `
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                            No payments found matching your search.
                                        </td>
                                    </tr>
                                `;
                        } else {
                            payments.forEach(function(payment) {
                                let statusBadge = '';
                                if (payment.status === 'succeeded') {
                                    statusBadge = '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">succeeded</span>';
                                } else if (payment.status === 'processing') {
                                    statusBadge = '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">processing</span>';
                                } else if (payment.status === 'requires_payment_method') {
                                    statusBadge = '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">failed</span>';
                                } else {
                                    // statusBadge = `<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">${payment.status}</span>`;
                                    statusBadge = `<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Failed</span>`;
                                }

                                html += `
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${payment.customer_name}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600">${payment.customer_email}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">${statusBadge}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                ${payment.amount_float.toFixed(2)} ${payment.currency}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                ${payment.created_human}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                ${payment.id}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <button class="view-btn bg-blue-500 hover:bg-blue-600 text-white p-2 rounded"
                                                    data-id="${payment.id}">
                                                    <i class="fas fa-eye text-xs"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                            });
                        }

                        $('#transactions-tbody').html(html);

                        $('#current-page-display').text('1');
                        $('#total-pages-display').text('1');
                        $('#total-entries-display').text(payments.length);
                        $('.pagination-controls').hide();

                        bindViewButtons();
                    },
                    error: function() {
                        $('#transactions-tbody').html(`
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-red-500">
                                        Error occurred while searching.
                                    </td>
                                </tr>
                            `);
                    }
                });
            }

            // View payment details
            function bindViewButtons() {
                $('.view-btn').off('click').on('click', function() {
                    const paymentId = $(this).data('id');
                    $('#view-modal-backdrop').removeClass('hidden').addClass('flex');

                    $('#modal-content').html(`
                    <div class="flex justify-center items-center py-12">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
                    </div>
                `);

                    $.ajax({
                        url: 'payments-backend.php?key=<?php echo $key ?>&module=<?php echo $module ?>&clear_cache=true',
                        type: 'GET',
                        data: {
                            'id': paymentId,
                            'basic': true // Only request basic info initially
                        },
                        success: function(response) {
                            if (response.error) {
                                $('#modal-content').html(`
                                <div class="text-center py-12 text-red-500">
                                    ${response.error}
                                </div>
                            `);
                                return;
                            }
                            renderPaymentDetails(response);
                        },
                        error: function() {
                            $('#modal-content').html(`
                            <div class="text-center py-12 text-red-500">
                                Failed to load payment details.
                            </div>
                        `);
                        }
                    });
                });
            }

            function renderPaymentDetails(data) {
                let html = `
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Payment Method</h3>
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-6 bg-blue-600 rounded text-white text-sm flex items-center justify-center font-bold">
                            ${data.payment_method_display?.icon || 'ðŸ’³'}
                        </div>
                        <span class="text-base text-gray-600">${data.payment_method_display?.label || 'Unknown'}</span>
                    </div>
                    <div class="grid grid-cols-3 gap-6 text-base">
                        <div>
                            <span class="text-gray-500 block mb-1">Date</span>
                            <p class="font-medium text-gray-900">${data.created}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 block mb-1">Amount</span>
                            <p class="font-medium text-gray-900 text-xl">${data.amount}</p>
                        </div>
                        <div>
                            <span class="text-gray-500 block mb-1">Currency</span>
                            <p class="font-medium text-gray-900">${data.payment.currency}</p>
                        </div>
                    </div>
                </div>

                <div>
        <button class="accordion-btn flex items-center justify-between w-full text-left text-lg font-medium text-gray-900 mb-4 hover:text-blue-600"
            data-section="client_info" data-payment-id="${data.payment.id}">
            <span><i class="fas fa-user text-blue-500 mr-2"></i>Client Info</span>
            <i class="fas fa-chevron-down"></i>
        </button>
        <div class="accordion-content hidden"></div>
        </div>

            `;

                // Add accordion placeholders that will load data when clicked
                html += `
                <div>
                    <button class="accordion-btn flex items-center justify-between w-full text-left text-lg font-medium text-gray-900 mb-4 hover:text-blue-600"
                        data-section="card_info" data-payment-id="${data.payment.id}">
                        <span><i class="fas fa-credit-card text-blue-500 mr-2"></i>Card Info</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="accordion-content hidden"></div>
                </div>

                <div>
                    <button class="accordion-btn flex items-center justify-between w-full text-left text-lg font-medium text-gray-900 mb-4 hover:text-blue-600"
                        data-section="risk_info" data-payment-id="${data.payment.id}">
                        <span><i class="fas fa-shield-alt text-blue-500 mr-2"></i>Risk & Outcome</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="accordion-content hidden"></div>
                </div>

                <div>
                    <button class="accordion-btn flex items-center justify-between w-full text-left text-lg font-medium text-gray-900 mb-4 hover:text-blue-600"
                        data-section="activity" data-payment-id="${data.payment.id}">
                        <span><i class="fas fa-history text-blue-500 mr-2"></i>Recent Payment Activity</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="accordion-content hidden"></div>
                </div>
            `;

                $('#modal-content').html(html);

                // Initialize accordions
                $('.accordion-btn').click(function() {
                    const $this = $(this);
                    const $content = $this.next('.accordion-content');
                    const section = $this.data('section');
                    const paymentId = $this.data('payment-id');

                    // Toggle icon
                    $this.find('i').toggleClass('fa-chevron-down fa-chevron-up');

                    // If content is empty and accordion is being opened, load data
                    if ($content.is(':empty') && $content.is(':hidden')) {
                        loadAccordionContent(paymentId, section, $content);
                    } else {
                        $content.slideToggle(200);
                    }
                });
            }

            function loadAccordionContent(paymentId, section, $content) {
                // Show loading spinner
                $content.html(`
                <div class="flex justify-center items-center py-4">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                </div>
            `).slideDown(200);

                // Make AJAX call to get specific section data
                $.ajax({
                    url: 'payments-backend.php?key=<?php echo $key ?>&module=<?php echo $module ?>',
                    type: 'GET',
                    data: {
                        'id': paymentId,
                        'section': section
                    },
                    success: function(response) {
                        if (response.error) {
                            $content.html(`
                            <div class="text-center py-4 text-red-500">
                                ${response.error}
                            </div>
                        `);
                            return;
                        }

                        // Render the specific section content
                        let html = '';
                        if (section === 'card_info' && response.payment_method_data?.card) {
                            html = `
                            <div class="grid lg:grid-cols-4 grid-cols-2 gap-6 text-base mb-4">
                                <div>
                                    <span class="text-gray-500 block mb-1">Card Brand</span>
                                    <p class="font-medium text-gray-900">${response.payment_method_data.card.brand}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 block mb-1">Last 4</span>
                                    <p class="font-medium text-gray-900">${response.payment_method_data.card.last4}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 block mb-1">Expiry</span>
                                    <p class="font-medium text-gray-900">${response.payment_method_data.card.exp_month}/${response.payment_method_data.card.exp_year}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 block mb-1">Fingerprint</span>
                                    <p class="font-medium text-gray-900">${response.payment_method_data.card.fingerprint}</p>
                                </div>
                            </div>
                        `;
                        } else if (section === 'risk_info' && response.charge_data?.outcome) {
                            html = `
                            <div class="grid grid-cols-3 gap-6 text-base mb-4">
                                <div>
                                    <span class="text-gray-500 block mb-1">Seller Message</span>
                                    <p class="font-medium text-gray-900">${response.charge_data.outcome.seller_message || '-'}</p>
                                </div>
                                <div>
                                    <span class="text-gray-500 block mb-1">Risk Level</span>
                                    <p class="font-medium ${response.charge_data.outcome.risk_level === 'normal' ? 'text-green-600' : 'text-gray-900'}">
                                        ${response.charge_data.outcome.risk_level || '-'}
                                    </p>
                                </div>
                                <div>
                                    <span class="text-gray-500 block mb-1">Risk Score</span>
                                    <p class="font-medium text-gray-900">${response.charge_data.outcome.risk_score || '-'}</p>
                                </div>
                            </div>
                        `;
                        } else if (section === 'activity' && response.recent_events) {
                            html = '<div class="space-y-4">';
                            response.recent_events.forEach(event => {
                                html += `
                                <div class="flex items-center justify-between text-base py-2 border-b border-gray-100">
                                    <span class="${event.type.includes('failed') ? 'text-red-600' : (event.type.includes('succeeded') ? 'text-green-600' : 'text-gray-600')}">
                                        ${event.label}
                                        ${event.message ? `<small class="block text-gray-500">${event.message}</small>` : ''}
                                    </span>
                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded text-sm">${event.created}</span>
                                </div>
                            `;
                            });
                            html += '</div>';
                        } else if (section === 'client_info') {
                            let billing = response.billing_details || {};
                            let customer = response.customer_data || {};

                            html = `
                                <div class="grid lg:grid-cols-2 grid-cols-1 gap-6 text-base mb-4">
                                    <div>
                                        <span class="text-gray-500 block mb-1">Name</span>
                                        <p class="font-medium text-gray-900">${billing.name || customer.name || '-'}</p>
                                    </div>
                                    <div>
                                        <span class="text-gray-500 block mb-1">Email</span>
                                        <p class="font-medium text-blue-600">${billing.email || customer.email || '-'}</p>
                                    </div>
                                </div>
                            `;
                        } else {
                            html = '<div class="text-center py-4 text-gray-500">No data available for this section</div>';
                        }

                        $content.html(html);
                    },
                    error: function() {
                        $content.html(`
                        <div class="text-center py-4 text-red-500">
                            Failed to load section data.
                        </div>
                    `);
                    }
                });
            }

            // Close modal
            $('#close-view-modal').click(function() {
                $('#view-modal-backdrop').addClass('hidden').removeClass('flex');
            });

            // Close modal when clicking outside
            $('#view-modal-backdrop').click(function(e) {
                if (e.target === this) {
                    $(this).addClass('hidden').removeClass('flex');
                }
            });


            // Copy button functionality
            $(document).on('click', '.copy-btn', function() {
                const targetId = $(this).data('target');
                const input = document.getElementById(targetId);
                input.select();
                document.execCommand('copy');

                // Show feedback
                const originalText = $(this).html();
                $(this).html('<i class="fas fa-check"></i>');
                setTimeout(() => {
                    $(this).html(originalText);
                }, 2000);
            });

            // Toggle password visibility
            $(document).on('click', '.toggle-password', function() {
                const targetId = $(this).data('target');
                const input = $('#' + targetId);
                const icon = $(this).find('i');

                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });

            // Initial binding
            bindViewButtons();
        });
        // ==========================================
        // MERCHANT KEYS MODAL FUNCTIONALITY
        // ==========================================

        // FUNCTION: Open merchant keys configuration modal
        document.getElementById('merchant-keys-btn').addEventListener('click', function() {
            const modal = document.getElementById('merchant-keys-modal-backdrop');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';

            // Fetch keys from PHP API
            fetch('<?php echo $url ?>/get-payment-keys.php')
                .then(response => response.json())
                .then(data => {
                    if (data.stripe) {
                        document.getElementById('stripe-secret-key').value = data.stripe.secret_key || '';
                    }
                    if (data.webhook) {
                        document.getElementById('stripe-webhook-key').value = data.webhook.webhook_secret || '';
                    }
                    if (data.paypal) {
                        document.getElementById('paypal-client-id').value = data.paypal.client_id || '';
                        document.getElementById('paypal-client-secret').value = data.paypal.client_secret || '';
                    }
                })
                .catch(error => {
                    console.error('Error fetching payment keys:', error);
                });
        });

        // FUNCTION: Close merchant keys modal
        function closeMerchantKeysModal() {
            const modal = document.getElementById('merchant-keys-modal-backdrop');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Attach close handlers
        document.getElementById('close-merchant-keys-modal').addEventListener('click', closeMerchantKeysModal);
        document.getElementById('cancel-merchant-keys').addEventListener('click', closeMerchantKeysModal);

        // Close when clicking outside modal
        document.getElementById('merchant-keys-modal-backdrop').addEventListener('click', function(e) {
            if (e.target === this) {
                closeMerchantKeysModal();
            }
        });


        // ==========================================
        // ACCOUNT TYPE SWITCHING (STRIPE/PAYPAL)
        // ==========================================

        // FUNCTION: Switch to Stripe configuration
        document.getElementById('stripe-tab').addEventListener('click', function() {
            // Update tab visual states
            document.getElementById('stripe-tab').className = 'account-type-btn flex-1 px-4 py-3 text-sm font-medium rounded-lg border-2 border-blue-500 bg-blue-500 text-white transition-colors';
            document.getElementById('paypal-tab').className = 'hidden account-type-btn flex-1 px-4 py-3 text-sm font-medium rounded-lg border-2 border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition-colors';

            // Show Stripe fields, hide PayPal fields
            document.getElementById('stripe-fields').classList.remove('hidden');
            document.getElementById('paypal-fields').classList.add('hidden');
        });

        // FUNCTION: Switch to PayPal configuration
        document.getElementById('paypal-tab').addEventListener('click', function() {
            // Update tab visual states
            document.getElementById('paypal-tab').className = 'account-type-btn flex-1 px-4 py-3 text-sm font-medium rounded-lg border-2 border-blue-500 bg-blue-500 text-white transition-colors';
            document.getElementById('stripe-tab').className = 'account-type-btn flex-1 px-4 py-3 text-sm font-medium rounded-lg border-2 border-gray-300 bg-white text-gray-700 hover:bg-gray-50 transition-colors';

            // Show PayPal fields, hide Stripe fields
            document.getElementById('paypal-fields').classList.remove('hidden');
            document.getElementById('stripe-fields').classList.add('hidden');
        });

        // ==========================================
        // PASSWORD VISIBILITY TOGGLES
        // ==========================================

        // FUNCTION: Generic password visibility toggle
        function setupPasswordToggle(toggleId, inputId) {
            document.getElementById(toggleId).addEventListener('click', function() {
                const input = document.getElementById(inputId);
                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    // Show password
                    input.type = 'text';
                    icon.className = 'fas fa-eye-slash text-gray-400 hover:text-gray-600';
                } else {
                    // Hide password
                    input.type = 'password';
                    icon.className = 'fas fa-eye text-gray-400 hover:text-gray-600';
                }
            });
        }

        // Initialize password toggles for all credential fields
        setupPasswordToggle('toggle-stripe-key', 'stripe-secret-key');
        setupPasswordToggle('toggle-webhook-key', 'stripe-webhook-key');
        setupPasswordToggle('toggle-paypal-id', 'paypal-client-id');
        setupPasswordToggle('toggle-paypal-secret', 'paypal-client-secret');




        // ==========================================
        // SAVE MERCHANT KEYS FUNCTIONALITY
        // ==========================================


        // FUNCTION: Validate and save merchant keys
        // FUNCTION: Validate and save merchant keys
        document.getElementById('save-merchant-keys').addEventListener('click', function() {
            const isStripeActive = !document.getElementById('stripe-fields').classList.contains('hidden');
            let payload = {};

            if (isStripeActive) {
                const stripeKey = document.getElementById('stripe-secret-key').value.trim();
                const webhookKey = document.getElementById('stripe-webhook-key').value.trim();

                if (!stripeKey) {
                    Swal.fire('Error', 'Please enter a valid Stripe secret key.', 'error');
                    return;
                }
                if (!webhookKey) {
                    Swal.fire('Error', 'Please enter a valid Stripe webhook secret.', 'error');
                    return;
                }

                payload = {
                    type: 'stripe',
                    secret_key: stripeKey,
                    webhook_secret: webhookKey
                };
            } else {
                const clientId = document.getElementById('paypal-client-id').value.trim();
                const clientSecret = document.getElementById('paypal-client-secret').value.trim();

                if (!clientId || !clientSecret) {
                    Swal.fire('Error', 'Please enter both PayPal Client ID and Client Secret.', 'error');
                    return;
                }

                payload = {
                    type: 'paypal',
                    client_id: clientId,
                    client_secret: clientSecret
                };
            }

            // Send to PHP API
            fetch('<?php echo $url ?>/update-payment-keys.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                })
                .then(res => res.json())
                .then(response => {
                    if (response.status === 'success') {
                        Swal.fire('Success!', response.message, 'success');
                        closeMerchantKeysModal();
                    } else {
                        Swal.fire('Error', response.message || 'Failed to update keys.', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire('Error', 'Something went wrong.', 'error');
                });
            // Close modal after successful save
            closeMerchantKeysModal();
        });
    </script>


    <!-- Added JavaScript for filtering functionality -->
    <script>
        // Initialize filter counts and set up filtering
        document.addEventListener('DOMContentLoaded', function() {
            updateFilterCounts();
        });

        function filterTransactions(status) {
            const rows = document.querySelectorAll('.transaction-row');
            const filterButtons = document.querySelectorAll('.filter-btn');
            const noPaymentsRow = document.getElementById('no-payments-row');
            let visibleCount = 0;

            // Update button states
            filterButtons.forEach(btn => {
                btn.classList.remove('active', 'bg-blue-500', 'text-white', 'border-blue-500');
                btn.classList.add('bg-white', 'text-gray-700', 'border-gray-300');
                btn.setAttribute('aria-pressed', 'false');
            });

            const activeButton = document.getElementById(`filter-${status}`);
            activeButton.classList.add('active', 'bg-blue-500', 'text-white', 'border-blue-500');
            activeButton.classList.remove('bg-white', 'text-gray-700', 'border-gray-300');
            activeButton.setAttribute('aria-pressed', 'true');

            // Filter rows
            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                let shouldShow = false;

                if (status === 'all') {
                    shouldShow = true;
                } else if (status === 'succeeded') {
                    shouldShow = rowStatus === 'succeeded';
                } else if (status === 'failed') {
                    shouldShow = rowStatus !== 'succeeded'; // Any status that's not succeeded is considered failed
                }

                if (shouldShow) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Update records count
            const recordsCount = document.getElementById('records-count');
            if (visibleCount === 0 && rows.length > 0) {
                recordsCount.textContent = `No ${status === 'all' ? '' : status} transactions found`;
            } else {
                const statusText = status === 'all' ? '' : ` ${status}`;
                recordsCount.textContent = `Showing ${visibleCount}${statusText} transactions`;
            }

            // Show/hide no payments message
            if (noPaymentsRow) {
                noPaymentsRow.style.display = (rows.length === 0) ? '' : 'none';
            }
        }

        function updateFilterCounts() {
            const rows = document.querySelectorAll('.transaction-row');
            let allCount = rows.length;
            let succeededCount = 0;
            let failedCount = 0;

            rows.forEach(row => {
                const status = row.getAttribute('data-status');
                if (status === 'succeeded') {
                    succeededCount++;
                } else {
                    failedCount++;
                }
            });

            document.getElementById('count-all').textContent = allCount;
            document.getElementById('count-succeeded').textContent = succeededCount;
            document.getElementById('count-failed').textContent = failedCount;
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const updateBtn = document.getElementById("update-logo-btn");
            const fileInput = document.getElementById("logo-input");
            const logoForm = document.getElementById("logo-form");
            const logo = document.getElementById("main-logo");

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
                    alert('Please select a valid image file (JPEG, PNG, etc.)');
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Image size should be less than 2MB');
                    return;
                }

                // Submit the form
                logoForm.submit();
            });
        });




        function initializeDoubleScrollbar() {
            const tableContainer = document.querySelector('.table-container');
            const topScrollbar = document.getElementById('top-scrollbar');
            const topScrollbarContent = document.getElementById('top-scrollbar-content');

            if (!tableContainer || !topScrollbar || !topScrollbarContent) return;

            // Function to update scrollbar width
            const updateScrollbar = () => {
                const tableWidth = tableContainer.scrollWidth;
                topScrollbarContent.style.width = `${tableWidth}px`;

                // Show scrollbar only if content overflows
                if (tableContainer.scrollWidth > tableContainer.clientWidth) {
                    topScrollbar.classList.remove('hidden');
                } else {
                    topScrollbar.classList.add('hidden');
                }
            };

            // Initial setup
            updateScrollbar();

            // Sync scroll positions
            topScrollbar.addEventListener('scroll', () => {
                tableContainer.scrollLeft = topScrollbar.scrollLeft;
            });

            tableContainer.addEventListener('scroll', () => {
                topScrollbar.scrollLeft = tableContainer.scrollLeft;
            });

            // Update on resize
            const resizeObserver = new ResizeObserver(updateScrollbar);
            resizeObserver.observe(tableContainer);
        }

        // Initialize when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializeDoubleScrollbar);
        } else {
            initializeDoubleScrollbar();
        }

        // Initialize immediately if DOM is already loaded
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                initializePagination();
                updateSearchBarVisibility();
                // Initialize double scrollbar functionality
                initializeDoubleScrollbar();

                // Add event listener for window resize to handle scrollbar width changes
                window.addEventListener('resize', initializeDoubleScrollbar);
            });
        } else {
            initializePagination();
            updateSearchBarVisibility();
            // Initialize double scrollbar functionality
            initializeDoubleScrollbar();

            // Add event listener for window resize to handle scrollbar width changes
            window.addEventListener('resize', initializeDoubleScrollbar);
        }

        function updatePagination(perPage) {
            const currentUrl = new URL(window.location);
            currentUrl.searchParams.set('per_page', perPage);
            currentUrl.searchParams.delete('starting_after');
            window.location.href = currentUrl.toString();
        }

        function checkSyncStatus() {
            $.ajax({
                url: 'payments-backend.php?key=<?php echo $key ?>&action=sync_status',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    const syncMessage = document.getElementById('sync-status-message');
                    if (!syncMessage) return;

                    if (response.status === 'running') {
                        syncMessage.innerHTML = `
                            <div class="flex items-center justify-center space-x-2">
                                <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-500"></div>
                                <span>Payments syncing in background... (${response.progress || 0}% complete)</span>
                            </div>
                        `;
                        // Check again in 3 seconds
                        setTimeout(checkSyncStatus, 3000);
                    } else if (response.status === 'completed') {
                        // Sync completed, reload the page to show data
                        location.reload();
                    } else if (response.status === 'idle') {
                        // No sync running and no data
                        syncMessage.innerHTML = `
                            <div class="text-center">
                                <p class="mb-2">No payments found.</p>
                                <button onclick="startManualSync()" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                    Start Sync
                                </button>
                            </div>
                        `;
                    }
                },
                error: function() {
                    const syncMessage = document.getElementById('sync-status-message');
                    if (syncMessage) {
                        syncMessage.innerHTML = '<span class="text-red-500">Error checking sync status</span>';
                    }
                }
            });
        }

        function startManualSync() {
            const syncMessage = document.getElementById('sync-status-message');
            syncMessage.innerHTML = `
                <div class="flex items-center justify-center space-x-2">
                    <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-500"></div>
                    <span>Starting sync...</span>
                </div>
            `;

            $.ajax({
                url: 'payments-backend.php?key=<?php echo $key ?>&action=full_sync',
                type: 'GET',
                success: function() {
                    // Start checking sync status
                    setTimeout(checkSyncStatus, 1000);
                },
                error: function() {
                    syncMessage.innerHTML = '<span class="text-red-500">Error starting sync</span>';
                }
            });
        }

        $(document).ready(function() {
            // Check sync status if no payments are shown
            if (document.getElementById('sync-status-message')) {
                setTimeout(checkSyncStatus, 500);
            }
        });
    </script>
    <!--Syncing Code end -->
    <script>
        function startSync() {
            const btn = document.getElementById("refreshBtn");

            // Button Syncing Mode
            btn.disabled = true;
            btn.innerHTML = `<i class="fa fa-refresh fa-spin" aria-hidden="true"></i> Syncing...`;

            fetch("background_sync.php?key=<?php echo $key ?>")
                .then(res => res.text())
                .then(txt => {
                    console.log("Background Sync:", txt);

                    let label = "Refresh Again";

                    if (txt.includes("Not time yet")) {
                        // Case 3
                        label = "Refresh Again (Not time yet)";
                    } else if (txt.match(/Synced (\d+) new payments/)) {
                        // Case 1 & 2
                        const match = txt.match(/Synced (\d+) new payments/);
                        const count = parseInt(match[1], 10);
                        label = `Refresh Again (${count})`;
                    }

                    btn.innerHTML = `<i class="fa fa-refresh" aria-hidden="true"></i> ${label}`;
                    btn.onclick = () => location.reload();
                })
                .catch(err => {
                    console.error("Fetch failed:", err);
                    btn.innerHTML = `<i class="fa fa-refresh" aria-hidden="true"></i> Refresh Again`;
                    btn.onclick = () => location.reload();
                })
                .finally(() => {
                    btn.disabled = false;
                });
        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Page load ke turant baad run hoga
            const btn = document.getElementById("filter-succeeded");
            if (btn) {
                btn.click();
            }
        });
    </script>


</body>

</html>