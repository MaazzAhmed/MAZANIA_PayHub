<?php

require_once('global.php');

require_once('auth.php');
include('update-logo.php');

$key = $_GET['key'];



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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.tailwindcss.com"></script>

    <title>Transaction History</title>



</head>



<body class="bg-gray-50 min-h-screen">

    <!-- Header -->

    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-5">
                    <!-- Logo with timestamp to prevent caching -->
                    <!-- Logo with timestamp to prevent caching -->
                    <?php
                    $folderPath = dirname($_SERVER['SCRIPT_NAME']);
                    ?>
                    <a href="<?php echo $folderPath . '/index.php?key=' . $key.'&module='.$module ?>"><img id="main-logo" src="./public/logo.png" width="140" height="140" alt="Company Logo"></a>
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
                    <?php endif ?>
                </div>
                <div class="flex items-center gap-4">
                    <a href="apilogs.php?key=<?php echo $key ?>&module=<?php echo $module ?>" class="bg-violet-600 text-white px-3 py-1.5 rounded-lg hover:bg-violet-700 transition ease-in delay-100 duration-100 shadow-md" href="">Api Logs</a>
                    <a href="docsfile.php?key=<?php echo $key ?>&module=<?php echo $module ?>" class="bg-blue-500 text-white px-3 py-1.5 rounded-lg hover:bg-blue-600 transition ease-in delay-100 duration-100 shadow-md" href="">Developer Docs</a>
                    <button id="fullscreenBtn" class="p-2 bg-black text-white rounded-xl hover:bg-gray-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3H5a2 2 0 00-2 2v3m13-5h3a2 2 0 012 2v3M8 21H5a2 2 0 01-2-2v-3m13 5h3a2 2 0 002-2v-3" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>


    </header>



    <!-- Main Content -->

    <main class="mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-center lg:text-3xl text-xl font-semibold pb-8"><?php echo htmlspecialchars($module); ?> Transaction History</h1>
        <!-- Controls -->

        <div class="flex flex-col xl:flex-row justify-between items-start xl:items-center gap-4 mb-6">



            <!-- Search Bar (limit width) -->

            <div class="w-full xl:w-[35%]">



                <div id="transaction-history-search" class=" w-full ">

                    <div class="relative w-full">

                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">

                            <i class="fas fa-search text-gray-400"></i>

                        </div>

                        <input type="text" id="history-search-input" placeholder="Search transaction history..."

                            class="block w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm">

                    </div>

                </div>

            </div>



            <!-- Buttons take the rest of space -->

            <div class="w-full sm:flex-1 flex flex-col sm:flex-row gap-2">

                <div class="flex flex-col sm:flex-row gap-2 w-full">

                    <a target="_blank" href="stripe-payment-generator.php?key=<?php echo $key ?>&module=<?php echo $module ?>"
                        class="flex-1 bg-emerald-700 hover:bg-emerald-800 text-white px-2 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-center">
                        <i class="fas fa-link mr-2"></i>Generate Payment Link
                    </a>



                    <a href="index.php?key=<?php echo $key ?>&module=<?php echo $module ?>"

                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-2 py-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center justify-center">

                        <i class="fas fa-list mr-2"></i>All Transactions

                    </a>

                </div>

                <?php



                if ($_SESSION['role'] == 'admin') {

                ?>

                    <div class="flex flex-col sm:flex-row gap-2 w-full">

                        <a target="_blank" href="add-product.php?key=<?php echo $key ?>&module=<?php echo $module ?>"

                            class="flex-1 bg-green-600 hover:bg-green-700 text-white px-2 py-2 rounded-lg text-sm font-medium transition-colors duration-200 text-center">

                            <i class="fas fa-plus mr-2"></i>Add New Product

                        </a>

                        <button id="merchant-keys-btn"

                            class="flex-1 bg-orange-500 hover:bg-orange-600 text-white px-2 py-2 rounded-lg text-sm font-medium transition-colors duration-200">

                            <i class="fas fa-key mr-2"></i>Stripe Keys

                        </button>



                    </div>

                <?php } ?>

            </div>

        </div>

        <!-- PAGINATION CONTROLS: Rows per page dropdown and pagination info -->

        <div class="mb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">

            <!-- ROWS PER PAGE DROPDOWN: Controls how many rows are displayed per page -->

            <div class="flex items-center gap-2">

                <label for="rows-per-page" class="text-sm text-gray-700 font-medium">Show:</label>

                <select id="rows-per-page"

                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                    <option value="10">10</option>

                    <option value="20" selected>20</option>

                    <option value="50">50</option>

                    <option value="100">100</option>

                </select>

                <span class="text-sm text-gray-700">entries per page</span>

            </div>



            <!-- PAGINATION INFO: Shows current page, total pages, and total entries -->

            <div class="text-sm text-white hidden">

                Showing page <span id="current-page-display">1</span> of <span id="total-pages-display">1</span>

                (<span id="total-entries-display">0</span> total entries)

            </div>

            <?php



            if ($_SESSION['role'] == 'admin') {

            ?>

                <button id="delete-selected-btn"

                    class=" bg-red-600 hover:bg-red-700 text-white px-2 py-2 rounded-lg text-sm font-medium transition-colors duration-200">

                    <i class="fas fa-trash mr-2"></i>Delete Selected

                </button>

            <?php } ?>

        </div>





        <!-- Transaction History Table (HIDDEN BY DEFAULT) -->

        <div id="transaction-history-table" class="bg-white rounded-lg shadow-md overflow-hidden ">

            <div class="overflow-x-auto">

                <table class="min-w-full">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[40px]">

                                <input type="checkbox" id="select-all-checkbox">

                            </th>

                            <th

                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[60px]">

                                ID</th>

                            <th

                                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[300px]">

                                LINK SHORTENED</th>

                            <th

                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[100px]">

                                COPY LINK</th>

                            <th

                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[120px]">

                                PAYABLE AMOUNT</th>

                            <th

                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[100px]">

                                PAYMENT UNIT</th>

                            <th

                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[150px]">

                                PRODUCT</th>

                            <th

                                class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider min-w-[150px]">

                                SOURCE</th>

                        </tr>

                    </thead>

                    <tbody id="payment-links-tbody" class="bg-white divide-y divide-gray-200">

                        <!-- SAMPLE PAYMENT LINK DATA -->

                        <?php
                        $linksFile = __DIR__ . '/storage/payment_links.json';
                        $paymentLinks = [];

                        if (file_exists($linksFile)) {
                            $jsonData = file_get_contents($linksFile);
                            $allLinks = json_decode($jsonData, true);

                            // ✅ Show all links (no account filter)
                            $paymentLinks = $allLinks;
                        }

                        if (!empty($paymentLinks)) {
                            $paymentLinks = array_reverse($paymentLinks); // Show newest first
                            foreach ($paymentLinks as $index => $link):
                        ?>



                                <tr class="payment-link-row account1 hover:bg-gray-50 transition-colors duration-150" data-account="account1" data-index="<?= $index ?>">

                                    <td class="px-4 py-4 text-sm text-gray-900">

                                        <input type="checkbox" class="row-checkbox" data-index="<?= $index ?>">

                                    </td>





                                    <td class="px-4 py-4 text-sm text-gray-900 row-id"></td>

                                    <td class="px-4 py-4 text-sm">

                                        <a href="#" class="text-blue-600 hover:text-blue-800 break-all">

                                            <?= htmlspecialchars($link['short_url']) ?>

                                        </a>

                                    </td>

                                    <td class="px-4 py-4 text-center">

                                        <button

                                            class="copy-link-btn inline-flex items-center justify-center w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-lg transition-all"

                                            data-link="<?= htmlspecialchars($link['short_url']) ?>" title="Copy Link">

                                            <i class="fa-solid fa-copy text-gray-600 text-xs"></i>

                                        </button>

                                    </td>

                                    <td class="px-4 py-4 text-center">

                                        <span

                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800"><?= $link['amount'] ?></span>

                                    </td>

                                    <td class="px-4 py-4 text-center">

                                        <span

                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-cyan-100 text-cyan-800"><?= htmlspecialchars($link['currency']) ?></span>

                                    </td>

                                    <td class="px-4 py-4 text-center">

                                        <span

                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800"><?= htmlspecialchars($link['product_name']) ?></span>

                                    </td>

                                    <td class="px-4 py-4 text-center">

                                        <span

                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800"><?= htmlspecialchars($link['type']) ?></span>

                                    </td>

                                </tr>

                            <?php

                            endforeach;
                        } else {

                            ?>

                            <tr>

                                <td colspan="6" class="text-center px-4 py-4 text-sm text-gray-500">No payment links found.</td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>



        <!-- PAGINATION CONTROLS: Navigation buttons and page numbers -->

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">

            <!-- PAGINATION INFO: Updated format showing current page, total pages, and total entries -->

            <div class="text-sm text-gray-700">

                Showing page <span id="current-page-info">1</span> of <span id="total-pages-info">1</span>

                (<span id="total-entries-info">0</span> total entries)

            </div>



            <!-- PAGINATION BUTTONS: Previous, page numbers, and next buttons -->

            <div class="flex items-center space-x-2">

                <button id="prev-page"

                    class="px-3 py-1 text-sm bg-gray-200 text-gray-600 rounded hover:bg-gray-300 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">

                    <i class="fas fa-chevron-left"></i>

                </button>



                <!-- PAGE NUMBERS: Dynamically generated based on total pages -->

                <div id="page-numbers" class="flex space-x-1">

                    <!-- Page numbers will be inserted here by JavaScript -->

                </div>



                <button id="next-page"

                    class="px-3 py-1 text-sm bg-gray-200 text-gray-600 rounded hover:bg-gray-300 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">

                    <i class="fas fa-chevron-right"></i>

                </button>

            </div>

        </div>

    </main>





    <!-- MERCHANT KEYS MODAL: Configuration modal for payment provider credentials -->

    <div id="merchant-keys-modal-backdrop" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">

        <div class="flex items-center justify-center min-h-screen p-4">

            <div id="merchant-keys-modal-container" class="bg-white rounded-lg shadow-xl max-w-lg w-full">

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
        // ==========================================

        // GLOBAL VARIABLES AND STATE MANAGEMENT

        // ==========================================



        // PAGINATION STATE: Manages pagination for transaction history table

        let paginationState = {

            currentPage: 1,

            rowsPerPage: 20,

            totalRows: 0,

            totalPages: 0,

            allRows: [], // Stores all original rows

            filteredRows: [] // Stores filtered rows after search

        };



        // ==========================================

        // DYNAMIC ID GENERATION FUNCTIONALITY

        // ==========================================



        // FUNCTION: Generate sequential IDs for payment history table rows

        function generateRowIDs() {

            const paymentLinkRows = Array.from(document.querySelectorAll('#payment-links-tbody tr'));



            // Generate IDs for all rows (not just visible ones)

            paymentLinkRows.forEach((row, index) => {

                const idCell = row.querySelector('.row-id');

                if (idCell) {

                    idCell.textContent = index + 1; // Sequential ID starting from 1

                }

            });

        }



        // ==========================================

        // SEARCH FUNCTIONALITY (TRANSACTION HISTORY ONLY)

        // ==========================================



        // FUNCTION: Filter transaction history table based on search input

        function filterTransactionHistory(searchTerm) {

            if (!searchTerm.trim()) {

                // If search is empty, show all rows

                paginationState.filteredRows = [...paginationState.allRows];

            } else {

                // Filter rows based on search term

                const searchLower = searchTerm.toLowerCase();

                paginationState.filteredRows = paginationState.allRows.filter(row => {

                    const cells = row.querySelectorAll('td');

                    return Array.from(cells).some(cell => {

                        const text = cell.textContent.toLowerCase();

                        return text.includes(searchLower);

                    });

                });

            }



            // Update pagination for filtered results

            paginationState.totalRows = paginationState.filteredRows.length;

            paginationState.totalPages = Math.ceil(paginationState.totalRows / paginationState.rowsPerPage) || 1;

            paginationState.currentPage = 1; // Reset to first page



            // Update display

            displayCurrentPage();

        }



        // FUNCTION: Setup search functionality for transaction history

        function setupSearchFunctionality() {

            const historySearchInput = document.getElementById('history-search-input');



            // Add event listener for transaction history search

            historySearchInput.addEventListener('input', function() {

                filterTransactionHistory(this.value);

            });

        }



        // ==========================================

        // PAGINATION FUNCTIONALITY

        // ==========================================



        // FUNCTION: Initialize pagination for transaction history table

        function initializePagination() {

            // Get all rows from payment links table

            const paymentLinkRows = Array.from(document.querySelectorAll('#payment-links-tbody tr'));



            // Initialize pagination state

            paginationState.allRows = paymentLinkRows;

            paginationState.filteredRows = [...paymentLinkRows]; // Initially show all rows

            paginationState.totalRows = paymentLinkRows.length;

            paginationState.totalPages = Math.ceil(paginationState.totalRows / paginationState.rowsPerPage);



            // Generate IDs for payment history table

            generateRowIDs();



            // Display initial pagination

            updatePaginationDisplay();

            displayCurrentPage();

        }



        // FUNCTION: Update pagination display (page info and controls)

        function updatePaginationDisplay() {

            // Update pagination info text

            document.getElementById('current-page-display').textContent = paginationState.currentPage;

            document.getElementById('total-pages-display').textContent = paginationState.totalPages;

            document.getElementById('total-entries-display').textContent = paginationState.totalRows;



            // Update duplicate pagination info

            document.getElementById('current-page-info').textContent = paginationState.currentPage;

            document.getElementById('total-pages-info').textContent = paginationState.totalPages;

            document.getElementById('total-entries-info').textContent = paginationState.totalRows;



            // Update pagination buttons

            updatePaginationButtons();

        }



        // FUNCTION: Update pagination buttons (prev/next and page numbers)

        function updatePaginationButtons() {

            const prevBtn = document.getElementById('prev-page');

            const nextBtn = document.getElementById('next-page');

            const pageNumbersContainer = document.getElementById('page-numbers');



            // Enable/disable previous button

            prevBtn.disabled = paginationState.currentPage === 1;

            prevBtn.classList.toggle('opacity-50', paginationState.currentPage === 1);

            prevBtn.classList.toggle('cursor-not-allowed', paginationState.currentPage === 1);



            // Enable/disable next button

            nextBtn.disabled = paginationState.currentPage === paginationState.totalPages;

            nextBtn.classList.toggle('opacity-50', paginationState.currentPage === paginationState.totalPages);

            nextBtn.classList.toggle('cursor-not-allowed', paginationState.currentPage === paginationState.totalPages);



            // Generate page number buttons

            pageNumbersContainer.innerHTML = '';



            // Calculate which page numbers to show (max 5 page buttons)

            let startPage = Math.max(1, paginationState.currentPage - 2);

            let endPage = Math.min(paginationState.totalPages, startPage + 4);



            // Adjust start page if we're near the end

            if (endPage - startPage < 4) {

                startPage = Math.max(1, endPage - 4);

            }



            // Add page number buttons

            for (let i = startPage; i <= endPage; i++) {

                const pageBtn = document.createElement('button');

                pageBtn.textContent = i;

                pageBtn.className = `px-3 py-1 text-sm rounded transition-colors ${i === paginationState.currentPage

                    ? 'bg-blue-500 text-white'

                    : 'bg-gray-200 text-gray-600 hover:bg-gray-300'

                    }`;



                pageBtn.addEventListener('click', () => goToPage(i));

                pageNumbersContainer.appendChild(pageBtn);

            }

        }



        // FUNCTION: Display rows for current page with dynamic ID generation

        function displayCurrentPage() {

            const startIndex = (paginationState.currentPage - 1) * paginationState.rowsPerPage;

            const endIndex = startIndex + paginationState.rowsPerPage;



            // Hide all rows first

            paginationState.allRows.forEach(row => {

                row.style.display = 'none';

            });



            // Show only filtered rows for current page

            const rowsToShow = paginationState.filteredRows.slice(startIndex, endIndex);

            rowsToShow.forEach((row, index) => {

                row.style.display = '';



                // Update ID for payment history table rows dynamically

                const idCell = row.querySelector('.row-id');

                if (idCell) {

                    // Calculate the actual row number based on current page and position in filtered results

                    const actualRowNumber = startIndex + index + 1;

                    idCell.textContent = actualRowNumber;

                }

            });



            // Update pagination display

            updatePaginationDisplay();

        }



        // FUNCTION: Go to specific page

        function goToPage(pageNumber) {

            if (pageNumber >= 1 && pageNumber <= paginationState.totalPages) {

                paginationState.currentPage = pageNumber;

                displayCurrentPage();

            }

        }



        // FUNCTION: Go to previous page

        function goToPreviousPage() {

            if (paginationState.currentPage > 1) {

                paginationState.currentPage--;

                displayCurrentPage();

            }

        }



        // FUNCTION: Go to next page

        function goToNextPage() {

            if (paginationState.currentPage < paginationState.totalPages) {

                paginationState.currentPage++;

                displayCurrentPage();

            }

        }



        // FUNCTION: Update rows per page

        function updateRowsPerPage(newRowsPerPage) {

            paginationState.rowsPerPage = parseInt(newRowsPerPage);

            paginationState.totalPages = Math.ceil(paginationState.totalRows / paginationState.rowsPerPage) || 1;



            // Reset to page 1 if current page is beyond new total pages

            if (paginationState.currentPage > paginationState.totalPages) {

                paginationState.currentPage = 1;

            }



            displayCurrentPage();

        }



        // ==========================================

        // EVENT LISTENERS FOR PAGINATION

        // ==========================================



        // Rows per page dropdown change

        document.getElementById('rows-per-page').addEventListener('change', function() {

            updateRowsPerPage(this.value);

        });



        // Previous page button

        document.getElementById('prev-page').addEventListener('click', goToPreviousPage);



        // Next page button

        document.getElementById('next-page').addEventListener('click', goToNextPage);



        // ==========================================

        // FULLSCREEN FUNCTIONALITY

        // ==========================================



        // FUNCTION: Toggle browser fullscreen mode

        const btn = document.getElementById('fullscreenBtn');

        btn.addEventListener('click', () => {

            if (!document.fullscreenElement) {

                // Enter fullscreen mode

                document.documentElement.requestFullscreen();

            } else {

                // Exit fullscreen mode

                document.exitFullscreen();

            }

        });





        // ==========================================

        // COPY LINK FUNCTIONALITY

        // ==========================================



        // FUNCTION: Handle copy link button clicks using event delegation

        document.addEventListener('click', function(e) {

            if (e.target.closest('.copy-link-btn')) {

                const button = e.target.closest('.copy-link-btn');

                const link = button.getAttribute('data-link');



                // COPY TO CLIPBOARD using modern Clipboard API

                navigator.clipboard.writeText(link).then(function() {

                    // SUCCESS: Show visual feedback

                    const originalIcon = button.innerHTML;

                    button.innerHTML = '<i class="fas fa-check text-green-600 text-xs"></i>';

                    button.classList.add('bg-green-100');



                    // Restore original state after 2 seconds

                    setTimeout(() => {

                        button.innerHTML = originalIcon;

                        button.classList.remove('bg-green-100');

                    }, 2000);



                    // Show success toast notification

                    Swal.fire({

                        title: 'Copied!',

                        text: 'Payment link copied to clipboard',

                        icon: 'success',

                        timer: 1500,

                        showConfirmButton: false,

                        toast: true,

                        position: 'top-end'

                    });

                }).catch(function(err) {

                    // ERROR: Show error notification

                    console.error('Could not copy text: ', err);

                    Swal.fire({

                        title: 'Error!',

                        text: 'Failed to copy link',

                        icon: 'error',

                        timer: 1500,

                        showConfirmButton: false,

                        toast: true,

                        position: 'top-end'

                    });

                });

            }

        });



        // ==========================================

        // MODAL CLOSE EVENT HANDLERS

        // ==========================================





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

                if (!stripeKey) {

                    Swal.fire('Error', 'Please enter a valid Stripe secret key.', 'error');

                    return;

                }

                payload = {

                    type: 'stripe',

                    secret_key: stripeKey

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



        // ==========================================

        // KEYBOARD SHORTCUTS

        // ==========================================



        // FUNCTION: Handle Escape key for closing modals

        document.addEventListener('keydown', function(e) {

            if (e.key === 'Escape') {

                // Close merchant keys modal if open

                if (!document.getElementById('merchant-keys-modal-backdrop').classList.contains('hidden')) {

                    closeMerchantKeysModal();

                }

            }

        });



        // ==========================================

        // INITIALIZE APPLICATION

        // ==========================================



        // FUNCTION: Initialize the application when DOM is loaded

        document.addEventListener('DOMContentLoaded', function() {

            // Initialize pagination for transaction history table

            initializePagination();



            // Setup search functionality

            setupSearchFunctionality();



            console.log('Transaction History initialized successfully');

        });



        // Initialize immediately if DOM is already loaded

        if (document.readyState === 'loading') {

            document.addEventListener('DOMContentLoaded', function() {

                initializePagination();

                setupSearchFunctionality();

            });

        } else {

            initializePagination();

            setupSearchFunctionality();

        }



        // ==========================================

        // CHECKBOX AND DELETE FUNCTIONALITY

        // ==========================================



        // Select All Checkbox

        document.getElementById('select-all-checkbox').addEventListener('change', function() {

            const checkboxes = document.querySelectorAll('.row-checkbox');

            checkboxes.forEach(cb => cb.checked = this.checked);

        });



        // Delete Selected

        document.getElementById('delete-selected-btn').addEventListener('click', function() {

            const selectedCheckboxes = document.querySelectorAll('.row-checkbox:checked');



            if (selectedCheckboxes.length === 0) {

                Swal.fire('Error', 'Please select at least one record to delete', 'error');

                return;

            }



            Swal.fire({

                title: 'Are you sure?',

                text: "You won't be able to revert this!",

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#3085d6',

                cancelButtonColor: '#d33',

                confirmButtonText: 'Yes, delete it!'

            }).then((result) => {

                if (result.isConfirmed) {

                    const indicesToDelete = Array.from(selectedCheckboxes).map(cb => cb.dataset.index);



                    fetch('<?php echo $url ?>/delete_records.php', {

                            method: 'POST',

                            headers: {

                                'Content-Type': 'application/json'

                            },

                            body: JSON.stringify({
                                indices: indicesToDelete
                            })

                        })

                        .then(res => res.json())

                        .then(data => {

                            if (data.success) {

                                selectedCheckboxes.forEach(cb => {

                                    cb.closest('tr').remove();

                                });

                                Swal.fire('Deleted!', 'Selected records have been deleted.', 'success');

                                // Reinitialize pagination to update counts

                                initializePagination();

                            } else {

                                Swal.fire('Error', data.message || 'Failed to delete records', 'error');

                            }

                        })

                        .catch(err => {

                            console.error(err);

                            Swal.fire('Error', 'Something went wrong', 'error');

                        });

                }

            });

        });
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

            // Check if page was reloaded after form submission
            if (performance.navigation.type === 1) {
                // Force refresh the logo after upload
                const timestamp = new Date().getTime();
                logo.src = `logo.png?version=${timestamp}`;
            }
        });
    </script>

</body>



</html>