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

    <!-- Updated to DM Sans for better typography -->

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>

        tailwind.config = {

            theme: {

                extend: {

                    fontFamily: {

                        'sans': ['DM Sans', 'sans-serif'],

                    },

                    colors: {

                        primary: '#ea580c',

                        secondary: '#f97316',

                        accent: '#f97316',

                        card: '#fffbeb',

                        muted: '#fef2f2',

                    }

                }

            }

        }

    </script>

    <title>Api Request Logs</title>

</head>



<body class="bg-gradient-to-br from-orange-50 via-white to-amber-50 min-h-screen">

    <!-- Enhanced header with gradient background and improved styling -->

    <header class="bg-white/80 backdrop-blur-sm shadow-lg border-b border-orange-100 sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-6">

            <div class="flex justify-between items-center h-16">

                <div class="flex items-center gap-6">

                    <!-- Logo with enhanced styling -->

                    <div class="relative">

                        <?php
                    $folderPath = dirname($_SERVER['SCRIPT_NAME']);
                    ?>
                    <a href="<?php echo $folderPath . '/index.php?key=' . $key.'&module='.$module ?>"><img id="main-logo" src="./public/logo.png" width="140" height="140" alt="Company Logo"></a>

                    </div>

                    <?php if ($_SESSION['role'] == 'admin'): ?>



                        <form id="logo-form" method="post" enctype="multipart/form-data">

                            <input type="file" id="logo-input" name="logo" accept="image/*" class="hidden">

                        </form>



                        <!-- Enhanced update logo button with better styling -->

                        <button id="update-logo-btn"

                            class="group relative flex items-center bg-black rounded-full w-10 h-10 transition-all duration-500 hover:w-44 overflow-hidden shadow-lg hover:shadow-xl">

                            <div class="flex items-center justify-center w-10 h-10 flex-shrink-0">

                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="white"

                                    class="w-5 h-5">

                                    <path stroke-linecap="round" stroke-linejoin="round"

                                        d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />

                                </svg>

                            </div>

                            <span

                                class="text-white text-sm font-semibold opacity-0 whitespace-nowrap transition-all duration-300 transform translate-x-4 group-hover:translate-x-0 group-hover:opacity-100 hidden sm:inline-block pr-4">

                                Update Logo

                            </span>

                        </button>

                </div>

                <!-- Enhanced navigation buttons with better styling and spacing -->

                <div class="flex items-center gap-3">

                    <a href="apilogs.php?module=<?php echo $module?>&key=<?php echo $key ?>" 

                       class="bg-gradient-to-r from-purple-600 to-purple-500 text-white px-3 py-2 rounded-xl hover:from-purple-700 hover:to-purple-600 transition-all duration-200 shadow-lg hover:shadow-xl font-medium text-sm">

                        Api Logs

                    </a>

                    <a href="docsfile.php?module=<?php echo $module?>&key=<?php echo $key ?>" 

                       class="bg-gradient-to-r from-blue-600 to-blue-500 text-white px-4 py-2 rounded-xl hover:from-blue-700 hover:to-blue-600 transition-all duration-200 shadow-lg hover:shadow-xl font-medium text-sm">

                        Developer Docs

                    </a>

                    <button id="fullscreenBtn" class="p-2 bg-gradient-to-r from-gray-800 to-gray-700 text-white rounded-xl hover:from-gray-900 hover:to-gray-800 transition-all duration-200 shadow-lg hover:shadow-xl">

                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">

                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 3H5a2 2 0 00-2 2v3m13-5h3a2 2 0 012 2v3M8 21H5a2 2 0 01-2-2v-3m13 5h3a2 2 0 002-2v-3" />

                        </svg>

                    </button>

                </div>

            <?php endif ?>



            </div>

        </div>

    </header>



    <!-- Enhanced main content area with better spacing and card layout -->

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Improved header section with better typography and spacing -->

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-8 gap-6">

            <div>

                <h1 class="text-4xl font-bold text-gray-900 mb-2">Transaction Logs</h1>

                <p class="text-lg text-gray-600">Monitor and manage your payment transactions</p>

            </div>



            <!-- Enhanced items per page selector with modern card styling -->

            <div class="flex items-center bg-white rounded-2xl shadow-lg  px-6 py-4">

                <label for="itemsPerPage" class="mr-4 text-sm font-semibold text-gray-700">Items per page:</label>

                <select id="itemsPerPage" class="rounded-xl border-0 py-2.5 pl-4 pr-10 text-gray-900 ring-2 ring-gray-200 focus:ring-4 focus:ring-gray-300 sm:text-sm bg-zinc-50 font-medium transition-all duration-200 cursor-pointer">

                    <option value="5">5</option>

                    <option value="10" selected>10</option>

                    <option value="20">20</option>

                    <option value="50">50</option>

                </select>

            </div>

        </div>



        <!-- Enhanced table container with modern card design and better shadows -->

        <div class="bg-white rounded-3xl shadow-2xl  overflow-hidden">

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y ">

                    <!-- Enhanced table header with gradient background -->

                    <thead class="bg-gradient-to-r from-zinc-50 to-gray-50">

                        <tr>

                            <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Number</th>

                            <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Site URL</th>

                            <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">IP Address</th>

                            <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Order ID</th>

                            <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Date & Time</th>

                            <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>

                            <th scope="col" class="px-8 py-5 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">API URL</th>

                        </tr>

                    </thead>

                    <!-- Enhanced table body with better hover effects -->

                    <tbody id="tableBody" class="bg-white divide-y divide-zinc-50">

                        <?php

                        // File ka correct path

                        $linksFile = __DIR__ . '/storage/paymentrequestlog.json';



                        if (file_exists($linksFile)) {

                            // File ka content read karna

                            $jsonData = file_get_contents($linksFile);



                            // JSON ko PHP array me convert karna

                            $allLinks = json_decode($jsonData, true);

                            

                            if (!empty($allLinks)) {

                                $i = 1;

                                $allLinks = array_reverse($allLinks);

                                foreach ($allLinks as $log) {

                                    $statusClass = [

                                        'Success' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',

                                        'Pending' => 'bg-amber-100 text-amber-800 border border-amber-200',

                                        'Failed'  => 'bg-red-100 text-red-800 border border-red-200',
                                        'Unknown'  => 'bg-gray-100 text-gray-800 border border-gray-200'

                                    ];



$colorClass = $statusClass[$log['RequestStatus']] ?? 'bg-gray-100 text-gray-800 border border-gray-200';



                                    echo '<tr class="hover:bg-gradient-to-r hover:from-zinc-25 hover:to-gray-25 transition-all duration-200" data-row="' . $i . '">

                            <td class="px-8 py-6 whitespace-nowrap">

                                <div class="flex items-center justify-center w-8 h-8 bg-zinc-100 rounded-full">

                                    <span class="text-sm font-bold text-zinc-800">' . $i . '</span>

                                </div>

                            </td>

                            <td class="px-8 py-6 whitespace-nowrap">

                                <div class="text-sm font-semibold text-gray-900">' . $log['SiteUrl'] . '</div>

                            </td>

                            <td class="px-8 py-6 whitespace-nowrap">

                                <div class="text-sm text-gray-600 font-mono bg-gray-50 px-3 py-1 rounded-lg">' . $log['IP'] . '</div>

                            </td>

                            <td class="px-8 py-6 whitespace-nowrap">

                                <div class="text-sm font-medium text-gray-900">' . $log['OrderId'] . '</div>

                            </td>

                            <td class="px-8 py-6 whitespace-nowrap">

                                <div class="text-sm text-gray-600">' . $log['DateTime'] . '</div>

                            </td>

                            <td class="px-8 py-6 whitespace-nowrap">

                                <span class="px-3 py-1.5 inline-flex text-xs leading-5 font-bold rounded-full ' . $colorClass . '">' . $log['RequestStatus'] . '</span>

                            </td>

                            <td class="px-8 py-6 whitespace-nowrap">

                                <div class="text-xs font-mono bg-blue-50 text-blue-800 px-3 py-1.5 rounded-lg border border-blue-200 max-w-xs truncate">' . $log['APIUrl'] . '</div>

                            </td>

                        </tr>';

                                    $i++;

                                }

                            }

                        } else {

                            echo '<tr><td colspan="7" class="text-center py-12">

                                    <div class="flex flex-col items-center">

                                        <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>

                                        </svg>

                                        <p class="text-lg font-medium text-gray-500">No records found</p>

                                        <p class="text-sm text-gray-400">Transaction logs will appear here once available</p>

                                    </div>

                                  </td></tr>';

                        }

                        ?>

                    </tbody>

                </table>

            </div>

        </div>



        <!-- Enhanced pagination controls with modern card design and better visual hierarchy -->

        <div class="flex flex-col sm:flex-row items-center justify-between mt-8 gap-6">

            <div id="paginationInfo" class="text-base font-semibold text-gray-700 bg-white px-6 py-3 rounded-2xl shadow-lg ">

                Showing 1 to 10 of 12 entries

            </div>

            

            <div class="flex items-center bg-white rounded-2xl shadow-lg  p-2">

                <button id="prevBtn" class="relative inline-flex items-center rounded-xl bg-gradient-to-r from-orange-50 to-amber-50 px-6 py-3 text-sm font-bold text-gray-700 hover:from-orange-100 hover:to-amber-100 focus:outline-none focus:ring-4 focus:ring-orange-200 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 mr-2">

                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>

                    </svg>

                    Previous

                </button>



                <div id="pageNumbers" class="flex items-center space-x-1 mx-2">

                    <!-- Page numbers will be generated by JavaScript -->

                </div>



                <button id="nextBtn" class="relative inline-flex items-center rounded-xl bg-gradient-to-r from-orange-50 to-amber-50 px-6 py-3 text-sm font-bold text-gray-700 hover:from-orange-100 hover:to-amber-100 focus:outline-none focus:ring-4 focus:ring-orange-200 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 ml-2">

                    Next

                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>

                    </svg>

                </button>

            </div>

        </div>

    </main>



    <!-- Added comprehensive pagination JavaScript functionality -->

    <script>

        class PaginationManager {
    constructor() {
        this.currentPage = 1;
        this.itemsPerPage = 10;
        this.allRows = Array.from(document.getElementById('tableBody').querySelectorAll('tr'));
        this.totalItems = this.allRows.length; // Get actual count of rows
        this.totalPages = Math.ceil(this.totalItems / this.itemsPerPage);

        this.init();
    }

    init() {
        // Get DOM elements
        this.tableBody = document.getElementById('tableBody');
        this.itemsPerPageSelect = document.getElementById('itemsPerPage');
        this.paginationInfo = document.getElementById('paginationInfo');
        this.prevBtn = document.getElementById('prevBtn');
        this.nextBtn = document.getElementById('nextBtn');
        this.pageNumbers = document.getElementById('pageNumbers');

        // Event listeners
        this.itemsPerPageSelect.addEventListener('change', () => this.handleItemsPerPageChange());
        this.prevBtn.addEventListener('click', () => this.goToPreviousPage());
        this.nextBtn.addEventListener('click', () => this.goToNextPage());

        // Initial render
        this.render();
    }

    handleItemsPerPageChange() {
        this.itemsPerPage = parseInt(this.itemsPerPageSelect.value);
        this.totalPages = Math.ceil(this.totalItems / this.itemsPerPage);
        this.currentPage = 1; // Reset to first page
        this.render();
    }

    goToPreviousPage() {
        if (this.currentPage > 1) {
            this.currentPage--;
            this.render();
        }
    }

    goToNextPage() {
        if (this.currentPage < this.totalPages) {
            this.currentPage++;
            this.render();
        }
    }

    goToPage(page) {
        if (page >= 1 && page <= this.totalPages) {
            this.currentPage = page;
            this.render();
        }
    }

    render() {
        this.renderTable();
        this.renderPaginationInfo();
        this.renderPaginationControls();
    }

    renderTable() {
        const startIndex = (this.currentPage - 1) * this.itemsPerPage;
        const endIndex = startIndex + this.itemsPerPage;

        // Hide all rows first
        this.allRows.forEach(row => {
            row.style.display = 'none';
        });

        // Show only the rows for current page
        for (let i = startIndex; i < endIndex && i < this.allRows.length; i++) {
            this.allRows[i].style.display = 'table-row';
        }
    }

    renderPaginationInfo() {
        const startItem = (this.currentPage - 1) * this.itemsPerPage + 1;
        const endItem = Math.min(this.currentPage * this.itemsPerPage, this.totalItems);

        this.paginationInfo.textContent = `Showing ${startItem} to ${endItem} of ${this.totalItems} entries`;
    }

    renderPaginationControls() {
        // Update Previous button
        this.prevBtn.disabled = this.currentPage === 1;

        // Update Next button
        this.nextBtn.disabled = this.currentPage === this.totalPages;

        // Generate page numbers
        this.renderPageNumbers();
    }

    renderPageNumbers() {
        this.pageNumbers.innerHTML = '';

        // If there's only one page, don't show pagination numbers
        if (this.totalPages <= 1) {
            return;
        }

        // Calculate which page numbers to show
        let startPage = Math.max(1, this.currentPage - 2);
        let endPage = Math.min(this.totalPages, this.currentPage + 2);

        // Adjust if we're near the beginning or end
        if (endPage - startPage < 4) {
            if (startPage === 1) {
                endPage = Math.min(this.totalPages, startPage + 4);
            } else if (endPage === this.totalPages) {
                startPage = Math.max(1, endPage - 4);
            }
        }

        // Add first page and ellipsis if needed
        if (startPage > 1) {
            this.addPageButton(1);
            if (startPage > 2) {
                this.addEllipsis();
            }
        }

        // Add page numbers
        for (let i = startPage; i <= endPage; i++) {
            this.addPageButton(i);
        }

        // Add ellipsis and last page if needed
        if (endPage < this.totalPages) {
            if (endPage < this.totalPages - 1) {
                this.addEllipsis();
            }
            this.addPageButton(this.totalPages);
        }
    }

    addPageButton(pageNum) {
        const button = document.createElement('button');
        button.textContent = pageNum;
        button.className = pageNum === this.currentPage ?
            'relative inline-flex items-center px-4 py-2.5 text-sm font-bold rounded-xl bg-gradient-to-r from-orange-600 to-orange-500 text-white shadow-lg hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-orange-200 transition-all duration-200 transform hover:scale-105' :
            'relative inline-flex items-center px-4 py-2.5 text-sm font-semibold rounded-xl bg-white text-gray-700 hover:bg-gradient-to-r hover:from-orange-50 hover:to-amber-50 focus:outline-none focus:ring-4 focus:ring-orange-200 transition-all duration-200 hover:shadow-md';

        button.addEventListener('click', () => this.goToPage(pageNum));
        this.pageNumbers.appendChild(button);
    }

    addEllipsis() {
        const ellipsis = document.createElement('span');
        ellipsis.textContent = '...';
        ellipsis.className = 'relative inline-flex items-center px-4 py-2.5 text-sm font-bold text-gray-500';
        this.pageNumbers.appendChild(ellipsis);
    }
}

// Initialize pagination when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new PaginationManager();
});



        const updateBtn = document.getElementById("update-logo-btn");

        const fileInput = document.getElementById("logo-input");

        const logo = document.getElementById("main-logo");



        const savedLogo = localStorage.getItem("uploadedLogo");

        if (savedLogo) {

            logo.src = savedLogo;

        }



        updateBtn.addEventListener("click", () => {

            fileInput.click();

        });



        fileInput.addEventListener("change", (e) => {

            const file = e.target.files[0];

            if (file) {

                const reader = new FileReader();

                reader.onload = function(event) {

                    const base64Image = event.target.result;

                    logo.src = base64Image; // Preview image

                    localStorage.setItem("uploadedLogo", base64Image);

                };

                reader.readAsDataURL(file);

            }

        });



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

</merged_code>

